<?php

use Gunreip\TranslationWorkbench\Generation\AutomaticWorkflow;
use Gunreip\TranslationWorkbench\Generation\CompleteRescanWriter;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Gunreip\TranslationWorkbench\Generation\RevisionReviewContext;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementWriter;
use Gunreip\TranslationWorkbench\Generation\WorkInProgress;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use Illuminate\Config\Repository;
use Illuminate\Foundation\Application;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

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
        [$operator, $pattern] = \Gunreip\TranslationWorkbench\Generation\FindingSearch::condition($needle, $caseSensitive, $wholeWord);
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

    $scan = (string) Str::uuid();
    $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed',?::jsonb,now())", [$scan, json_encode(['mode' => 'generation_rescan'])]);
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'complete_rescan', ?, '{}',now())", [$scan, str_repeat('b', 64)]);
    $file = (int) $q("INSERT INTO translation_workbench_source_files(path) VALUES('fixture.php') RETURNING id")->fetchColumn();
    $create = static fn ($line, $key = null, $predecessor = null) => (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance,predecessor_id) VALUES(?,?,?,1,?,?,?,'fixture.source.example','{}',?) RETURNING id",
        [$file, $scan, $line, "__('".($key ?? 'Example')."')", $key ?? 'Example', $key === null ? 'Example' : null, $predecessor])->fetchColumn();
    $one = $create(1);
    $two = $create(2);
    $three = $create(3);
    $editor = new GenerationEditor($db);
    $work = new WorkInProgress($db);
    $first = $editor->assign($one, 0, null, 7, 'Assign first', 'ui.button.example');
    $key = $first['key'];
    $editor->assign($two, $key, null, 7, 'Share the key');
    $other = $editor->assign($three, 0, null, 8, 'Other user', 'ui.button.other');
    $check($work->page('de', 7, '', 1)->total() === 1, 'Shared findings must form one task');
    $check($work->page('de', null, '', 1)->total() === 2, 'All users must include both tasks');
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

    $doneFinding = $create(5, 'ui.button.done');
    $done = $editor->assign($doneFinding, 0, null, 7, 'Start complete workflow', 'ui.button.done');
    $q('INSERT INTO translation_workbench_scan_findings VALUES(?,?)', [$scan, $doneFinding]);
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
    $check($work->find($done['key'], 'de')['step'] === 'review', 'Submitted drafts should continue in Review');
    $editor->reviewMany($expected, true, 7, 'Approve both languages');
    $check($work->find($done['key'], 'de')['step'] === 'publication', 'Approved drafts should continue in Publication');
    mkdir($dir.'/lang', 0700);
    $publisher = new GenerationPublisher($db, $dir.'/lang');
    $publication = (string) Str::uuid();
    $plan = $publisher->prepare($publication, array_keys($expected), 7, 'Publish both languages');
    $check($work->find($done['key'], 'de')['open_publication'] === $publication, 'Resume the prepared run instead of preparing twice');
    // Scanner evidence must include completed publications without requiring imported baseline values.
    $readEvidence = static function () use ($app, $dir, $db, $root) {
        $app->setBasePath($dir);
        $app->useLangPath($dir.'/lang');
        try {
            return (new \Gunreip\TranslationWorkbench\Generation\GenerationDatabase)->languageEvidence($db);
        } finally {
            $app->setBasePath($root);
            $app->useLangPath($root.'/lang');
        }
    };
    $check(!isset($readEvidence()['ui.button.done']), 'Prepared publications are not scanner evidence');
    $publisher->publish($publication, $plan['fingerprint']);
    $check(($readEvidence()['ui.button.done']['value'] ?? null) === 'Done', 'Completed publication supplies verified English scanner evidence');
    $check($editor->sourceReplacementPage('ui.button.done', 1, findingId: (string) $doneFinding, keyId: (string) $done['key'])->total() === 1, 'Source replacement combines all filters');
    $check($editor->sourceReplacementPage('', 1, findingId: (string) $three, keyId: (string) $done['key'])->total() === 0, 'Source replacement requires both IDs to match');
    $check($editor->sourceReplacementPage('', 1, keyId: 'invalid')->total() === 0, 'Invalid key ID returns no source replacements');
    $check($editor->sourceReplacementPage((string) $doneFinding, 1)->total() === 0, 'Source replacement text search no longer matches IDs');

    $sourceFile = $dir.'/fixture.php';
    $sourceBytes = "<?php\n\n\n\n__('ui.button.done');\n";
    file_put_contents($sourceFile, $sourceBytes);
    $q("UPDATE translation_workbench_scan_runs SET scope_snapshot=?::jsonb WHERE id=?", [json_encode([
        'mode' => 'generation_rescan', 'inventory' => ['hashes' => ['fixture.php' => hash('sha256', $sourceBytes)]],
    ]), $scan]);
    $lists = new GenerationEditor($db, $dir, $dir.'/lang');
    $listCount = fn (bool $completed, string $target = 'de') => $lists->sourceReplacementPage('', 1,
        keyId: (string) $done['key'], completed: $completed, target: $target)->total();
    $findingCount = fn (string $status, string $target) => $lists->page('', (string) $doneFinding, $status, 1, target: $target)->total();
    $check($findingCount('active', 'de') === 1 && $findingCount('open', 'de') === 0, 'Completed findings stay active but leave Open');
    $check($findingCount('open', 'fr') === 1, 'Missing target translation keeps a finding open');
    $check($listCount(true) === 1 && $listCount(false) === 0, 'A completed finding appears only in Completed');
    $check($listCount(true, 'fr') === 0, 'Missing target translation must keep a finding out of Completed');
    $requiresScan = fn (string $target) => $lists->sourceReplacementPage('', 1, keyId: (string) $done['key'], target: $target, includeAwaitingScan: true)->items()[0]['needs_scan'];
    $selection = fn (string $target) => $lists->sourceReplacementPage('', 1, keyId: (string) $done['key'], target: $target);
    $check($selection('fr')->allAssigned && $selection('fr')->awaitingScan === 0, 'Already confirmed positions do not offer a new scan');
    $check(!$requiresScan('fr'), 'A missing translation does not invalidate scan confirmation');
    file_put_contents($sourceFile, $sourceBytes."\n");
    $check($listCount(false) === 0 && $listCount(true) === 0, 'Awaiting confirmation is separate from both open replacements and completed findings');
    $check($selection('de')->allAssigned && $selection('de')->awaitingScan === 1, 'Offer a scan when all matching positions are assigned and a confirmation is missing');
    $check($findingCount('open', 'de') === 1, 'Pending scan confirmation keeps a finding open');
    $check($requiresScan('de'), 'An already assigned key in a changed file needs scan confirmation');
    file_put_contents($sourceFile, $sourceBytes);

    $englishFile = $dir.'/lang/en/ui.php';
    $englishBytes = file_get_contents($englishFile);
    file_put_contents($englishFile, "<?php return ['button' => ['done' => 'Changed externally']];");
    $check(!isset($readEvidence()['ui.button.done']), 'Changed language values cannot confirm a source key');
    file_put_contents($englishFile, $englishBytes);

    $check($work->find($done['key'], 'de')['step'] === 'complete', 'Published languages and scan-confirmed source complete the task');
    $check($work->page('de', 7, '', 1)->total() === 0, 'Completed task must leave In progress');
    $check($work->recent('de', 7)[0]['step'] === 'complete', 'Completed task stays in recent work');
    $check($work->find($done['key'], 'fr')['step'] === 'translations', 'An untranslated target language must remain visible');

    $sourceRun = (string) Str::uuid();
    $sourceFinish = (string) Str::uuid();
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_prepared', ?, ?::jsonb,now())", [
        $sourceRun, str_repeat('c', 64), json_encode(['actor' => 7, 'finish' => $sourceFinish, 'preview' => ['key_id' => $done['key']]]),
    ]);
    $check($work->find($done['key'], 'de')['open_source'] === $sourceRun, 'Open source plan must be resumable');
    $check($work->page('de', 7, '', 1)->total() === 1, 'An open source plan stays visible even if saved records look complete');
    $q("INSERT INTO translation_workbench_operations VALUES(?, 'source_replacement_closed', ?, '{}',now())", [$sourceFinish, str_repeat('d', 64)]);
    $check($work->find($done['key'], 'de')['open_source'] === null, 'Finished source plan must stop being offered');
    $editor->save($doneFinding, $done['key'], $done['link'], 'de', 'Erledigt', $drafts['de']['revision'], 7, 'Change the translation');
    $check($listCount(true) === 0 && $listCount(false) === 1, 'An unpublished revision reopens the finding');
    $check($work->find($done['key'], 'de')['step'] === 'translations', 'A changed published translation must reopen work');

    for ($index = 0; $index < 12; $index++) {
        $member = $create(10 + $index);
        $editor->assign($member, 0, null, 7, 'Start another task', 'ui.task.item'.$index);
    }
    $check(count($work->recent('de', 7)) === 5, 'Recent work is limited to five keys');
    $pageOne = $work->page('de', 7, '', 1, 10);
    $pageTwo = $work->page('de', 7, '', 2, 10);
    $check($pageOne->total() === 13 && count($pageTwo->items()) === 3, 'Pagination must cover all unfinished keys');
    $check(array_intersect(array_column($pageOne->items(), 'key_id'), array_column($pageTwo->items(), 'key_id')) === [], 'Pages must not repeat work items');
    $check($work->page('de', 7, '%', 1)->total() === 0, 'Search wildcards must be literal');
    $check($q('SELECT count(*) FROM public.translation_workbench_findings')->fetchColumn() == 1, 'Legacy table untouched');

    $app->instance('translator', new \Illuminate\Translation\Translator(new \Illuminate\Translation\ArrayLoader, 'en'));
    $app->instance('files', new \Illuminate\Filesystem\Filesystem);
    \Illuminate\Support\Facades\Facade::setFacadeApplication($app);
    $app->setBasePath($dir);
    $app->useLangPath($dir.'/lang');
    $scanner = $app->make(TranslationWorkbenchScanner::class);
    $source = new SourceReplacementWriter($db, $dir, $dir.'/lang', $scanner);
    $scanWriter = new CompleteRescanWriter($db, $scanner);
    $automatic = new AutomaticWorkflow($db, $lists, $publisher, $source, $scanWriter);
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
    $previewOnly = $automaticDraft('auto_preview', 'Preview', 'Vorschau');
    $apply = $automaticDraft('auto_apply', 'Apply', 'Anwenden');
    $otherApply = $automaticDraft('auto_other', 'Other', 'Andere');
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
    $check(str_contains(file_get_contents($dir.'/lang/de/ui.php'), 'Vorschau'), 'The automatic run must publish the saved draft');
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
    $check(array_keys($scanFiles) === [$apply['path'], $otherApply['path']]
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
    $newScan = (string) Str::uuid();
    $hash = hash_file('sha256', $dir.'/'.$apply['path']);
    $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed',?::jsonb,now())", [$newScan, json_encode([
        'mode' => 'generation_rescan', 'inventory' => ['hashes' => [$apply['path'] => $hash]],
    ])]);
    $check($scanStatuses()[$apply['key']] === 'awaiting_scan', 'A saved scan that did not confirm this finding must not update the result');
    $q('INSERT INTO translation_workbench_scan_findings VALUES(?,?)', [$newScan, $appliedFinding]);
    $check($scanStatuses()[$apply['key']] === 'confirmed', 'Saved matching evidence must replace the scan reminder');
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

    echo json_encode(['checks' => $checks, 'state' => 'passed', 'production_connected' => false]).PHP_EOL;
} finally {
    if ($started) {
        $run([$bin.'/pg_ctl', '-D', $dir.'/data', '-m', 'immediate', '-w', 'stop']);
    }
}
