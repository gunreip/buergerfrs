<?php

// app/Livewire/Admin/TranslationStatistics.php

namespace App\Livewire\Admin;

use App\Settings\AppGeneralSettings;
use App\Support\Locale\LocaleCode;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Support\WorkbenchModeChanged;
use Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use RuntimeException;

/**
 * Read-only statistics for the current Translation Workbench.
 */
class TranslationStatistics extends Component
{
    use WithPagination, WithoutUrlPagination;

    #[Locked]
    public string $detailsLocale = '';

    #[Locked]
    public string $detailsCategory = '';

    public bool $languageDetailsOpen = false;

    public function openLanguageDetails(string $locale, string $category): void
    {
        abort_unless(in_array($category, ['unpublished', 'open_revisions'], true) && $locale !== '' && strlen($locale) <= 64, 422);

        $this->detailsLocale = $locale;
        $this->detailsCategory = $category;
        $this->resetPage('languageProgressPage');
        $this->languageDetailsOpen = true;
    }

    public function render(): View
    {
        return view('components.admin.⚡translation-statistics', [
            'workbench' => $this->workbenchStatistics(),
        ]);
    }

    private function workbenchStatistics(): ?array
    {
        try {
            $environment = app(WorkbenchTestEnvironment::class);
            $testToken = $environment->currentToken();
            $environment->activate($testToken);
            $editor = app(GenerationEditor::class);
            $settings = app(AppGeneralSettings::class);
            $sourceLocale = TranslationWorkbenchEditorLocales::SOURCE;
            $locales = array_map(LocaleCode::normalize(...), [
                $sourceLocale, $settings->locale, ...$settings->availableLocales,
            ]);

            return [
                'test' => $testToken !== '',
                'queues' => $editor->workflowQueueCounts(),
                'pending_source_files' => $editor->pendingSourceReplacementFiles(),
                'recent_scans' => $editor->recentScans(6),
                'source_locale' => $sourceLocale,
                'language_progress' => $editor->languageProgress(array_filter($locales)),
                'language_details' => $this->languageDetailsOpen && $this->detailsLocale !== ''
                    ? $editor->languageProgressPage($this->detailsLocale, $this->detailsCategory, (int) $this->getPage('languageProgressPage'))
                    : null,
            ];
        } catch (WorkbenchModeChanged $error) {
            throw $error;
        } catch (RuntimeException $error) {
            report($error);

            return null;
        }
    }
}
