<?php

namespace App\Livewire;

use App\Settings\AppGeneralSettings;
use App\Support\TranslationInspectorSession;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

class TranslationInspector extends Component
{
    #[Locked]
    public string $placement;

    protected $listeners = ['translation-inspector-changed' => '$refresh'];

    public function setEnabled(bool $enabled): void
    {
        abort_unless(TranslationInspectorSession::allowed(), 403);

        $settings = app(AppGeneralSettings::class);
        if ($this->placement === 'settings') {
            if ($enabled !== ($settings->translationInspectorMode !== '')) {
                $settings->translationInspectorMode = $enabled ? (string) Str::uuid() : '';
                $settings->save();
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
