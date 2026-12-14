<?php

use Gunreip\TranslationWorkbench\Generation\CompleteRescanPlan;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Gunreip\TranslationWorkbench\Generation\ReviewUsageContinuity;
use Illuminate\Support\Str;

// Included by source-replacement.php: uses only its isolated PostgreSQL database and source tree.
$scanWriteProfile = [];
$profileApply = function (string $name, array $request, ?callable $fault = null) use ($db, $rescan, &$scanWriteProfile) {
    $db->preparedStatements = [];
    $db->measureStatements = true;
    $start = hrtime(true);
    try {
        return $rescan->apply((string) Str::uuid(), $request, $fault, actor: 7);
    } finally {
        $db->measureStatements = false;
        $count = static fn (string $prefix) => array_sum(array_filter($db->preparedStatements,
            static fn ($sql) => str_starts_with($sql, $prefix), ARRAY_FILTER_USE_KEY));
        $scanWriteProfile[$name] = [
            'apply_ms' => round((hrtime(true) - $start) / 1e6, 1),
            'prepared_statements' => array_sum($db->preparedStatements),
            'confirmation_inserts' => $count('INSERT INTO translation_workbench_scan_findings'),
            'source_lookups' => $count('SELECT id FROM translation_workbench_source_files'),
            'key_link_lookups' => array_sum(array_filter($db->preparedStatements,
                static fn ($sql) => str_starts_with($sql, 'SELECT ') && str_contains($sql, 'FROM translation_workbench_key_findings'), ARRAY_FILTER_USE_KEY)),
        ];
    }
};
$scope = ['batch-one.php', 'batch-two.php'];
foreach ($scope as $path) {
    $lines = array_map(static fn ($i) => "__('Batch literal {$path} {$i}');", range(1, 501));
    file_put_contents($dir.'/'.$path, "<?php\n".implode("\n", $lines)."\n");
}
$created = $profileApply('new', $rescan->prepare($scope));
$check(count($created['created']) === 1002, 'Batch fixture must create all independent findings');
$check($scanWriteProfile['new']['source_lookups'] === 2 && $scanWriteProfile['new']['confirmation_inserts'] === 3, 'New findings repeated per-finding source lookups or confirmation writes');
$unchanged = $snapshot();
$confirmed = $profileApply('unchanged', $rescan->prepare($scope));
$check($confirmed['confirmed'] === 1002 && $confirmed['created'] === [] && $snapshot() === $unchanged, 'Batched confirmations changed findings');
$check((int) $q('SELECT count(*) FROM translation_workbench_scan_findings WHERE scan_run_id=?', [$confirmed['scan']])->fetchColumn() === 1002, 'Batched confirmations lost or duplicated references');
$check($scanWriteProfile['unchanged']['confirmation_inserts'] === 3 && $scanWriteProfile['unchanged']['source_lookups'] === 0, 'Unchanged scan did not use bounded confirmation batches');
// Link two predecessors; the remaining unassigned findings must remain unassigned when moved.
$q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?),(?,?)', [$created['created'][0], $batchKey, $created['created'][1], $batchKey]);
file_put_contents($dir.'/batch-one.php', "\n".file_get_contents($dir.'/batch-one.php'));
$moved = $profileApply('moved', $rescan->prepare($scope));
$check(count($moved['moved']) === 501 && $moved['confirmed'] === 501, 'Batch movement counts changed');
$check($scanWriteProfile['moved']['source_lookups'] === 1 && $scanWriteProfile['moved']['key_link_lookups'] === 2, 'Moved findings did not batch predecessor lookups');
$check((int) $q('SELECT count(*) FROM translation_workbench_scan_findings WHERE scan_run_id=?', [$moved['scan']])->fetchColumn() === 1002, 'Moved scan lost confirmation references');
foreach (array_slice($moved['moved'], 0, 3) as $i => $move) {
    $key = $q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$move['successor']])->fetchColumn();
    $check($i < 2 ? (int) $key === $batchKey : $key === false, 'Batch movement changed inherited key assignment');
}
$confirmation = $q('SELECT confirmation_count,last_scan_id,source_sha256 FROM translation_workbench_finding_confirmations WHERE finding_id=?',
    [$moved['moved'][0]['successor']])->fetch(PDO::FETCH_ASSOC);
$check($confirmation === [
    'confirmation_count' => 3,
    'last_scan_id' => $moved['scan'],
    'source_sha256' => hash_file('sha256', $dir.'/batch-one.php'),
], 'Current scan evidence must follow the confirmed successor and retain earlier confirmations');
// Failure after the final write must roll back all buffered/batched confirmations and the scan receipt.
$beforeScans = $q('SELECT count(*) FROM translation_workbench_scan_runs')->fetchColumn();
$beforeLinks = $q('SELECT count(*) FROM translation_workbench_scan_findings')->fetchColumn();
$reject(fn () => $profileApply('rollback', $rescan->prepare($scope), function ($path) {
    if ($path === 'batch-two.php') {
        throw new RuntimeException('Injected batch failure');
    }
}), 'Injected batch failure');
$check($q('SELECT count(*) FROM translation_workbench_scan_runs')->fetchColumn() === $beforeScans
    && $q('SELECT count(*) FROM translation_workbench_scan_findings')->fetchColumn() === $beforeLinks, 'Batch failure left partial scan evidence');
$check($q('SELECT confirmation_count FROM translation_workbench_finding_confirmations WHERE finding_id=?',
    [$moved['moved'][0]['successor']])->fetchColumn() === 3, 'Batch failure incremented the current confirmation count');
$bytes = file_get_contents($dir.'/batch-two.php');
try {
    $reject(fn () => $profileApply('concurrent_change', $rescan->prepare($scope), function ($path) use ($dir) {
        if ($path === 'batch-two.php') {
            file_put_contents($dir.'/batch-two.php', "\n", FILE_APPEND);
        }
    }), 'Source changed during rescan application');
    $check($q('SELECT count(*) FROM translation_workbench_scan_runs')->fetchColumn() === $beforeScans
        && $q('SELECT count(*) FROM translation_workbench_scan_findings')->fetchColumn() === $beforeLinks, 'Concurrent source change left batched writes committed');
} finally {
    file_put_contents($dir.'/batch-two.php', $bytes);
}
file_put_contents($dir.'/batch-two.php', "<?php\n");
$removed = $profileApply('removed', $rescan->prepare($scope));
$check(count($removed['removed']) === 501 && $removed['confirmed'] === 501 && $removed['created'] === [], 'Batched archival changed scan classification');
$check((int) $q("SELECT count(*) FROM translation_workbench_findings f JOIN translation_workbench_source_files s ON s.id=f.source_file_id WHERE s.path='batch-two.php' AND f.status='obsolete' AND f.retired_reason='Absent from completed scan inventory'")->fetchColumn() === 501, 'Batched archival lost retired findings or reasons');
$check($scanWriteProfile['removed']['key_link_lookups'] === 0, 'Removal fetched unused predecessor links');

// Historical confirmed listings must exclude captures created by that same run.
$scanEditor = new GenerationEditor($db);
$confirmedPage = $scanEditor->scanPage($confirmed['scan'], 'confirmed', 2);
$check($confirmedPage->total() === 1002 && count($confirmedPage->items()) === 25, 'Confirmed scan pagination lost unchanged findings');
$check($scanEditor->scanPage($moved['scan'], 'confirmed', 1)->total() === 501, 'Confirmed category includes moved successors');
$check($scanEditor->scanCategoryCounts($confirmed['scan'])['confirmed'] === 1002, 'Scan category counts do not match confirmed results');

// Search the complete category before pagination, including literal wildcard characters.
foreach (['created' => $created['scan'], 'confirmed' => $confirmed['scan'], 'removed' => $removed['scan']] as $category => $runId) {
    $findingId = $created['created'][900];
    $filtered = $scanEditor->scanPage($runId, $category, 99, '#'.$findingId);
    $check($filtered->total() === 1 && (int) $filtered->items()[0]['id'] === $findingId && $filtered->currentPage() === 1, 'Finding-ID search must filter before pagination: '.$category);
}
$check($scanEditor->scanPage($confirmed['scan'], 'confirmed', 1, 'BATCH-TWO.PHP')->total() === 501, 'Source path search must be case insensitive');
$check($scanEditor->scanPage($confirmed['scan'], 'confirmed', 1, '%')->total() === 0, 'Search percent must not become a SQL wildcard');
$check($scanEditor->scanPage($confirmed['scan'], 'confirmed', 1, 'no-such-source')->total() === 0, 'Empty matches must have a zero total');
$assignedName = $q('SELECT full_name FROM translation_workbench_key_names WHERE key_id=? AND valid_to IS NULL', [$batchKey])->fetchColumn();
$check($scanEditor->scanPage($moved['scan'], 'moved', 1, $assignedName)->total() === 2, 'Moved finding search must include assigned translation keys without duplicating rows');
foreach (['created' => $created['scan'], 'confirmed' => $confirmed['scan'], 'moved' => $moved['scan'], 'removed' => $removed['scan']] as $category => $runId) {
    $sized = $scanEditor->scanPage($runId, $category, 2, '', 10);
    $check(count($sized->items()) === 10 && $sized->perPage() === 10 && $sized->currentPage() === 2, 'Scan page size not applied: '.$category);
}
$check($scanEditor->scanPage($confirmed['scan'], 'confirmed', 1, '', 99999)->perPage() === 25, 'Invalid page size must be bounded');

// A missing file can have several plausible successors. Its former assignment must not block the key group.
$relocationScope = ['relocation-cases'];
mkdir($dir.'/relocation-cases');
$oldPath = $dir.'/relocation-cases/old.php';
file_put_contents($oldPath, "<?php\n__('Decision');\n__('Removed label');\n");
$initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($relocationScope), actor: 7);
$oldFinding = $initial['created'][0];
$q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$oldFinding, $batchKey]);
unlink($oldPath);
foreach (['first', 'second'] as $name) {
    file_put_contents($dir.'/relocation-cases/'.$name.'.php', "<?php\n__('Decision');\n");
}
$request = $rescan->prepare($relocationScope);
$check(count($request['plan']['relocations']) === 1 && count($request['plan']['relocations'][0]['candidates']) === 2, 'Retain both possible destinations as evidence');
$reconciled = $rescan->apply((string) Str::uuid(), $request, actor: 7);
$check($reconciled['removed'] === $initial['created'] && count($reconciled['created']) === 2 && ! $reconciled['moved'], 'Archive missing occurrences and capture both actual occurrences independently');
$check(! $q('SELECT 1 FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$oldFinding])->fetchColumn(), 'Missing occurrence still has a current key assignment');
$repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($relocationScope), actor: 7);
$check($repeat['confirmed'] === 2 && ! $repeat['created'] && ! $repeat['removed'] && ! $repeat['moved'], 'Unchanged rescan must confirm both occurrences without duplicates');

$survivingUsage = $q('SELECT id AS link,finding_id AS finding FROM translation_workbench_key_findings WHERE key_id=? AND valid_to IS NULL ORDER BY id LIMIT 1', [$batchKey])->fetch(PDO::FETCH_ASSOC);
$retiredUsage = $q('SELECT id AS link,finding_id AS finding FROM translation_workbench_key_findings WHERE key_id=? AND finding_id=?', [$batchKey, $oldFinding])->fetch(PDO::FETCH_ASSOC);
$reviewed = ['key_id' => $batchKey, 'usages' => [$survivingUsage, $retiredUsage]];
$current = ['key_id' => $batchKey, 'usages' => [$survivingUsage]];
$check(ReviewUsageContinuity::contextMatches($db, $reviewed, $current), 'A receipted scan removal must preserve approval for surviving reviewed usages');
$check(! ReviewUsageContinuity::contextMatches($db, $reviewed, ['key_id' => $batchKey, 'usages' => []]), 'An unexplained missing usage must still invalidate approval');

// Preserve two distinct occurrences when only the first call is reformatted.
$formatScope = ['format.php'];
file_put_contents($dir.'/format.php', "<?php\n__('Already current');\n\n\n__('Already current');\n");
$original = $rescan->apply((string) Str::uuid(), $rescan->prepare($formatScope), actor: 7);
[$first, $sibling] = $original['created'];
$link = $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?) RETURNING id', [$first, $batchKey])->fetchColumn();
file_put_contents($dir.'/format.php', "<?php\n__(\n  'Already current',\n);\n__('Already current');\n");
$formatted = $rescan->apply((string) Str::uuid(), $rescan->prepare($formatScope), actor: 7);
$check(count($formatted['moved']) === 1 && $formatted['moved'][0]['predecessor'] === $first
    && $formatted['moved'][0]['evidence']['method'] === 'formatting_only' && ! $formatted['created'] && ! $formatted['removed'], 'Reformat must create just one linked successor');
$next = $formatted['moved'][0]['successor'];
$nextLink = $q('SELECT id FROM translation_workbench_key_findings WHERE finding_id=? AND key_id=? AND valid_to IS NULL', [$next, $batchKey])->fetchColumn();
$check(ReviewUsageContinuity::contextMatches($db,
    ['key_id' => $batchKey, 'usages' => [['finding' => $first, 'link' => $link]]],
    ['key_id' => $batchKey, 'usages' => [['finding' => $next, 'link' => $nextLink]]]), 'Reformatted successor must retain the reviewed usage');
$again = $rescan->apply((string) Str::uuid(), $rescan->prepare($formatScope), actor: 7);
$check($again['confirmed'] === 2 && ! $again['moved'] && ! $again['created'] && ! $again['removed']
    && $q('SELECT status FROM translation_workbench_findings WHERE id=?', [$sibling])->fetchColumn() === 'active', 'Second scan must confirm the successor and the untouched sibling');

// Identical calls can share both neighbours while keeping distinct columns.
$timelineBlock = static function (int $indent, bool $shifted): string {
    $block = str_replace('COMMENT', $shifted ? ' // status' : '', <<<'PHP_SOURCE'
$states = [
    'approved' => __('Approved'),COMMENT
    'review' => __('Waiting for review'),
    'draft' => __('Draft'),COMMENT
];
PHP_SOURCE);

    return implode("\n", array_map(fn ($line) => str_repeat(' ', $indent).$line, explode("\n", $block)));
};
foreach (['timeline.blade.php' => true, 'timeline.php' => false] as $filename => $blade) {
    $timelineScope = [$filename];
    $timelinePath = $dir.'/'.$filename;
    $timelineSource = static fn (int $secondIndent, bool $shifted = false) => implode("\n", [
        $blade ? '@php' : '<?php',
        ...($shifted ? [''] : []),
        $timelineBlock(8, $shifted),
        $blade ? '@endphp' : '',
        ...($shifted ? [''] : []),
        '',
        $blade ? '@php' : '',
        $timelineBlock($secondIndent, $shifted),
        $blade ? '@endphp' : '',
        '',
    ]);

    file_put_contents($timelinePath, $timelineSource(2));
    $initialTimeline = $rescan->apply((string) Str::uuid(), $rescan->prepare($timelineScope), actor: 7);
    $timelineOrigins = $q('SELECT id FROM translation_workbench_findings WHERE captured_scan_id=? AND raw_expression=? ORDER BY source_line',
        [$initialTimeline['scan'], "__('Waiting for review')"])->fetchAll(PDO::FETCH_COLUMN);
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$timelineOrigins[0], $batchKey]);

    file_put_contents($timelinePath, $timelineSource(8, shifted: true));
    $ambiguousTimeline = $rescan->prepare($timelineScope)['plan']['files'][$filename];
    $check(array_intersect($timelineOrigins, array_column($ambiguousTimeline['moved'], 'predecessor')) === []
        && array_intersect($timelineOrigins, $ambiguousTimeline['preserved']) === $timelineOrigins,
        "$filename must keep repeated calls under review when the distinct columns are lost");

    file_put_contents($timelinePath, $timelineSource(2, shifted: true));
    $movedTimeline = $rescan->apply((string) Str::uuid(), $rescan->prepare($timelineScope), actor: 7);
    $timelineMoves = array_column($movedTimeline['moved'], null, 'predecessor');
    $check(($timelineMoves[$timelineOrigins[0]]['evidence']['to'] ?? null) === '5:25'
        && ($timelineMoves[$timelineOrigins[1]]['evidence']['to'] ?? null) === '14:19'
        && $timelineMoves[$timelineOrigins[0]]['evidence']['method'] === 'adjacent_calls_and_column'
        && $timelineMoves[$timelineOrigins[1]]['evidence']['method'] === 'adjacent_calls_and_column'
        && ! $movedTimeline['created'] && ! $movedTimeline['removed'], "$filename must move both calls to their distinct original columns");
    $check($q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL',
        [$timelineMoves[$timelineOrigins[0]]['successor']])->fetchColumn() === $batchKey,
        "$filename must retain the original key assignment");
    $confirmedTimeline = $rescan->apply((string) Str::uuid(), $rescan->prepare($timelineScope), actor: 7);
    $check($confirmedTimeline['confirmed'] === 6 && ! $confirmedTimeline['moved'] && ! $confirmedTimeline['review_files'],
        "$filename must confirm the moved calls without moving them again");
}

// The same literal in a bound attribute, @js and a Blade echo has three distinct roles.
$selectorScope = ['key-selector.blade.php'];
$selectorPath = $dir.'/'.$selectorScope[0];
$selector = <<<'BLADE'
<flux:select
    clearable
    :placeholder="__('Choose a translation key')"
    x-data="{}"
>
    <span
        x-text="$wire.assignmentKey || @js(__('Choose a translation key'))"
    >
        {{ $assignmentKey ?: __('Choose a translation key') }}
    </span>
</flux:select>
BLADE;
file_put_contents($selectorPath, $selector);
$originalSelector = $rescan->apply((string) Str::uuid(), $rescan->prepare($selectorScope), actor: 7);
$selectorIds = $originalSelector['created'];
$check(count($selectorIds) === 3, 'The fixture must capture all three selector calls');
$q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$selectorIds[1], $batchKey]);

// Shift the attribute and the two display calls by different amounts and change an adjacent line.
file_put_contents($selectorPath, "\n".str_replace(
    ['    x-data="{}"', '    <span'],
    ['    x-data="{ optionsLoading: false }"', "\n\n    <span"],
    $selector,
));
$selectorPlan = $rescan->prepare($selectorScope);
$selectorMoves = array_column($selectorPlan['plan']['files'][$selectorScope[0]]['moved'], 'evidence', 'predecessor');
$check(array_column($selectorMoves, 'method') === array_fill(0, 3, 'blade_context')
    && array_column($selectorMoves, 'context') === ['blade_bound_attribute', 'blade_directive_js', 'blade_echo']
    && array_column($selectorMoves, 'to') === ['4:19', '10:44', '12:30'],
    'All three moves must be matched by Blade context: '.json_encode($selectorMoves));
$savedSelector = $rescan->apply((string) Str::uuid(), $selectorPlan, actor: 7);
$jsSuccessor = array_column($savedSelector['moved'], 'successor', 'predecessor')[$selectorIds[1]];
$check(! $savedSelector['created'] && ! $savedSelector['removed'] && ! $savedSelector['review_files']
    && $q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$jsSuccessor])->fetchColumn() === $batchKey,
    'The selector moves must save as successors and retain the key assignment');

// Use a recorded ancestor when a Blade refactor removes an echo but retains a heading and a placeholder.
$historyScope = ['historical-context.blade.php'];
$historyPath = $dir.'/'.$historyScope[0];
$input = <<<'BLADE'
<x-input
    wire:model="search"
    :placeholder="__('Search term')"
/>
BLADE;
$before = <<<'BLADE'
<flux:label>
    {{ __('Search term') }}
</flux:label>
<x-old-label
    :heading="__('Search term')"
    data-context="publication-search"
/>

BLADE;
$before .= "\n".$input;
file_put_contents($historyPath, $before);
$runProcess(['git', '-C', $dir, 'init', '--quiet']);
$runProcess(['git', '-C', $dir, 'add', '--', $historyScope[0]]);
$runProcess(['git', '-C', $dir, '-c', 'user.name=Tester', '-c', 'user.email=test@example.test', '-c', 'commit.gpgsign=false', 'commit', '--quiet', '-m', 'Record original source']);

$legacyPath = 'legacy-window.blade.php';
$legacyBlock = static fn (string $value) => "<flux:badge>\n    {{ __('Values') }}: {{ \$$value }}\n</flux:badge>\n";
$legacyBytes = $legacyBlock('first')."\n".$legacyBlock('second');
$commitLegacy = static function (string $bytes) use ($dir, $legacyPath, $runProcess): void {
    file_put_contents($dir.'/'.$legacyPath, $bytes);
    $runProcess(['git', '-C', $dir, 'add', '--', $legacyPath]);
    $runProcess(['git', '-C', $dir, '-c', 'user.name=Tester', '-c', 'user.email=test@example.test',
        '-c', 'commit.gpgsign=false', 'commit', '--quiet', '-m', 'Record source window fixture']);
};
$commitLegacy($legacyBytes);
$commitLegacy("\n".$legacyBytes);
$legacyFindings = [];
foreach ([1 => 2, 2 => 6] as $id => $line) {
    $legacyFindings[] = ['id' => $id, 'path' => $legacyPath, 'source_line' => $line, 'source_column' => 8,
        'raw_expression' => "__('Values')", 'captured_context' => 'blade_echo', 'capture_hash' => hash('sha256', $legacyBytes)];
}
$planLegacy = static fn (array $findings) => (new CompleteRescanPlan)
    ->build($scanner, [$legacyPath], $findings)['files'][$legacyPath];
$legacyMoves = array_column($planLegacy($legacyFindings)['moved'], 'evidence', 'predecessor');
$check(array_column($legacyMoves, 'to') === ['3:8', '7:8'] && array_column($legacyMoves, 'method') === ['source_window', 'source_window'],
    'The scan must recover unique windows from a hash-matched earlier commit');
file_put_contents($dir.'/'.$legacyPath, "\n".$legacyBytes."\n".$legacyBlock('first'));
$check($planLegacy($legacyFindings)['moved'] === [], 'A repeated historical window must not be used to guess a destination');

$initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($historyScope), actor: 7);
[$echoOrigin, $headingOrigin, $placeholderOrigin] = $q('SELECT id FROM translation_workbench_findings WHERE captured_scan_id=? ORDER BY source_line', [$initial['scan']])->fetchAll(PDO::FETCH_COLUMN);

// The intermediate file was scanned, but its bytes were never committed.
file_put_contents($historyPath, str_repeat("\n", 13).$before);
$intermediate = $rescan->apply((string) Str::uuid(), $rescan->prepare($historyScope), actor: 7);
$successors = array_column($intermediate['moved'], 'successor', 'predecessor');
$check(count($successors) === 3 && ! $intermediate['created'], 'Intermediate scan must retain all three capture chains');
$q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$successors[$headingOrigin], $batchKey]);

$refactored = implode("\n", array_pad([
    '<x-new-label', '        :heading="__(\'Search term\')"', '        data-context="publication-search"', '/>',
], 21, ''))."\n".$input;
file_put_contents($historyPath, str_replace('publication-search', 'other-search', $refactored));
$unresolved = $rescan->prepare($historyScope)['plan']['files'][$historyScope[0]];
$check($unresolved['state'] === 'review' && ! $unresolved['moved'] && ! $unresolved['created']
    && $unresolved['position_preview'][$successors[$headingOrigin]]['reason'] === 'ambiguous', 'The same attribute without its historical surroundings must remain ambiguous');
$comparison = (new GenerationEditor($db, $dir))
    ->sourceReplacementComparison($successors[$headingOrigin], $batchKey)['decision']['group'];
$heading = array_column($comparison['stored'], null, 'id')[$successors[$headingOrigin]];
$check($heading['snippet_finding'] === $headingOrigin
    && in_array("__('Search term')", array_column($heading['lines'], 'match'), true)
    && str_contains(implode("\n", array_column($heading['lines'], 'after')), 'publication-search'),
    'Comparison must highlight the recorded expression in the verified ancestor');

file_put_contents($historyPath, $refactored);
$ownerOverride = getenv('GIT_TEST_ASSUME_DIFFERENT_OWNER');
putenv('GIT_TEST_ASSUME_DIFFERENT_OWNER=1');
try {
    $history = $rescan->apply((string) Str::uuid(), $rescan->prepare($historyScope), actor: 7);
} finally {
    putenv($ownerOverride === false ? 'GIT_TEST_ASSUME_DIFFERENT_OWNER' : 'GIT_TEST_ASSUME_DIFFERENT_OWNER='.$ownerOverride);
}
$move = $history['moved'][0] ?? [];
$check(count($history['moved']) === 1 && ! $history['created'] && $history['confirmed'] === 1 && ! $history['review_files']
    && $history['removed'] === [$successors[$echoOrigin]] && $move['predecessor'] === $successors[$headingOrigin]
    && $move['evidence']['method'] === 'historical_blade_attribute' && $move['evidence']['capture_finding'] === $headingOrigin
    && $move['evidence']['capture_hash'] === hash('sha256', $before), 'Verified source context must move the heading and retire the removed echo: '.json_encode($history));
$check($q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$move['successor']])->fetchColumn() === $batchKey
    && $q('SELECT status FROM translation_workbench_findings WHERE id=?', [$successors[$placeholderOrigin]])->fetchColumn() === 'active', 'Heading and placeholder must retain their separate identities');
$repeated = $rescan->apply((string) Str::uuid(), $rescan->prepare($historyScope), actor: 7);
$check($repeated['confirmed'] === 2 && ! $repeated['created'] && ! $repeated['moved'] && ! $repeated['removed'] && ! $repeated['review_files'], 'Unchanged rescan must only confirm the two remaining usages');

$accordionScope = ['accordion-headings.blade.php'];
$accordionPath = $dir.'/'.$accordionScope[0];
$accordion = static fn (string $heading, string $table) => "<flux:accordion.item>\n"
    ."<flux:accordion.heading>$heading</flux:accordion.heading>\n"
    ."<flux:accordion.content>\n$table\n</flux:accordion.content>\n</flux:accordion.item>\n";
$inline = "<flux:table.columns>{{ __('Prop / path') }} {{ __('Default / fallback') }}</flux:table.columns>";
$multiline = "<flux:table.columns>\n<flux:table.column>{{ __('Prop / path') }}</flux:table.column>\n"
    ."<flux:table.column>{{ __('Default / fallback') }}</flux:table.column>\n</flux:table.columns>";
file_put_contents($accordionPath, $accordion('anchor-start', $inline).$accordion('condition-label', $inline));
$runProcess(['git', '-C', $dir, 'add', '--', $accordionScope[0]]);
$runProcess(['git', '-C', $dir, '-c', 'user.name=Tester', '-c', 'user.email=test@example.test',
    '-c', 'commit.gpgsign=false', 'commit', '--quiet', '-m', 'Record inline accordion headers']);
$firstScan = $rescan->apply((string) Str::uuid(), $rescan->prepare($accordionScope), actor: 7);
$condition = $q('SELECT id FROM translation_workbench_findings WHERE captured_scan_id=? AND raw_literal=? ORDER BY source_line DESC LIMIT 1',
    [$firstScan['scan'], 'Default / fallback'])->fetchColumn();
$q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$condition, $batchKey]);
file_put_contents($accordionPath, "\n".$accordion('condition-label', $multiline).$accordion('anchor-start', $multiline)
    .$accordion('condition-label', $multiline));
$ambiguousAccordion = $rescan->prepare($accordionScope)['plan']['files'][$accordionScope[0]];
$check($ambiguousAccordion['position_preview'][$condition]['reason'] === 'ambiguous'
    && ! in_array($condition, array_column($ambiguousAccordion['moved'], 'predecessor'), true),
    'Repeated accordion headings must leave the unresolved occurrence untouched');
file_put_contents($accordionPath, "\n".$accordion('condition-label', $multiline).$accordion('anchor-start', $multiline));
$sourceIssue = $scanEditor->describeSourceIssueRows([['id' => $condition, 'path' => $accordionScope[0]]]);
$scanMove = $scanEditor->describeSourceIssueScanMoves($sourceIssue)[0]['scan_move'] ?? null;
$check($scanMove === '7:23', 'Open issues must show the destination from the same plan the regular scan applies');
$checked = $rescan->prepare($accordionScope);
$moved = $rescan->apply((string) Str::uuid(), $checked, actor: 7);
$conditionMove = array_column($moved['moved'], null, 'predecessor')[$condition];
$check(count($moved['moved']) === 4 && $moved['review_files'] === [] && $moved['created'] === []
    && $conditionMove['evidence']['method'] === 'historical_blade_accordion'
    && $conditionMove['evidence']['to'] === '7:23'
    && $q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$conditionMove['successor']])->fetchColumn() === $batchKey,
    'Reordered identical headers must retain their finding identity and assignment by named accordion: '.json_encode($moved));
$resolved = array_column($scanEditor->resolvedSourceIssues(), null, 'id');
$check($resolved[$condition]['resolution'] === 'complete_rescan' && $resolved[$condition]['successor'] === $conditionMove['successor'],
    'The scan resolution must show its predecessor and successor in the completed source issues');

// This file is never committed. Both calls move, and the placeholder keeps its field binding.
$pairedScope = ['paired-context.blade.php'];
$pairedPath = $dir.'/'.$pairedScope[0];
file_put_contents($pairedPath, "<h2>\n    {{ __('Search term') }}\n</h2>\n\n".$input);
$paired = $rescan->apply((string) Str::uuid(), $rescan->prepare($pairedScope), actor: 7);
[$oldLabel, $oldPlaceholder] = $q('SELECT id FROM translation_workbench_findings WHERE captured_scan_id=? ORDER BY source_line',
    [$paired['scan']])->fetchAll(PDO::FETCH_COLUMN);
$attribute = $q("SELECT provenance->'capture'->'source_context'->'blade_attribute' FROM translation_workbench_findings WHERE id=?",
    [$oldPlaceholder])->fetchColumn();
$check(json_decode($attribute, true) == ['name' => ':placeholder', 'model' => 'search'], 'The scan must save the Blade attribute and field binding');
foreach ([$oldLabel, $oldPlaceholder] as $id) {
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$id, $batchKey]);
}
$review = $scanEditor->inspect($oldLabel, 'en');
$revision = (int) $review['revision']['id'];
$scanEditor->review($revision, $review['review']['fingerprint'], true, 7, 'Approve the scan fixture');
$publisher = new GenerationPublisher($db, $dir.'/lang');
$publication = (string) Str::uuid();
$publicationPlan = $publisher->prepare($publication, [$revision], 7, 'Publish the scan fixture');
$publisher->publish($publication, $publicationPlan['fingerprint']);
$updated = "<x-new-label\n    :heading=\"__('Search term')\"\n/>\n\n\n".$input;
file_put_contents($pairedPath, str_replace('wire:model="search"', 'wire:model="anotherField"', $updated));
$uncertain = $rescan->prepare($pairedScope)['plan']['files'][$pairedScope[0]];
$check($uncertain['position_preview'][$oldLabel]['reason'] === 'ambiguous' && ! $uncertain['moved'] && ! $uncertain['created'],
    'Two matching counts without a proven pair must stay open');

file_put_contents($pairedPath, str_replace('wire:model=', 'wire:model.live.debounce.300ms=', $updated));
$comparison = (new GenerationEditor($db, $dir))
    ->sourceReplacementComparison($oldLabel, null);
$check(count($comparison['decision']['planned_moves'] ?? []) === 2
    && $comparison['decision']['planned_moves'][$oldLabel] === ['from' => '2:8', 'to' => '2:15']
    && $comparison['decision']['planned_moves'][$oldPlaceholder] === ['from' => '7:19', 'to' => '8:19'],
    'Source comparison must show both moves before the scan is saved');
foreach ([$oldLabel, $oldPlaceholder] as $id) {
    $row = $scanEditor->sourceReplacementPage('', 1, findingId: (string) $id, keyId: (string) $batchKey)->items()[0] ?? null;
    $check($row !== null && $row['check_state'] === 'scan_required' && ! isset($row['planned_position']),
        'Opening the source replacement table must defer reconciliation to the scan preview');
}
$matched = $rescan->apply((string) Str::uuid(), $rescan->prepare($pairedScope), actor: 7);
$pairedMoves = array_column($matched['moved'], 'evidence', 'predecessor');
$check(count($pairedMoves) === 2 && ! $matched['created'] && ! $matched['removed']
    && $pairedMoves[$oldPlaceholder]['method'] === 'blade_attribute'
    && $pairedMoves[$oldLabel]['method'] === 'blade_attribute_remaining_occurrence'
    && $pairedMoves[$oldLabel]['matched_findings'] === [$oldPlaceholder], 'One verified placeholder must resolve both moves in the same scan');
$repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($pairedScope), actor: 7);
$check($repeat['confirmed'] === 2 && ! $repeat['created'] && ! $repeat['moved'], 'The unchanged scan must only confirm the two successors');

$tooltipScope = ['added-tooltip.blade.php'];
$tooltipPath = $dir.'/'.$tooltipScope[0];
file_put_contents($tooltipPath, "<flux:heading>{{ __('Column label') }}</flux:heading>");
$initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($tooltipScope), actor: 7);
[$oldEcho] = $initial['created'];
$q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$oldEcho, $batchKey]);
file_put_contents($tooltipPath, <<<'BLADE'
<flux:tooltip>
    <flux:callout.heading>{{ __('Column label') }}</flux:callout.heading>
    <x-tooltip
        :heading="__('Column label')"
    />
</flux:tooltip>
BLADE);
$comparison = $scanEditor->sourceReplacementComparison($oldEcho, $batchKey)['decision'];
$check($comparison['planned_moves'][$oldEcho]['to'] === '2:30'
    && $comparison['planned_new'] === ['4:19' => true]
    && array_column($comparison['group']['current'], 'occupants') === [[], []],
    'The comparison must show two free positions and distinguish the relocated echo from the new attribute');
$moveAndCreate = $rescan->apply((string) Str::uuid(), $rescan->prepare($tooltipScope), actor: 7);
$check(array_column($moveAndCreate['moved'], 'predecessor') === [$oldEcho] && count($moveAndCreate['created']) === 1
    && ! $moveAndCreate['removed'], 'One scan must save the move and the one genuinely new finding');
$repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($tooltipScope), actor: 7);
$check($repeat['confirmed'] === 2 && ! $repeat['created'] && ! $repeat['moved'], 'The unchanged scan must confirm the echo and new attribute');

$tableScope = ['table-tooltip.blade.php'];
$tablePath = $dir.'/'.$tableScope[0];
$tableBefore = <<<'BLADE'
<flux:callout.heading>{{ __('Work label') }}</flux:callout.heading>
<x-preview
    :heading="__('Work label')"
/>
{{ __('Work status') }}
BLADE;
file_put_contents($tablePath, $tableBefore);
$initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($tableScope), actor: 7);
[$tableEcho, $previewHeading] = $q("SELECT id FROM translation_workbench_findings WHERE captured_scan_id=? AND raw_literal='Work label' ORDER BY source_line",
    [$initial['scan']])->fetchAll(PDO::FETCH_COLUMN);
foreach ([$tableEcho, $previewHeading] as $id) {
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$id, $batchKey]);
}
$tableAfter = <<<'BLADE'
<flux:tooltip>
    <flux:callout.heading>{{ __('Work label') }}</flux:callout.heading>
<x-tooltip
    :heading="__('Work label')"
/>
{{ __('Tooltip help') }}
</flux:tooltip>
<x-preview
    :heading="__('Work label')"
/>
{{ __('Work status') }}
BLADE;
file_put_contents($tablePath, $tableAfter."\n{{ __('Work status') }}");
$unresolved = $rescan->prepare($tableScope)['plan']['files'][$tableScope[0]];
$check($unresolved['position_preview'][$previewHeading]['reason'] === 'ambiguous'
    && ! in_array($previewHeading, array_column($unresolved['moved'], 'predecessor'), true),
    'A repeated neighboring expression must not identify a historical attribute');

file_put_contents($tablePath, $tableAfter);
$comparison = $scanEditor->sourceReplacementComparison($tableEcho, $batchKey)['decision'];
$check($comparison['planned_moves'][$tableEcho]['to'] === '2:30'
    && $comparison['planned_moves'][$previewHeading]['to'] === '9:15'
    && $comparison['planned_new'] === ['4:15' => true],
    'The added heading must leave the existing table header and preview heading mapped to their own positions');
$check(array_column($comparison['group']['stored'], 'raw_expression') === array_fill(0, 2, "__('Work label')"),
    'The recorded expression must be available separately on both findings');
$saved = $rescan->apply((string) Str::uuid(), $rescan->prepare($tableScope), actor: 7);
$check(count($saved['created']) === 2
    && array_values(array_intersect(array_column($saved['moved'], 'predecessor'), [$tableEcho, $previewHeading])) === [$tableEcho, $previewHeading],
    'Both historical usages must be moved once alongside the new tooltip and help calls');
$repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($tableScope), actor: 7);
$check($repeat['confirmed'] === 5 && ! $repeat['created'] && ! $repeat['moved'], 'The unchanged file must only confirm its usages');
