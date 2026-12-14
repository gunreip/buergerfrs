<?php

namespace Gunreip\TranslationWorkbench\Livewire;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class TwGraphWorkingFindingHistory extends Component
{
    use WithPagination;

    #[Locked]
    public int $findingId;

    #[Locked]
    public string $locale;

    public function boot(TranslationWorkbenchEditorAccess $access, WorkbenchTestEnvironment $environment): void
    {
        $access->authorize();
        abort_if($environment->currentToken() !== '', 404);
    }

    public function mount(mixed $finding, mixed $locale): void
    {
        abort_unless(is_string($finding) && preg_match('/^[1-9][0-9]{0,17}$/D', $finding), 404);
        abort_unless(is_string($locale) && preg_match('/^[a-zA-Z0-9_-]{1,35}$/D', $locale), 404);
        $this->findingId = (int) $finding;
        $this->locale = $locale;
    }

    public function render(): View
    {
        $history = app(GenerationEditor::class)->workingFindingHistory(
            $this->findingId,
            $this->locale,
            (int) $this->getPage('workingHistoryPage'),
        );
        abort_if($history === null, 404);
        $history['events']->through(static function (array $event): array {
            $event['label'] = match ($event['event_type']) {
                'value_changed' => __('translation-workbench.translation.translation_draft_saved'),
                'revision_submitted' => __('translation-workbench.translation.translation_submitted_for_review'),
                'revision_approved' => __('translation-workbench.translation.translation_approved'),
                'revision_approval_revoked' => __('translation-workbench.approval.approval_revoked'),
                'revisions_published' => __('translation-workbench.translation.translation_published'),
                'key_assigned' => __('translation-workbench.key.key_assigned'),
                'key_created_and_assigned' => __('translation-workbench.key.key_created_and_assigned'),
                'source_rewrite_reconciled' => __('translation-workbench.source.source_replacement_recorded'),
                'source_movement_reconciled' => __('translation-workbench.source.source_movement_recorded'),
                'scan_finding_recorded' => __('translation-workbench.finding.finding_recorded_by_a_scan'),
                default => str($event['event_type'])->headline()->toString(),
            };

            return $event;
        });

        $sourceLocale = TranslationWorkbenchEditorLocales::SOURCE;

        return view('translation-workbench::livewire.tw-graph.data-driven.working-finding-history', $history + [
            'sourceLocale' => $sourceLocale,
            'targetLocale' => $this->locale,
            'flagCountries' => TranslationWorkbenchEditorLocales::flagCountries([$sourceLocale, $this->locale]),
        ]);
    }
}
