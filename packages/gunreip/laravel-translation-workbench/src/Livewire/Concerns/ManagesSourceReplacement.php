<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Flux\Flux;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementWriter;
use Gunreip\TranslationWorkbench\Generation\SourceScanRequired;
use Livewire\Attributes\Locked;

trait ManagesSourceReplacement
{
    public function updatedSourceReplacementSearch(): void
    {
        $this->resetEmptyTextSearch('sourceReplacementSearch');
        $this->resetPage('sourceReplacementPage');
    }

    public string $sourceReplacementFindingId = '';

    public function updatedSourceReplacementFindingId(): void
    {
        $this->resetPage('sourceReplacementPage');
    }

    public string $sourceReplacementKeyId = '';

    public function updatedSourceReplacementKeyId(): void
    {
        $this->resetPage('sourceReplacementPage');
    }

    public bool $sourcePreviewOpen = false;

    #[Locked]
    public array $sourcePreview = [];

    public bool $sourceRunOpen = false;

    public string $sourceReason = '';

    public string $sourceCloseReason = '';

    #[Locked]
    public array $sourceRun = [];

    #[Locked]
    public array $sourceReplacementGroup = [];

    #[Locked]
    public array $sourceGroupCheck = [];

    public function checkSelectedSourceFindings(): void
    {
        $this->resetValidation('sourceReplacementGroup');
        $this->sourceGroupCheck = [];
        if ($this->sourceReplacementGroup === []) {
            $this->addError('sourceReplacementGroup', __('translation-workbench.translation.select_a_translation_key_first'));

            return;
        }
        try {
            $this->sourceGroupCheck = app(GenerationEditor::class)->checkSourceReplacementGroup(
                $this->sourceReplacementGroup['key_id'],
                $this->sourceReplacementGroup['finding_ids']
            );
            $this->sourceReplacementCheckVersion++;
        } catch (\RuntimeException $error) {
            $this->addError('sourceReplacementGroup', $error->getMessage());
        }
    }

    public function selectSourceReplacementGroup(int $finding): void
    {
        $this->resetValidation('sourceReplacementGroup');
        // A group stays fixed until explicitly released, including across pages and filters.
        if ($this->sourceReplacementGroup !== []) {
            return;
        }
        try {
            $this->sourceReplacementGroup = app(GenerationEditor::class)->sourceReplacementGroup($finding);
        } catch (\RuntimeException $error) {
            $this->addError('sourceReplacementGroup', $error->getMessage());
        }
    }

    public function releaseSourceReplacementGroup(): void
    {
        $this->sourcePreviewOpen = false;
        $this->sourcePreview = [];
        $this->sourceComparisonOpen = false;
        $this->sourceComparison = [];
        $this->sourceReplacementGroup = [];
        $this->sourceGroupCheck = [];
        $this->resetValidation('sourceReplacementGroup');
    }

    #[Locked]
    public int $sourceReplacementCheckVersion = 0;

    public string $sourceReplacementSearch = '';

    public int $sourceReplacementPerPage = 25;

    public function updatedSourceReplacementPerPage(): void
    {
        if (! in_array($this->sourceReplacementPerPage, [10, 25, 50, 100], true)) {
            $this->sourceReplacementPerPage = 25;
        }
    }

    public function previewSelectedSourceGroup(): void
    {
        $this->resetValidation('sourcePreview');
        $this->sourcePreviewOpen = false;
        $this->sourcePreview = [];
        $this->sourceReason = '';
        if ($this->sourceReplacementGroup === []) {
            $this->addError('sourcePreview', __('translation-workbench.translation.select_a_translation_key_first'));

            return;
        }
        try {
            $writer = app(SourceReplacementWriter::class);
            $pending = $writer->pendingBatchForKey($this->sourceReplacementGroup['key_id']);
            if ($pending !== null) {
                $this->editorOpen = $this->sourceComparisonOpen = false;
                $this->openSourceRun($pending);

                return;
            }
            $this->sourcePreview = $writer->previewBatch(
                $this->sourceReplacementGroup['key_id'],
                $this->sourceReplacementGroup['finding_ids']
            );
            $languages = app(TranslationWorkbenchEditorLocales::class)->resolve();
            $this->sourcePreview['translation_files'] = app(GenerationEditor::class)->translationFiles(
                (int) $this->sourcePreview['key_id'],
                $this->sourcePreview['key'],
                array_values(array_unique(['en', $languages['active'], ...$languages['sub']]))
            );
            $this->editorOpen = $this->sourceComparisonOpen = false;
            $this->sourcePreviewOpen = true;
        } catch (\RuntimeException $error) {
            $this->addError('sourcePreview', $error->getMessage());
        }
    }

    public function previewSelectedSource(int $finding): void
    {
        $this->resetValidation('sourcePreview');
        $this->sourcePreview = [];
        $this->sourcePreviewOpen = false;
        $this->sourceReason = '';
        if (! in_array($finding, $this->sourceReplacementGroup['finding_ids'] ?? [], true)) {
            $this->addError('sourcePreview', __('Select this translation key before opening its source preview.'));

            return;
        }
        try {
            $this->sourcePreview = app(GenerationEditor::class)->sourceReplacementPreviewForGroup(
                $finding,
                $this->sourceReplacementGroup['key_id'],
                $this->sourceReplacementGroup['finding_ids']
            );
            $this->editorOpen = false;
            $this->sourceComparisonOpen = false;
            $languages = app(TranslationWorkbenchEditorLocales::class)->resolve();
            $this->sourcePreview['translation_files'] = app(GenerationEditor::class)->translationFiles(
                (int) $this->sourcePreview['key_id'],
                $this->sourcePreview['key'],
                array_values(array_unique(['en', $languages['active'], ...$languages['sub']]))
            );
            $this->sourcePreviewOpen = true;
        } catch (\RuntimeException $error) {
            $this->addError('sourcePreview', $error->getMessage());
        }
    }

    public function previewSource(): void
    {
        $this->resetValidation('sourcePreview');
        $this->sourcePreview = [];
        $this->sourcePreviewOpen = false;
        $this->sourceReason = '';
        $finding = $this->context['finding'] ?? [];
        $assignedKey = $this->storedAssignmentKey();
        if (! $this->editorOpen || ($finding['status'] ?? null) !== 'active' || $assignedKey === null || empty($finding['link_id'])) {
            $this->addError('sourcePreview', __('Open a finding with an explicit key assignment first.'));

            return;
        }
        if (trim($this->assignmentKey) !== $assignedKey) {
            $this->addError('sourcePreview', __('Save the new key assignment or select the saved key again before opening the preview.'));

            return;
        }
        try {
            $this->sourcePreview = app(GenerationEditor::class)->sourcePreview(
                $this->selected,
                (int) $this->context['finding']['key_id'],
                (int) $this->context['finding']['link_id'],
                'en'
            );
            $languages = app(TranslationWorkbenchEditorLocales::class)->resolve();
            $this->sourcePreview['translation_files'] = app(GenerationEditor::class)->translationFiles(
                (int) $this->sourcePreview['key_id'],
                $this->sourcePreview['key'],
                array_values(array_unique(['en', $languages['active'], ...$languages['sub']]))
            );
            $this->forceRender();
            $this->sourcePreviewOpen = true;
        } catch (\RuntimeException $error) {
            $this->addError('sourcePreview', $error->getMessage());
        }
    }

    public function prepareSource(): void
    {
        $this->validate(['sourceReason' => 'required|string|min:3|max:2000']);
        if (! $this->sourcePreviewOpen || ! ($this->sourcePreview['ready'] ?? false)) {
            $this->addError('sourcePreview', __('Open a ready source preview first.'));

            return;
        }
        try {
            $run = ($this->sourcePreview['batch'] ?? false)
                ? app(SourceReplacementWriter::class)->prepareBatch(
                    $this->sourcePreview['key_id'],
                    $this->sourcePreview['finding_ids'],
                    $this->sourcePreview['fingerprint'],
                    (int) auth()->id(),
                    $this->sourceReason
                )
                : app(SourceReplacementWriter::class)->prepare(
                    $this->sourcePreview['finding'],
                    $this->sourcePreview['source_locale'],
                    $this->sourcePreview['fingerprint'],
                    (int) auth()->id(),
                    $this->sourceReason
                );
            $this->sourcePreviewOpen = false;
            $this->openSourceRun($run);
            if ($this->sourceRunOpen && ($this->sourceRun['batch'] ?? false)) {
                $this->successToast(
                    __('translation-workbench.source.selected_source_replacements_prepared'),
                    __('translation-workbench.literal.review_the_file_operations_and_confirm_to_write_the_changes')
                );
            }
        } catch (\RuntimeException $error) {
            if ($error instanceof SourceScanRequired) {
                $this->sourcePreview['ready'] = false;
                $this->sourcePreview['blocker'] = $error->getMessage();
                $this->sourcePreview['scan_required'] = $error->details();
            }
            $this->addError('sourcePreview', $error->getMessage());
        }
    }

    public function openSourceRun(string $run): void
    {
        $this->resetValidation('sourceRun');
        $this->sourceRun = [];
        $this->sourceRunOpen = false;
        try {
            $this->sourceRun = app(SourceReplacementWriter::class)->inspect($run);
            $this->sourceRunOpen = true;
            $this->sourceCloseReason = '';
        } catch (\RuntimeException $error) {
            $this->addError('sourceRun', $error->getMessage());
        }
    }

    public function applySource(): void
    {
        if (! $this->sourceRunOpen || ! $this->sourceRun) {
            return;
        }
        $run = $this->sourceRun['run'];
        $batch = $this->sourceRun['batch'] ?? false;
        $writer = app(SourceReplacementWriter::class);
        $this->resetValidation('sourceRun');
        try {
            $result = $writer->apply($run, (int) auth()->id());
            if ($batch) {
                Flux::toast(
                    heading: __('translation-workbench.source.selected_source_replacements_completed'),
                    text: __('translation-workbench.literal-blade-value.key_key_files_files_run_a_new_scan_to_confirm_the_updated_source_positions', [
                        'key' => $result['key'],
                        'files' => count($this->sourceRun['files']),
                    ]),
                    variant: 'success',
                    duration: 5000
                );
            } else {
                $this->successToast(
                    __('translation-workbench.source.source_replacement_completed'),
                    __('translation-workbench.finding.run_run_successor_finding_ids_ids', [
                        'run' => $this->sourceRun['run'],
                        'ids' => '#'.implode(', #', array_column($result['successors'], 'successor')),
                    ])
                );
            }
            $this->sourceRun = $writer->inspect($run);
            $this->sourceCloseReason = '';
            if ($this->editorOpen) {
                $this->open((int) $result['successors'][0]['successor']);
            }
            if ($this->sourceReplacementGroup !== []) {
                $this->sourceGroupCheck = [];
                try {
                    $remaining = app(GenerationEditor::class)->remainingSourceGroupIds((int) $this->sourceReplacementGroup['key_id']);
                    $this->sourceReplacementGroup = $remaining
                        ? array_replace($this->sourceReplacementGroup, ['finding_ids' => $remaining]) : [];
                } catch (\RuntimeException) {
                    $this->sourceReplacementGroup = [];
                }
            }
        } catch (\RuntimeException $error) {
            try {
                $this->sourceRun = $writer->inspect($run);
            } catch (\RuntimeException) {
                // Keep the original error visible if the file has disappeared.
            }
            if ($batch) {
                Flux::toast(
                    heading: __('translation-workbench.source.check_source_replacement_status'),
                    text: $error->getMessage(),
                    variant: 'danger',
                    duration: 0
                );
            } else {
                $this->addError('sourceRun', $error->getMessage());
            }
        }
    }

    public function acknowledgeSourceBatch(): void
    {
        if (! $this->sourceRunOpen || ! ($this->sourceRun['batch'] ?? false) || $this->sourceRun['state'] !== 'complete') {
            return;
        }

        try {
            app(SourceReplacementWriter::class)->acknowledgeBatch($this->sourceRun['run'], (int) auth()->id());
            $this->sourceRunOpen = false;
            $this->sourceRun = [];
        } catch (\RuntimeException $error) {
            Flux::toast(heading: __('translation-workbench.batch.could_not_confirm_the_batch_result'), text: $error->getMessage(), variant: 'danger');
        }
    }

    public function closeSource(): void
    {
        $this->validate(['sourceCloseReason' => 'required|string|min:3|max:2000']);
        if (! $this->sourceRunOpen || ! $this->sourceRun) {
            return;
        }
        try {
            app(SourceReplacementWriter::class)->close($this->sourceRun['run'], (int) auth()->id(), $this->sourceCloseReason);
            $this->openSourceRun($this->sourceRun['run']);
        } catch (\RuntimeException $error) {
            $this->addError('sourceRun', $error->getMessage());
        }
    }
}
