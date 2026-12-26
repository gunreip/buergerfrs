<?php

use Gunreip\TranslationWorkbench\Generation\ReviewUsageContinuity;
use Illuminate\Support\Str;

// Only the temporary database and source tree from source-replacement.php.
(function () use ($dir, $rescan, $editor, $q, $db, $check) {
    $scope = ['cross-file'];
    $folder = $dir.'/cross-file';
    mkdir($folder);
    $table = $folder.'/table.blade.php';
    $actions = $folder.'/actions.blade.php';
    $block = "<button>\n    {{ __('Workflow action') }}\n</button>\n";
    $apply = fn () => $rescan->apply((string) Str::uuid(), $rescan->prepare($scope), actor: 7);
    file_put_contents($table, $block."<table></table>\n");
    $old = $apply()['created'][0];
    $key = $editor->assign($old, 0, null, 7, 'Track workflow action', 'ui.workflow.action')['key'];
    $usage = fn ($id) => $q('SELECT id AS link, finding_id AS finding FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$id])->fetch(PDO::FETCH_ASSOC);
    $original = $usage($old);
    file_put_contents($actions, $block);
    file_put_contents($table, "<table></table>\n");
    $move = $apply();
    $check(! $move['removed'] && ! $move['created'] && count($move['moved']) === 1
        && $move['moved'][0]['predecessor'] === $old && $move['moved'][0]['evidence']['method'] === 'cross_file_window', 'Extracted action lost its predecessor');
    $new = $move['moved'][0]['successor'];
    $check(! $usage($old) && $usage($new) && $editor->sharedAssignmentReason($new) === 'Track workflow action', 'Assignment history lost during extraction');
    $check(ReviewUsageContinuity::resolveUsages($db, [$original], $key, null) == [$usage($new)], 'Reviewed usage lost during extraction');
    $repeat = $apply();
    $check($repeat['confirmed'] === 1 && ! $repeat['moved'] && ! $repeat['created'], 'Repeated scan duplicated an extracted action');
    unlink($actions);
    file_put_contents($table, $block."<table></table>\n");
    $back = $apply();
    $check($back['moved'][0]['predecessor'] === $new && $editor->sharedAssignmentReason($back['moved'][0]['successor']) === 'Track workflow action', 'Removing the partial broke the assignment chain');

    // Keep the source file. A copy, changed context or ambiguous destination is not proof.
    file_put_contents($actions, $block);
    $copy = $rescan->prepare($scope)['plan'];
    $check(count($copy['files']['cross-file/actions.blade.php']['created']) === 1 && ! $copy['relocations'], 'Copy was treated as a move');
    file_put_contents($table, "<table></table>\n");
    foreach ([str_replace('button', 'span', $block), str_repeat($block, 2)] as $candidate) {
        file_put_contents($actions, $candidate);
        $plan = $rescan->prepare($scope)['plan'];
        $check(count($plan['relocations']) === 1 && ! $plan['files']['cross-file/actions.blade.php']['moved'], 'Unsafe cross-file successor selected');
    }
    file_put_contents($actions, str_replace("action')", "action', locale: 'en')", $block));
    $check(! $rescan->prepare($scope)['plan']['files']['cross-file/actions.blade.php']['moved'], 'Different arguments were merged');

    file_put_contents($table, $block);
    file_put_contents($actions, $block);
    $apply();
    file_put_contents($table, "<table></table>\n");
    unlink($actions);
    file_put_contents($folder.'/other.blade.php', $block);
    $ambiguous = $rescan->prepare($scope)['plan'];
    $check(count($ambiguous['relocations']) === 2 && ! $ambiguous['files']['cross-file/other.blade.php']['moved'], 'Two possible predecessors must not compete by iteration order');

    // An existing destination and a source that stays present. Only a matching key may follow.
    $scope = ['cross-key'];
    mkdir($dir.'/cross-key');
    $from = $dir.'/cross-key/from.blade.php';
    $to = $dir.'/cross-key/to.blade.php';
    $keyBlock = str_replace('Workflow action', 'ui.workflow.action', $block);
    $lang = ['ui.workflow.action' => ['value' => 'Workflow action', 'provenance' => []]];
    file_put_contents($from, $keyBlock);
    file_put_contents($to, "<aside></aside>\n");
    $initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $lang), actor: 7);
    $id = $initial['created'][0];
    $editor->assign($id, 0, null, 7, 'Different key', 'ui.workflow.other');
    file_put_contents($from, "<table></table>\n");
    file_put_contents($to, "<aside></aside>\n".$keyBlock);
    $conflict = $rescan->prepare($scope, $lang)['plan'];
    $check(count($conflict['relocations']) === 1 && ! $conflict['files']['cross-key/to.blade.php']['moved'], 'Conflicting assigned key followed a source key');
    $editor->assign($id, $key, $usage($id)['link'], 7, 'Correct key');
    $matched = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $lang), actor: 7);
    $check($matched['moved'][0]['predecessor'] === $id && $editor->sharedAssignmentReason($matched['moved'][0]['successor']) === 'Correct key', 'Verified keyed call lost its assignment in an existing file');
})();
