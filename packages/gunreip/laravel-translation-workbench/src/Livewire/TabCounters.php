<?php

namespace Gunreip\TranslationWorkbench\Livewire;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Support\WorkbenchModeChanged;
use Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Component;

#[Isolate]
class TabCounters extends Component
{
    #[Locked]
    public string $target;

    #[Locked]
    public bool $onlyMine;

    #[Locked]
    public string $testToken;

    #[Renderless]
    public function refreshCounts(TranslationWorkbenchEditorAccess $access, WorkbenchTestEnvironment $environment): void
    {
        $access->authorize();

        try {
            $environment->activate($this->testToken);
        } catch (WorkbenchModeChanged) {
            // A tab counter request from the previous workbench mode may still be in flight.
            return;
        }

        $counts = app(GenerationEditor::class)->tabCounts(
            $this->target,
            $this->onlyMine ? (int) auth()->id() : null,
            $this->testToken,
        );

        $this->dispatch('workbench-tab-counts-updated', counts: $counts, onlyMine: $this->onlyMine, testToken: $this->testToken);
    }

    public function render()
    {
        return view('translation-workbench::livewire.translation-workbench.tabs.counters');
    }
}
