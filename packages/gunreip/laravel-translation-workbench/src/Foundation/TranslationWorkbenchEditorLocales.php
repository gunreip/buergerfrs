<?php

namespace Gunreip\TranslationWorkbench\Foundation;

use App\Models\Locale;
use App\Settings\AppGeneralSettings;
use App\Support\Locale\LocaleCode;

/** The existing source, main target and active variant selection shared by UI and scalar edits. */
class TranslationWorkbenchEditorLocales
{
    public const SOURCE = 'en';

    /** Flux expects a country code, with configured defaults for language-only locales. */
    public static function flagCountries(array $locales): array
    {
        $path = base_path('vendor/outhebox/blade-flags/config/language-countries.json');
        $defaults = is_file($path) ? json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR) : [];
        $result = [];
        foreach (array_unique($locales) as $locale) {
            $parts = LocaleCode::parts($locale);
            $language = $parts['language'];
            $country = $parts['country']
                ?? config('blade-flags.language_overrides.' . $language . '.default')
                ?? ($defaults[$language]['default'] ?? null);
            $result[$locale] = is_string($country) && preg_match('/^[a-z]{2}$/i', $country)
                ? strtoupper($country) : null;
        }

        return $result;
    }

    public function resolve(): array
    {
        $configuredLocale = LocaleCode::normalize((string) (app(AppGeneralSettings::class)->locale ?? app()->getLocale()));
        $configuredLocale = $configuredLocale !== '' ? $configuredLocale : 'de';
        $activeLanguage = (string) (LocaleCode::parts($configuredLocale)['language'] ?? $configuredLocale);
        $activeLocale = $configuredLocale;
        $activeSubLocales = Locale::query()
            ->where('is_active', true)
            ->ordered()
            ->get(['code', 'normalized_code'])
            ->map(static fn (Locale $locale): string => LocaleCode::normalize((string) ($locale->normalized_code ?: $locale->code)))
            ->filter(static fn (string $locale): bool => $locale !== '')
            ->filter(static function (string $locale) use ($activeLanguage, $activeLocale): bool {
                return (string) (LocaleCode::parts($locale)['language'] ?? '') === $activeLanguage
                    && str_starts_with($locale, $activeLocale.'-');
            })
            ->unique()
            ->values()
            ->all();

        return [
            'source' => self::SOURCE,
            'active' => $activeLocale,
            'sub' => $activeSubLocales,
        ];
    }
}
