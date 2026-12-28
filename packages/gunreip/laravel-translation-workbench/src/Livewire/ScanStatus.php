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
class ScanStatus extends Component
{
    #[Locked]
    public string $fingerprint;

    #[Locked]
    public string $testToken;

    public static function fingerprint(array $requirement): string
    {
        return hash('sha256', json_encode($requirement, JSON_THROW_ON_ERROR));
    }

    #[Renderless]
    public function refreshScanFreshness(TranslationWorkbenchEditorAccess $access, WorkbenchTestEnvironment $environment): void
    {
        $access->authorize();

        try {
            $environment->activate($this->testToken);
        } catch (WorkbenchModeChanged) {
            return;
        }

        $current = app(GenerationEditor::class)->scanRequirementSummary();
        if (self::fingerprint($current) !== $this->fingerprint) {
            $this->dispatch('scan-status-changed');
        }
    }

    public function render()
    {
        return view('translation-workbench::livewire.translation-workbench.scan.status');
    }
}
