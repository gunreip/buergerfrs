<?php

use Gunreip\TranslationWorkbench\Generation\BaselineValueReader;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Gunreip\TranslationWorkbench\Generation\TranslationFileInventory;
use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use Illuminate\Cache\ArrayStore;
use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Symfony\Component\Process\Process;

final class ScanSummaryStatement extends PDOStatement
{
    public static array $snapshots = [];

    public function fetchColumn(int $column = 0): mixed
    {
        $value = parent::fetchColumn($column);
        if (str_contains($this->queryString, 'scope_snapshot')) {
            self::$snapshots[] = $value;
        }

        return $value;
    }
}

$root = dirname(__DIR__, 3);
require $root.'/vendor/autoload.php';
$app = new Application($root);
$app->instance('translator', new Translator(new ArrayLoader, 'en'));
$app->instance('config', new Repository(['translation-workbench' => ['allowed_first_translation_key_segments' => ['ui']]]));
$bin = '/usr/lib/postgresql/18/bin';
$dir = sys_get_temp_dir().'/tw-editor-'.bin2hex(random_bytes(8));
mkdir($dir, 0700);
mkdir($dir.'/socket', 0700);
$run = static fn ($cmd) => (new Process($cmd))->mustRun();
$checks = 0;
$started = false;
$check = static function ($ok, string $message) use (&$checks) {
    if (! $ok) {
        throw new RuntimeException($message);
    } $checks++;
};
$reject = static function (callable $action, string $message) use ($check) {
    try {
        $action();
    } catch (RuntimeException $e) {
        $check(str_contains($e->getMessage(), $message), 'Unexpected rejection: '.$e->getMessage());

        return;
    }
    throw new RuntimeException('Expected rejection: '.$message);
};
try {
    $run([$bin.'/initdb', '-D', $dir.'/data', '-U', 'tester', '--auth-local=trust', '--auth-host=reject', '--no-locale', '--encoding=UTF8']);
    file_put_contents($dir.'/data/postgresql.conf', "\nlisten_addresses=''\nunix_socket_directories='".$dir."/socket'\n");
    $run([$bin.'/pg_ctl', '-D', $dir.'/data', '-l', $dir.'/log', '-w', 'start']);
    $started = true;
    $run([$bin.'/createdb', '-h', $dir.'/socket', '-U', 'tester', 'editor']);
    $db = new PDO('pgsql:host='.$dir.'/socket;dbname=editor;user=tester', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    (new WorkingGenerationSchema)->install($db, 'editor', 'current_generation_v2', (string) Str::uuid());
    $db->exec('CREATE TABLE public.translation_workbench_findings(id int PRIMARY KEY); INSERT INTO public.translation_workbench_findings VALUES(777)');
    $db->exec('SET search_path TO current_generation_v2,pg_catalog');
    $q = static function ($sql, $params = []) use ($db) {
        $s = $db->prepare($sql);
        $s->execute($params);

        return $s;
    };
    $scan = (string) Str::uuid();
    $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed','{}',now())", [$scan]);
    $file = $q("INSERT INTO translation_workbench_source_files(path) VALUES('fixture.php') RETURNING id")->fetchColumn();
    $create = static fn ($line, $expression = "__('Example')") => (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_literal,suggested_key,provenance) VALUES(?,?,?,1,?,'Example','fixture.source.example','{}') RETURNING id", [$file, $scan, $line, $expression])->fetchColumn();
    $one = $create(1);
    $two = $create(2);
    $raw = $q('SELECT raw_expression,raw_literal,suggested_key,provenance FROM translation_workbench_findings WHERE id=?', [$one])->fetch(PDO::FETCH_ASSOC);
    $editor = new GenerationEditor($db, $dir, $dir.'/lang');
    $app->instance('cache', new Illuminate\Cache\Repository(new ArrayStore));
    $db->beginTransaction();
    try {
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [ScanSummaryStatement::class]);
        $check($editor->scanRequirementSummary()['last_scan_id'] === null && ScanSummaryStatement::$snapshots === [],
            'Skip the snapshot query before the first completed regular scan');
        $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, '{}', now())", [$scan, str_repeat('a', 64)]);
        $inventory = ['missing' => ['fixture.php']];
        $now = Carbon::now();
        Carbon::setTestNow($now);
        foreach ([
            ['mode' => 'generation_rescan'],
            ['format_version' => 2, 'inventory' => $inventory, 'reviews' => ['fixture.php' => ['preserved' => []]]],
            ['format_version' => 1, 'reviews' => ['fixture.php' => ['preserved' => [$one]]]],
            ['inventory' => $inventory, 'reviews' => ['fixture.php' => ['preserved' => [(string) $one]]]],
            ['format_version' => 2, 'inventory' => $inventory, 'reviews' => ['fixture.php' => ['preserved' => [$one, $two]]]],
        ] as $snapshot) {
            $stored = $q('UPDATE translation_workbench_scan_runs SET scope_snapshot=?::jsonb WHERE id=? RETURNING scope_snapshot',
                [json_encode($snapshot, JSON_THROW_ON_ERROR), $scan])->fetchColumn();
            ScanSummaryStatement::$snapshots = [];
            $summary = $editor->scanRequirementSummary(true);
            $preserved = count($snapshot['reviews']['fixture.php']['preserved'] ?? []);
            $verified = isset($snapshot['inventory']) ? $preserved : 0;
            $check($summary['last_scan_id'] === $scan && $summary['review_findings'] === $verified
                && $summary['findings'] === 2 - $verified && $summary['required'] === ($verified < 2),
                'Only preserved findings with matching inventory may skip a new scan');
            $check($editor->scanRequirementSummary() === $summary
                && ScanSummaryStatement::$snapshots === [$preserved ? $stored : '{}'],
                'Read the full snapshot only for preserved IDs and reuse the cached summary');
        }
        Carbon::setTestNow($now->copy()->addSeconds(29));
        $editor->scanRequirementSummary();
        $check(count(ScanSummaryStatement::$snapshots) === 1, 'Reuse the cached summary after 29 seconds');
        Carbon::setTestNow($now->copy()->addSeconds(30));
        $editor->scanRequirementSummary();
        $check(count(ScanSummaryStatement::$snapshots) === 2, 'Recompute the summary after 30 seconds');
    } finally {
        Carbon::setTestNow();
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
        $db->rollBack();
    }

    $first = $editor->assign($one, 0, null, 7, 'Create first key', 'ui.button.example');
    $key = $first['key'];
    $link = $first['link'];
    $db->beginTransaction();
    try {
        $plain = $create(10);
        $formatted = $create(11, "__(\n 'Example',\n)");
        $fixed = $create(12, "__('Example', locale: 'en')");
        $german = $create(13, "__('Example', locale: 'de')");
        $variable = $create(14, "__('Example', locale: \$locale)");
        $summaries = $editor->sharedSummaries([$one, $fixed, $german, $variable]);
        $check($summaries[$one]['candidates'] === 4 && $summaries[$one]['linked'] === 1
            && $summaries[$fixed]['candidates'] === 1 && $summaries[$fixed]['linked'] === 0
            && $summaries[$german]['candidates'] === 1 && $summaries[$variable]['candidates'] === 1,
            'Separate omitted, fixed and variable locales in candidate counters');
        $check($editor->page('', '', 'shared_candidates', 1)->total() === 4
            && $editor->page('', (string) $fixed, 'shared_candidates', 1)->total() === 0
            && $editor->page('', '', 'active_compact', 1)->total() === 4, 'Status and compact groups follow the same expressions');
        $check($editor->sharedFindings($one, 1)->total() === 4
            && $editor->selectableSharedFindingIds($one, $key) === [$two, $plain, $formatted]
            && $editor->selectableSharedFindingCounts($one, $key, [$plain, $fixed]) === ['total' => 3, 'selected' => 1],
            'Only offer matching calls across all pages');
        $check($editor->shortTrackCandidateIds($plain) === [(string) $two, (string) $formatted]
            && $editor->shortTrackCandidates($fixed, 1)->total() === 0, 'Short track excludes different arguments');
        $reject(fn () => $editor->shortTrackFindingSelection($plain, [$fixed]), 'Select open findings');
        $reject(fn () => $editor->previewSharedAssignment($one, [$fixed]), 'Select active findings');
        $editor->assign($fixed, $key, null, 7, 'Existing link');
        $check($editor->sharedFindings($one, 1)->total() === 5 && $editor->sharedSummaries([$one])[$one]['shared'] === 2,
            'Keep existing shared links visible independently of candidate grouping');
    } finally {
        $db->rollBack();
    }
    $check($editor->inspect($one, 'en')['finding']['key_id'] == $key, 'Assignment not visible');
    $reject(fn () => $editor->sourcePreview($one, $key, 999999, 'en'), 'assignment changed');
    $editor->assign($two, $key, null, 7, 'Shared translation');
    $capturedHistory = $editor->workingFindingHistory($two, 'de', 1);
    $check($capturedHistory['finding']['status'] === 'active' && $capturedHistory['sourceLiteral'] === 'Example'
        && $capturedHistory['targetLiteral'] === null, 'History must expose the finding status and captured source without inventing a target');
    $fileKeyFindings = $editor->page('ui.button.example', '', 'active', 1, exactFileKey: true);
    $check(array_map('intval', array_column($fileKeyFindings->items(), 'id')) === [$two, $one], 'File key filter must include all exact current assignments');
    $check($editor->page('ui.button', '', 'active', 1, exactFileKey: true)->total() === 0, 'File key filter must exclude partial matches');
    $check($editor->assignmentReasons() === ['Shared translation', 'Create first key'], 'Assignment reasons include saved assignments in recent-first order');
    $translationPage = $editor->translationTasks('', 9999, 10, 'findings', 'desc');
    $check($translationPage->total() === 1 && $translationPage->currentPage() === 1, 'Translation pagination did not count shared keys or clamp the page');
    $check((int) $translationPage->items()[0]['findings_count'] === 2, 'Translation pagination lost shared finding count');
    $check(! array_key_exists('filtered_total', $translationPage->items()[0]), 'Internal pagination count leaked into translation rows');
    $check($editor->translationTasks('no-such-key', 9999)->total() === 0, 'Empty translation search retained a total');
    $check($editor->translationTasks('', 1, keyId: (string) $key)->total() === 1, 'Translation key filter changed');

    $check($editor->inspect($one, 'en')['usageCount'] === 2, 'Findings were not independently linked');
    // Sorting is performed before pagination and never changes stored records.
    $db->beginTransaction();
    $sortIds = [$one, $two];
    for ($line = 3; $line <= 30; $line++) {
        $sortIds[] = $create($line, match ($line) {
            3 => 'Apple', 4 => 'Zebra', default => 'example'
        });
    }
    $ids = static fn ($page) => array_map('intval', array_column($page->items(), 'id'));
    $smallPage = $editor->page('', '', 'active', 2, 'id', 'asc', 10);
    $check($smallPage->perPage() === 10 && $ids($smallPage) === array_slice($sortIds, 10, 10), 'Selected page size must control limit and offset');
    $check(count($editor->page('', '', 'active', 1, 'id', 'asc', 50)->items()) === 30, 'Larger page must include all matching rows');
    $check($editor->page('', '', 'active', 1, 'id', 'asc', 0)->perPage() === 25, 'Invalid page size must use the default');
    $check($ids($editor->page('', '', 'active', 1, 'id', 'asc')) === array_slice($sortIds, 0, 25), 'ID sorting must precede pagination');
    $check($ids($editor->page('', '', 'active', 2, 'id', 'asc')) === array_slice($sortIds, 25), 'Second sorted page has gaps or duplicates');
    $check($ids($editor->page('', '', 'active', 1)) === array_slice(array_reverse($sortIds), 0, 25), 'Default newest-first order changed');
    $check($ids($editor->page('', '', 'active', 1, 'source', 'asc')) === array_slice($sortIds, 0, 25), 'Source line order must be numeric');
    $check($ids($editor->page('', '', 'active', 1, 'expression', 'asc'))[0] === $sortIds[2], 'Expression ascending sort failed');
    $check($ids($editor->page('', '', 'active', 1, 'expression', 'desc'))[0] === $sortIds[29], 'Expression descending sort failed');
    foreach (['asc', 'desc'] as $direction) {
        $keyPage = $editor->page('', '', 'active', 1, 'key', $direction)->items();
        $check($keyPage[0]['full_name'] === 'ui.button.example' && $keyPage[2]['full_name'] === null, 'Unassigned keys must sort last in both directions');
    }
    $check($ids($editor->page('Apple', '', 'active', 1, 'source', 'desc')) === [$sortIds[2]], 'Sorting lost the search filter');
    $check($ids($editor->page('', (string) $one, 'active', 1, 'key', 'asc')) === [$one], 'Sorting lost the ID filter');
    // Nothing has been published yet, so the active list is an independent reference for every open page.
    foreach (array_keys(GenerationEditor::FINDING_SORTS) as $sort) {
        foreach (['asc', 'desc'] as $direction) {
            foreach ([0, 2, PHP_INT_MAX] as $requested) {
                $active = $editor->page('', '', 'active', $requested, $sort, $direction, 10);
                $open = $editor->page('', '', 'open', $requested, $sort, $direction, 10);
                $check($open->total() === 30 && $open->currentPage() === $active->currentPage() && $open->items() === $active->items(),
                    "Open pagination changed rows or exposed internal columns for $sort $direction on page $requested");
            }
        }
    }
    $last = $editor->page('', '', 'open', 999, 'id', 'asc', 25);
    $check($last->currentPage() === 2 && $last->total() === 30 && $ids($last) === array_slice($sortIds, 25),
        'An oversized request must return the last partial page');
    $empty = $editor->page('no-such-expression', '', 'open', 999);
    $check($empty->currentPage() === 1 && $empty->total() === 0 && $empty->items() === [], 'Empty open results must return page one');
    $check($ids($editor->page('', (string) $one, 'open', 999)) === [$one], 'Open pagination lost the single finding');
    $check($editor->page('ui.button.example', '', 'open', 1, exactFileKey: true)->items() === $fileKeyFindings->items(),
        'Open pagination changed the exact key filter');
    $reject(fn () => $editor->page('', '', 'all', 1, 'id; DROP TABLE x', 'asc'), 'Invalid findings sort');
    $reject(fn () => $editor->page('', '', 'all', 1, 'id', 'desc; SELECT 1'), 'Invalid findings sort');
    $db->rollBack();

    $db->beginTransaction();
    foreach (['ui.bu_extra.leaf', 'ui.bu_other.leaf', 'ui.bug.extra', 'ui.button.ExampleUpper'] as $name) {
        $id = $q('INSERT INTO translation_workbench_keys DEFAULT VALUES RETURNING id')->fetchColumn();
        $q('INSERT INTO translation_workbench_key_names(key_id,full_name) VALUES(?,?)', [$id, $name]);
    }
    $check($editor->assignmentKeyChildren('ui.', 'bu_', 26) === ['ui.bu_extra.', 'ui.bu_other.'], 'Assignment search must treat an underscore as a literal');
    $check($editor->assignmentKeyChildren('ui.', 'bu_', 1) === ['ui.bu_extra.'], 'Assignment search must apply its limit to ordered distinct segments');
    $check($editor->assignmentKeyChildren('ui.', 'button.', 26) === ['ui.button.'], 'A trailing dot must match the existing branch itself');
    $check($editor->assignmentKeyChildren('ui.', 'but.', 26) === [], 'A trailing dot must not match branches with a longer name');
    $check($editor->assignmentKeyChildren('ui.button.', 'example.', 26) === [], 'A leaf must not be offered as a branch');
    $check($editor->assignmentKeyChildren('ui.button.', 'Ex', 26) === ['ui.button.ExampleUpper'], 'Assignment search must retain leaf case and omit the trailing dot');
    $db->rollBack();

    $before = $q('SELECT count(*) FROM translation_workbench_events')->fetchColumn();
    $editor->assign($one, $key, $link, 7, 'Same assignment');
    $check($q('SELECT count(*) FROM translation_workbench_events')->fetchColumn() == $before, 'Repeated assignment added an event');
    $reject(fn () => $editor->assign($one, $key, null, 7, 'Stale dialog'), 'assignment changed');
    $reject(fn () => $editor->assign($one, 99999, $link, 7, 'Missing key'), 'Choose a configured first key segment');
    $reject(fn () => $editor->assign($one, 0, $link, 7, 'Duplicate key', 'ui.button.example'), 'already exists');
    $reject(fn () => $editor->assign($one, 0, $link, 7, 'Bad hierarchy', 'ui.button.example.extra'), 'conflicts');
    $reject(fn () => $editor->assign($one, 0, $link, 7, 'Too short', 'ui.type'), 'at least two');
    $check($q('SELECT count(*) FROM translation_workbench_keys')->fetchColumn() == 1, 'Rejected creation leaked a key');
    mkdir($dir.'/lang');
    mkdir($dir.'/lang/en');
    mkdir($dir.'/lang/de');
    file_put_contents($dir.'/lang/en/ui.php', "<?php return ['button' => ['example' => 'Existing source']];");
    file_put_contents($dir.'/lang/de/ui.php', "<?php return ['button' => ['example' => 'Vorhanden']];");
    $existingContext = $editor->inspect($one, 'de');
    $check($existingContext['fileValue']['value'] === 'Vorhanden' && $existingContext['revision'] === null, 'File evidence was lost or treated as a saved revision');
    $check($existingContext['sourceText'] === 'Existing source', 'Existing source value was not loaded');
    $fileHistory = $editor->workingFindingHistory($two, 'de', 1);
    $check($fileHistory['sourceLiteral'] === 'Existing source' && $fileHistory['targetLiteral'] === 'Vorhanden',
        'History must use the exact language file values when there are no saved revisions');
    $rev = $editor->save($one, $key, $link, 'en', '0', null, 7, 'First draft')['revision'];
    $check($editor->inspect($one, 'en')['revision']['value'] === '0', 'Zero was lost');
    $check($editor->inspect($two, 'en')['revision']['value'] === '0', 'Shared key revision is not shared');
    $mixedHistory = $editor->workingFindingHistory($two, 'de', 1);
    $check($mixedHistory['sourceLiteral'] === '0' && $mixedHistory['targetLiteral'] === 'Vorhanden',
        'History must prefer the shared saved source revision and retain the target file fallback');
    $reject(fn () => $editor->save($one, $key, $link, 'en', 'wrong', null, 8, 'Stale dialog'), 'Revision context changed');
    $same = $editor->save($one, $key, $link, 'en', '0', $rev, 7, 'Same value');
    $check($same['revision'] === $rev, 'Identical save duplicated revision');
    $review = $editor->inspect($one, 'en')['review'];
    $check(! $review['approved'] && $review['latest'] === null, 'Unsaved approval was invented');
    $editor->review($rev, $review['fingerprint'], true, 7, 'Reviewed shared English value');
    $approved = $editor->inspect($two, 'en')['review'];
    $check($approved['approved'] && $approved['latest']['actor_id'] === 7, 'Shared approval not visible');
    $reject(fn () => $editor->review($rev, $review['fingerprint'], false, 8, 'Old confirmation'), 'Review context changed');
    $editor->review($rev, $approved['fingerprint'], false, 7, 'Revoke reviewed value');
    $revoked = $editor->inspect($one, 'en')['review'];
    $check(! $revoked['approved'] && $revoked['latest']['decision'] === 'revoked', 'Revocation not visible');
    $editor->review($rev, $revoked['fingerprint'], true, 7, 'Approve again');
    $third = $create(3);
    $editor->assign($third, $key, null, 7, 'Additional active source');
    $changed = $editor->inspect($one, 'en')['review'];
    $check(! $changed['approved'], 'Changed source links did not invalidate approval');
    $editor->review($rev, $changed['fingerprint'], true, 7, 'Review additional source');
    $beforeEdit = $editor->inspect($one, 'en')['review'];
    $empty = $editor->save($one, $key, $link, 'en', '', $rev, 7, 'Intentionally empty')['revision'];
    $check($editor->inspect($one, 'en')['revision']['value'] === '', 'Empty value was lost');
    $check(! $editor->inspect($one, 'en')['review']['approved'], 'New draft inherited approval');
    $reject(fn () => $editor->review($rev, $beforeEdit['fingerprint'], true, 7, 'Stale revision'), 'Review context changed');
    $emptyReview = $editor->inspect($one, 'en')['review'];
    $editor->review($empty, $emptyReview['fingerprint'], true, 7, 'Approve intentional empty value');
    $check($editor->inspect($one, 'en')['review']['approved'], 'Intentional empty value cannot be approved');
    $check($q('SELECT count(*) FROM translation_workbench_value_revisions')->fetchColumn() == 2, 'Wrong revision count');
    // The actual publication engine writes only inside this isolated test directory.
    $path = $dir.'/lang/en/ui.php';
    $original = "<?php\n// Keep translator notes\nreturn ['button' => ['example' => 'Before', 'other' => 'Untouched']];\n";
    file_put_contents($path, $original);
    chmod($path, 0640);
    $publisher = new GenerationPublisher($db, $dir.'/lang');
    $approvedEmpty = $editor->inspect($one, 'en')['review'];
    $reject(fn () => $publisher->prepare((string) Str::uuid(), [$empty], 7, 'Stale preview', [str_repeat('0', 64)]), 'Review changed');
    $plan = $publisher->prepare((string) Str::uuid(), [$empty], 7, 'Publish empty value', [$approvedEmpty['fingerprint']]);
    $reject(fn () => $publisher->sortLanguageFile('en/ui.php', 7), 'File reserved by publication');
    $preview = $publisher->inspect($plan['run']);
    $check($preview['changes'][0]['before'] === 'Before' && $preview['changes'][0]['after'] === '', 'Preview lost old or empty value');
    $check(file_get_contents($path) === $original, 'Prepare wrote file');
    $check(count($publisher->recent()) === 1, 'Prepared run not recoverable');
    $publisher->publish($plan['run'], $plan['fingerprint']);
    $inventory = new TranslationFileInventory;
    $db->beginTransaction();
    try {
        $db->exec(<<<'SQL'
            CREATE TEMP VIEW translation_workbench_findings(id,status,raw_source_code_literal) AS VALUES
                (1,'active','a'), (2,'active','a'), (3,'obsolete','a'), (4,'active',NULL),
                (5,'active',''), (6,'obsolete','ns::b'), (7,'active','c'), (8,'obsolete',NULL),
                (9,'active','a'), (10,'active',NULL);
            CREATE TEMP VIEW translation_workbench_key_findings(finding_id,key_id,valid_to) AS VALUES
                (1,1,NULL), (2,2,NULL), (3,2,NULL), (4,1,NULL), (6,2,NULL), (7,3,NULL), (9,2,1);
            CREATE TEMP VIEW translation_workbench_key_names(key_id,namespace,full_name,valid_to) AS VALUES
                (1,'','a',NULL), (2,'ns','b',NULL), (3,'','c',1), (1,'','old',1);
            SQL);
        $usage = (fn () => $this->sourceUsage($db))->call($inventory);
        $check(($usage['a']['active'] ?? null) === 4 && ($usage['a']['obsolete'] ?? null) === 1,
            'Count equal names once per finding and retain assignments with a missing literal');
        $check(($usage['ns::b']['active'] ?? null) === 1 && ($usage['ns::b']['obsolete'] ?? null) === 2,
            'Count distinct namespaced assignments separately and exclude expired links');
        $check(($usage[''] ?? null) === ['active' => 1], 'Missing literals must not overwrite empty literals');
        $check(($usage['c'] ?? null) === ['active' => 1] && count($usage) === 4,
            'Retain literals without a current name and exclude historical names');
    } finally {
        $db->rollBack();
    }

    $readStates = fn () => (fn () => $this->recordedFileStates(realpath($dir.'/lang'), $db))->call($inventory);
    $publishedStates = $readStates();
    $check(($publishedStates[0]['en/ui.php'] ?? null) === hash_file('sha256', $path), 'Inventory lost the published file hash');
    foreach ([
        'missing table' => 'ALTER TABLE translation_workbench_publication_contexts RENAME TO hidden_contexts',
        'missing row' => 'DELETE FROM translation_workbench_publication_contexts',
        'stale checksum' => "UPDATE translation_workbench_publication_contexts SET directory='other'",
        'wrong plan' => "UPDATE translation_workbench_publication_contexts SET directory='other', plan_hash='wrong'",
        'wrong count' => "UPDATE translation_workbench_publication_contexts SET directory='other', expected=expected+1",
        'invalid items' => "UPDATE translation_workbench_publication_contexts SET directory='other', items='{}'",
        'verified null directory' => 'UPDATE translation_workbench_publication_contexts SET directory=NULL',
    ] as $case => $mutation) {
        $db->beginTransaction();
        try {
            $db->exec($mutation);
            if (! in_array($case, ['missing table', 'missing row', 'stale checksum'], true)) {
                $db->exec("UPDATE translation_workbench_publication_contexts
                    SET checksum=sha256(convert_to(jsonb_build_array(directory,items)::text,'UTF8'))");
            }
            $states = $readStates();
            $check($case === 'verified null directory' ? ! isset($states[0]['en/ui.php']) : $states === $publishedStates,
                "Unexpected publication directory resolution for $case");
        } finally {
            $db->rollBack();
        }
    }

    $history = $editor->workingFindingHistory($two, 'en', 1);
    $events = $history['events']->items();
    $check((int) $history['finding']['id'] === $two && (int) $history['finding']['key_id'] === $key
        && (int) $history['finding']['active_usages'] === 3, 'Working history must identify the selected member of a shared key');
    $check($history['sourceLiteral'] === '' && $history['targetLiteral'] === '',
        'History must preserve an intentionally empty saved literal, including when source and target locales coincide');
    $check(count(array_filter($events, fn ($event) => $event['event_type'] === 'revisions_published' && $event['value'] === '')) === 1,
        'The shared translation history includes its recorded publication, including an intentional empty translation');
    $check(count(array_filter($events, fn ($event) => $event['scope'] === 'source' && $event['finding_ids'] !== '#'.$two)) === 0,
        'Source assignments from other members of the shared key must stay outside the selected history');
    $otherLocale = $editor->workingFindingHistory($two, 'de', 1);
    $check(! in_array('translation', array_column($otherLocale['events']->items(), 'scope'), true),
        'Translation events must stay scoped to the requested target locale');
    $check($editor->workingFindingHistory(999999, 'en', 1) === null, 'Unknown working IDs must not fall through to another dataset');
    $tree = (new BaselineValueReader)->treeFromBytes(file_get_contents($path), true);
    $check($tree === ['button' => ['example' => '', 'other' => 'Untouched']], 'Unrelated values changed');
    clearstatcache(true, $path);
    $check((fileperms($path) & 0777) === 0640, 'Original permissions changed');
    $check($publisher->inspect($plan['run'])['state'] === 'complete', 'Missing completed receipt');
    $languageProgress = fn () => array_column($editor->languageProgress(['en', 'de-AT']), null, 'locale');
    $progress = $languageProgress();
    $check((int) $progress['en']['keys'] === 1 && (int) $progress['en']['published'] === 1
        && (int) $progress['en']['open_revisions'] === 0 && (int) $progress['de-AT']['unpublished'] === 1,
        'Language progress must count a shared key once and include a configured variant with no revision');
    $unpublished = $editor->languageProgressPage('de-AT', 'unpublished', 999);
    $check($unpublished->total() === (int) $progress['de-AT']['unpublished'] && $unpublished->currentPage() === 1
        && $unpublished->items()[0]['full_name'] === 'ui.button.example'
        && $unpublished->items()[0]['current_revision_id'] === null,
        'Language details must match the unpublished count and select the last valid page');
    // Existing file values can be confirmed without rewriting the file.
    $unchanged = $publisher->prepare((string) Str::uuid(), [$empty], 7, 'Confirm existing value');
    $stable = file_get_contents($path);
    $publisher->publish($unchanged['run'], $unchanged['fingerprint'], function ($stage) {
        if ($stage === 'after_write') {
            throw new RuntimeException('Unchanged file was rewritten');
        }
    });
    $check(file_get_contents($path) === $stable, 'Confirmation changed existing value');
    $event = json_decode($q("SELECT details FROM translation_workbench_events WHERE operation_id=? AND event_type='revisions_published'", [$unchanged['run']])->fetchColumn(), true);
    $check((int) $event['existing_values_confirmed'][0]['revision'] === (int) $empty, 'Missing revision-specific confirmation evidence');
    $publisher->publish($unchanged['run'], $unchanged['fingerprint']);
    $check((int) $q('SELECT count(*) FROM translation_workbench_events WHERE operation_id=?', [$unchanged['run']])->fetchColumn() === 1, 'Repeated confirmation duplicated receipt');
    $race = $publisher->prepare((string) Str::uuid(), [$empty], 7, 'Confirm before external change');
    file_put_contents($path, $stable.'// External change');
    $reject(fn () => $publisher->publish($race['run'], $race['fingerprint']), 'External file change');
    $closure = $publisher->closurePreview($race['run']);
    $publisher->close($race['run'], $closure['fingerprint'], 7, 'Keep external change');
    file_put_contents($path, $stable);
    $next = $editor->save($one, $key, $link, 'en', 'Next', $empty, 7, 'Next draft')['revision'];
    $progress = $languageProgress();
    $check((int) $progress['en']['published'] === 1 && (int) $progress['en']['open_revisions'] === 1,
        'A newer draft must not suppress the earlier publication in language progress');
    $openRevisions = $editor->languageProgressPage('en', 'open_revisions', 1);
    $check($openRevisions->total() === (int) $progress['en']['open_revisions']
        && (int) $openRevisions->items()[0]['current_revision_id'] === (int) $next
        && (int) $openRevisions->items()[0]['published_revision'] === (int) $empty
        && $editor->languageProgressPage('en', 'unpublished', 1)->isEmpty(),
        'Open revision details must show both the working and published revision when they coexist');
    $editor->review($next, $editor->inspect($one, 'en')['review']['fingerprint'], true, 7, 'Approve next');
    $pending = $publisher->prepare((string) Str::uuid(), [$next], 7, 'Publish next');
    file_put_contents($path, $original.'// External edit');
    $reject(fn () => $publisher->publish($pending['run'], $pending['fingerprint']), 'External file change');
    $check($publisher->inspect($pending['run'])['state'] === 'interrupted', 'Failure not persisted');
    $closure = $publisher->closurePreview($pending['run']);
    $publisher->close($pending['run'], $closure['fingerprint'], 7, 'Keep external change');
    $check(file_get_contents($path) === $original.'// External edit', 'Closure changed file');
    $recovery = $publisher->prepare((string) Str::uuid(), [$next], 7, 'Recoverable publication');
    $reject(fn () => $publisher->publish($recovery['run'], $recovery['fingerprint'], function () {
        throw new RuntimeException('Simulated interruption');
    }), 'Simulated interruption');
    $written = file_get_contents($path);
    $publisher->publish($recovery['run'], $recovery['fingerprint'], function ($stage) {
        if ($stage === 'after_write') {
            throw new RuntimeException('Must not rewrite');
        }
    });
    $check(file_get_contents($path) === $written && $publisher->inspect($recovery['run'])['state'] === 'complete', 'Resume did not retain written file');
    $check((int) $q('SELECT count(*) FROM translation_workbench_file_reservations')->fetchColumn() === 0, 'Reservations leaked');
    $empty = $next;
    $other = $editor->assign($one, 0, $link, 7, 'Separate key', 'ui.label.example');
    $reject(fn () => $editor->save($one, $key, $link, 'en', 'wrong', $empty, 7, 'Stale key'), 'assignment changed');
    $check($editor->inspect($two, 'en')['finding']['key_id'] == $key, 'Other finding reassigned');
    $check($editor->inspect($one, 'en')['revision'] === null, 'Draft copied between keys');
    $check($q('SELECT raw_expression,raw_literal,suggested_key,provenance FROM translation_workbench_findings WHERE id=?', [$one])->fetch(PDO::FETCH_ASSOC) === $raw, 'Immutable capture changed');
    $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='Test removal' WHERE id=?", [$one]);
    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$one]);
    $reject(fn () => $editor->assign($one, $key, null, 7, 'Archived'), 'no longer active');
    $reject(fn () => $editor->save($one, $other['key'], $other['link'], 'en', 'x', null, 7, 'Archived'), 'no longer active');
    $check($editor->page('', '', 'active', 1)->total() === 2, 'Active filter');
    $check($editor->page('', '', 'obsolete', 1)->total() === 1, 'Archived filter');
    $check($editor->page('', (string) $two, 'active', 1)->total() === 1, 'ID filter');
    $check($editor->page('%', '', 'all', 1)->total() === 0, 'Search wildcards not escaped');
    $check($q('SELECT count(*) FROM public.translation_workbench_findings')->fetchColumn() == 1, 'Touched legacy table');
    $check(count($editor->inspect($two, 'en')['history']) >= 3, 'Working history not visible');
    $bulk = [];
    for ($line = 200; $line < 305; $line++) {
        $bulk[] = $create($line);
    }
    $eligible = $editor->selectableSharedFindingIds($two, $key);
    $check(array_values(array_intersect($eligible, $bulk)) === $bulk && ! in_array($one, $eligible, true)
        && ! in_array($two, $eligible, true), 'Cross-page selection must cover active matching findings and exclude the archived and already assigned entries');
    $check($editor->selectableSharedFindingCounts($two, $key, [$bulk[0], (string) $bulk[1], $two, -1])
        === ['total' => count($eligible), 'selected' => 2], 'Cross-page counts must match eligibility and count only current selections');
    $plan = $editor->previewSharedAssignment($two, $bulk);
    $check(count($plan['findings']) === count($bulk), 'Review must accept eligible selections larger than the page size');
    $check($editor->sharedAssignmentReason($two) === 'Shared translation', 'The reference assignment reason must be shown when there is no shared batch');
    $editor->assignShared($plan, 7, 'Assign matching findings across all pages');
    $linked = $editor->linkedFindings($key, 2, 25);
    $check($linked->total() === count($bulk) + 2 && count($linked->items()) === 25
        && (int) $linked->items()[0]['id'] === $bulk[23], 'Linked findings must expose the requested page and the full count');
    $check(array_intersect($editor->selectableSharedFindingIds($two, $key), $bulk) === [], 'The reviewed batch must assign every selected finding');
    $check($editor->sharedAssignmentReason($two) === 'Assign matching findings across all pages',
        'Reopening the reference must show the saved shared reason even when its assignment was unchanged');
    file_put_contents($dir.'/lang/de/ui.php', "<?php return ['z' => 'Z', 'a' => 'A'];");
    $reject(fn () => $publisher->sortLanguageFile('de/legacy.php', 7), 'Only allowed PHP language files');
    $sort = $publisher->sortLanguageFile('de/ui.php', 7);
    $sortedBytes = file_get_contents($dir.'/lang/de/ui.php');
    $check($sort['changed'] && str_contains($sortedBytes, "'a' => 'A',\n    'z' => 'Z'")
        && $sort['sha256'] === hash('sha256', $sortedBytes), 'Sorting must write only the selected allowed language file');
    $check(! $publisher->sortLanguageFile('de/ui.php', 7)['changed']
        && file_get_contents($dir.'/lang/de/ui.php') === $sortedBytes, 'Sorting an already sorted file must keep its bytes');
    $app->instance('cache', new Illuminate\Cache\Repository(new ArrayStore));
    $sortedFiles = array_column($inventory->inspect($dir.'/lang', $db), null, 'relative');
    $check($sortedFiles['de/ui.php']['sorted_at'] !== null, 'Inventory must show the verified sort timestamp');
    $discrepancies = array_filter($sortedFiles, static fn (array $file): bool => $file['error'] === null
        && $file['used'] < count($file['keys']));
    $check($inventory->statusCounts($dir.'/lang', $db)['discrepancy'] === count($discrepancies),
        'The file counter must match the files with unused keys in the detailed inventory');
    file_put_contents($dir.'/lang/de/ui.php', $sortedBytes."\n");
    $sortedFiles = array_column($inventory->inspect($dir.'/lang', $db), null, 'relative');
    $check($sortedFiles['de/ui.php']['sorted_at'] === null, 'A later file change must invalidate the sorted badge');

    $successor = (int) $q("INSERT INTO translation_workbench_findings
        (source_file_id,captured_scan_id,predecessor_id,source_line,source_column,raw_expression,provenance)
        SELECT source_file_id,captured_scan_id,id,400,source_column,raw_expression,'{}'
        FROM translation_workbench_findings WHERE id=? RETURNING id", [$two])->fetchColumn();
    $newLink = $editor->assign($successor, $key, null, 7, 'Link successor')['link'];
    $revision = null;
    for ($i = 1; $i <= 21; $i++) {
        $revision = $editor->save($successor, $key, $newLink, 'de', "Revision $i", $revision, 7, 'Save translation')['revision'];
    }
    $recent = $editor->workingFindingHistory($successor, 'de', 1)['events'];
    $older = $editor->workingFindingHistory($successor, 'de', 99)['events'];
    $check($recent->count() === 20 && $recent->items()[0]['value'] === 'Revision 21'
        && $older->currentPage() === 2 && in_array('Revision 1', array_column($older->items(), 'value'), true),
        'The full locale history must remain reachable by paging');
    $sourceIds = array_column($older->items(), 'finding_ids');
    $check(in_array('#'.$two, $sourceIds, true) && in_array('#'.$successor, $sourceIds, true),
        'Source history must follow the selected occurrence through its predecessor');
    $shortFinding = $create(500);
    $untouchedFinding = $create(501);
    $newPeer = $create(502);
    $existingPeer = $create(503);
    $missingTargetFinding = $create(504);
    $candidateIds = array_map('intval', array_column($editor->shortTrackCandidates($shortFinding, 1)->items(), 'id'));
    $check(in_array($newPeer, $candidateIds, true) && ! in_array($shortFinding, $candidateIds, true)
        && ! in_array($two, $candidateIds, true), 'Candidates must include matching open occurrences and exclude the reference and assigned occurrences');
    $newPeers = $editor->shortTrackFindingSelection($shortFinding, [$newPeer]);
    $reject(fn () => $editor->shortTrackFindingSelection($shortFinding, [$two]), 'Select open findings');
    $selection = ['key' => null, 'name' => 'ui.button.short_track', 'reason' => 'Use a separate key', 'reason_locale' => 'en'];
    $preview = $editor->shortTrackPreview($shortFinding, null, $selection['name'], 'de');
    $check($preview['source'] === 'Example' && $preview['target'] === null && $preview['otherFindings'] === 0, 'New short track must preview captured source and a missing target');
    $reject(fn () => $editor->saveShortTrack((string) Str::uuid(), $shortFinding, $selection, 'de', $preview, 'Beispiel', 7, '', null, $newPeers), 'drafts and reason');
    $check($editor->inspect($shortFinding, 'de')['finding']['key_id'] === null
        && $editor->inspect($newPeer, 'de')['finding']['key_id'] === null
        && ! in_array($selection['name'], array_column($editor->keys(), 'full_name'), true), 'Rejected draft must roll back both key creation and assignment');
    $operation = (string) Str::uuid();
    $save = fn () => $editor->saveShortTrack($operation, $shortFinding, $selection, 'de', $preview, '0', 7, 'Initial translation', 'en', $newPeers);
    $assigned = $save();
    $check($save() === $assigned, 'Retry must return the original short track assignment');
    $shortContext = $editor->inspect($shortFinding, 'de');
    $additionalReason = 'Initial assigning of shared / ui translations translation key for shared / ui candidates.';
    $check($shortContext['finding']['assignment_reason'] === $selection['reason']
        && $q("SELECT reason, details->>'reason_locale' AS locale FROM translation_workbench_events WHERE operation_id=? AND event_type='key_assigned'", [$operation])
            ->fetch(PDO::FETCH_ASSOC) === ['reason' => $additionalReason, 'locale' => 'en'],
        'The primary and additional findings must retain their respective assignment reasons');
    $check($shortContext['sourceText'] === 'Example' && $shortContext['revision']['value'] === '0', 'Short track must save source and target drafts and preserve zero');
    $check($editor->inspect($newPeer, 'de')['finding']['key_id'] === $assigned['key']
        && $editor->inspect($newPeer, 'de')['revision']['id'] === $shortContext['revision']['id'], 'A new shared key must assign both findings and create one target draft');
    $check($editor->inspect($existingPeer, 'de')['finding']['key_id'] === null, 'A matching unselected finding must retain its assignment state');
    $check($editor->workItem($assigned['key'], 'de') !== null, 'Short track drafts must be available to In Progress');
    $check(! $editor->shortTrackFindingIsOpen($shortFinding) && $editor->shortTrackFindingIsOpen($untouchedFinding), 'Short track must distinguish assigned and unassigned findings');
    $reject(fn () => $editor->shortTrackPreview($shortFinding, null, $selection['name'], 'de'),
        __('translation-workbench.short-track.short_track_requires_an_active_unassigned_finding_with_captured_source_text'));
    $reject(fn () => $editor->saveShortTrack((string) Str::uuid(), $shortFinding, $selection, 'de', $preview, 'New text', 7, 'Stale dialog', 'en'), 'assignment changed');
    $sharedSelection = array_replace($selection, ['key' => $assigned['key']]);
    $sharedPreview = $editor->shortTrackPreview($untouchedFinding, $sharedSelection['key'], $selection['name'], 'de');
    $check($sharedPreview['target'] === '0' && $sharedPreview['otherFindings'] === 2, 'Shared key preview must show its current draft and other linked findings');
    $editor->save($shortFinding, $assigned['key'], $assigned['link'], 'de', '', $sharedPreview['targetRevision'], 7, 'Intentional empty value');
    $reject(fn () => $editor->saveShortTrack((string) Str::uuid(), $untouchedFinding, $sharedSelection, 'de', $sharedPreview, 'Übersetzung', 7, 'Edit translation', 'en'), 'linked findings changed');
    $check($editor->inspect($untouchedFinding, 'de')['finding']['key_id'] === null, 'A stale shared draft must leave the additional finding unassigned');
    $currentPreview = $editor->shortTrackPreview($untouchedFinding, $sharedSelection['key'], $selection['name'], 'de');
    $check($currentPreview['target'] === '', 'An intentional empty target must stay empty in the preview');
    $existingPeers = $editor->shortTrackFindingSelection($untouchedFinding, [$existingPeer]);
    $revisionCount = $q('SELECT count(*) FROM translation_workbench_value_revisions')->fetchColumn();
    $editor->saveShortTrack((string) Str::uuid(), $untouchedFinding, $sharedSelection, 'de', $currentPreview, 'Übersetzung', 7, 'Edit translation', 'en', $existingPeers);
    $check($editor->inspect($shortFinding, 'de')['revision']['value'] === ''
        && $editor->inspect($untouchedFinding, 'de')['finding']['key_id'] === $assigned['key']
        && $editor->inspect($existingPeer, 'de')['finding']['key_id'] === $assigned['key'], 'Reusing a key must only add selected assignments and preserve the existing empty target');
    $check($editor->inspect($existingPeer, 'de')['finding']['assignment_reason'] === $additionalReason,
        'Reusing a key must record the default reason for each additional assignment');
    $missingPreview = $editor->shortTrackPreview($missingTargetFinding, $sharedSelection['key'], $selection['name'], 'fr');
    $check($missingPreview['target'] === null, 'The existing key has no French target');
    $editor->saveShortTrack((string) Str::uuid(), $missingTargetFinding, $sharedSelection, 'fr', $missingPreview, null, 7, null, null);
    $check($editor->inspect($missingTargetFinding, 'fr')['finding']['key_id'] === $assigned['key']
        && $editor->inspect($missingTargetFinding, 'fr')['revision'] === null
        && $q('SELECT count(*) FROM translation_workbench_value_revisions')->fetchColumn() === $revisionCount, 'Reusing an existing key must never write a target revision, including for a missing locale');
    $staleReference = $create(505);
    $stalePeer = $create(506);
    $staleSelection = array_replace($selection, ['name' => 'ui.button.stale_short_track']);
    $stalePreview = $editor->shortTrackPreview($staleReference, null, $staleSelection['name'], 'de');
    $stalePeers = $editor->shortTrackFindingSelection($staleReference, [$stalePeer]);
    $editor->assign($stalePeer, $assigned['key'], null, 7, 'Assign elsewhere');
    $reject(fn () => $editor->saveShortTrack((string) Str::uuid(), $staleReference, $staleSelection, 'de', $stalePreview, 'Beispiel', 7, 'Initial translation', 'en', $stalePeers), 'assignment changed');
    $check($editor->inspect($staleReference, 'de')['finding']['key_id'] === null
        && ! in_array($staleSelection['name'], array_column($editor->keys(), 'full_name'), true), 'A concurrently assigned occurrence must block the full batch');
    $laterCandidates = [];
    foreach (range(510, 535) as $line) {
        $laterCandidates[] = (string) $create($line, "__('Example')");
    }
    $allCandidates = $editor->shortTrackCandidateIds($staleReference);
    $candidatePage = $editor->shortTrackCandidates($staleReference, 2);
    $check(array_diff($laterCandidates, $allCandidates) === [] && ! in_array((string) $stalePeer, $allCandidates, true)
        && count($allCandidates) === $candidatePage->total(), 'Select all must include every page and exclude assigned occurrences');
    $check($candidatePage->items() !== [] && in_array(end($laterCandidates), array_map('strval', array_column($candidatePage->items(), 'id')), true)
        && $candidatePage->items()[0]['raw_expression'] === "__('Example')", 'Candidate pages must show the captured expression');
    echo json_encode(['checks' => $checks, 'state' => 'passed', 'production_connected' => false]).PHP_EOL;
} finally {
    if ($started) {
        $run([$bin.'/pg_ctl', '-D', $dir.'/data', '-m', 'immediate', '-w', 'stop']);
    }
}
