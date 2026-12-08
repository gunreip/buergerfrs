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
                'value_changed' => __('Translation draft saved'),
                'revision_submitted' => __('Translation submitted for review'),
                'revision_approved' => __('Translation approved'),
                'revision_approval_revoked' => __('Approval revoked'),
                'revisions_published' => __('Translation published'),
                'key_assigned' => __('Key assigned'),
                'key_created_and_assigned' => __('Key created and assigned'),
                'source_rewrite_reconciled' => __('Source replacement recorded'),
                'source_movement_reconciled' => __('Source movement recorded'),
                'scan_finding_recorded' => __('Finding recorded by a scan'),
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
