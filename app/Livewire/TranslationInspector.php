<?php

namespace App\Livewire;

use App\Settings\AppGeneralSettings;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

class TranslationInspector extends Component
{
    private const SESSION_KEY = 'translation-inspector.active';

    #[Locked]
    public string $placement;

    protected $listeners = ['translation-inspector-changed' => '$refresh'];

    public function setEnabled(bool $enabled): void
    {
        abort_unless($this->allowed(), 403);

        $settings = app(AppGeneralSettings::class);
        if ($this->placement === 'settings') {
            if ($enabled !== ($settings->translationInspectorMode !== '')) {
                $settings->translationInspectorMode = $enabled ? (string) Str::uuid() : '';
                $settings->save();
            }
            if (! $enabled) {
                session()->forget(self::SESSION_KEY);
            }
        } elseif ($enabled) {
            abort_unless($this->placement === 'workbench' && $settings->translationInspectorMode !== '', 403);
            session()->put(self::SESSION_KEY, $this->grant($settings));
        } else {
            session()->forget(self::SESSION_KEY);
        }

        $this->dispatch('translation-inspector-changed');
    }

    public function render(): View
    {
        $visible = $enabled = false;
        if (($this->placement !== 'floating' || session()->has(self::SESSION_KEY)) && $this->allowed()) {
            $settings = app(AppGeneralSettings::class);
            $available = $settings->translationInspectorMode !== '';
            $active = $available && session(self::SESSION_KEY) === $this->grant($settings);
            $visible = match ($this->placement) {
                'settings' => true,
                'workbench' => $available,
                'floating' => $active,
                default => false,
            };
            $enabled = $this->placement === 'settings' ? $available : $active;
        }

        return view('livewire.translation-inspector', compact('visible', 'enabled'));
    }

    private function allowed(): bool
    {
        if (config('app.env') !== 'local' || ! auth()->check()) {
            return false;
        }

        try {
            app(TranslationWorkbenchEditorAccess::class)->authorize();

            return true;
        } catch (AuthorizationException) {
            return false;
        }
    }

    private function grant(AppGeneralSettings $settings): array
    {
        return ['user' => auth()->id(), 'mode' => $settings->translationInspectorMode];
    }
}
