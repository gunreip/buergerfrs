<?php

namespace App\Support;

use App\Settings\AppGeneralSettings;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Illuminate\Auth\Access\AuthorizationException;

final class TranslationInspectorSession
{
    private const KEY = 'translation-inspector.active';

    public static function allowed(): bool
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

    public static function active(): bool
    {
        if (config('app.env') !== 'local' || ! session()->has(self::KEY)) {
            return false;
        }

        $mode = app(AppGeneralSettings::class)->translationInspectorMode;

        return $mode !== '' && session(self::KEY) === ['user' => auth()->id(), 'mode' => $mode]
            && self::allowed();
    }

    public static function enable(): void
    {
        $mode = app(AppGeneralSettings::class)->translationInspectorMode;
        abort_unless($mode !== '' && self::allowed(), 403);
        session()->put(self::KEY, ['user' => auth()->id(), 'mode' => $mode]);
    }

    public static function disable(): void
    {
        session()->forget(self::KEY);
    }
}
