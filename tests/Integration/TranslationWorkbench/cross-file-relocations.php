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

    // One keyed call stays in the source while its sibling moves into a trait.
    $scope = ['cross-sibling'];
    mkdir($dir.'/cross-sibling');
    $from = $dir.'/cross-sibling/Component.php';
    $to = $dir.'/cross-sibling/Actions.php';
    $stay = "function stay() {\n    return __('ui.workflow.action');\n}\n";
    $extract = str_replace('stay()', 'extractAction()', $stay);
    $applySibling = fn () => $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $lang), actor: 7);
    file_put_contents($from, "<?php\n".$stay.$extract);
    $initial = $applySibling();
    [$retained, $extracted] = $initial['created'];
    $editor->assign($retained, $key, null, 7, 'Retained call');
    $editor->assign($extracted, $key, null, 7, 'Extracted call');
    $link = $usage($retained);
    file_put_contents($from, "<?php\n".$stay);
    foreach ([$stay, $extract.$extract] as $unsafe) {
        file_put_contents($to, "<?php\ntrait Actions {\n".$unsafe."}\n");
        $plan = $rescan->prepare($scope, $lang)['plan'];
        $check(count($plan['relocations']) === 1 && ! $plan['files']['cross-sibling/Actions.php']['moved'], 'Ambiguous sibling extraction inherited a key');
    }
    file_put_contents($to, "<?php\ntrait Actions {\n".$extract."}\n");
    file_put_contents($from, "<?php\n".$extract);
    $duplicate = $rescan->prepare($scope, $lang)['plan'];
    $check(count($duplicate['relocations']) === 1 && ! $duplicate['files']['cross-sibling/Actions.php']['moved'], 'Window still present in source was reused');
    file_put_contents($from, "<?php\n".$stay);
    $plan = $rescan->prepare($scope, $lang)['plan'];
    $check(! $plan['relocations'] && empty($plan['files']['cross-sibling/Component.php']['position_preview'][$extracted]), 'Extracted sibling still marked as surplus');
    $move = $applySibling();
    $check(! $move['removed'] && ! $move['created'] && count($move['moved']) === 1
        && $move['moved'][0]['predecessor'] === $extracted && $usage($retained) === $link, 'Wrong sibling moved');
    $successor = $move['moved'][0]['successor'];
    $check($usage($successor) && $editor->sharedAssignmentReason($successor) === 'Extracted call', 'Sibling assignment history lost');
    $repeat = $applySibling();
    $check($repeat['confirmed'] === 2 && ! $repeat['moved'] && ! $repeat['created'], 'Repeated scan duplicated a sibling');

    // Both calls move again, in reverse order. A partial match must leave the entire group for review.
    $combined = $dir.'/cross-sibling/Combined.php';
    file_put_contents($from, "<?php\n");
    file_put_contents($to, "<?php\n");
    foreach ([$extract.$extract, $extract.str_replace('stay()', 'changed()', $stay)] as $unsafe) {
        file_put_contents($combined, "<?php\n".$unsafe);
        $plan = $rescan->prepare($scope, $lang)['plan'];
        $check(count($plan['relocations']) === 2 && ! $plan['files']['cross-sibling/Combined.php']['moved'], 'Partially matched group inherited assignments');
    }
    file_put_contents($combined, "<?php\n".$extract.$stay);
    $group = $applySibling();
    $check(count($group['moved']) === 2 && ! $group['created'] && ! $group['removed'], 'Distinct windows did not resolve the entire group');
    $successors = array_column($group['moved'], 'successor', 'predecessor');
    foreach ([$retained => [6, 'Retained call'], $successor => [3, 'Extracted call']] as $id => [$line, $reason]) {
        $next = $successors[$id];
        $check((int) $q('SELECT source_line FROM translation_workbench_findings WHERE id=?', [$next])->fetchColumn() === $line
            && $editor->sharedAssignmentReason($next) === $reason, 'Reordered calls lost their individual assignment histories');
    }
    $repeat = $applySibling();
    $check($repeat['confirmed'] === 2 && ! $repeat['moved'] && ! $repeat['created'], 'Repeated scan duplicated a grouped move');

    // Identical historical windows cannot distinguish even a single residual removal.
    $scope = ['cross-identical'];
    mkdir($dir.'/cross-identical');
    $from = $dir.'/cross-identical/from.blade.php';
    file_put_contents($from, $block.$block);
    $rescan->apply((string) Str::uuid(), $rescan->prepare($scope), actor: 7);
    file_put_contents($from, $block);
    file_put_contents($dir.'/cross-identical/to.blade.php', $block);
    $plan = $rescan->prepare($scope)['plan'];
    $check(count($plan['relocations']) === 1 && ! $plan['files']['cross-identical/to.blade.php']['moved'], 'Identical historical windows were disambiguated by position alone');
})();
