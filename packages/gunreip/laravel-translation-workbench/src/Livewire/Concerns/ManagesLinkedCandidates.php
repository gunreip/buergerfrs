<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Flux\Flux;
use Gunreip\TranslationWorkbench\Generation\AutomaticWorkflow;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use RuntimeException;

trait ManagesLinkedCandidates
{
    public bool $linkedCandidatesOpen = false;

    #[Locked]
    public array $linkedCandidateRows = [];

    #[Locked]
    public string $linkedCandidateLocale = '';

    public array $linkedCandidateIds = [];

    public function openLinkedCandidates(): void
    {
        $this->linkedCandidateLocale = $this->reasonTargetLocale();
        $this->linkedCandidateRows = array_values(app(GenerationEditor::class)->linkedCandidates($this->linkedCandidateLocale, $this->sourceArea));
        $this->linkedCandidateIds = [];
        $this->linkedCandidatesOpen = true;
    }

    public function updatedLinkedCandidatesOpen(bool $open): void
    {
        if (! $open) {
            $this->linkedCandidateRows = $this->linkedCandidateIds = [];
        }
    }

    #[Renderless]
    public function loadLinkedCandidateDetails(int $key): string
    {
        $group = collect($this->linkedCandidateRows)->whereStrict('key_id', $key)->values();
        if (! $this->linkedCandidatesOpen || $group->isEmpty() || $this->linkedCandidateLocale !== $this->reasonTargetLocale()) {
            return e(__('Review the shared candidates again.'));
        }

        $locale = $this->linkedCandidateLocale;
        $details = app(GenerationEditor::class)->linkedCandidateDetails(
            $key, $group->first()['full_name'], $locale, $group->pluck('id')->all()
        );

        return view('translation-workbench::livewire.translation-workbench.modals.linked-candidate-details', [
            'details' => $details,
            'additional' => $group,
            'locale' => $locale,
            'flags' => $this->translationFlagCountries([$locale]),
        ])->render();
    }

    public function confirmLinkedCandidates(): void
    {
        $rows = array_column($this->linkedCandidateRows, null, 'id');
        $selection = [];
        try {
            foreach ($this->linkedCandidateIds as $id) {
                if ((! is_int($id) && ! is_string($id)) || ! isset($rows[$id])) {
                    throw new RuntimeException(__('Review the shared candidates again.'));
                }
                $selection[$id] = $rows[$id];
            }
            if (! $this->linkedCandidatesOpen || ! $selection || $this->linkedCandidateLocale !== $this->reasonTargetLocale()) {
                throw new RuntimeException(__('Review the shared candidates again.'));
            }
            $actor = $this->authorizeAutomaticWorkflow();
            $count = app(GenerationEditor::class)->assignLinkedCandidates($selection, $this->linkedCandidateLocale, $actor, $this->sourceArea);
        } catch (RuntimeException $error) {
            Flux::toast(heading: __('Shared assignment failed'), text: $error->getMessage(), variant: 'danger');

            return;
        }

        $this->linkedCandidatesOpen = false;
        $this->linkedCandidateRows = $this->linkedCandidateIds = [];
        $this->dispatch('workbench-tab-counts-invalidated');
        $this->successToast(__('Shared key assignment confirmed'), __('Findings linked: :count', ['count' => $count]));

        try {
            $this->automaticWorkflowRun = app(AutomaticWorkflow::class)->startLinkedSource($selection, $this->linkedCandidateLocale, $actor);
            $this->automaticWorkflowFollowUp = [];
            session()->put('workbench.automatic-run', $this->automaticWorkflowRun);
            $this->resumeAutomaticWorkflow();
        } catch (RuntimeException $error) {
            Flux::toast(heading: __('Assignments saved. Source replacement could not start.'), text: $error->getMessage(), variant: 'warning');
        }
    }
}
