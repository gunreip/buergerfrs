<?php

use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Illuminate\Support\Str;

// Keep this publication separate from the approval and withdrawal scenarios.
return (function () use ($dir, $db, $editor, $rescan, $check, $reject) {
    mkdir($dir.'/groups');
    file_put_contents($dir.'/groups/a.php', "<?php\n__('Save'); __('Save');\n");
    file_put_contents($dir.'/groups/b.php', "<?php\n__('Save');\n");
    file_put_contents($dir.'/groups/c.php', "<?php\n__('ui.groups.save');\n");
    $lang = ['ui.groups.save' => ['value' => 'Save', 'provenance' => []]];
    $batchIds = $rescan->apply((string) Str::uuid(), $rescan->prepare(['groups'], $lang), actor: 7)['created'];
    $batchKey = null;
    foreach ($batchIds as $id) {
        $link = $editor->assign($id, $batchKey ?? 0, null, 7, 'Group fixture', $batchKey === null ? 'ui.groups.save' : null);
        $batchKey = $link['key'];
    }
    $noopId = array_pop($batchIds);
    $ctx = $editor->inspect($batchIds[0], 'en');
    $editor->save($batchIds[0], $batchKey, $ctx['finding']['link_id'], 'en', 'Save', null, 7, 'Group English draft');
    $ctx = $editor->inspect($batchIds[0], 'en');
    $editor->review($ctx['revision']['id'], $ctx['review']['fingerprint'], true, 7, 'Review group');
    $reject(fn () => $editor->sourceReplacementGroup($batchIds[0]), 'no longer an active source replacement candidate');
    $publisher = new GenerationPublisher($db, $dir.'/lang');
    $publication = (string) Str::uuid();
    $plan = $publisher->prepare($publication, [$ctx['revision']['id']], 7, 'Publish group fixture');
    $publisher->publish($publication, $plan['fingerprint']);
    $reject(fn () => $editor->sourceReplacementGroup($noopId), 'already in the source');
    $reject(fn () => $editor->checkSourceReplacementGroup($batchKey, [$batchIds[0]]), 'selected findings changed');

    $samples = [];
    for ($i = 0; $i <= 20; $i++) {
        $db->preparedStatements = [];
        $db->measureStatements = true;
        $start = hrtime(true);
        $group = $editor->sourceReplacementGroup($batchIds[0]);
        $inspection = $editor->checkSourceReplacementGroup($group['key_id'], array_reverse($group['finding_ids']));
        $elapsed = hrtime(true) - $start;
        $db->measureStatements = false;
        if ($i > 0) {
            $samples[] = $elapsed;
        }
    }
    sort($samples);
    $groupProfile = ['median_ms' => round(($samples[9] + $samples[10]) / 2e6, 3), 'statements' => array_sum($db->preparedStatements)];
    $check($group === ['key_id' => $batchKey, 'full_name' => 'ui.groups.save', 'finding_ids' => $batchIds], 'Unexpected replacement group');
    $check($inspection['total'] === 3 && $inspection['confirmed'] === 3 && $inspection['attention'] === [], 'Group inspection lost confirmed positions');
    $check($groupProfile['statements'] === 5, 'Unexpected query count for selection and inspection');
    $reject(fn () => $editor->sourceReplacementPreviewForGroup($batchIds[0], $batchKey, [$batchIds[0]]), 'selected findings or key assignment changed');
    $preview = $editor->sourceReplacementPreviewForGroup($batchIds[0], $batchKey, $batchIds);
    $check(! $preview['already_set'] && str_contains($preview['after'], 'ui.groups.save'), 'Preview did not use the selected key');

    return $groupProfile;
})();
