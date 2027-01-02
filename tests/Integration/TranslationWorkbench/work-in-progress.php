<?php

use Gunreip\TranslationWorkbench\Generation\AutomaticWorkflow;
use Gunreip\TranslationWorkbench\Generation\BaselineValueReader;
use Gunreip\TranslationWorkbench\Generation\CompleteRescanWriter;
use Gunreip\TranslationWorkbench\Generation\CopiedSourceCapture;
use Gunreip\TranslationWorkbench\Generation\FindingSearch;
use Gunreip\TranslationWorkbench\Generation\GenerationDatabase;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Gunreip\TranslationWorkbench\Generation\PublishedWorklist;
use Gunreip\TranslationWorkbench\Generation\ReviewUsageContinuity;
use Gunreip\TranslationWorkbench\Generation\RevisionReviewContext;
use Gunreip\TranslationWorkbench\Generation\ScanResultFreshness;
use Gunreip\TranslationWorkbench\Generation\SourceEvidenceStore;
use Gunreip\TranslationWorkbench\Generation\SourceLocationUnavailable;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementGroups;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementWriter;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Gunreip\TranslationWorkbench\Generation\WorkInProgress;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Gunreip\TranslationWorkbench\Support\GenerationCaseDecisions;
use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository;
use Illuminate\Database\DatabaseServiceProvider;
use Illuminate\Database\PostgresConnection;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Str;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Symfony\Component\Process\Process;

final class WorkListStatement extends PDOStatement
{
    public static int $evidenceReads = 0;

    public static int $publishedReads = 0;

    public static int $planReads = 0;

    public static int $verifiedPublicationReads = 0;

    public static int $snapshotReads = 0;

    public static int $historyReads = 0;

    public static int $inventoryReads = 0;

    public static int $issueApprovalReads = 0;

    public static int $individualApprovalReads = 0;

    public static ?string $workPageSql = null;

    public static ?Closure $beforeWorkflowRead = null;

    public function execute(?array $params = null): bool
    {
        if (str_contains($this->queryString, 'SELECT e.fingerprint FROM translation_workbench_source_evidence')) {
            self::$evidenceReads++;
        }
        if (str_contains($this->queryString, 'translation_workbench_publication_runs')) {
            self::$planReads++;
            if (str_contains($this->queryString, PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS)) {
                self::$verifiedPublicationReads++;
            }
        }
        if (str_contains($this->queryString, 'jsonb_to_recordset(?::jsonb) AS snapshot')) {
            self::$snapshotReads++;
        }
        if (str_contains($this->queryString, 'SELECT id,result,completed_at FROM translation_workbench_operations')) {
            self::$historyReads++;
        }
        if (str_contains($this->queryString, 'scope_snapshot')) {
            self::$inventoryReads++;
        }
        if (str_contains($this->queryString, ') SELECT revision FROM (') && str_contains($this->queryString, 'active_links AS MATERIALIZED')) {
            self::$issueApprovalReads++;
        }
        if (str_starts_with($this->queryString, 'SELECT 1 FROM (') && str_contains($this->queryString, 'a WHERE a.revision=?')) {
            self::$individualApprovalReads++;
        }
        if (str_contains($this->queryString, 'AS filtered_total')) {
            self::$workPageSql = $this->queryString;
        }
        if (self::$beforeWorkflowRead && (str_contains($this->queryString, 'progressed AS MATERIALIZED')
            || str_contains($this->queryString, 'AS filtered_total'))) {
            (self::$beforeWorkflowRead)($this->queryString);
        }

        return parent::execute($params);
    }

    protected function __construct()
    {
        if (str_contains($this->queryString, 'published WHERE published.key_id=l.key_id)')) {
            self::$publishedReads++;
        }
    }
}

$root = dirname(__DIR__, 3);
require $root.'/vendor/autoload.php';
$app = new Application($root);
$app->instance('config', new Repository(['translation-workbench' => [
    'allowed_first_translation_key_segments' => ['ui'],
]]));
$bin = '/usr/lib/postgresql/18/bin';
$dir = sys_get_temp_dir().'/tw-work-list-'.bin2hex(random_bytes(8));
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
try {
    $run([$bin.'/initdb', '-D', $dir.'/data', '-U', 'tester', '--auth-local=trust', '--auth-host=reject', '--no-locale', '--encoding=UTF8']);
    file_put_contents($dir.'/data/postgresql.conf', "\nlisten_addresses=''\nunix_socket_directories='".$dir."/socket'\n");
    $run([$bin.'/pg_ctl', '-D', $dir.'/data', '-l', $dir.'/log', '-w', 'start']);
    $started = true;
    $run([$bin.'/createdb', '-h', $dir.'/socket', '-U', 'tester', 'editor']);
    $db = new PDO('pgsql:host='.$dir.'/socket;dbname=editor;user=tester', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    foreach ([
        ['Finding', false, false, ['Finding', 'finding', 'Findings', 'ui.finding_label']],
        ['Finding', true, false, ['Finding', 'Findings']],
        ['Finding', false, true, ['Finding', 'finding', 'ui.finding_label']],
        ['Finding', true, true, ['Finding']],
    ] as [$needle, $caseSensitive, $wholeWord, $expected]) {
        [$operator, $pattern] = FindingSearch::condition($needle, $caseSensitive, $wholeWord);
        $stmt = $db->prepare("SELECT value FROM (VALUES (1,'Finding'),(2,'finding'),(3,'Findings'),(4,'ui.finding_label'),(5,'Findin')) words(position,value) WHERE value {$operator} ? ORDER BY position");
        $stmt->execute([$pattern]);
        $check($stmt->fetchAll(PDO::FETCH_COLUMN) === $expected, 'PostgreSQL search options disagree with word and case rules.');
    }
    (new WorkingGenerationSchema)->install($db, 'editor', 'current_generation_v2', (string) Str::uuid());
    $db->exec('CREATE TABLE public.translation_workbench_findings(id int PRIMARY KEY); INSERT INTO public.translation_workbench_findings VALUES(777)');
    $db->exec('SET search_path TO current_generation_v2,pg_catalog');
    $q = static function ($sql, $params = []) use ($db) {
        $s = $db->prepare($sql);
        $s->execute($params);

        return $s;
    };

    $app->instance('cache', new CacheRepository(new ArrayStore));
    $check((new GenerationEditor($db, $dir, $dir.'/lang'))->sourceIssues('') === [], 'No scan means no preserved issues');
    $app->forgetInstance('cache');

    $scan = (string) Str::uuid();
    $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed',?::jsonb,now())", [$scan, json_encode(['mode' => 'generation_rescan'])]);
    $file = (int) $q("INSERT INTO translation_workbench_source_files(path) VALUES('fixture.php') RETURNING id")->fetchColumn();
    $create = static fn ($line, $key = null, $predecessor = null) => (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance,predecessor_id) VALUES(?,?,?,1,?,?,?,'fixture.source.example','{}',?) RETURNING id",
        [$file, $scan, $line, "__('".($key ?? 'Example')."')", $key ?? 'Example', $key === null ? 'Example' : null, $predecessor])->fetchColumn();
    $one = $create(1, 'legacy.button.example');
    $two = $create(2);
    $three = $create(3);
    $editor = new GenerationEditor($db);
    $work = new WorkInProgress($db);
    $check($work->migratingSourceKeys(['legacy.button.example'], 'de') === [], 'An unassigned source key has no migration in progress');
    $first = $editor->assign($one, 0, null, 7, 'Assign first', 'ui.button.example');
    $key = $first['key'];
    $editor->assign($two, $key, null, 7, 'Share the key');
    $db->beginTransaction();
    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=?', [$two]);
    $expected = [$two, $three];
    foreach (range(4, 13) as $line) {
        $expected[] = $create($line);
    }
    $create(14, 'different');
    foreach (['asc' => $expected, 'desc' => array_reverse($expected)] as $direction => $ids) {
        foreach (array_chunk($ids, 10) as $index => $pageIds) {
            $page = $editor->page('Example', '', 'open', $index + 1, 'source', $direction, 10, unassignedOnly: true);
            $check($page->total() === count($ids) && array_column($page->items(), 'id') === $pageIds,
                'Unassigned pages include expired and missing links, excluding active links and nonmatches');
        }
    }
    $db->rollBack();
    $check($editor->inProgressFindingIds([$one, $two, $three], 'de') === [$one, $two],
        'Scan results show open work for both active members of a shared key, but not for untouched findings');
    $check($work->migratingSourceKeys(['legacy.button.example', 'legacy.button.other'], 'de') === ['legacy.button.example'],
        'The legacy source key must match the open task for its newly assigned key');
    $other = $editor->assign($three, 0, null, 8, 'Other user', 'ui.button.other');
    $db->beginTransaction();
    $usages = $q('SELECT id AS link, finding_id AS finding FROM translation_workbench_key_findings WHERE key_id=? AND valid_to IS NULL ORDER BY id', [$key])->fetchAll(PDO::FETCH_ASSOC);
    $resolve = static function () use ($db, $usages, $key, $q, $check) {
        $resolved = ReviewUsageContinuity::resolveUsages($db, $usages, $key, null);
        $indexed = $q('SELECT '.ReviewUsageContinuity::INDEXED_RESOLVED.' FROM (SELECT ?::bigint AS review_key, ?::jsonb AS review_usages) input',
            [$key, json_encode($usages, JSON_THROW_ON_ERROR)])->fetchColumn();
        $check(($indexed === null ? null : json_decode($indexed, true, flags: JSON_THROW_ON_ERROR)) === $resolved,
            'Indexed and receipt-only checks must agree on reviewed usages');

        return $resolved;
    };
    foreach ([null, [(string) Str::uuid()]] as $batches) {
        $check(ReviewUsageContinuity::resolveUsages($db, $usages, $key, $batches) === $usages,
            'Unchanged links must resolve with or without a workflow batch restriction');
        $mismatched = $usages;
        $mismatched[0]['finding'] = $usages[1]['finding'];
        $check(ReviewUsageContinuity::resolveUsages($db, $mismatched, $key, $batches) === null,
            'A valid link ID cannot substitute for the reviewed finding');
        $check(ReviewUsageContinuity::resolveUsages($db, $usages, $other['key'], $batches) === null,
            'A valid link and finding cannot substitute for the reviewed key');
    }
    $receipt = static fn ($result, $kind = 'complete_rescan') => $q('INSERT INTO translation_workbench_operations VALUES(?,?,?,?::jsonb,now())', [
        (string) Str::uuid(), $kind, str_repeat('a', 64), json_encode($result, JSON_THROW_ON_ERROR),
    ]);
    $db->exec('SAVEPOINT active_finding');
    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$two]);
    $receipt(['removed' => [$two]]);
    $check($resolve() === null, 'An active finding cannot preserve a review through an expired assignment or a removal receipt');
    $db->exec('ROLLBACK TO active_finding');

    $q("UPDATE translation_workbench_findings SET status='obsolete', retired_at=now(), retired_reason='Absent from completed scan inventory' WHERE id=?", [$two]);
    $db->exec('SAVEPOINT retired_finding');
    $receipt(['removed' => [$two]]);
    $check($resolve() === null, 'A retired finding with an open assignment must not count as active or removed');
    $q("UPDATE translation_workbench_key_findings SET valid_to=now() + interval '1 second' WHERE finding_id=? AND valid_to IS NULL", [$two]);
    $check($resolve() === null, 'A removal receipt cannot bridge a mismatch between retirement and assignment expiry');
    $db->exec('ROLLBACK TO retired_finding');

    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$two]);
    $check($resolve() === null, 'Retirement alone cannot preserve a review');
    $receipt(['removed' => [$two]], 'fixture');
    $receipt(['confirmed' => 1]);
    foreach ([[], null, $two, ['id' => $two], [(string) $two], [[$two]], [$three]] as $removed) {
        $receipt(['removed' => $removed]);
        $check($resolve() === null, 'Only a numeric ID in a complete rescan removal array counts');
    }
    $db->exec('SAVEPOINT older_receipt');
    $q("INSERT INTO translation_workbench_operations VALUES(?,'complete_rescan',?,?::jsonb,now() - interval '1 day')", [
        (string) Str::uuid(), str_repeat('a', 64), json_encode(['removed' => [$two]], JSON_THROW_ON_ERROR),
    ]);
    $check($resolve() === [$usages[0]], 'A matching receipt with a different timestamp must still count');
    $db->exec('ROLLBACK TO SAVEPOINT older_receipt');
    $receipt(['removed' => [$two]]);
    $check($resolve() == [$usages[0]], 'A confirmed removal preserves the remaining usage');
    $receipt(['removed' => [$two, $two]]);
    $check($resolve() == [$usages[0]], 'Repeated removal evidence must count only once');

    $bulkLinks = $q("WITH retired AS (
        INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,provenance,status,retired_at,retired_reason)
        SELECT ?,?,n,1,'example','{}','obsolete',now(),'Absent from completed scan inventory' FROM generate_series(1,1000) n
        RETURNING id
    ) INSERT INTO translation_workbench_key_findings(finding_id,key_id,valid_to)
        SELECT id,?,now() FROM retired RETURNING id AS link,finding_id AS finding", [$file, $scan, $key])->fetchAll(PDO::FETCH_ASSOC);
    $bulkIds = array_column($bulkLinks, 'finding');
    $bulkResolve = static fn () => ReviewUsageContinuity::resolveUsages($db, [...$usages, ...$bulkLinks], $key, null);
    $receipt(['removed' => array_slice($bulkIds, 1)]);
    $check($bulkResolve() === null, 'A batch with one missing removal must invalidate the review');
    $receipt(['removed' => $bulkIds]);
    $check($bulkResolve() === [$usages[0]], 'Overlapping scan receipts must cover each removal exactly once');
    $db->rollBack();

    $db->beginTransaction();
    $q("UPDATE translation_workbench_findings SET status='obsolete', retired_at=now(), retired_reason='Moved' WHERE id=?", [$two]);
    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$two]);
    $receipt(['removed' => [$two]]);
    $check($resolve() === null, 'A removal receipt cannot substitute for a missing successor');
    $db->rollBack();

    // Distinct transition times expose reuse of the initial link's expiry on the second hop.
    $db->beginTransaction();
    $previous = $two;
    $batches = [];
    foreach ([1, 2] as $hop) {
        $at = $q("SELECT now() + ? * interval '1 second'", [$hop])->fetchColumn();
        $finish = (string) Str::uuid();
        $batches[] = $batch = (string) Str::uuid();
        $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed','{}',?)", [$finish, $at]);
        $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=?,retired_reason='Moved' WHERE id=?", [$at, $previous]);
        $q('UPDATE translation_workbench_key_findings SET valid_to=? WHERE finding_id=? AND valid_to IS NULL', [$at, $previous]);
        $next = $q("INSERT INTO translation_workbench_findings
            (source_file_id,captured_scan_id,source_line,source_column,raw_expression,provenance,predecessor_id)
            VALUES(?,?,?,1,'example',jsonb_build_object('mode','confirmed_movement'),?) RETURNING id", [$file, $finish, 10 + $hop, $previous])->fetchColumn();
        $receipt(['finish' => $finish, 'batch' => $batch], 'source_replacement_prepared');
        $q("INSERT INTO translation_workbench_operations VALUES(?,'source_replacement_applied',?,?::jsonb,?)", [
            $finish, str_repeat('b', 64), json_encode(['successors' => [['predecessor' => $previous, 'successor' => $next]]], JSON_THROW_ON_ERROR), $at,
        ]);
        if ($hop === 2) {
            $db->exec('SAVEPOINT first_assignment');
            // A later matching assignment in the same transaction must not hide a different first key.
            $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id,valid_from,valid_to) VALUES(?,?,?,?)', [$next, $other['key'], $at, $at]);
            $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id,valid_from) VALUES(?,?,?)', [$next, $key, $at]);
            $check($resolve() === null, 'Check the key only after selecting the original assignment');
            $db->exec('ROLLBACK TO first_assignment');
            $q("INSERT INTO translation_workbench_key_findings(finding_id,key_id,valid_from) VALUES(?,?,?::timestamptz + interval '1 second')", [$next, $key, $at]);
            $check($resolve() === null, 'The successor must start at the preceding link expiry');
            $db->exec('ROLLBACK TO first_assignment');
        }
        $link = $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id,valid_from) VALUES(?,?,?) RETURNING id', [$next, $key, $at])->fetchColumn();
        $previous = $next;
    }
    $chain = [$usages[0], ['link' => $link, 'finding' => $next]];
    foreach ([ReviewUsageContinuity::INDEXED_RESOLVED, ReviewUsageContinuity::RESOLVED] as $sql) {
        $links = $q("SELECT $sql FROM (SELECT ?::bigint AS review_key, ?::jsonb AS review_usages) input",
            [$key, json_encode($usages, JSON_THROW_ON_ERROR)])->fetchColumn();
        $check(json_decode($links, true, flags: JSON_THROW_ON_ERROR) == $chain, 'Both paths must follow two successive replacements');
    }
    $check(ReviewUsageContinuity::resolveUsages($db, $usages, $key, $batches) == $chain, 'Both workflow batches cover the chain');
    foreach ($batches as $batch) {
        $check(ReviewUsageContinuity::resolveUsages($db, $usages, $key, [$batch]) === null, 'Every transition must belong to the workflow');
    }
    $db->rollBack();

    $check($work->page('de', 7, '', 1)->total() === 1, 'Shared findings must form one task');
    $check($work->page('de', null, '', 1)->total() === 2, 'All users must include both tasks');
    $checkTabCounts = static function (?int $actor, string $target = 'de') use ($work, $editor, $check) {
        $check($work->tabCounts($target, $actor) === [
            'in-progress' => $work->page($target, $actor, '', 1)->total(),
            'translations' => $editor->translationTasks('', 1)->total(),
            'review' => $editor->reviewWorklist()->page('', 1)->total(),
            'publication' => $editor->reviewWorklist()->publicationPage('', 1)->total(),
            'published' => $editor->publishedWorklist()->page('', 1)->total(),
        ], 'Combined counters must match each unfiltered list and scope only work to the requested actor');
    };
    $checkTabCounts(7);
    $checkTabCounts(null);
    $checkTabCounts(8);
    $checkTabCounts(93);
    $check($work->tabCounts('de', 8)['in-progress'] === 1 && $work->tabCounts('de', 93)['in-progress'] === 0,
        'Only the second assignee sees the second task in their personal queue');

    $db->exec('CREATE TEMP TABLE caller_changes (id integer)');
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
    $jit = static fn () => $db->query('SHOW jit')->fetchColumn();
    foreach ([false, true] as $nested) {
        foreach (['on', 'off'] as $mode) {
            if ($nested) {
                $db->beginTransaction();
                $db->exec('INSERT INTO caller_changes VALUES (1)');
                $db->exec('SET LOCAL jit='.$mode);
            } else {
                $db->exec('SET jit='.$mode);
            }
            foreach ([
                fn () => $work->tabCounts('de', null)['in-progress'],
                fn () => $work->page('de', null, '', 1)->total(),
            ] as $read) {
                foreach (['success', 'sql', 'php'] as $case) {
                    $observed = null;
                    WorkListStatement::$beforeWorkflowRead = static function () use ($db, $jit, $case, &$observed) {
                        $observed = $jit();
                        if ($case === 'sql') {
                            $db->query('SELECT 1 / 0');
                        } elseif ($case === 'php') {
                            throw new LogicException('Workflow read probe');
                        }
                    };
                    try {
                        $total = $read();
                        $check($case === 'success' && $total === 2, 'Only the successful read returns both tasks');
                    } catch (PDOException $error) {
                        $check($case === 'sql' && $error->getCode() === '22012', 'Preserve the SQL error');
                    } catch (LogicException $error) {
                        $check($case === 'php' && $error->getMessage() === 'Workflow read probe', 'Preserve the PHP error');
                    } finally {
                        WorkListStatement::$beforeWorkflowRead = null;
                    }
                    $check($observed === 'off' && $jit() === $mode, 'Disable JIT only during the workflow read');
                    $check($db->inTransaction() === $nested, 'Respect the transaction boundary');
                    if ($nested) {
                        $check((int) $db->query('SELECT count(*) FROM caller_changes')->fetchColumn() === 1, 'Keep earlier writes in the outer transaction');
                    }
                }
            }
            if ($nested) {
                $db->rollBack();
                $check((int) $db->query('SELECT count(*) FROM caller_changes')->fetchColumn() === 0, 'Caller still controls rollback');
            }
        }
    }
    $db->exec('RESET jit');
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
    $row = $work->recent('de', 7)[0];
    $check((int) $row['finding_count'] === 2 && $row['step'] === 'translations', 'Initial saved assignment must be actionable');
    $check($work->page('de', 7, '', 1, findingId: (string) $two)->total() === 1, 'Find every shared member by finding ID');
    $check($work->page('de', 7, 'fixture.php', 1)->total() === 1, 'Find source path');
    $check($work->page('de', null, 'fixture.php', 1, findingId: (string) $two, keyId: (string) $key)->total() === 1, 'Combine text, finding ID and key ID');
    $check($work->page('de', null, '', 1, findingId: (string) $three, keyId: (string) $key)->total() === 0, 'Finding and key ID filters must use AND');
    $check($work->page('de', null, '', 1, findingId: 'invalid')->total() === 0, 'Invalid finding ID returns no results');
    $check($work->page('de', null, (string) $two, 1)->total() === 0, 'Text search no longer implicitly matches finding IDs');

    $lastEvent = $row['event_id'];
    $event = static function ($type, $details, $actor = 7) use ($q) {
        $operation = (string) Str::uuid();
        $q("INSERT INTO translation_workbench_operations VALUES(?, 'fixture', ?, '{}',now())", [$operation, str_repeat('a', 64)]);
        $q("INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES(?,?,?,'Fixture',?::jsonb)", [$operation, $type, $actor, json_encode($details)]);
    };
    $event('finding_confirmed', ['key' => $key, 'finding' => $one]);
    $check($work->recent('de', 7)[0]['event_id'] === $lastEvent, 'Scanner confirmation must not reorder manual work');
    $q("UPDATE translation_workbench_findings SET status='obsolete', retired_at=now(),retired_reason='Moved' WHERE id=?", [$one]);
    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$one]);
    $successor = $create(4, 'ui.button.example', $one);
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES(?,?)', [$successor, $key]);
    $check($editor->inProgressFindingIds([$one, $successor], 'de') === [$successor],
        'An archived scan result does not receive the status of its active successor');
    $check($work->migratingSourceKeys(['legacy.button.example', 'ui.button.example'], 'de') === [],
        'A replaced occurrence and a key already matching the source do not indicate an ongoing migration');
    $row = $work->find($key, 'de');
    $check((int) $row['finding_count'] === 2 && (int) $row['finding_id'] === $two, 'Choose unfinished active member before replaced successor');
    $check($work->page('de', 7, '', 1, findingId: (string) $one)->total() === 1, 'Old finding ID must still locate shared work after move');
    $check($row['event_id'] === $lastEvent, 'A move must preserve the last manual edit');
    $draft = $editor->save($two, $key, (int) $q('SELECT id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$two])->fetchColumn(), 'de', 'Beispiel', null, 7, 'Save draft');
    $check($work->recent('de', 7)[0]['event_id'] > $lastEvent, 'Draft event must advance manual order via revision-to-key mapping');
    $check($work->find($key, 'de')['step'] === 'translations', 'Missing English remains a task');
    $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='Removed' WHERE id IN (?,?)", [$two, $successor]);
    $check($work->page('de', 7, '', 1)->total() === 0, 'Keys without active members leave the active queue');
    $check($work->recent('de', 7)[0]['step'] === 'archived', 'Archived work remains accessible from recent work');

    $checkWorkLists = static function (string $search = '', int $page = 1, string $findingId = '', string $keyId = '') use ($editor, $check) {
        $args = ['de', 7, $search, $page, 10, false, false, $findingId, $keyId];
        $combined = $editor->workTasksWithRecent(...$args);
        $expected = $editor->workTasks(...$args);
        $check($combined['recent'] === $editor->recentWork('de', 7), 'Overview must retain its independent latest five tasks');
        $check($combined['page']->items() === $expected->items()
            && $combined['page']->total() === $expected->total()
            && $combined['page']->currentPage() === $expected->currentPage(), 'Combined work page must match standalone pagination and filters');
    };
    $checkWorkLists();

    $doneFinding = $create(5, 'ui.button.2fa_done');
    $done = $editor->assign($doneFinding, 0, null, 7, 'Start complete workflow', 'ui.button.2fa_done');
    $q('INSERT INTO translation_workbench_scan_findings VALUES(?,?)', [$scan, $doneFinding]);
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, '{}',now())", [$scan, str_repeat('b', 64)]);
    $drafts = $editor->saveDrafts($doneFinding, $done['key'], $done['link'], [
        'en' => ['value' => 'Done', 'revision' => null],
        'de' => ['value' => 'Fertig', 'revision' => null],
    ], 7, 'Save both languages');
    $expected = [];
    foreach ($drafts as $draft) {
        $revision = $draft['revision'];
        $snapshot = RevisionReviewContext::snapshot($db, $revision);
        $expected[$revision] = $snapshot['fingerprint'];
    }
    $editor->reviewWorklist()->submit($expected, 7);
    $checkMovedCounts = static function (string $tab) use ($db, $q, $work, $editor, $doneFinding, $done, $checkTabCounts, $check) {
        $db->beginTransaction();
        try {
            $move = (string) Str::uuid();
            $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed','{}',now())", [$move]);
            $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='Moved' WHERE id=?", [$doneFinding]);
            $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE id=?', [$done['link']]);
            $next = (int) $q('INSERT INTO translation_workbench_findings
                (source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance,predecessor_id)
                SELECT source_file_id,?,source_line+1,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance,id
                FROM translation_workbench_findings WHERE id=? RETURNING id', [$move, $doneFinding])->fetchColumn();
            $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES(?,?)', [$next, $done['key']]);
            $q('INSERT INTO translation_workbench_scan_findings VALUES(?,?)', [$move, $next]);
            $result = ['moved' => [['predecessor' => $doneFinding, 'successor' => $next]]];
            $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, ?::jsonb,now())",
                [$move, str_repeat('a', 64), json_encode($result, JSON_THROW_ON_ERROR)]);
            $counts = $work->tabCounts('de', 7);
            $check($counts[$tab] === 2, 'The moved finding must retain both locales in '.$tab);
            $states = $editor->workflowStates([$doneFinding, $next]);
            $expectedState = $tab === 'review' ? 'review' : 'approved';
            $check(array_keys($states) === [$next] && array_column($states[$next], 'state', 'locale') === ['de' => $expectedState, 'en' => $expectedState],
                'Only the successor must retain both workflow states in '.$tab);
            foreach ([7, 8, null] as $actor) {
                $checkTabCounts($actor);
            }
            $translationRows = static function (bool $indexed) use ($db, $editor, $check, $counts, $tab) {
                $observed = null;
                $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
                WorkListStatement::$beforeWorkflowRead = static function (string $sql) use (&$observed) {
                    $observed = str_contains($sql, 'translation_workbench_scan_movements');
                };
                try {
                    $page = $editor->translationTasks('', 1, 100);
                    $check($observed === $indexed, 'Unexpected translation successor lookup for '.$tab);
                    $check($page->total() === $counts['translations'], 'Translation total differs from counter for '.$tab);

                    return $page->items();
                } finally {
                    WorkListStatement::$beforeWorkflowRead = null;
                    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
                }
            };
            $indexedRows = $translationRows(true);
            $workRows = $work->page('de', 7, '', 1)->items();
            $check(in_array($next, array_column($workRows, 'finding_id'), true), 'Show successor in personal work for '.$tab);
            $db->exec('ALTER TABLE translation_workbench_scan_movements DISABLE TRIGGER immutable_scan_movements');
            $check($q('DELETE FROM translation_workbench_scan_movements WHERE scan_id=?', [$move])->rowCount() === 1,
                'The scan must have recorded the movement');
            $db->exec('ALTER TABLE translation_workbench_scan_movements ENABLE TRIGGER immutable_scan_movements');
            $check($translationRows(true) === $indexedRows, 'A missing pair must preserve translation rows for '.$tab);
            $check($work->page('de', 7, '', 1)->items() === $workRows, 'A missing pair must preserve personal work for '.$tab);
            $check($work->tabCounts('de', 7) === $counts, 'A missing pair must use the original receipt for '.$tab);
            $check($editor->workflowStates([$doneFinding, $next]) === $states, 'A missing pair must preserve workflow states for '.$tab);
            $db->exec('ALTER TABLE translation_workbench_scan_movements RENAME TO unavailable_movements');
            $check($translationRows(false) === $indexedRows, 'A missing table must preserve translation rows for '.$tab);
            $check($work->page('de', 7, '', 1)->items() === $workRows, 'A missing table must preserve personal work for '.$tab);
            $check($work->tabCounts('de', 7) === $counts, 'A missing table must preserve counts for '.$tab);
            $check($editor->workflowStates([$doneFinding, $next]) === $states, 'A missing table must preserve workflow states for '.$tab);
        } finally {
            $db->rollBack();
        }
    };
    $checkMovedCounts('review');
    $checkTabCounts(8);
    $check($work->find($done['key'], 'de')['step'] === 'review', 'Submitted drafts should continue in Review');
    $pendingStates = $editor->workflowStates([$doneFinding])[$doneFinding];
    $check(array_column($pendingStates, 'state', 'locale') === ['de' => 'review', 'en' => 'review'],
        'Both locales must retain their pending review after resolving the submitted links');
    $check(array_column($pendingStates, 'published_revision') === [null, null],
        'Unpublished scalar slots must remain visible without publication evidence');
    $editor->reviewMany($expected, true, 7, 'Approve both languages');
    $checkMovedCounts('publication');
    $checkTabCounts(8);
    $check($work->find($done['key'], 'de')['step'] === 'publication', 'Approved drafts should continue in Publication');
    mkdir($dir.'/lang', 0700);
    $publisher = new GenerationPublisher($db, $dir.'/lang');
    $publication = (string) Str::uuid();
    $plan = $publisher->prepare($publication, array_keys($expected), 7, 'Publish both languages');
    $check($work->find($done['key'], 'de')['open_publication'] === $publication, 'Resume the prepared run instead of preparing twice');
    $prepared = json_decode($q('SELECT plan FROM translation_workbench_publication_runs WHERE id=?', [$publication])->fetchColumn(), true, flags: JSON_THROW_ON_ERROR);
    $contexts = $q('SELECT items FROM translation_workbench_publication_contexts WHERE id=?', [$publication])->fetchColumn();
    $check(json_decode($contexts, true, flags: JSON_THROW_ON_ERROR) == array_column($prepared['contexts'], 'context'),
        'Preparing a real publication stores all contexts in order');
    $insertRun = static function (array $contexts, string $state, int $actor) use ($prepared, $q): string {
        $id = (string) Str::uuid();
        $json = json_encode(['run' => $id, 'actor' => $actor, 'contexts' => $contexts] + $prepared, JSON_THROW_ON_ERROR);
        $q('INSERT INTO translation_workbench_publication_runs(id,plan,plan_hash,state) VALUES(?,?,?,?)', [$id, $json, hash('sha256', $json), $state]);

        return $id;
    };
    $db->beginTransaction();
    try {
        $emptyRun = $insertRun([], 'prepared', 7);
        $check($q('SELECT items FROM translation_workbench_publication_contexts WHERE id=?', [$emptyRun])->fetchColumn() === '[]',
            'Empty plans have an empty context array');
        $firstContext = $prepared['contexts'][0];
        $secondContext = $prepared['contexts'][1];
        $anotherRun = $insertRun([$firstContext], 'prepared', 95);
        $q("INSERT INTO translation_workbench_operations VALUES(?, 'publication_prepare', ?, '{}',now())", [$anotherRun, hash('sha256', $anotherRun)]);
        $checkTabCounts(95);
        $counts = $work->tabCounts('de', 95);
        $check($counts['in-progress'] === 1 && $counts['publication'] === 2 && $counts['published'] === 0,
            'Preparation alone adds personal work without publishing either revision');

        $insertRun([$firstContext], 'complete', 96);
        $checkTabCounts(96);
        $counts = $work->tabCounts('de', 96);
        $check($counts['in-progress'] === 0 && $counts['publication'] === 1 && $counts['published'] === 0,
            'A completed run without an event counts only in publication history');

        $secondContext['context']['kind'] = 'option';
        $optionRun = $insertRun([$secondContext], 'complete', 97);
        $q("INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES(?,'revisions_published',97,'Non-scalar publication','{}')", [$optionRun]);
        $checkTabCounts(97);
        $counts = $work->tabCounts('de', 97);
        $check($counts['in-progress'] === 1 && $counts['publication'] === 0 && $counts['published'] === 0,
            'Non-scalar contexts contribute to history and personal work but not current scalar destinations');
    } finally {
        $db->rollBack();
    }
    $db->beginTransaction();
    try {
        $q("INSERT INTO translation_workbench_events(operation_id,event_index,event_type,actor_id,reason,details)
            VALUES(?,99,'revisions_published',91,'Publish a plan prepared by another user','{}')", [$publication]);
        $check((int) $work->find($done['key'], 'de')['actor_id'] === 91, 'Latest publication event takes precedence over preparation');
        $check((int) $work->recent('de', 7)[0]['event_id'] === 0, 'The preparer retains the preparation event');
        $sourceResults = [
            'null', 'false', '1', '"abc"', '[]', '[{"actor":93}]', '{}',
            '{"actor":"93"}', '{"actor":null,"preview":null}', '{"preview":[]}', '{"preview":false}',
            '{"actor":93,"preview":"missing"}', '{"actor":93,"preview":{}}', '{"actor":93,"preview":{"key_id":null}}',
            json_encode(['actor' => 92, 'preview' => ['key_id' => $done['key']]], JSON_THROW_ON_ERROR),
            json_encode(['actor' => '94', 'preview' => ['key_id' => (string) $done['key']]], JSON_THROW_ON_ERROR),
        ];
        foreach ($sourceResults as $result) {
            $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_prepared', ?, ?::jsonb,now())", [
                (string) Str::uuid(), hash('sha256', $result), $result,
            ]);
        }
        foreach ([91, 92, 94] as $actor) {
            $checkTabCounts($actor);
            $check($work->tabCounts('de', $actor)['in-progress'] === 1, 'Each matching user has one open task');
            $check(array_column($work->recent('de', $actor), 'key_id') === [$done['key']],
                'The publisher and both source preparers must see exactly the published key');
        }
        $checkTabCounts(93);
        $check($work->tabCounts('de', 93)['in-progress'] === 0 && $work->recent('de', 93) === [],
            'Results without a usable preview key must not create work');
        $checkTabCounts(null);
    } finally {
        $db->rollBack();
    }
    // Scanner evidence must include completed publications without requiring imported baseline values.
    $readEvidence = static function () use ($app, $dir, $db, $root) {
        $app->setBasePath($dir);
        $app->useLangPath($dir.'/lang');
        try {
            return (new GenerationDatabase)->languageEvidence($db);
        } finally {
            $app->setBasePath($root);
            $app->useLangPath($root.'/lang');
        }
    };
    $checkTabCounts(7);
    $check(! isset($readEvidence()['ui.button.2fa_done']), 'Prepared publications are not scanner evidence');
    $publisher->publish($publication, $plan['fingerprint']);
    $checkTabCounts(8);
    $publishedEvidence = $readEvidence();
    $check(($publishedEvidence['ui.button.2fa_done']['value'] ?? null) === 'Done', 'Completed publication supplies verified English scanner evidence');
    $db->beginTransaction();
    try {
        $db->exec('ALTER TABLE translation_workbench_publication_contexts RENAME TO unavailable_for_scan');
        $check($readEvidence() === $publishedEvidence, 'Older schemas must read scanner evidence from the original publication plans');
    } finally {
        $db->rollBack();
    }
    // A later publication supersedes both locales only within the same destination.
    $db->beginTransaction();
    $otherDirectory = (string) Str::uuid();
    $newer = (string) Str::uuid();
    foreach ([$otherDirectory => $dir.'/other', $newer => $prepared['directory']] as $id => $directory) {
        $copy = json_encode(['directory' => $directory] + $prepared, JSON_THROW_ON_ERROR);
        $q("INSERT INTO translation_workbench_publication_runs(id,plan,plan_hash,state) VALUES(?,?,?,'complete')", [$id, $copy, hash('sha256', $copy)]);
        $q("INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES(?,'revisions_published',7,'Test destination','{}')", [$id]);
    }
    $readPublications = static fn (string $sql) => $q("SELECT * FROM ($sql) p ORDER BY run, locale, revision")->fetchAll(PDO::FETCH_ASSOC);
    $original = $readPublications(PublishedWorklist::CURRENT_PUBLICATIONS);
    $check(count($original) === 4 && $readPublications(PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS) === $original,
        'Verified contexts must preserve latest publications by destination');
    $publishedList = new PublishedWorklist($db);
    $readPublishedPage = static function () use ($publishedList) {
        $page = $publishedList->page('', 1);

        return [$page->total(), $page->items()];
    };
    $readTranslationPage = static function () use ($editor, $work, $check) {
        $page = $editor->translationTasks('', 1);
        $check($page->total() === $editor->workflowQueueCounts()['translations']
            && $page->total() === $work->tabCounts('de', null)['translations'],
            'Translations must agree with the workflow queue and tab counters');

        return [$page->total(), $page->items()];
    };
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
    try {
        WorkListStatement::$verifiedPublicationReads = 0;
        $firstPage = $readPublishedPage();
        $check($firstPage[0] === 4 && count($firstPage[1]) === 4 && WorkListStatement::$verifiedPublicationReads === 2,
            'Published must use verified contexts for both total and page');
        $translationPage = $readTranslationPage();
        $check(str_contains(WorkListStatement::$workPageSql, PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS),
            'Translations must use verified publication contexts when available');
        foreach ([
            'legacy schema' => 'CREATE TEMP VIEW workbench_generation AS SELECT 8 AS version',
            'unavailable table' => 'ALTER TABLE translation_workbench_publication_contexts RENAME TO unavailable',
        ] as $case => $change) {
            $db->exec('SAVEPOINT legacy_publications');
            $db->exec($change);
            WorkListStatement::$verifiedPublicationReads = 0;
            $check($readPublishedPage() === $firstPage && WorkListStatement::$verifiedPublicationReads === 0,
                'Published must use original plans for '.$case);
            $check($readTranslationPage() === $translationPage
                && str_contains(WorkListStatement::$workPageSql, PublishedWorklist::CURRENT_PUBLICATIONS),
                'Translations must use original plans for '.$case);
            $db->exec('ROLLBACK TO SAVEPOINT legacy_publications');
            $db->exec('RELEASE SAVEPOINT legacy_publications');
        }
    } finally {
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
    }
    foreach ([
        'missing' => 'DELETE FROM translation_workbench_publication_contexts',
        'hash' => "UPDATE translation_workbench_publication_contexts SET plan_hash='wrong'",
        'count' => 'UPDATE translation_workbench_publication_contexts SET expected=0',
        'partial' => 'UPDATE translation_workbench_publication_contexts SET items=items-0',
        'invalid' => "UPDATE translation_workbench_publication_contexts SET items='{}'",
        'directory' => "UPDATE translation_workbench_publication_contexts SET directory='other'",
        'revision' => "UPDATE translation_workbench_publication_contexts SET items=jsonb_set(items,'{0,revision_id}','-1')",
    ] as $case => $change) {
        $db->exec('SAVEPOINT damage');
        $check($q($change.' WHERE id=?', [$newer])->rowCount() === 1
            && $readPublications(PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS) === $original,
            'Use the whole original plan for a damaged projection: '.$case);
        $check($readPublishedPage() === $firstPage, 'Preserve the Published total and ordered rows for damaged contexts: '.$case);
        $check($readTranslationPage() === $translationPage, 'Preserve the Translations total and rows for damaged contexts: '.$case);
        $check($readEvidence() === $publishedEvidence, 'Recover scanner evidence from the original publication plan: '.$case);
        $db->exec('ROLLBACK TO SAVEPOINT damage');
    }
    $db->exec('SAVEPOINT missing_file');
    $missingFile = (string) Str::uuid();
    $withoutEnglish = $prepared;
    unset($withoutEnglish['files']['en/ui.php']);
    $copy = json_encode($withoutEnglish, JSON_THROW_ON_ERROR);
    $q("INSERT INTO translation_workbench_publication_runs(id,plan,plan_hash,state) VALUES(?,?,?,'complete')", [$missingFile, $copy, hash('sha256', $copy)]);
    $q("INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES(?,'revisions_published',7,'Missing file','{}')", [$missingFile]);
    $check(! isset($readEvidence()['ui.button.2fa_done']), 'Neither an older receipt nor another directory can supply a missing English file');
    $db->exec('ROLLBACK TO SAVEPOINT missing_file');
    $observer = new PDO('pgsql:host='.$dir.'/socket;dbname=editor;user=tester');
    $observer->exec('SET search_path TO current_generation_v2,pg_catalog');
    $check($observer->query('SELECT DISTINCT run FROM ('.PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS.') p')->fetchAll(PDO::FETCH_COLUMN) === [$publication],
        'Other sessions must not observe an uncommitted publication');
    $observer = null;
    $checkTabCounts(null);
    $checkTabCounts(7);
    $check($work->tabCounts('de', 7)['published'] === 4, 'Count both locales once per destination after republication');
    $published = $editor->publishedWorklist()->page('ui.button.2fa_done', 1)->items();
    $check(count($published) === 4 && array_count_values(array_column($published, 'run')) === [$newer => 2, $otherDirectory => 2],
        'Only the latest publication per directory and locale should be visible');
    $states = $editor->workflowStates([$doneFinding], includePending: false);
    $check($states === $editor->workflowStates([$doneFinding]) && array_column($states[$doneFinding], 'state', 'locale') === ['de' => 'published', 'en' => 'published'],
        'Multiple publication destinations must yield one workflow state per locale');
    $check(count($states[$doneFinding]) === 2
        && array_column($states[$doneFinding], 'published_revision') === array_column($pendingStates, 'revision'),
        'Each locale must keep its own published revision without duplicate rows across destinations');
    $db->rollBack();

    $check(! $q('SELECT 1 FROM translation_workbench_publication_contexts WHERE id=?', [$newer])->fetchColumn(),
        'Rolling back a run must remove its derived contexts');

    $check($editor->sourceReplacementPage('ui.button.2fa_done', 1, findingId: (string) $doneFinding, keyId: (string) $done['key'])->total() === 1, 'Source replacement combines all filters');
    $check($editor->sourceReplacementPage('', 1, findingId: (string) $three, keyId: (string) $done['key'])->total() === 0, 'Source replacement requires both IDs to match');
    $check($editor->sourceReplacementPage('', 1, keyId: 'invalid')->total() === 0, 'Invalid key ID returns no source replacements');
    $check($editor->sourceReplacementPage((string) $doneFinding, 1)->total() === 0, 'Source replacement text search no longer matches IDs');

    $sourceFile = $dir.'/fixture.php';
    $sourceBytes = "<?php\n\n\n\n__('ui.button.2fa_done');\n";
    file_put_contents($sourceFile, $sourceBytes);
    $q('UPDATE translation_workbench_scan_runs SET scope_snapshot=?::jsonb WHERE id=?', [json_encode([
        'mode' => 'generation_rescan', 'inventory' => ['hashes' => ['fixture.php' => hash('sha256', $sourceBytes)]],
    ]), $scan]);
    $lists = new GenerationEditor($db, $dir, $dir.'/lang');
    // Exercise both UI caches against the isolated database and a real source file.
    $db->exec('CREATE TEMP TABLE cache (key text PRIMARY KEY, value text, expiration integer)');
    $db->exec('CREATE TEMP TABLE cache_locks (key text PRIMARY KEY, owner text, expiration integer)');
    $app->instance('cache', new CacheRepository(new DatabaseStore(new PostgresConnection($db), 'cache')));
    (static function () use ($db, $lists, $scan, $sourceFile, $sourceBytes, $check) {
        $generation = $db->query('SELECT generation FROM workbench_generation')->fetchColumn();
        $store = new SourceEvidenceStore($db, $generation);
        $renew = static fn () => $lists->reserveEvidenceRenewal($scan, $generation);
        $coverage = static function (bool $details = false) use ($db, $lists, $generation) {
            $db->beginTransaction();
            try {
                $db->exec('SET TRANSACTION READ ONLY');

                return $lists->sourceEvidenceCoverage($generation, $details);
            } finally {
                $db->rollBack();
            }
        };
        $initial = $coverage();
        $check($initial['ticket'] === 'Not requested' && $initial['missing'] === 1, 'Checking must not reserve a ticket');
        $first = $renew();
        $check($first === 1, 'Scheduler must recover a missing reservation');
        $lock = cache()->lock(SourceEvidenceStore::lockKey($scan, $first), 300);
        $check($lock->get() && $renew() === null, 'Do not supersede a running job');
        $lock->release();
        $second = $renew();
        $check($second === 2, 'Recover a lost dispatch under a new ticket');
        $lists->prepareSourceEvidence($scan, $generation, $first);
        $check($store->state($scan)['pending'], 'Late worker must not publish');
        $lists->prepareSourceEvidence($scan, $generation, $second);
        $state = $store->state($scan);
        $check(! $state['pending'] && count($state['known']) === 1, 'Publish only the complete group');
        $current = $coverage();
        $check(! isset($current['missing_paths']) && $coverage(true)['missing_paths'] === [], 'Omit paths by default and exclude covered files');
        $check($current['ticket'] === 'Published' && $current['matching'] === 1 && $current['missing'] === 0 && $current['extra'] === 0,
            'Published evidence covers the current file');
        $check($renew() === null && $store->state($scan) === $state, 'Skip unchanged evidence');
        file_put_contents($sourceFile, str_replace('2fa_done', 'different', $sourceBytes));
        $changed = $coverage();
        $check($coverage(true) === $changed + ['missing_paths' => ['fixture.php']], 'Only the missing group contributes a relative path');
        $check($changed['ticket'] === 'Published' && $changed['expected'] === 1 && $changed['matching'] === 0
            && $changed['missing'] === 1 && $changed['extra'] === 1 && $store->state($scan) === $state,
            'Equal counts must not conceal a changed fingerprint or renew the active ticket');
        $third = $renew();
        $check($coverage()['ticket'] === 'Pending', 'Report pending renewal separately from coverage');
        $check($third === 3 && $store->state($scan)['known'] === $state['known'], 'Keep the old batch during renewal');
        rename($sourceFile, $sourceFile.'.hidden');
        try {
            $coverage();
            throw new RuntimeException('An unreadable file must not report complete coverage');
        } catch (SourceLocationUnavailable) {
            $check($store->state($scan)['pending'], 'Read failure leaves the ticket untouched');
        }
        try {
            $lists->prepareSourceEvidence($scan, $generation, $third);
            throw new RuntimeException('An unreadable batch must abort');
        } catch (SourceLocationUnavailable) {
            $check($store->state($scan)['known'] === $state['known'], 'Keep the previous batch on a read failure');
        } finally {
            rename($sourceFile.'.hidden', $sourceFile);
        }
        $lists->prepareSourceEvidence($scan, $generation, $third);
        $check($store->state($scan)['known'] === [], 'Changed calls must not inherit evidence');
        file_put_contents($sourceFile, $sourceBytes);
        $lists->prepareSourceEvidence($scan, $generation, $renew());
        $check($store->state($scan)['known'] === $state['known'], 'Recheck restored source');
    })();
    $legacy = 'CREATE TEMP VIEW workbench_generation AS SELECT generation, 11 AS version FROM current_generation_v2.workbench_generation';
    $db->exec($legacy);
    $evidenceCount = static fn () => (int) $db->query("SELECT count(*) FROM cache WHERE key LIKE 'tw-verified-assigned-v2:%'")->fetchColumn();
    $lists->warmSourceEvidence((string) Str::uuid());
    $check($evidenceCount() === 0, 'Skip evidence for a scan other than the latest completed scan');
    $lists->warmSourceEvidence($scan);
    $check($evidenceCount() === 1, 'Prepare verified evidence for the published file after the saved scan');
    $lists->warmSourceEvidence($scan);
    $check($evidenceCount() === 1, 'Repeated preparation reuses the same evidence');
    $expires = static fn () => (int) $db->query("SELECT expiration FROM cache WHERE key LIKE 'tw-verified-assigned-v2:%'")->fetchColumn();
    $check(abs($expires() - time() - 86400) < 10, 'Source evidence is valid for one day');
    $db->exec("UPDATE cache SET expiration=expiration-3600 WHERE key LIKE 'tw-verified-assigned-v2:%'");
    $afterHour = $expires();
    $lists->warmSourceEvidence($scan);
    $check($expires() === $afterHour, 'An evidence hit after one hour must not extend its lifetime');
    $lists->warmSourceEvidence($scan, renew: true);
    $check($expires() === $afterHour, 'Scheduled preparation must leave fresh evidence unchanged');
    $due = time() + 3600;
    $db->exec("UPDATE cache SET expiration=$due WHERE key LIKE 'tw-verified-assigned-v2:%'");
    $lists->warmSourceEvidence($scan);
    $check($expires() === $due, 'Normal preparation must not renew a valid entry');
    file_put_contents($sourceFile, str_replace('2fa_done', 'different', $sourceBytes));
    $lists->warmSourceEvidence($scan, renew: true);
    $check($evidenceCount() === 1 && $expires() === $due, 'Changed source must not renew the original evidence');
    file_put_contents($sourceFile, $sourceBytes);
    $lists->warmSourceEvidence((string) Str::uuid(), renew: true);
    $check($expires() === $due, 'Outdated scan must not renew evidence');
    $lists->warmSourceEvidence($scan, renew: true);
    $check($evidenceCount() === 1 && abs($expires() - time() - 86400) < 10, 'Renew evidence due within one hour');
    $db->exec("UPDATE cache SET expiration=0 WHERE key LIKE 'tw-verified-assigned-v2:%'");
    $lists->warmSourceEvidence($scan);
    $check($expires() > $afterHour, 'Expired evidence must be verified and cached again');
    $db->exec("DELETE FROM cache WHERE key LIKE 'tw-verified-assigned-v2:%'");
    $db->exec('DROP VIEW pg_temp.workbench_generation');
    file_put_contents($dir.'/snapshot.json', '{"database":"editor","cases":[]}');
    $app->instance(GenerationCaseDecisions::class, new GenerationCaseDecisions($dir, $dir.'/snapshot.json', $db));
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
    (static function () use ($db, $lists, $legacy, $check, $evidenceCount) {
        $read = static function (bool $durable) use ($lists, $check) {
            WorkListStatement::$evidenceReads = 0;
            $page = $lists->page('', '', 'open', 1, target: 'de');
            $check((WorkListStatement::$evidenceReads > 0) === $durable, 'List uses the expected evidence store');
            WorkListStatement::$evidenceReads = 0;
            $counts = $lists->tabCounts('de', 7, (string) Str::uuid());
            $check((WorkListStatement::$evidenceReads > 0) === $durable, 'Counters use the expected evidence store');
            $check(count($counts) === 13, 'Compare all tab counts');

            return [$page->total(), $page->items(), $page->workflowStates, $counts];
        };
        $expected = $read(true);
        $check($evidenceCount() === 0, 'Schema 12 must not populate legacy evidence');
        foreach ([$legacy, 'DELETE FROM translation_workbench_source_evidence', 'ALTER TABLE translation_workbench_source_evidence RENAME TO hidden_evidence'] as $change) {
            $db->beginTransaction();
            $db->exec($change);
            $check($read(str_starts_with($change, 'DELETE')) === $expected, 'List and counter mismatch after '.$change);
            $db->rollBack();
        }
    })();
    (static function () use ($db, $dir, $check) {
        $groups = new SourceReplacementGroups($db, $dir, $dir.'/lang');
        $file = $dir.'/pair.php';
        $bytes = "<?php\n__('test.foo.bar');\n__('test.foo.bar');\n";
        file_put_contents($file, $bytes);
        $rows = [];
        foreach ([1, 2] as $id) {
            $rows[] = ['path' => 'pair.php', 'id' => $id, 'source_line' => $id + 1, 'source_column' => 1,
                'raw_expression' => "__('test.foo.bar')", 'raw_source_code_literal' => 'test.foo.bar',
                'full_name' => 'test.foo.bar', 'key_id' => 8, 'link_id' => $id, 'namespace' => '', 'status' => 'active'];
        }
        $keys = $groups->verifiedFingerprints($groups->evidenceFiles($rows), []);
        $check(count($keys) === 1, 'Complete pair produces one durable fingerprint');
        $db->beginTransaction();
        $replace = $db->prepare('UPDATE translation_workbench_source_evidence SET fingerprint=?');
        $replace->execute($keys);
        $check($replace->rowCount() === 1, 'Use the active ticket for the pair');
        $strict = static fn ($input) => $groups->verifiedAssignedOccurrences($input, static function () {});
        $check($groups->verifiedAssignedOccurrences($rows) === $strict($rows), 'Stored pair matches direct validation');
        $check($groups->verifiedAssignedOccurrences([$rows[0]]) === $strict([$rows[0]]), 'Subset is checked separately');
        $moved = $rows;
        $moved[0]['source_line'] = 7;
        $check(array_column($groups->verifiedAssignedOccurrences($moved), 'id') === [2], 'Changed position invalidates the pair');
        file_put_contents($file, str_replace("bar');\n__", "baz');\n__", $bytes));
        WorkListStatement::$evidenceReads = 0;
        $check(array_column($groups->verifiedAssignedOccurrences($rows, forReplacement: true), 'id') === [2]
            && WorkListStatement::$evidenceReads === 0, 'Replacement checks the source independently');
        $check(array_column($groups->verifiedAssignedOccurrences($rows), 'id') === [2], 'Keep only the matching occurrence');
        $db->rollBack();
        unlink($file);
    })();
    $readCounts = static function (int $expectedReads, string $token = '') use ($lists, $check) {
        WorkListStatement::$publishedReads = 0;
        WorkListStatement::$planReads = WorkListStatement::$snapshotReads = 0;
        $result = $lists->tabCounts('de', 7, $token);
        $check(WorkListStatement::$publishedReads === $expectedReads, 'Unexpected number of published source queries');

        return $result;
    };
    $checkReads = static function (int $plans, int $snapshots) use ($check): void {
        $check(WorkListStatement::$planReads === $plans, 'Unexpected number of publication plan reads');
        $check(WorkListStatement::$snapshotReads === $snapshots, 'Unexpected number of publication snapshot reads');
    };
    // Share publications across completion and the visible rows of a single open page.
    $openKey = static fn (string $target) => $lists->page('ui.button.2fa_done', '', 'open', 1,
        target: $target, exactFileKey: true, sourceArea: 'app');
    WorkListStatement::$planReads = WorkListStatement::$snapshotReads = 0;
    $french = $openKey('fr');
    $checkReads(1, 3);
    $check(array_column($french->items(), 'id') === [$doneFinding] && $french->total() === 1,
        'A missing language keeps the published key on the filtered open page');
    $check($french->workflowStates === $lists->workflowStates([$doneFinding]), 'Visible states match the standalone query');
    WorkListStatement::$planReads = WorkListStatement::$snapshotReads = 0;
    $german = $openKey('de');
    $checkReads(1, 2);
    $check($german->total() === 0 && $german->workflowStates === [], 'Completed keys need no visible state query');
    $check($lists->page('NO_MATCH', '', 'open', 2, wholeLiteral: true)->workflowStates === [], 'No workflow states for an empty search');
    WorkListStatement::$planReads = WorkListStatement::$snapshotReads = 0;
    $direct = $lists->page('', (string) $doneFinding, 'open', 1, target: 'fr');
    $checkReads(2, 0);
    $check($direct->items() === $french->items() && $direct->workflowStates === null, 'ID lookup retains the direct path');
    WorkListStatement::$planReads = WorkListStatement::$snapshotReads = 0;
    $check($lists->page('', '', 'open', 1, unassignedOnly: true)->workflowStates === null
        && $lists->page('', '', 'active', 1)->workflowStates === null, 'Other lists retain their own workflow lookup');
    $checkReads(0, 0);

    $db->beginTransaction();
    try {
        $languageFile = $dir.'/lang/fr/ui.php';
        mkdir(dirname($languageFile));
        $bytes = "<?php return ['button' => ['2fa_done' => 'Fini']];";
        file_put_contents($languageFile, $bytes);
        $q("INSERT INTO published_value_baselines VALUES('open','backup','[]','{}')");
        $q("INSERT INTO published_value_sources VALUES('open','lang/fr/ui.php',?,'fr','ui')", [hash('sha256', $bytes)]);
        $q("INSERT INTO published_value_evidence VALUES('open','lang/fr/ui.php','fr','ui.button.2fa_done','Fini','linked',?)", [$done['key']]);
        $check($openKey('fr')->total() === 0, 'Matching language file evidence completes the key');
        file_put_contents($languageFile, str_replace('Fini', 'Faux', $bytes));
        $check($openKey('fr')->items() === $french->items(), 'Recheck the file on the next page request');
    } finally {
        $db->rollBack();
        unlink($languageFile);
    }

    $counts = $readCounts(1);
    $checkReads(2, 2);
    $check($counts['completed'] === 1 && $counts['source-issues'] === 0, 'Initial counts reflect the confirmed source');
    $check($readCounts(0) === $counts, 'A repeated read preserves the display counts');
    $checkReads(0, 0);
    foreach (['source-issues', 'tab-counts'] as $name) {
        $q('DELETE FROM cache WHERE key LIKE ?', ['tw-'.$name.':%']);
        $check($readCounts(1) === $counts, 'Rebuild only '.$name);
        if ($name === 'source-issues') {
            $checkReads(1, 0);
        } else {
            $checkReads(2, 2);
        }
    }
    $db->beginTransaction();
    try {
        $copy = json_encode(['directory' => $dir.'/other'] + $prepared, JSON_THROW_ON_ERROR);
        $q("INSERT INTO translation_workbench_publication_runs(id,plan,plan_hash,state) VALUES(?,?,?,'complete')", [$otherDirectory, $copy, hash('sha256', $copy)]);
        $q("INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES(?,'revisions_published',7,'Test destination','{}')", [$otherDirectory]);
        foreach ([null, 7, 8, 93] as $actor) {
            $multi = $lists->tabCounts('de', $actor, 'multi');
            $check($multi['completed'] === 1 && $multi['published'] === 4 && $multi['source-replacement'] === 0, 'No duplicate completions for repeated publication');
            $check($multi['in-progress'] === $work->page('de', $actor, '', 1)->total(), 'Match personal page');
        }
    } finally {
        $db->rollBack();
    }
    $db->beginTransaction();
    try {
        $q("UPDATE translation_workbench_publication_runs SET state='closed' WHERE id=?", [$publication]);
        $check($openKey('de')->total() === 1, 'A closed publication must no longer complete the key');
        $emptyPubs = $readCounts(1, 'no-pubs');
        $checkReads(2, 1);
        $check($emptyPubs['published'] === 0 && $emptyPubs['completed'] === 0 && $emptyPubs['source-replacement'] === 0, 'No current publications');
    } finally {
        $db->rollBack();
    }

    $db->beginTransaction();
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES(?,?)', [$create(6), $done['key']]);
    $mixed = $readCounts(1, 'mixed');
    $check($mixed['completed'] === 1 && $mixed['source-replacement'] === 1, 'A linked literal still needs replacement alongside the completed occurrence');
    $q("UPDATE translation_workbench_key_names SET namespace='package' WHERE key_id=?", [$done['key']]);
    $namespaced = $readCounts(1, 'namespace');
    $check($namespaced['completed'] === 0 && $namespaced['source-replacement'] === 2, 'A namespaced key cannot complete an unqualified occurrence');
    $db->rollBack();
    $db->beginTransaction();
    // Simulate retirement during lock acquisition. Both builders must see the empty selection.
    $db->exec(<<<'SQL'
        CREATE FUNCTION pg_temp.retire_on_lock() RETURNS trigger LANGUAGE plpgsql AS $$
        BEGIN
            UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='Removed'
            WHERE id=TG_ARGV[0]::bigint;
            RETURN NEW;
        END $$;
        SQL);
    $db->exec("CREATE TRIGGER retire_on_lock AFTER INSERT ON cache_locks FOR EACH ROW
        WHEN (NEW.key LIKE 'tw-source-issues:%') EXECUTE FUNCTION pg_temp.retire_on_lock('$doneFinding')");
    $empty = $readCounts(1, 'empty');
    $check($empty['completed'] === 0 && $empty['source-replacement'] === 0 && $empty['source-issues'] === 0, 'Reuse an empty selection');
    $db->rollBack();
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
    $check($lists->tabCounts('fr', 7, '')['completed'] === 0, 'The target locale separates cached counts');
    $mtime = filemtime($sourceFile);
    file_put_contents($sourceFile, str_replace('2fa_done', '2fa_gone', $sourceBytes));
    touch($sourceFile, $mtime);
    $check($openKey('de')->total() === 1, 'Recheck changed source bytes on the next open page');
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
    try {
        WorkListStatement::$issueApprovalReads = WorkListStatement::$individualApprovalReads = 0;
        $issues = $lists->sourceIssues('');
        $check(! $db->inTransaction() && WorkListStatement::$issueApprovalReads === 1
            && WorkListStatement::$individualApprovalReads === 0, 'Rebuild source issues with one approval query');
        $check($lists->sourceIssues('') === $issues && WorkListStatement::$issueApprovalReads === 1,
            'A source issue cache hit must not read approvals again');
        $db->beginTransaction();
        try {
            $check($lists->sourceIssues('individual') === $issues && $db->inTransaction()
                && WorkListStatement::$issueApprovalReads === 1,
                'Individual checks in a caller transaction must preserve blockers and affected findings');
        } finally {
            $db->rollBack();
        }
        foreach (['translation_workbench_scan_movements', 'translation_workbench_publication_contexts'] as $table) {
            $db->exec("ALTER TABLE {$table} RENAME TO unavailable_for_issues");
            try {
                $check($lists->sourceIssues($table) === $issues, 'Preserve source issues without '.$table);
            } finally {
                $db->exec("ALTER TABLE unavailable_for_issues RENAME TO {$table}");
            }
        }
        $check(WorkListStatement::$issueApprovalReads === 3, 'A new list must load its own approvals');
    } finally {
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
    }
    $changedCounts = $lists->tabCounts('de', 7, '');
    $check($changedCounts['completed'] === 0 && count($issues) > 0 && $changedCounts['source-issues'] === count($issues),
        'A same-size source edit with unchanged mtime invalidates both displays immediately');
    file_put_contents($sourceFile, $sourceBytes);
    $check($lists->sourceIssues('') === [] && $lists->tabCounts('de', 7, '') === $counts, 'Restoring the original bytes restores the display');
    $check($lists->tabCounts('de', null, '')['in-progress'] > $counts['in-progress'], 'Personal and global counts have distinct cache entries');
    $db->beginTransaction();
    // now() is identical within this transaction. Insert the winning ID first.
    foreach (['00000000-0000-0000-0000-000000000002' => 'ambiguous', '00000000-0000-0000-0000-000000000001' => 'older'] as $newScan => $reason) {
        $scope = ['reviews' => ['fixture.php' => ['preserved' => [$doneFinding], 'position_preview' => [$doneFinding => ['reason' => $reason]]]]];
        $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed',?::jsonb,now())", [$newScan, json_encode($scope)]);
        $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, '{}',now())", [$newScan, str_repeat('c', 64)]);
    }
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, '{}',now() + interval '1 second')", [(string) Str::uuid(), str_repeat('d', 64)]);
    $check($lists->tabCounts('de', 7, '')['source-issues'] === 1 && array_column($lists->sourceIssues(''), 'reason', 'id') === [$doneFinding => 'ambiguous'],
        'A new scan refreshes both displays, skips unmatched operations and breaks timestamp ties by descending scan ID');
    $event('key_assigned', ['key' => $other['key'], 'finding' => $three]);
    $check($lists->tabCounts('de', 7, '')['in-progress'] === $counts['in-progress'] + 1,
        'An assignment event refreshes the personal work count');
    $db->rollBack();
    $check((int) $q('SELECT count(*) FROM cache_locks')->fetchColumn() === 0, 'Read locks are released after a cache fill');
    $app->forgetInstance('cache');
    $app->forgetInstance(GenerationCaseDecisions::class);

    $listCount = fn (bool $completed, string $target = 'de') => $lists->sourceReplacementPage('', 1,
        keyId: (string) $done['key'], completed: $completed, target: $target)->total();
    $findingCount = fn (string $status, string $target) => $lists->page('', (string) $doneFinding, $status, 1, target: $target)->total();
    $check($findingCount('active', 'de') === 1 && $findingCount('open', 'de') === 0, 'Completed findings stay active but leave Open');
    $check($findingCount('open', 'fr') === 1, 'Missing target translation keeps a finding open');
    $check($listCount(true) === 1 && $listCount(false) === 0, 'A completed finding appears only in Completed');
    $completedText = fn (string $text, string $search = '', bool $caseSensitive = false, bool $wholeWord = false) => $lists->sourceReplacementPage($search, 1, completed: true, target: 'de', translationSearch: $text,
        translationCaseSensitive: $caseSensitive, translationWholeWord: $wholeWord)->total();
    $check($completedText('fertig', 'fixture.php') === 1 && $completedText('Fertig', 'unrelated.php') === 0,
        'Completed translation text must match independently and combine with the path filter');
    $check($completedText('Done', wholeWord: true) === 1 && $completedText('fertig', caseSensitive: true) === 0
        && $completedText('erti', wholeWord: true) === 0 && $completedText('ui.button.2fa_done') === 0,
        'Completed text search must use published language values and respect search options');
    $completed = $lists->sourceReplacementPage('', 1, completed: true, target: 'de')->items()[0];
    $filtered = $lists->sourceReplacementPage('', 1, completed: true, target: 'de', translationSearch: 'fertig')->items()[0];
    $check(array_column($completed['published_translations'], 'value', 'locale') === ['de' => 'Fertig', 'en' => 'Done']
        && $filtered['published_translations'] === [['locale' => 'de', 'value' => 'Fertig']],
        'Completed rows must include published translations and show only matching locales during text search');
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
    try {
        WorkListStatement::$planReads = WorkListStatement::$snapshotReads = 0;
        $emptyPage = $lists->sourceReplacementPage('', 9, keyId: 'invalid');
        $emptyCompleted = $lists->sourceReplacementPage('', 9, findingId: str_repeat('9', 19), completed: true);
        $check($emptyPage->isEmpty() && ! $emptyPage->allAssigned && $emptyPage->awaitingScan === 0
            && $emptyPage->getPageName() === 'sourceReplacementPage' && $emptyPage->currentPage() === 1
            && $emptyCompleted->isEmpty() && $emptyCompleted->getPageName() === 'completedPage' && $emptyCompleted->currentPage() === 1,
            'Invalid IDs must preserve empty page metadata');
        $checkReads(0, 0);
        $check($listCount(false) === 0, 'Completed keys stay outside source replacements');
        $checkReads(1, 4);
        WorkListStatement::$planReads = WorkListStatement::$snapshotReads = 0;
        $filteredPage = fn () => $lists->sourceReplacementPage('fixture.php', 99, findingId: (string) $doneFinding,
            keyId: (string) $done['key'], completed: true, target: 'de', translationSearch: 'fertig');
        $check($filteredPage()->items() === [$filtered], 'Combined filters and page clamping preserve the matching locale');
        $checkReads(1, 4);
        foreach ([
            'missing' => 'DELETE FROM translation_workbench_publication_contexts',
            'invalid' => "UPDATE translation_workbench_publication_contexts SET items='{}'",
            'unavailable' => 'ALTER TABLE translation_workbench_publication_contexts RENAME TO unavailable_contexts',
        ] as $case => $change) {
            $db->beginTransaction();
            try {
                $db->exec($change);
                $check($filteredPage()->items() === [$filtered] && $listCount(false) === 0,
                    'Original publication plans preserve both source lists when contexts are '.$case);
            } finally {
                $db->rollBack();
            }
        }
    } finally {
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
    }
    $check($listCount(true, 'fr') === 0, 'Missing target translation must keep a finding out of Completed');
    $db->beginTransaction();
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
    try {
        $checkConfirmation = static function (bool $fallback) use ($listCount, $check) {
            foreach ([true, false] as $completed) {
                WorkListStatement::$inventoryReads = 0;
                $check($listCount($completed) === (int) $completed, 'Confirmed finding must stay in Completed only');
                $check((WorkListStatement::$inventoryReads > 0) === $fallback,
                    'Both source lists must read scan inventories only when the current hash is unconfirmed');
            }
        };
        $q('DELETE FROM translation_workbench_finding_confirmations WHERE finding_id=?', [$doneFinding]);
        $checkConfirmation(true);
        $q('INSERT INTO translation_workbench_finding_confirmations VALUES (?,1,?,now(),?)',
            [$doneFinding, $scan, hash('sha256', $sourceBytes)]);
        $checkConfirmation(false);
        $q('UPDATE translation_workbench_finding_confirmations SET source_sha256=? WHERE finding_id=?',
            [hash('sha256', 'newer file version'), $doneFinding]);
        $checkConfirmation(true);
    } finally {
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
        $db->rollBack();
    }
    $requiresScan = fn (string $target) => $lists->sourceReplacementPage('', 1, keyId: (string) $done['key'], target: $target, includeAwaitingScan: true)->items()[0]['needs_scan'];
    $selection = fn (string $target) => $lists->sourceReplacementPage('', 1, keyId: (string) $done['key'], target: $target);
    $check($selection('fr')->allAssigned && $selection('fr')->awaitingScan === 0, 'Already confirmed positions do not offer a new scan');
    $check(! $requiresScan('fr'), 'A missing translation does not invalidate scan confirmation');
    file_put_contents($sourceFile, $sourceBytes."\n");
    $check($listCount(false) === 0 && $listCount(true) === 0, 'Awaiting confirmation is separate from both open replacements and completed findings');
    $check($selection('de')->allAssigned && $selection('de')->awaitingScan === 1, 'Offer a scan when all matching positions are assigned and a confirmation is missing');
    $check($findingCount('open', 'de') === 1, 'Pending scan confirmation keeps a finding open');
    $check($requiresScan('de'), 'An already assigned key in a changed file needs scan confirmation');
    file_put_contents($sourceFile, $sourceBytes);

    $englishFile = $dir.'/lang/en/ui.php';
    $englishBytes = file_get_contents($englishFile);
    file_put_contents($englishFile, "<?php return ['button' => ['2fa_done' => 'Changed externally']];");
    $check(! isset($readEvidence()['ui.button.2fa_done']), 'Changed language values cannot confirm a source key');
    file_put_contents($englishFile, $englishBytes);

    $check($work->find($done['key'], 'de')['step'] === 'complete', 'Published languages and scan-confirmed source complete the task');
    $check($work->page('de', 7, '', 1)->total() === 0, 'Completed task must leave In progress');
    $check($editor->inProgressFindingIds([$doneFinding], 'de') === [], 'Completed work loses the scan result badge');
    $check($work->recent('de', 7)[0]['step'] === 'complete', 'Completed task stays in recent work');
    $check($work->find($done['key'], 'fr')['step'] === 'translations', 'An untranslated target language must remain visible');

    foreach (['prepared', 'writing', 'interrupted'] as $state) {
        $db->beginTransaction();
        try {
            $runId = $insertRun([$firstContext], $state, 95);
            $q("INSERT INTO translation_workbench_operations VALUES(?, 'publication_prepare', ?, '{}',now())", [$runId, hash('sha256', $runId)]);
            foreach ([7, 95, null] as $actor) {
                $page = $work->page('de', $actor, '', 1, keyId: (string) $done['key']);
                $check($page->total() === 1 && $page->items()[0]['open_publication'] === $runId
                    && $page->items()[0]['step'] === 'complete', 'An open '.$state.' run must remain visible alongside the completed publication');
            }
            $check($work->page('de', 96, '', 1)->total() === 0, 'An unrelated actor must not inherit personal work');
        } finally {
            $db->rollBack();
        }
    }

    $sourceRun = (string) Str::uuid();
    $sourceFinish = (string) Str::uuid();
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_prepared', ?, ?::jsonb,now())", [
        $sourceRun, str_repeat('c', 64), json_encode(['actor' => 7, 'finish' => $sourceFinish, 'preview' => ['key_id' => $done['key']]]),
    ]);
    $check($work->find($done['key'], 'de')['open_source'] === $sourceRun, 'Open source plan must be resumable');
    $check($work->page('de', 7, '', 1)->total() === 1, 'An open source plan stays visible even if saved records look complete');
    $db->beginTransaction();
    try {
        $sourcePage = $work->page('de', 7, '', 1)->items();
        $check($sourcePage[0]['open_source'] === $sourceRun, 'The list must expose the prepared source run');
        $db->exec('SAVEPOINT source_projection');
        $check($q('UPDATE translation_workbench_prepared_replacements SET run=? WHERE id=?', [(string) Str::uuid(), $sourceRun])->rowCount() === 1,
            'Expected the prepared replacement in the projection');
        $check($work->page('de', 7, '', 1)->items() === $sourcePage, 'An invalid checksum must fall back to the receipt');
        $q('DELETE FROM translation_workbench_prepared_replacements WHERE id=?', [$sourceRun]);
        $check($work->page('de', 7, '', 1)->items() === $sourcePage, 'A missing projection row must fall back to the receipt');
        $db->exec('ALTER TABLE translation_workbench_prepared_replacements RENAME TO unavailable_replacements');
        $check($work->page('de', 7, '', 1)->items() === $sourcePage, 'A missing projection table must preserve the open source run');
        $db->exec('ROLLBACK TO SAVEPOINT source_projection');

        $batch = (string) Str::uuid();
        $batchFinish = (string) Str::uuid();
        $newestFinish = (string) Str::uuid();
        foreach ([[$batchFinish, $batch, 1], [$newestFinish, null, 2]] as [$finish, $batchId, $minutes]) {
            $result = json_encode([
                'actor' => 92, 'batch' => $batchId, 'finish' => $finish, 'preview' => ['key_id' => $done['key']],
            ], JSON_THROW_ON_ERROR);
            $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_prepared', ?, ?::jsonb,
                now() + ? * interval '1 minute')", [
                (string) Str::uuid(), hash('sha256', $result), $result, $minutes,
            ]);
        }
        $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_closed', ?, '{}',now() + interval '3 minutes')",
            [$newestFinish, str_repeat('e', 64)]);
        foreach ([7, 92] as $actor) {
            $personal = $work->recent('de', $actor)[0];
            $check((int) $personal['actor_id'] === $actor && $personal['open_source'] === $batch,
                'Personal activity must retain the latest open batch across users even after a newer run closed');
            $checkTabCounts($actor);
        }
        $check($work->tabCounts('de', 93)['in-progress'] === 0, 'An open batch must not create work for an unrelated user');
        $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_closed', ?, '{}',now() + interval '4 minutes')",
            [$batchFinish, str_repeat('f', 64)]);
        $check($work->recent('de', 92)[0]['open_source'] === $sourceRun,
            'Closing the batch must reveal the older open run of another user');
    } finally {
        $db->rollBack();
    }
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_closed', ?, '{}',now())", [$sourceFinish, str_repeat('d', 64)]);
    $check($work->find($done['key'], 'de')['open_source'] === null, 'Finished source plan must stop being offered');
    $editor->save($doneFinding, $done['key'], $done['link'], 'de', 'Erledigt', $drafts['de']['revision'], 7, 'Change the translation');
    $checkTabCounts(7);
    $changed = $work->tabCounts('de', 7);
    $check($changed['published'] === 2 && $changed['in-progress'] === 1, 'A draft reopens work while both published destinations remain visible');
    $check($listCount(true) === 0 && $listCount(false) === 1, 'An unpublished revision reopens the finding');
    $check($work->find($done['key'], 'de')['step'] === 'translations', 'A changed published translation must reopen work');

    for ($index = 0; $index < 12; $index++) {
        $member = $create(10 + $index);
        $editor->assign($member, 0, null, 7, 'Start another task', 'ui.task.item'.$index);
    }
    $check(count($work->recent('de', 7)) === 5, 'Recent work is limited to five keys');
    $checkTabCounts(7, 'fr');
    $checkWorkLists();
    $checkWorkLists('item', 2);
    $checkWorkLists('no-match', 99);
    $checkWorkLists(findingId: (string) $member);
    $checkWorkLists(keyId: (string) $done['key']);
    $checkWorkLists(keyId: 'invalid');
    $pageOne = $work->page('de', 7, '', 1, 10);
    $pageTwo = $work->page('de', 7, '', 2, 10);
    $check($pageOne->total() === 13 && count($pageTwo->items()) === 3, 'Pagination must cover all unfinished keys');
    $check($work->countOpen('de', 7) === $pageOne->total() && $pageTwo->total() === $pageOne->total(), 'Open count must match both pages');
    $check(array_intersect(array_column($pageOne->items(), 'key_id'), array_column($pageTwo->items(), 'key_id')) === [], 'Pages must not repeat work items');
    $db->beginTransaction();
    try {
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
        WorkListStatement::$workPageSql = null;
        $checkSharedPublications = static function () use ($check) {
            $check(substr_count(WorkListStatement::$workPageSql, 'publication_contexts AS MATERIALIZED') === 1
                && ! str_contains(WorkListStatement::$workPageSql, PublishedWorklist::CURRENT_PUBLICATIONS),
                'Reuse publication contexts for history, current destinations and approvals');
        };
        $shared = $work->page('de', null, 'item', 2, 10);
        $checkSharedPublications();
        $check(str_contains(WorkListStatement::$workPageSql, 'translation_workbench_scan_movements')
            && str_contains(WorkListStatement::$workPageSql, 'translation_workbench_prepared_replacements'),
            'The work page must use both available evidence tables');
        $check(str_contains(WorkListStatement::$workPageSql, 'translation_workbench_publication_actors'),
            'Schema 14 must reuse verified publication actors');
        foreach ([
            "UPDATE translation_workbench_publication_actors SET actor='other'",
            "UPDATE translation_workbench_publication_contexts SET items='{}'",
            'ALTER TABLE translation_workbench_publication_contexts RENAME TO unavailable',
        ] as $damage) {
            $db->exec('SAVEPOINT projection');
            $db->exec($damage);
            $fallback = $work->page('de', 7, '', 1, 10);
            $check($fallback->items() === $pageOne->items() && $fallback->total() === $pageOne->total(),
                'Invalid or missing publication data must preserve the personal page');
            $db->exec('ROLLBACK TO SAVEPOINT projection');
            $db->exec('RELEASE SAVEPOINT projection');
        }
        $db->exec('CREATE TEMP VIEW workbench_generation AS SELECT generation, 5 AS version FROM current_generation_v2.workbench_generation');
        foreach ([$pageOne, $pageTwo] as $page) {
            $legacyPage = $work->page('de', 7, '', $page->currentPage(), 10);
            $check($legacyPage->items() === $page->items() && $legacyPage->total() === $page->total(), 'Personal pages must match schema 5');
        }
        $legacyShared = $work->page('de', null, 'item', 2, 10);
        $checkSharedPublications();
        $check($legacyShared->items() === $shared->items() && $legacyShared->total() === $shared->total(), 'Filtered global work must match schema 5');
        $check(! str_contains(WorkListStatement::$workPageSql, 'translation_workbench_scan_movements')
            && ! str_contains(WorkListStatement::$workPageSql, 'translation_workbench_prepared_replacements'),
            'Schema 5 must read the original receipts');
    } finally {
        $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [PDOStatement::class]);
        $db->rollBack();
    }
    $check($work->page('de', 7, '%', 1)->total() === 0, 'Search wildcards must be literal');
    $check($q('SELECT count(*) FROM public.translation_workbench_findings')->fetchColumn() == 1, 'Legacy table untouched');

    $app->instance('translator', new Translator(new ArrayLoader, 'en'));
    $app['translator']->addLines(['translation-workbench.finding.blade-var.finding_id_reason' => 'Finding #:id: :reason'], 'en');
    $app->instance('files', new Filesystem);
    Facade::setFacadeApplication($app);
    $app->setBasePath($dir);
    $app->useLangPath($dir.'/lang');
    $scanner = $app->make(TranslationWorkbenchScanner::class);
    $source = new SourceReplacementWriter($db, $dir, $dir.'/lang', $scanner);
    $scanWriter = new CompleteRescanWriter($db, $scanner);
    file_put_contents($dir.'/published.php', "<?php __('ui.button.2fa_done');");
    $planForPublishedKey = $scanWriter->prepare(['published.php'], (new GenerationDatabase)->languageEvidence($db));
    $capture = $planForPublishedKey['plan']['files']['published.php']['created'][0] ?? [];
    $check(($capture['suggested_literal'] ?? null) === 'Done'
        && $capture['provenance']['suggested_literal'] === $publishedEvidence['ui.button.2fa_done']['provenance'],
        'A regular scan must capture the verified published value and its file evidence');
    $automatic = new AutomaticWorkflow($db, $lists, $publisher, $source, $scanWriter);
    $app['translator']->addLines([
        'translation-workbench.file.the_file_source_usage_or_scan_changed_review_the_removal_again' => 'The file, source usage, or scan changed. Review the removal again.',
        'translation-workbench.automatic-workflow.save_a_translation_draft_for_locale_first' => 'Save a translation draft for :locale first.',
    ], 'en');
    $missingDraftKey = (int) $lists->inspect($member, 'de')['finding']['key_id'];
    [$missingDraft] = $automatic->selection([$missingDraftKey], 'de', []);
    $check($missingDraft['error'] === 'Save a translation draft for en first.'
        && $missingDraft['missing_draft_finding_id'] === $member && $missingDraft['revisions'] === [],
        'A missing draft must expose the actual finding ID without making the key runnable');
    $db->beginTransaction();
    $originalFiles = [];
    try {
        $q("INSERT INTO published_value_baselines VALUES('verified','backup','[]','{}')");
        foreach (['en' => 'Verified', 'de' => 'Geprüft'] as $locale => $value) {
            $path = "lang/$locale/ui.php";
            $originalFiles[$path] = file_get_contents($dir.'/'.$path);
            $bytes = "<?php return ['button' => ['verified' => '$value']];";
            file_put_contents($dir.'/'.$path, $bytes);
            $q("INSERT INTO published_value_sources VALUES('verified',?,?,?,'ui')", [$path, hash('sha256', $bytes), $locale]);
        }
        $makeVerified = static fn (int $line) => (int) $q("INSERT INTO translation_workbench_findings
            (source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance)
            VALUES(?,?,?,1,?,'Verified','Verified','ui.button.verified','{}') RETURNING id",
            [$file, $scan, $line, "__('Verified')"])->fetchColumn();
        $original = $makeVerified(900);
        $verifiedAssignment = $lists->assign($original, 0, null, 7, 'Assign verified fixture', 'ui.button.verified');
        $key = $verifiedAssignment['key'];
        foreach (['en' => 'Verified', 'de' => 'Geprüft'] as $locale => $value) {
            $q("INSERT INTO published_value_evidence VALUES('verified',?,?,'ui.button.verified',?,'linked',?)",
                ["lang/$locale/ui.php", $locale, $value, $key]);
        }
        $additionalId = $makeVerified(901);
        $preview = $automatic->selection([$key], 'de', []);
        $saved = static fn () => $lists->savedLanguageVariants($key, ['en', 'de']);
        $check(($preview[0]['initial']['locales'] ?? []) === ['en', 'de'] && ! $saved(), 'Verified draft preview is read only');
        file_put_contents($dir.'/'.$path, str_replace('Geprüft', 'Changed', $bytes));
        $check(isset($automatic->selection([$key], 'de', [])[0]['missing_draft_finding_id']), 'A changed file blocks adoption of both languages');
        try {
            $automatic->start((string) Str::uuid(), $preview, 7, false);
            throw new LogicException('Stale preview accepted');
        } catch (RuntimeException $error) {
            $check(! $saved() && str_contains($error->getMessage(), 'language files'), 'Recheck adoption on confirmation');
        }
        file_put_contents($dir.'/'.$path, $bytes);
        $db->exec('SAVEPOINT before_adoption');
        $verifiedRun = (string) Str::uuid();
        $automatic->start($verifiedRun, $preview, 7, false);
        $automatic->start($verifiedRun, $preview, 7, false);
        $check(count($automatic->status($verifiedRun, 7)['selection'][0]['revisions']) === 2 && $saved()['de']['value'] === 'Geprüft',
            'Workflow starts with the verified revisions and supports retry');
        $db->exec('ROLLBACK TO SAVEPOINT before_adoption');
        $selected = [$additionalId => $lists->linkedCandidates('de')[$additionalId]];
        $lists->assignLinkedCandidates($selected, 'de', 7);
        $check(count($saved()) === 2 && $saved()['en']['value'] === 'Verified' && $automatic->selection([$key], 'de', [])[0]['error'] === null,
            'Shared assignment creates both missing drafts for the regular workflow');
        $db->exec('ROLLBACK TO SAVEPOINT before_adoption');
        $lists->saveDrafts($original, $key, $verifiedAssignment['link'], [
            'de' => ['value' => 'Manual', 'revision' => null],
        ], 7, 'Keep manual draft');
        $manual = $saved()['de'];
        $partial = $automatic->selection([$key], 'de', []);
        $check($partial[0]['initial']['locales'] === ['en'], 'Only missing languages are proposed');
        $automatic->start((string) Str::uuid(), $partial, 7, false);
        $check($saved()['de'] === $manual && $saved()['en']['value'] === 'Verified', 'Preserve an existing manual draft');
    } finally {
        $db->rollBack();
        foreach ($originalFiles as $path => $bytes) {
            file_put_contents($dir.'/'.$path, $bytes);
        }
    }
    $automaticDraft = static function (string $leaf, string $literal, string $target) use ($q, $dir, $scan, $lists): array {
        $path = $leaf.'.php';
        $bytes = "<?php\n__('".$literal."');\n";
        file_put_contents($dir.'/'.$path, $bytes);
        $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$path])->fetchColumn();
        $id = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance)
            VALUES(?,?,2,1,?,?,?,?,'{}') RETURNING id", [$file, $scan, "__('".$literal."')", $literal, $literal, 'ui.button.'.$leaf])->fetchColumn();
        $assignment = $lists->assign($id, 0, null, 7, 'Assign automation fixture', 'ui.button.'.$leaf);
        $drafts = $lists->saveDrafts($id, $assignment['key'], $assignment['link'], [
            'en' => ['value' => $literal, 'revision' => null],
            'de' => ['value' => $target, 'revision' => null],
        ], 7, 'Save automation fixture');

        return $assignment + ['finding' => $id, 'path' => $path, 'bytes' => $bytes, 'drafts' => $drafts];
    };
    $stale = $automaticDraft('auto_stale', 'Stale', 'Veraltet');
    $previewOnly = $automaticDraft('2fa_recovery_codes', 'Preview', 'Vorschau');
    $apply = $automaticDraft('auto_apply', 'Apply', 'Anwenden');
    $otherApply = $automaticDraft('2fa_auto_other', 'Other', 'Andere');
    $runId = (string) Str::uuid();
    $selection = $automatic->selection([$stale['key'], $previewOnly['key']], 'de', []);
    $check(array_column($selection, 'finding_count') === [1, 1], 'Automatic selection must expose the existing active finding counts');
    $automatic->start($runId, $selection, 7, false);
    $lists->save($stale['finding'], $stale['key'], $stale['link'], 'de', 'Überholt', $stale['drafts']['de']['revision'], 7, 'Edit after selection');
    $previewRun = $automatic->run($runId, 7);
    $result = $previewRun['outcomes'];
    $check($previewRun['source_scan']['files'] === [], 'Preview-only automation must not run a targeted scan');
    $check($result[$stale['key']]['state'] === 'blocked' && $result[$stale['key']]['stage'] === 'review', 'An edited draft must block only its own entry');
    $check(($result[$previewOnly['key']]['preview'] ?? false) === true, 'A valid automatic entry must reach the replacement preview: '.json_encode($result));
    $check(file_get_contents($dir.'/'.$previewOnly['path']) === $previewOnly['bytes'], 'Preview mode must leave the source unchanged');
    $automaticValues = require $dir.'/lang/de/ui.php';
    $check($automaticValues['button']['2fa_recovery_codes'] === 'Vorschau', 'The automatic run must publish a digit-leading string key');
    $automaticReviewReason = 'Automatically approved saved revision (automatic workflow '.$runId.', key #'.$previewOnly['key'].').';
    $check((int) $q("SELECT count(*) FROM translation_workbench_events WHERE event_type='revision_approved' AND reason=?",
        [$automaticReviewReason])->fetchColumn() > 0, 'Automatic approval reasons must remain in the audit history');
    $reviewReasons = $lists->workflowReasons('review');
    $check(in_array('Approve both languages', $reviewReasons, true) && ! in_array($automaticReviewReason, $reviewReasons, true),
        'Reusable review reasons must retain manual approvals and exclude automatic approvals');
    $automaticPublicationReason = 'Automatically published approved revisions (automatic workflow '.$runId.', key #'.$previewOnly['key'].').';
    $check((int) $q("SELECT count(*) FROM translation_workbench_publication_runs WHERE plan::jsonb->>'reason'=?",
        [$automaticPublicationReason])->fetchColumn() === 1, 'Automatic publication reasons must remain in the publication history');
    $publicationReasons = $lists->workflowReasons('publication');
    $check(in_array('Publish both languages', $publicationReasons, true) && ! in_array($automaticPublicationReason, $publicationReasons, true),
        'Reusable publication reasons must retain manual reasons and exclude automatic publications');
    $reasons = $q("SELECT reason FROM translation_workbench_events WHERE actor_id=7 AND reason LIKE ? AND event_type IN ('revision_submitted','revision_approved','revisions_published')", ['%'.$runId.'%'])->fetchAll(PDO::FETCH_COLUMN);
    $check(count($reasons) === 5, 'Automatic reasons must be recorded for both submissions, approvals and the publication');
    $automatic->run($runId, 7);
    $check((int) $q("SELECT count(*) FROM translation_workbench_events WHERE details->>'run'=? AND details->>'key'=?",
        [$runId, (string) $previewOnly['key']])->fetchColumn() === 1, 'Retry must skip completed entries');

    $runId = (string) Str::uuid();
    $selection = $automatic->selection([$apply['key'], $otherApply['key']], 'de', []);
    $automatic->start($runId, $selection, 7, true);
    file_put_contents($dir.'/'.$apply['path'], str_replace('Apply', 'Changed', $apply['bytes']));
    $firstAttempt = $automatic->run($runId, 7);
    $result = $firstAttempt['outcomes'][$apply['key']];
    $check($result['state'] === 'blocked' && $result['stage'] === 'source', 'A changed source file must block replacement after publication: '.json_encode($result));
    $check(array_keys($firstAttempt['source_scan']['files']) === [$otherApply['path']]
        && $firstAttempt['source_scan']['files'][$otherApply['path']]['state'] === 'confirmed',
        'A blocked replacement must not prevent confirmation of a file written by another item');
    $check(str_contains(file_get_contents($dir.'/'.$otherApply['path']), "__('ui.button.2fa_auto_other')"),
        'The automatic workflow must replace source with a digit-leading string key');
    file_put_contents($dir.'/'.$apply['path'], $apply['bytes']);
    $targetFile = $dir.'/lang/de/ui.php';
    $targetBytes = file_get_contents($targetFile);
    file_put_contents($targetFile, str_replace('Anwenden', 'Extern geändert', $targetBytes));
    $result = $automatic->run($runId, 7)['outcomes'][$apply['key']];
    $check($result['state'] === 'blocked' && $result['stage'] === 'publication'
        && file_get_contents($dir.'/'.$apply['path']) === $apply['bytes'], 'An externally changed language file must block source writing');
    file_put_contents($targetFile, $targetBytes);
    $result = $automatic->run($runId, 7)['outcomes'][$apply['key']];
    $check($result['state'] === 'complete' && str_contains(file_get_contents($dir.'/'.$apply['path']), "__('ui.button.auto_apply')"),
        'Retry must continue at source replacement after the conflict is removed: '.json_encode($result));
    $statusAfterScan = $automatic->status($runId, 7);
    $scanFiles = $statusAfterScan['source_scan']['files'];
    $check(array_keys($scanFiles) === [$otherApply['path'], $apply['path']]
        && array_column($scanFiles, 'state') === ['confirmed', 'confirmed'],
        'Automatic replacement must confirm only its written files: '.json_encode($scanFiles));
    $check($work->find($apply['key'], 'de')['step'] === 'complete', 'The scoped scan must complete the work item');
    $check((int) $q("SELECT count(*) FROM translation_workbench_events WHERE event_type='revisions_published' AND reason LIKE ?",
        ['%'.$runId.'%'])->fetchColumn() === 2, 'Retry must not repeat completed publication');
    $check($statusAfterScan['outcomes'][$apply['key']]['source_replaced'] === true, 'The result must identify completed source writes');
    $scoped = $q("SELECT o.id,o.completed_at,s.scope_snapshot FROM translation_workbench_operations o
        JOIN translation_workbench_scan_runs s ON s.id=o.id
        WHERE o.kind='automatic_source_confirmation' AND o.result->>'workflow'=? ORDER BY o.completed_at DESC LIMIT 1", [$runId])->fetch(PDO::FETCH_ASSOC);
    $check($statusAfterScan['last_executed_at'] === $scoped['completed_at'], 'The displayed execution time must include the scoped scan');
    $scope = json_decode($scoped['scope_snapshot'], true, flags: JSON_THROW_ON_ERROR);
    $check(array_keys($scope['inventory']['hashes']) === [$apply['path']] && $scope['workflow'] === $runId,
        'The saved inventory must identify the exact scope and the originating automation');
    $automatic->run($runId, 7);
    $check((int) $q("SELECT count(*) FROM translation_workbench_operations
        WHERE kind='automatic_source_confirmation' AND result->>'workflow'=?", [$runId])->fetchColumn() === 2,
        'Resuming an already confirmed scope must not add a duplicate scan');
    $scanStatuses = fn () => $lists->sourceScanStatusForKeys([$apply['key'], $previewOnly['key']]);
    $check($scanStatuses() === [$apply['key'] => 'confirmed', $previewOnly['key'] => 'needs_review'],
        'The automatic scan confirms the source write, but the preview has not replaced anything');
    $bytes = file_get_contents($dir.'/'.$apply['path']);
    file_put_contents($dir.'/'.$apply['path'], "\n", FILE_APPEND);
    $check($scanStatuses()[$apply['key']] === 'awaiting_scan', 'Evidence for older source bytes must not keep the key confirmed');
    $changedRun = (string) Str::uuid();
    $scanWriter->confirmAutomaticSource($changedRun, [$apply['path'] => hash('sha256', $bytes)], 7);
    $changed = $scanWriter->automaticConfirmationStatus($changedRun, [$apply['path'] => hash('sha256', $bytes)]);
    $check($changed['files'][$apply['path']]['state'] === 'blocked' && $scanStatuses()[$apply['key']] === 'awaiting_scan',
        'A subsequent file edit must be reported and must not be confirmed automatically');
    $appliedFinding = $lists->workflowFindingForKey($apply['key']);
    $openFinding = fn () => $lists->page('', (string) $appliedFinding, 'open', 1, target: 'de')->total();
    $check($openFinding() === 1, 'Open Findings must include the occurrence while the edited bytes are unconfirmed');
    $newScan = (string) Str::uuid();
    $hash = hash_file('sha256', $dir.'/'.$apply['path']);
    $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed',?::jsonb,now())", [$newScan, json_encode([
        'mode' => 'generation_rescan', 'inventory' => ['hashes' => [$apply['path'] => $hash]],
    ])]);
    $check($scanStatuses()[$apply['key']] === 'awaiting_scan', 'A saved scan that did not confirm this finding must not update the result');
    $q('INSERT INTO translation_workbench_scan_findings VALUES(?,?)', [$newScan, $appliedFinding]);
    $check($scanStatuses()[$apply['key']] === 'confirmed', 'Saved matching evidence must replace the scan reminder');
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, '{}',now())", [$newScan, str_repeat('c', 64)]);
    $check($openFinding() === 0, 'Open Findings must use the current confirmation for matching bytes');
    file_put_contents($dir.'/'.$apply['path'], $bytes);
    $check($openFinding() === 0, 'Open Findings must retain the previous confirmation when the file is reverted');
    file_put_contents($dir.'/'.$apply['path'], $bytes."\n");
    $check($automatic->status($runId, 7)['last_executed_at'] === $statusAfterScan['last_executed_at'],
        'A later scan must not change the timestamp of the automatic workflow');
    file_put_contents($dir.'/'.$apply['path'], "\n", FILE_APPEND);
    $check($scanStatuses()[$apply['key']] === 'awaiting_scan', 'Evidence for older source bytes must not keep the key confirmed');
    $bytes = file_get_contents($dir.'/'.$apply['path']);
    file_put_contents($dir.'/'.$apply['path'], str_replace("<?php\n", "<?php\n\n", $bytes));
    $check($scanStatuses()[$apply['key']] === 'source_changed', 'A moved occurrence must be distinguished from unconfirmed bytes');

    $manualReason = 'Replace the captured literal with its approved translation key.';
    $manualFindings = [$previewOnly['finding']];
    $manualPreview = $source->previewBatch($previewOnly['key'], $manualFindings);
    $source->prepareBatch($previewOnly['key'], $manualFindings, $manualPreview['fingerprint'], 7, $manualReason);
    $check($lists->workflowReasons('source') === [$manualReason],
        'The manual reason list must exclude automatic source batches while retaining manual batches');
    $check((int) $q("SELECT count(*) FROM translation_workbench_events
        WHERE event_type='source_rewrite_reconciled' AND reason LIKE ?", ['%'.$runId.'%'])->fetchColumn() === 2,
        'Both automatic source reasons must remain in the audit history');

    $sharedPath = 'automatic-shared.php';
    $sharedBytes = "<?php\n__('A\ncontinued'); __('B'); __('C');\n__('A\ncontinued'); __('B'); __('C');\n";
    file_put_contents($dir.'/'.$sharedPath, $sharedBytes);
    $sharedFile = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$sharedPath])->fetchColumn();
    $sharedKeys = [];
    $capture = new CopiedSourceCapture;
    foreach ($scanner->scanSource($sharedPath, $sharedBytes) as $call) {
        $captured = $capture->capture($call, $sharedBytes, hash('sha256', $sharedBytes), []);
        $literal = $captured['raw_literal'];
        $symbol = $literal[0];
        $name = 'ui.button.automatic_shared_'.strtolower($symbol);
        $finding = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance)
            VALUES(?,?,?,?,?,?,?,?,'{}') RETURNING id",
            [$sharedFile, $scan, $captured['source_line'], $captured['source_column'], $captured['raw_expression'], $captured['raw_source_code_literal'], $literal, $name])->fetchColumn();
        $existingKey = $sharedKeys[$symbol] ?? null;
        $assignment = $lists->assign($finding, $existingKey ?? 0, null, 7, 'Assign shared fixture', $existingKey === null ? $name : null);
        if ($existingKey === null) {
            $sharedKeys[$symbol] = $assignment['key'];
            $lists->saveDrafts($finding, $assignment['key'], $assignment['link'], [
                'en' => ['value' => $literal, 'revision' => null],
                'de' => ['value' => $literal, 'revision' => null],
            ], 7, 'Save shared fixture');
        }
    }
    $db->beginTransaction();
    try {
        $addCandidate = static fn (int $line, string $text, ?string $expression = null, ?int $fileId = null) => (int) $q("INSERT INTO translation_workbench_findings
            (source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance)
            VALUES(?,?,?,1,?,?,?,'ui.button.example','{}') RETURNING id",
            [$fileId ?? $sharedFile, $scan, $line, $expression ?? "__('$text')", $text, $text])->fetchColumn();
        $newB = $addCandidate(30, 'B');
        $newC = $addCandidate(31, 'C');
        $otherB = $addCandidate(32, 'B');
        $unlinked = $addCandidate(33, 'Unmatched literal');
        $fixedB = $addCandidate(34, 'B', "__('B', locale: 'en')");
        $check(! isset($lists->linkedCandidates('de')[$fixedB]), 'No automatic assignment across locale arguments');
        $fixedPeer = $addCandidate(35, 'B', "__('B', locale: 'en')");
        $lists->assign($fixedPeer, $sharedKeys['B'], null, 7, 'Existing fixed locale');
        $rows = $lists->linkedCandidates('de');
        $check($rows[$newB]['linked'] === 2 && $rows[$newB]['key_id'] === $sharedKeys['B']
            && ! isset($rows[$unlinked]) && ! isset($rows[$finding]), 'Show only unassigned findings with a unique linked key');
        $check($rows[$fixedB]['linked'] === 1 && $rows[$fixedB]['expression_group'] !== $rows[$newB]['expression_group'],
            'Count each expression group separately even when both use the same key');
        $details = $lists->linkedCandidateDetails($sharedKeys['B'], $rows[$newB]['full_name'], 'de', [$newB]);
        $check(count($details['linked']) === 2 && $details['source'] === 'B' && $details['target'] === 'B'
            && $details['linked'][0]['path'] === $sharedPath, 'Load existing translations and linked occurrences separately');
        $check(! isset($lists->linkedCandidates('fr')[$newB]), 'Require a translation in the target language');
        $selected = [$newC => $rows[$newC], $newB => $rows[$newB]];
        $db->exec('SAVEPOINT before_areas');
        $root = 'packages/gunreip/laravel-translation-workbench/';
        $example = $root.'resources/views/pages/tw-graph/samples/documentation/area.blade.php';
        $exampleFile = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$example])->fetchColumn();
        $exampleB = $addCandidate(1, 'B', fileId: $exampleFile);
        $peerB = $addCandidate(2, 'B', fileId: $exampleFile);
        $areaRows = $lists->linkedCandidates('de', 'examples');
        $check(isset($areaRows[$exampleB], $areaRows[$peerB]) && ! isset($areaRows[$newC])
            && ! isset($lists->linkedCandidates('de', 'exclude_examples')[$exampleB]), 'Only offer matching additional findings inside the area');
        $check($lists->page('area.blade.php', '', 'shared_candidates', 1, sourceArea: 'examples')->total() === 2,
            'Combine path search, shared candidates and area');
        $compact = $lists->page('', '', 'active_compact', 1, sourceArea: 'examples');
        $check($compact->total() === 1 && $compact->items()[0]['compact_count'] === 2,
            'Compact count excludes linked peers outside the area');
        try {
            $lists->assignLinkedCandidates([$exampleB => $areaRows[$exampleB], $newC => $rows[$newC]], 'de', 7, 'examples');
            throw new LogicException('A selection outside the area must fail');
        } catch (RuntimeException $error) {
            $check(str_contains($error->getMessage(), 'shared candidates changed') && $lists->shortTrackFindingIsOpen($newC),
                'Reject a mixed-area selection before replacing sources');
        }
        $db->exec('SAVEPOINT before_area_conflict');
        $lists->assign($otherB, $sharedKeys['C'], null, 7, 'Conflicting key in another area');
        $check(! isset($lists->linkedCandidates('de', 'examples')[$exampleB]), 'A hidden key must still block ambiguous assignments');
        $db->exec('ROLLBACK TO SAVEPOINT before_area_conflict');
        $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='Archived fixture' WHERE id=?", [$peerB]);
        $check($lists->page('', '', 'obsolete', 1, sourceArea: 'examples')->total() === 1
            && $lists->page('', '', 'all', 1, includeArchived: false, sourceArea: 'examples')->total() === 1,
            'Area and archive filters use the same path');
        foreach (['src/Support/TwGraph/Example.php' => 'graph', 'resources/views/pages/tw-graph/diagnostics.blade.php' => 'graph',
            'resources/views/livewire/raw-data/timeline-chains/graph-preview/a.blade.php' => 'graph',
            'src/Generation/Example.php' => 'workbench', 'resources/views/pages/tw-graph/samples-extra/a.php' => 'graph'] as $path => $expected) {
            $source = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$root.$path])->fetchColumn();
            $areaId = $addCandidate(1, 'Area test', fileId: $source);
            foreach (['app', 'workbench', 'graph', 'examples'] as $area) {
                $check($lists->page('', (string) $areaId, 'active', 1, unassignedOnly: true, sourceArea: $area)->total() === (int) ($expected === $area),
                    "Exact source area for $path in $area");
            }
        }
        $db->exec('ROLLBACK TO SAVEPOINT before_areas');
        $db->exec('SAVEPOINT before_conflict');
        $lists->assign($otherB, $sharedKeys['C'], null, 7, 'Introduce a conflicting key');
        $check(! isset($lists->linkedCandidates('de')[$newB]), 'Exclude ambiguous keys');
        try {
            $lists->assignLinkedCandidates($selected, 'de', 7);
            throw new LogicException('A stale selection must fail');
        } catch (RuntimeException $error) {
            $check(str_contains($error->getMessage(), 'shared candidates changed') && $lists->shortTrackFindingIsOpen($newC),
                'A stale candidate must roll back the entire selection');
        }
        $db->exec('ROLLBACK TO SAVEPOINT before_conflict');
        $check($lists->assignLinkedCandidates($selected, 'de', 7) === 2, 'Assign multiple different keys together');
        $after = $lists->sharedSummaries([$newB, $newC, $otherB]);
        $check($after[$newB]['key_id'] === $sharedKeys['B'] && $after[$newC]['key_id'] === $sharedKeys['C']
            && $after[$otherB]['key_id'] === null && $lists->sharedAssignmentReason($newB) === GenerationEditor::linkedCandidateReason(),
            'Preserve unchecked rows and record the reason for the assigned keys');
    } finally {
        $db->rollBack();
    }
    $sharedRun = (string) Str::uuid();
    $separateRun = (string) Str::uuid();
    $automatic->start($separateRun, $automatic->selection([$sharedKeys['C']], 'de', []), 7, true);
    $sharedSelection = $automatic->selection([$sharedKeys['A'], $sharedKeys['B']], 'de', []);
    $check(array_column($sharedSelection, 'finding_count') === [2, 2], 'Each shared key must have two occurrences in the same file');
    $automatic->start($sharedRun, $sharedSelection, 7, true);
    $sharedResult = $automatic->run($sharedRun, 7);
    $check(array_column($sharedResult['outcomes'], 'state') === ['complete', 'complete'],
        'The second key must accept positions shifted by the first key in the same run: '.json_encode($sharedResult['outcomes']));
    $check(file_get_contents($dir.'/'.$sharedPath) === strtr($sharedBytes, [
        "'A\ncontinued'" => "'ui.button.automatic_shared_a'", "'B'" => "'ui.button.automatic_shared_b'",
    ]), 'The four selected occurrences must be replaced with their own key');
    $check(($sharedResult['source_scan']['files'][$sharedPath]['state'] ?? null) === 'confirmed'
        && $work->find($sharedKeys['A'], 'de')['step'] === 'complete'
        && $work->find($sharedKeys['B'], 'de')['step'] === 'complete',
        'The final file snapshot must confirm both shared keys');
    $separateOutcome = $automatic->run($separateRun, 7)['outcomes'][$sharedKeys['C']];
    $check($separateOutcome['state'] === 'blocked' && $separateOutcome['stage'] === 'review',
        'Position changes from a different workflow must require a fresh selection');

    $reviewedKeys = [$sharedKeys['A'], $sharedKeys['B']];
    $reviewFinding = $lists->workflowFindingForKey($sharedKeys['B']);
    $checkStates = static function (array $ids) use ($lists, $check): array {
        $states = $lists->workflowStates($ids, includePending: false);
        $check($states === $lists->workflowStates($ids), 'Scoped and full approvals must agree without pending submissions');

        return $states;
    };
    $sharedStates = static fn () => array_column($checkStates([$reviewFinding])[$reviewFinding], 'state', 'locale');
    $check($sharedStates() === ['de' => 'published', 'en' => 'published'], 'Both locales must follow replacements outside the requested finding');

    $db->beginTransaction();
    $sibling = (int) $q('SELECT finding_id FROM translation_workbench_key_findings WHERE key_id=? AND finding_id<>? AND valid_to IS NULL',
        [$sharedKeys['B'], $reviewFinding])->fetchColumn();
    $q("UPDATE translation_workbench_findings SET status='obsolete', retired_at=now(), retired_reason='Absent from completed scan inventory' WHERE id=?", [$sibling]);
    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$sibling]);
    $check($sharedStates() === ['de' => 'draft', 'en' => 'draft'], 'A missing sibling requires removal evidence');
    $receipt(['removed' => [$sibling]]);
    $check($sharedStates() === ['de' => 'published', 'en' => 'published'], 'Confirmed removal must preserve both approvals');
    $db->rollBack();

    $revision = (int) array_column($lists->workflowStates([$reviewFinding])[$reviewFinding], 'revision', 'locale')['de'];
    $snapshot = RevisionReviewContext::snapshot($db, $revision);
    $lists->review($revision, $snapshot['fingerprint'], false, 7, 'Explicitly revoke the approval');
    foreach (['A' => "A\ncontinued", 'B' => 'B'] as $symbol => $literal) {
        $path = 'automatic-new-usage-'.strtolower($symbol).'.php';
        $expression = "__('".$literal."')";
        file_put_contents($dir.'/'.$path, "<?php\n".$expression.";\n");
        $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$path])->fetchColumn();
        $finding = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance)
            VALUES(?,?,2,1,?,?,?,?,'{}') RETURNING id",
            [$file, $scan, $expression, $literal, $literal, 'ui.button.automatic_shared_'.strtolower($symbol)])->fetchColumn();
        $lists->assign($finding, $sharedKeys[$symbol], null, 7, 'Add a usage after publication');
    }
    $checkStates([$lists->workflowFindingForKey($sharedKeys['A']), $reviewFinding]);
    $checkTabCounts(null);
    $check($sharedStates() === ['de' => 'draft', 'en' => 'published'], 'Only the revoked locale loses approval after adding a usage');
    $check($work->find($sharedKeys['A'], 'de')['step'] === 'source', 'Published translations only need source replacement for additional usages');
    $check($work->find($sharedKeys['B'], 'de')['step'] === 'translations', 'A revoked approval cannot cover additional usages');
    $reviewsBefore = $q('SELECT count(*) FROM translation_workbench_reviews')->fetchColumn();
    $reviewRun = (string) Str::uuid();
    $automatic->start($reviewRun, $automatic->selection($reviewedKeys, 'de', []), 7, true);
    $targetBytes = file_get_contents($targetFile);
    file_put_contents($targetFile, "<?php return [];\n");
    try {
        $changedPublication = $automatic->run($reviewRun, 7)['outcomes'][$sharedKeys['A']];
        $check($changedPublication['state'] === 'blocked' && $changedPublication['stage'] === 'publication',
            'An altered language file must block source replacement');
    } finally {
        file_put_contents($targetFile, $targetBytes);
    }
    $reviewResult = $automatic->run($reviewRun, 7)['outcomes'];
    $check($reviewResult[$sharedKeys['A']]['state'] === 'complete' && $work->find($sharedKeys['A'], 'de')['step'] === 'complete',
        'An unchanged published revision must cover its new usages: '.json_encode($reviewResult));
    $check($reviewsBefore === $q('SELECT count(*) FROM translation_workbench_reviews')->fetchColumn(),
        'Additional usages must not trigger a repeat review');
    $check($reviewResult[$sharedKeys['B']]['state'] === 'blocked' && $reviewResult[$sharedKeys['B']]['stage'] === 'review',
        'An explicit revocation still requires manual review');
    $check((int) $q("SELECT count(*) FROM translation_workbench_events WHERE event_type='revisions_published' AND reason LIKE ?",
        ['%'.$reviewRun.'%'])->fetchColumn() === 0, 'Adding usages to an unchanged published revision must not republish it');

    $freshness = new class extends ScanResultFreshness
    {
        public bool $reusable = true;

        public function inspect(): array
        {
            return ['run' => 'scan-fixture', 'completed_at' => '2026-12-05 06:15:00+00', 'reusable' => $this->reusable,
                'reason' => 'Scan expired'];
        }
    };
    $app->instance(ScanResultFreshness::class, $freshness);
    $legacy = "<?php return ['example' => 'Example'];";
    $legacyPath = $dir.'/lang/en/legacy.php';
    file_put_contents($legacyPath, $legacy);
    file_put_contents($dir.'/lang/de/legacy.php', $legacy);
    $review = $publisher->reviewLanguageFileRemoval('en/legacy.php');
    $check($review['ready'] && $review['keys'] === ['legacy.example'], 'Review must read only the selected legacy file');
    $rejectRemoval = static function (callable $remove) use ($check, $legacyPath, $legacy): void {
        try {
            $remove();
        } catch (RuntimeException $error) {
            $check(str_contains($error->getMessage(), 'Review the removal again') && file_get_contents($legacyPath) === $legacy,
                'A stale or newly used language file must be preserved');

            return;
        }
        throw new RuntimeException('An unsafe language file removal was accepted');
    };
    $operation = (string) Str::uuid();
    $remove = fn () => $publisher->removeLanguageFile($operation, 'en/legacy.php', $review['sha256'], $review['scan'], 7, 'Migration verified', 'en');
    $freshness->reusable = false;
    $rejectRemoval($remove);
    $freshness->reusable = true;
    $usage = $create(900, 'legacy.example');
    $rejectRemoval($remove);
    $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='Fixture' WHERE id=?", [$usage]);
    $removed = $remove();
    $check($removed['archive'] === '.removed/.workbench-removed-'.$operation.'.bak'
        && ! file_exists($legacyPath) && file_get_contents($dir.'/lang/'.$removed['archive']) === $legacy
        && file_get_contents($dir.'/lang/de/legacy.php') === $legacy, 'Remove one locale and keep an exact recovery copy');
    $check($remove() == $removed && $q("SELECT count(*) FROM translation_workbench_operations
        WHERE id=? AND kind='language_file_removed' AND result->>'reason'='Migration verified' AND result->>'reason_locale'='en'", [$operation])->fetchColumn() === 1,
        'An identical retry returns the original audited removal with the reason language');

    $legacyOperation = (string) Str::uuid();
    $legacyArchive = 'de/.workbench-removed-'.$legacyOperation.'.bak';
    rename($dir.'/lang/de/legacy.php', $dir.'/lang/'.$legacyArchive);
    $recovered = $publisher->removeLanguageFile($legacyOperation, 'de/legacy.php', $review['sha256'], $review['scan'], 7, 'Migration verified');
    $check($recovered['archive'] === $legacyArchive && file_get_contents($dir.'/lang/'.$legacyArchive) === $legacy,
        'An interrupted removal can still be recovered from its original backup location');

    $cleanupPath = $dir.'/lang/en/cleanup.php';
    $cleanup = "<?php return ['obsolete' => 'Old', 'group' => ['obsolete' => 'Old nested', 'keep' => 'Keep']];";
    file_put_contents($cleanupPath, $cleanup);
    file_put_contents($dir.'/lang/de/cleanup.php', $cleanup);
    $entryKeys = ['cleanup.obsolete', 'cleanup.group.obsolete'];
    $entryReview = $publisher->reviewLanguageEntryRemoval('en/cleanup.php', $entryKeys);
    $check($entryReview['ready'] && array_column($entryReview['entries'], 'value') === ['Old', 'Old nested']
        && file_get_contents($cleanupPath) === $cleanup, 'Entry preview shows exact values without writing');
    $entryOperation = (string) Str::uuid();
    $removeEntries = fn () => $publisher->removeLanguageEntries($entryOperation, 'en/cleanup.php', $entryKeys,
        $entryReview['sha256'], $entryReview['scan'], 7, 'Unused entries verified', 'en');
    $rejectEntries = static function (string $message) use ($check, $removeEntries, $cleanupPath, $cleanup): void {
        try {
            $removeEntries();
        } catch (RuntimeException $error) {
            $check(str_contains($error->getMessage(), $message) && file_get_contents($cleanupPath) === $cleanup, 'Unsafe entry removal: '.$error->getMessage());

            return;
        }
        throw new RuntimeException('An unsafe entry removal was accepted');
    };
    $freshness->reusable = false;
    $rejectEntries('Scan expired');
    $freshness->reusable = true;
    $branchUsage = $create(901, 'cleanup.group');
    $rejectEntries('still has active source usage');
    $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='Fixture' WHERE id=?", [$branchUsage]);
    $removedEntries = $removeEntries();
    $tree = (new BaselineValueReader)->treeFromBytes(file_get_contents($cleanupPath), true);
    $check($tree === ['group' => ['keep' => 'Keep']]
        && file_get_contents($dir.'/lang/'.$removedEntries['archive']) === $cleanup
        && file_get_contents($dir.'/lang/de/cleanup.php') === $cleanup, 'Entry removal preserves siblings, the other locale and the original backup');
    $check($removeEntries() == $removedEntries && (int) $q("SELECT count(*) FROM translation_workbench_operations
        WHERE id=? AND kind='language_entries_removed' AND result->>'reason'='Unused entries verified'", [$entryOperation])->fetchColumn() === 1,
        'Retry returns the original audited entry removal');
    $archive = (new GenerationEditor($db, $dir, $dir.'/lang'))->languageFileArchive();
    $archiveRecords = $archive->records();
    $check($archive->status($archiveRecords[$operation]) === 'verified'
        && $archive->status($archiveRecords[$legacyOperation]) === 'verified'
        && $archive->detail($archiveRecords[$operation], 'comparison')['state'] === 'active_missing',
        'Archive reads whole-file removal receipts and exact legacy backup locations');
    $check($archive->detail($archiveRecords[$entryOperation], 'removed')['rows'] === $removedEntries['entries']
        && array_column($archive->detail($archiveRecords[$entryOperation], 'comparison')['rows'], 'key') === ['cleanup.group.obsolete', 'cleanup.obsolete'],
        'Archive compares the recorded before snapshot against the current language file');

    $large = $automaticDraft('auto_large', 'Shared label', 'Gemeinsame Beschriftung');
    for ($i = 0; $i < 24; $i++) {
        $relative = "auto-large-$i.blade.php";
        $count = $i < 11 ? 16 : 15;
        $call = "__('Shared label')";
        file_put_contents($dir.'/'.$relative, str_repeat('{{ '.$call." }}\n", $count));
        $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$relative])->fetchColumn();
        $q("WITH captures AS (
            INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,
                raw_source_code_literal,raw_literal,suggested_key,provenance)
            SELECT ?,?,line,4,?,'Shared label','Shared label','ui.button.auto_large','{}'
            FROM generate_series(1, ?::integer) line RETURNING id
        ) INSERT INTO translation_workbench_key_findings(finding_id,key_id) SELECT id,? FROM captures",
            [$file, $scan, $call, $count, $large['key']]);
    }
    $largeRun = (string) Str::uuid();
    $largeSelection = $automatic->selection([$large['key']], 'de', []);
    $check($largeSelection[0]['finding_count'] === 372, 'The fixture must cover all 372 findings of the shared key');
    $automatic->start($largeRun, $largeSelection, 7, true);
    $largeResult = $automatic->run($largeRun, 7);
    $check($largeResult['outcomes'][$large['key']]['state'] === 'complete'
        && count($largeResult['source_scan']['files']) === 25
        && array_unique(array_column($largeResult['source_scan']['files'], 'state')) === ['confirmed'],
        'Publication, source replacement and confirmation must complete for the 372-finding batch');

    $ready = $automaticDraft('linked_ready', 'Linked ready', 'Bereit');
    $draft = $automaticDraft('linked_draft', 'Linked draft', 'Entwurf');
    $publish = (string) Str::uuid();
    $automatic->start($publish, $automatic->selection([$ready['key']], 'de', []), 7, false);
    $automatic->run($publish, 7);
    $beforeReviews = $q('SELECT count(*) FROM translation_workbench_reviews')->fetchColumn();
    $beforePublications = $q('SELECT count(*) FROM translation_workbench_publication_runs')->fetchColumn();
    $additional = [];
    foreach (['Linked ready', 'Linked draft', 'Linked ready', 'Linked ready'] as $index => $literal) {
        $path = $index === 3 ? $example : "linked-$index.php";
        if (! is_dir(dirname($dir.'/'.$path))) {
            mkdir(dirname($dir.'/'.$path), 0700, true);
        }
        file_put_contents($dir.'/'.$path, "<?php\n__('$literal');\n");
        $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$path])->fetchColumn();
        $additional[] = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance)
            VALUES(?,?,2,1,?,?,?,'ui.button.example','{}') RETURNING id", [$file, $scan, "__('$literal')", $literal, $literal])->fetchColumn();
    }
    $offered = array_intersect_key($lists->linkedCandidates('de', 'app'), array_flip($additional));
    $check(count($offered) === 3 && ! isset($offered[$additional[3]]), 'Exclude the example from the automatic workflow');
    $selected = array_intersect_key($offered, array_flip(array_slice($additional, 0, 2)));
    $check($lists->assignLinkedCandidates($selected, 'de', 7, 'app') === 2, 'Link both selected occurrences');
    $linkedRun = $automatic->startLinkedSource($selected, 'de', 7);
    $linkedResult = $automatic->run($linkedRun, 7);
    $check(($linkedResult['source_scan']['files']['linked-0.php']['state'] ?? null) === 'confirmed'
        && file_get_contents($dir.'/linked-0.php') === "<?php\n__('ui.button.linked_ready');\n",
        'Replace and confirm the newly assigned occurrence: '.json_encode($linkedResult['outcomes']));
    $check(file_get_contents($dir.'/'.$ready['path']) === $ready['bytes'] && file_get_contents($dir.'/linked-2.php') === $ready['bytes']
        && file_get_contents($dir.'/'.$example) === $ready['bytes'] && $lists->shortTrackFindingIsOpen($additional[3]),
        'Leave the previously assigned and unchecked occurrences alone');
    $check($linkedResult['outcomes'][$draft['key']]['state'] === 'blocked'
        && $lists->sharedSummaries([$additional[1]])[$additional[1]]['key_id'] === $draft['key']
        && file_get_contents($dir.'/linked-1.php') === $draft['bytes'], 'Keep the assignment without replacing unpublished translations');
    $check($beforeReviews === $q('SELECT count(*) FROM translation_workbench_reviews')->fetchColumn()
        && $beforePublications === $q('SELECT count(*) FROM translation_workbench_publication_runs')->fetchColumn(),
        'Linking must never approve or publish translations');

    $chunkKeys = [];
    foreach (range(1, 5) as $index) {
        $chunkKeys[] = $automaticDraft('chunk_'.$index, 'Chunk '.$index, 'Teil '.$index)['key'];
    }
    $chunkId = (string) Str::uuid();
    $chunkSelection = $automatic->selection($chunkKeys, 'de', []);
    $check(array_column($chunkSelection, 'source_pending') === [1, 1, 1, 1, 1], 'Count pending replacements per key');
    $automatic->start($chunkId, $chunkSelection, 7, false);
    file_put_contents($dir.'/chunk_1.php', "<?php __('Changed');");
    $chunk = $automatic->run($chunkId, 7);
    $check(isset($chunk['next_offset']) && count($chunk['outcomes']) <= 4
        && $chunk['outcomes'][$chunkKeys[0]]['state'] === 'blocked', 'Yield after a bounded number of keys including blocked entries');
    while (isset($chunk['next_offset'])) {
        $chunk = $automatic->run($chunkId, 7, $chunk['next_offset']);
    }
    $check(count($chunk['outcomes']) === 5 && $chunk['outcomes'][$chunkKeys[4]]['state'] === 'complete'
        && (int) $q("SELECT count(*) FROM translation_workbench_events WHERE event_type='automatic_workflow_item' AND details->>'run'=?", [$chunkId])->fetchColumn() === 5,
        'Continuations do not retry earlier blocked items or repeat publication');

    $mixed = "<?php
__('Fixed');
__(\$dynamic);
";
    file_put_contents($dir.'/mixed.php', $mixed);
    $mixedFile = $q("INSERT INTO translation_workbench_source_files(path) VALUES('mixed.php') RETURNING id")->fetchColumn();
    $mixedIds = [];
    foreach ([2 => "__('Fixed')", 3 => '__($dynamic)'] as $line => $expression) {
        $mixedIds[] = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance)
            VALUES(?,?,?,1,?,'Fixed','Fixed','ui.button.fixed','{}') RETURNING id", [$mixedFile, $scan, $line, $expression])->fetchColumn();
    }
    $mixedRun = (string) Str::uuid();
    $hashes = ['mixed.php' => hash('sha256', $mixed)];
    $scanWriter->confirmAutomaticSource($mixedRun, $hashes, 7);
    $mixedStatus = $scanWriter->automaticConfirmationStatus($mixedRun, $hashes)['files']['mixed.php'];
    $confirmed = $q("SELECT sf.finding_id FROM translation_workbench_scan_findings sf JOIN translation_workbench_operations o ON o.id=sf.scan_run_id
        WHERE o.result->>'workflow'=?", [$mixedRun])->fetchAll(PDO::FETCH_COLUMN);
    $check($mixedStatus['state'] === 'blocked' && isset($mixedStatus['reason']) && $confirmed === [$mixedIds[0]],
        'Keep the dynamic call under review while confirming the unchanged call: '.json_encode([$mixedStatus, $confirmed]));

    $batchScan = (string) Str::uuid();
    $batchHashes = [];
    foreach (range(1, 33) as $index) {
        $batchHashes["absent_$index.php"] = hash('sha256', 'not found');
    }
    $scanWriter->confirmAutomaticSource($batchScan, $batchHashes, 7);
    $firstBatch = $scanWriter->automaticConfirmationStatus($batchScan, $batchHashes);
    $check($firstBatch['pending'] && $firstBatch['files']['absent_33.php']['state'] === 'pending',
        'The targeted scan yields before checking all 33 files');
    $scanWriter->confirmAutomaticSource($batchScan, $batchHashes, 7);
    $secondBatch = $scanWriter->automaticConfirmationStatus($batchScan, $batchHashes);
    $check(! $secondBatch['pending'] && $secondBatch['files']['absent_1.php'] === $firstBatch['files']['absent_1.php'],
        'Scan continuation preserves previous outcomes');

    // Exercise the status modal with a real source file and the scan receipt trigger.
    $db->setAttribute(PDO::ATTR_STATEMENT_CLASS, [WorkListStatement::class]);
    $checkOverview = static function (bool $confirmed, bool $readInventories) use ($lists, $doneFinding, $check): void {
        WorkListStatement::$inventoryReads = WorkListStatement::$historyReads = 0;
        $overview = $lists->workflowOverview($doneFinding, 'de');
        $steps = array_column($overview['steps'], 'done', 'id');
        $check(count($steps) === 7 && $steps['source'] && $steps['scan'] === $confirmed, 'Workflow scan status must match the current file');
        $check(WorkListStatement::$historyReads === 0, 'Opening workflow status must not load finding history');
        $check((WorkListStatement::$inventoryReads > 0) === $readInventories, 'Only read scan inventories when compact evidence is insufficient');
    };
    $recordScan = static function (string $bytes) use ($q, $doneFinding): void {
        $id = (string) Str::uuid();
        $scope = ['mode' => 'generation_rescan', 'inventory' => ['hashes' => ['fixture.php' => hash('sha256', $bytes)]]];
        $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed',?::jsonb,now())", [$id, json_encode($scope, JSON_THROW_ON_ERROR)]);
        $q('INSERT INTO translation_workbench_scan_findings VALUES(?,?)', [$id, $doneFinding]);
        $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, '{}',now())", [$id, hash('sha256', $id)]);
    };
    $checkOverview(confirmed: true, readInventories: true);
    $recordScan($sourceBytes);
    $checkOverview(confirmed: true, readInventories: false);
    $check($lists->recentHistory($doneFinding) !== [] && WorkListStatement::$historyReads > 0, 'History remains available on demand');

    $changedBytes = $sourceBytes."\n";
    file_put_contents($sourceFile, $changedBytes);
    $checkOverview(confirmed: false, readInventories: true);
    // Restoring the original file must still work outside the eight most recent scans.
    for ($i = 0; $i < 9; $i++) {
        $recordScan($changedBytes);
    }
    $checkOverview(confirmed: true, readInventories: false);
    file_put_contents($sourceFile, $sourceBytes);
    $checkOverview(confirmed: true, readInventories: true);

    // Simulate the pre-v5 read path on this isolated connection.
    $db->exec('CREATE TEMP VIEW workbench_generation AS SELECT generation, 4 AS version FROM current_generation_v2.workbench_generation');
    file_put_contents($sourceFile, $changedBytes);
    $checkOverview(confirmed: true, readInventories: true);
    file_put_contents($sourceFile, $sourceBytes);
    $checkOverview(confirmed: true, readInventories: true);
    file_put_contents($sourceFile, $changedBytes."\n");
    $checkOverview(confirmed: false, readInventories: true);

    // Exercise the real service transaction boundary in a separate, empty working generation.
    $run([$bin.'/createdb', '-h', $dir.'/socket', '-U', 'tester', 'scan_jobs']);
    $app['config']->set('database.default', 'scan_jobs');
    $app['config']->set('database.connections.scan_jobs', [
        'driver' => 'pgsql', 'host' => $dir.'/socket', 'database' => 'scan_jobs', 'username' => 'tester', 'password' => '',
    ]);
    $app['config']->set('translation-workbench.paths', ['fixture.php']);
    $app->register(DatabaseServiceProvider::class);
    $database = new GenerationDatabase;
    $connection = $database->connection();
    $generation = (string) Str::uuid();
    (new WorkingGenerationSchema)->install($connection, 'scan_jobs', GenerationDatabase::SCHEMA, $generation);
    $service = new WorkingScanService($database, $scanner);
    $preview = $service->preview();
    $store = new SourceEvidenceStore($connection, $generation);
    $check($connection->query('SELECT count(*) FROM translation_workbench_evidence_state')->fetchColumn() === 0, 'Preview cannot reserve');
    $saved = $service->apply($preview, 7);
    $check($saved['evidence_ticket'] === 1 && $store->state($saved['result']['scan'])['pending'], 'Confirmed scan reserves after commit');
    $direct = $service->scanAndSave($preview['target'], 7);
    $check($direct['evidence_ticket'] === 2 && $store->state($direct['result']['scan'])['pending'], 'Direct scan supersedes prior reservation');

    echo json_encode(['checks' => $checks, 'state' => 'passed', 'production_connected' => false]).PHP_EOL;
} finally {
    if ($started) {
        $run([$bin.'/pg_ctl', '-D', $dir.'/data', '-m', 'immediate', '-w', 'stop']);
    }
}
