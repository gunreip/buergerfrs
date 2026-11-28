<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use App\Support\Locale\LocaleCode;
use Collator;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Locked;
use RuntimeException;

trait BrowsesTranslationFiles
{
    public array $fileFilters = ['group' => '', 'locale' => '', 'status' => '', 'perPage' => 25];
    public string $translationFileDetail = '';
    public string $translationFileKeySearch = '';
    public int $translationFileKeysPerPage = 25;

    #[Locked]
    public ?string $translationFileKeysSort = null;

    #[Locked]
    public string $translationFileKeysDirection = 'asc';

    public bool $translationFileSortOpen = false;

    #[Locked]
    public string $translationFileToSort = '';

    public function updatedFileFilters(): void
    {
        $this->resetPage('translationFilesPage');
        $this->translationFileDetail = '';
    }

    public function showTranslationFile(string $relative): void
    {
        $this->translationFileDetail = $relative;
        $this->translationFileKeySearch = '';
        $this->reset('translationFileKeysSort', 'translationFileKeysDirection');
        $this->resetEmptyTextSearch('translationFileKeySearch');
        $this->resetPage('translationFileKeysPage');
        $this->modal('translation-file-details')->show();
    }

    public function confirmTranslationFileSort(string $relative): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        $this->resetValidation('translationFileSort');
        $this->translationFileToSort = $relative;
        $this->translationFileSortOpen = true;
    }

    public function cancelTranslationFileSort(): void
    {
        $this->reset('translationFileSortOpen', 'translationFileToSort');
        $this->resetValidation('translationFileSort');
    }

    public function sortTranslationFile(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        if (!$this->translationFileSortOpen || $this->translationFileToSort === '') {
            return;
        }

        $relative = $this->translationFileToSort;
        $this->resetValidation('translationFileSort');
        try {
            $result = app(GenerationPublisher::class)->sortLanguageFile($relative, (int) auth()->id());
            $this->cancelTranslationFileSort();
            \Flux\Flux::toast(
                heading: $result['changed'] ? __('translation-workbench.language.language_file_sorted') : __('translation-workbench.language.language_file_was_already_sorted'),
                text: 'lang/'.$relative,
                variant: 'success',
            );
        } catch (RuntimeException $error) {
            $this->addError('translationFileSort', __($error->getMessage()));
        }
    }

    public function updatedTranslationFileKeySearch(): void
    {
        $this->resetEmptyTextSearch('translationFileKeySearch');
        $this->resetPage('translationFileKeysPage');
    }

    public function updatedTranslationFileKeysPerPage(): void
    {
        if (!in_array($this->translationFileKeysPerPage, [10, 25, 50, 100], true)) {
            $this->translationFileKeysPerPage = 25;
        }
        $this->resetPage('translationFileKeysPage');
    }

    public function sortTranslationFileKeys(string $column): void
    {
        if (! in_array($column, ['key', 'value', 'findings'], true)) {
            return;
        }

        $this->translationFileKeysDirection = $this->translationFileKeysSort === $column
            && $this->translationFileKeysDirection === 'asc' ? 'desc' : 'asc';
        $this->translationFileKeysSort = $column;
        $this->resetPage('translationFileKeysPage');
    }

    public function openFileKeyFindings(string $key, bool $archived = false): void
    {
        $this->tab = 'findings';
        $this->status = $archived ? 'obsolete' : 'active';
        $this->includeArchived = $archived;
        $this->findingId = '';
        $this->search = $key;
        $this->searchCaseSensitive = false;
        $this->searchWholeWord = false;
        $this->searchWholeLiteral = false;
        $this->unassignedOnly = false;
        $this->resetPage('findingsPage');
    }

    private function translationFileData(GenerationEditor $repository): array
    {
        $files = $repository->translationFileInventory();
        $editorLocales = app(TranslationWorkbenchEditorLocales::class)->resolve();
        $languageSummary = [];
        foreach ([$editorLocales['source'], $editorLocales['active'], ...$editorLocales['sub']] as $locale) {
            $locale = LocaleCode::normalize($locale);
            $languageSummary[$locale] ??= ['locale' => $locale, 'total' => 0, 'allowed' => 0, 'migration' => 0, 'separate' => 0];
        }
        foreach ($files as $file) {
            $locale = LocaleCode::normalize($file['locale']);
            if (!isset($languageSummary[$locale])) {
                continue;
            }
            $languageSummary[$locale]['total']++;
            $languageSummary[$locale][$file['status']]++;
        }
        $rows = array_values(array_filter($files, fn ($file) =>
            ($this->fileFilters['group'] === '' || $file['group'] === $this->fileFilters['group'])
            && ($this->fileFilters['locale'] === '' || $file['locale'] === $this->fileFilters['locale'])
            && ($this->fileFilters['status'] === '' || ($this->fileFilters['status'] === 'error' ? $file['error'] !== null : $file['status'] === $this->fileFilters['status']))
        ));
        $perPage = in_array((int) $this->fileFilters['perPage'], [10, 25, 50, 100], true) ? (int) $this->fileFilters['perPage'] : 25;
        $page = max(1, min((int) $this->getPage('translationFilesPage'), max(1, (int) ceil(count($rows) / $perPage))));
        $detail = collect($files)->firstWhere('relative', $this->translationFileDetail);
        $sortFile = $this->translationFileSortOpen
            ? collect($files)->firstWhere('relative', $this->translationFileToSort)
            : null;
        $search = trim($this->translationFileKeySearch);
        $pattern = \App\View\Components\Ui\Text\Highlight::pattern(
            $search,
            $this->textSearchOptions['translationFileKeySearch']['case'] ?? false,
            $this->textSearchOptions['translationFileKeySearch']['word'] ?? false,
        );
        $keys = array_values(array_filter($detail['keys'] ?? [], fn ($entry) =>
            $search === '' || preg_match($pattern, $entry['key']) === 1 || preg_match($pattern, $entry['value']) === 1
        ));
        $sort = $this->translationFileKeysSort;
        if ($sort !== null && $detail !== null) {
            $direction = $this->translationFileKeysDirection === 'desc' ? -1 : 1;
            $collator = $sort === 'value' && class_exists(Collator::class)
                ? Collator::create(LocaleCode::toIcu($detail['locale']))
                : null;
            usort($keys, static function (array $left, array $right) use ($sort, $direction, $collator): int {
                $order = match ($sort) {
                    'findings' => $left['findings'] <=> $right['findings'],
                    'value' => $collator?->compare($left['value'], $right['value']),
                    default => strcmp($left['key'], $right['key']),
                };
                if (! is_int($order)) {
                    $order = strnatcasecmp($left['value'], $right['value']);
                }

                return $order === 0 ? strcmp($left['key'], $right['key']) : $direction * $order;
            });
        }
        $keysPerPage = in_array($this->translationFileKeysPerPage, [10, 25, 50, 100], true) ? $this->translationFileKeysPerPage : 25;
        $keyPage = max(1, min((int) $this->getPage('translationFileKeysPage'), max(1, (int) ceil(count($keys) / $keysPerPage))));
        return [
            'languageSummary' => array_values($languageSummary),
            'uniqueKeys' => count(array_unique(array_merge([], ...array_map(fn ($file) => array_column($file['keys'], 'key'), $rows)))),
            'values' => array_sum(array_map(fn ($file) => count($file['keys']), $rows)),
            'unreadable' => count(array_filter($rows, fn ($file) => $file['error'] !== null)),
            'rows' => new LengthAwarePaginator(array_slice($rows, ($page - 1) * $perPage, $perPage), count($rows), $perPage, $page, ['pageName' => 'translationFilesPage']),
            'groups' => collect($files)->pluck('group')->unique()->sort()->values()->all(),
            'locales' => collect($files)->pluck('locale')->unique()->sort()->values()->all(),
            'detail' => $detail,
            'sortLocale' => $sortFile['locale'] ?? null,
            'keys' => new LengthAwarePaginator(array_slice($keys, ($keyPage - 1) * $keysPerPage, $keysPerPage), count($keys), $keysPerPage, $keyPage, ['pageName' => 'translationFileKeysPage']),
        ];
    }
}
