<?php

namespace App\Livewire\Admin;

use App\Support\PlaywrightRunArchive;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PlaywrightGallery extends Component
{
    #[Locked]
    public ?string $run = null;

    public string $search = '';

    public string $group = '';

    public function boot(): void
    {
        abort_unless(app()->isLocal(), 404);
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'Super-Admin']), 403);
    }

    public function render(): View
    {
        $root = PlaywrightRunArchive::root($this->run);
        $manifest = $root.'/hardcopies/coverage.json';
        abort_unless($root && realpath($manifest) === $manifest && is_file($manifest) && is_readable($manifest), 404);
        $coverage = json_decode(file_get_contents($manifest), true);
        abort_unless(is_array($coverage['captured'] ?? null), 404);

        $images = [];
        foreach ($coverage['captured'] as $name) {
            if (is_string($name) && preg_match('/^[a-zA-Z0-9_-]+$/D', $name)) {
                $images[$name] = PlaywrightRunArchive::url('image', $this->run, $name.'.png');
            }
        }

        $groups = $this->groups();
        $labels = [];
        foreach ($groups as $id => $section) {
            if (! in_array($id, ['other', 'shared', 'overview'], true)) {
                $groups[$id]['shots'] = [$id => $section['title']] + $section['shots'];
                $labels[$id] = $section['title'];
            }
            $labels += $section['shots'];
        }
        foreach (array_diff_key($images, $labels) as $name => $url) {
            $labels[$name] = Str::headline($name);
            $groups['other']['shots'][$name] = $labels[$name];
        }

        $search = trim($this->search);
        $options = $sections = [];
        $count = 0;
        foreach ($groups as $id => $section) {
            $shots = array_intersect_key($section['shots'], $images);
            if (! $shots) {
                continue;
            }

            $options[$id] = $section['title'];
            if ($this->group !== '' && $this->group !== $id) {
                continue;
            }

            if ($search !== '') {
                $shots = array_filter($shots, fn ($label, $name) => Str::contains(
                    $label.' '.$name.' '.$section['title'], $search, ignoreCase: true
                ), ARRAY_FILTER_USE_BOTH);
            }
            if ($shots) {
                $sections[$id] = [
                    'title' => $section['title'],
                    'shots' => $shots,
                    'related' => array_intersect($section['related'], array_keys($images)),
                ];
                $count += count($shots);
            }
        }

        $reasons = [
            'classify-source-usage' => __('No captured occurrence could be classified in the latest scan.'),
            'captured-source-occurrences' => __('No files required review in the latest scan.'),
            'preserved-findings' => __('The latest scan had no preserved findings.'),
            'scan-results' => __('No saved scan was available.'),
        ];
        $unavailable = [];
        foreach ($coverage['unavailable'] ?? [] as $item) {
            $name = Str::before($item, ':');
            $unavailable[$name] = $reasons[$name] ?? __('No example was available for this view.');
        }

        return view('livewire.admin.playwright-gallery', [
            'description' => $this->run
                ? __('Screenshots from run #:id', ['id' => $this->run])
                : __('Screenshots from the last successful Translation Workbench run.'),
            'capturedAt' => $coverage['capturedAt'] ?? null,
            'labels' => $labels,
            'options' => $options,
            'sections' => $sections,
            'count' => $count,
            'images' => $images,
            'unavailable' => $unavailable,
        ]);
    }

    private function groups(): array
    {
        return [
            'overview' => [
                'title' => __('Overview / Scan'),
                'related' => ['edit-finding', 'workflow-status'],
                'shots' => [
                    'run-scan' => __('Run scan'),
                    'scan-results' => __('translation-workbench.scan.scan_results'),
                    'captured-source-occurrences' => __('Captured source occurrences'),
                    'preserved-findings' => __('Preserved findings'),
                    'classify-source-usage' => __('translation-workbench.source.classify_source_usage'),
                ],
            ],
            'findings' => [
                'title' => __('translation-workbench.tabs.findings'),
                'related' => ['workflow-status', 'confirm-revision-approval', 'select-publication-languages'],
                'shots' => [
                    'edit-finding' => __('translation-workbench.finding.edit_finding'),
                    'create-translation-key' => __('Create translation key'),
                    'confirm-key-assignment' => __('Confirm key assignment'),
                    'shared-ui-candidates' => __('Shared / UI candidates'),
                    'create-assignment-reason' => __('Create assignment reason'),
                    'confirm-shared-key-assignment' => __('Confirm shared key assignment'),
                    'create-translation-reason' => __('Create translation reason'),
                    'edit-finding-validation-toast' => __('Finding validation message'),
                ],
            ],
            'in-progress' => [
                'title' => __('translation-workbench.tabs.in_progress'),
                'related' => ['edit-finding', 'workflow-status', 'review-selected-revisions', 'prepare-publication'],
                'shots' => [],
            ],
            'translations' => [
                'title' => __('translation-workbench.tabs.translations'),
                'related' => ['edit-finding', 'create-translation-reason', 'workflow-status'],
                'shots' => [],
            ],
            'review' => [
                'title' => __('translation-workbench.tabs.review'),
                'related' => ['edit-finding', 'workflow-status'],
                'shots' => [
                    'review-selected-revisions' => __('Review selected revisions'),
                    'confirm-revision-approval' => __('Confirm revision approval'),
                    'create-review-reason' => __('Create review reason'),
                ],
            ],
            'publication' => [
                'title' => __('translation-workbench.tabs.publication'),
                'related' => ['workflow-status'],
                'shots' => [
                    'select-publication-languages' => __('Select publication languages'),
                    'prepare-publication' => __('translation-workbench.publication.prepare_publication'),
                    'create-publication-reason' => __('Create publication reason'),
                    'publication-preview' => __('Publication preview'),
                    'publication-result' => __('Publication result'),
                ],
            ],
            'published' => [
                'title' => __('translation-workbench.tabs.published'),
                'related' => ['publication-result', 'workflow-status'],
                'shots' => [],
            ],
            'source-replacement' => [
                'title' => __('translation-workbench.source.source_replacement'),
                'related' => ['workflow-status', 'run-scan'],
                'shots' => [
                    'source-comparison' => __('translation-workbench.source.source_comparison'),
                    'source-replacement-preview' => __('translation-workbench.literal.source_replacement_preview'),
                    'source-replacement-group-preview' => __('Group preview for source replacement'),
                    'create-source-replacement-reason' => __('Create source replacement reason'),
                    'confirm-selected-source-replacements' => __('Confirm selected source replacements'),
                    'confirm-source-replacement' => __('Confirm source replacement'),
                    'source-replacement-result' => __('Source replacement result'),
                ],
            ],
            'source-issues' => [
                'title' => __('translation-workbench.tabs.source_issues'),
                'related' => ['source-comparison', 'workflow-status', 'run-scan'],
                'shots' => [],
            ],
            'completed' => [
                'title' => __('translation-workbench.tabs.completed'),
                'related' => ['workflow-status'],
                'shots' => [],
            ],
            'source-usage' => [
                'title' => __('translation-workbench.tabs.source_usage_decisions'),
                'related' => ['classify-source-usage'],
                'shots' => [
                    'source-usage-workflow' => __('Source usage workflow'),
                    'source-usage-decision' => __('Source usage decision'),
                    'create-source-usage-reason' => __('Create source usage reason'),
                ],
            ],
            'translation-files' => [
                'title' => __('translation-workbench.tabs.translation_files'),
                'related' => [],
                'shots' => [
                    'translation-file-details' => __('translation-workbench.translation.translation_file_details'),
                ],
            ],
            'shared' => [
                'title' => __('Shared views'),
                'related' => [],
                'shots' => [
                    'workflow-status' => __('translation-workbench.workflow.workflow_status'),
                ],
            ],
            'other' => [
                'title' => __('Other views'),
                'related' => [],
                'shots' => [],
            ],
        ];
    }
}
