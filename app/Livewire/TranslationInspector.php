<?php

namespace App\Livewire;

use App\Settings\AppGeneralSettings;
use App\Support\Audit\AdminActivity;
use App\Support\TranslationInspectorSession;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Renderless;
use Livewire\Component;

class TranslationInspector extends Component
{
    #[Locked]
    public string $placement;

    protected $listeners = ['translation-inspector-changed' => '$refresh'];

    #[Renderless]
    public function lookupFinding(string $path, int $line, int $column, string $hash): array
    {
        abort_unless($this->placement === 'floating' && TranslationInspectorSession::active(), 403);

        if (app(WorkbenchTestEnvironment::class)->currentToken() !== '') {
            return ['message' => __('Finding lookup is unavailable in the test environment.')];
        }

        $editor = app(GenerationEditor::class);
        $finding = $editor->inspectorFinding($path, $line, $column, $hash);
        if ($finding === null) {
            return ['message' => __('No unique active finding matches this source position. Run a new scan and try again.')];
        }

        return [
            'id' => $finding,
            'assignment' => $editor->inspectorAssignment($finding),
            'url' => URL::temporarySignedRoute('admin.translation-workbench', now()->addMinutes(30), [
                'inspect_finding' => $finding,
                'user' => auth()->id(),
                ...compact('path', 'line', 'column', 'hash'),
            ]),
        ];
    }

    public function setEnabled(bool $enabled): void
    {
        abort_unless(TranslationInspectorSession::allowed(), 403);

        $settings = app(AppGeneralSettings::class);
        if ($this->placement === 'settings') {
            if ($enabled !== ($settings->translationInspectorMode !== '')) {
                $settings->translationInspectorMode = $enabled ? (string) Str::uuid() : '';
                $settings->save();
                app(AdminActivity::class)->record(
                    event: 'admin.settings.translation_inspector_mode.changed',
                    description: __('Translation inspector mode changed'),
                    properties: ['before' => ['enabled' => ! $enabled], 'after' => ['enabled' => $enabled]],
                );
            }
            if (! $enabled) {
                TranslationInspectorSession::disable();
            }
        } elseif ($enabled) {
            abort_unless($this->placement === 'workbench', 403);
            TranslationInspectorSession::enable();
            $this->js('window.location.reload()');

            return;
        } else {
            TranslationInspectorSession::disable();
        }

        $this->dispatch('translation-inspector-changed');
    }

    public function render(): View
    {
        $active = TranslationInspectorSession::active();
        $available = $this->placement !== 'floating' && TranslationInspectorSession::allowed();
        $global = $available && app(AppGeneralSettings::class)->translationInspectorMode !== '';
        $visible = match ($this->placement) {
            'settings' => $available,
            'workbench' => $global,
            'floating' => $active,
            default => false,
        };
        $enabled = $this->placement === 'settings' ? $global : $active;

        return view('livewire.translation-inspector', compact('visible', 'enabled'));
    }
}
