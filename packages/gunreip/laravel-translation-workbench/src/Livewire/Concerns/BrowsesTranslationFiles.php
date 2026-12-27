<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use App\Support\Locale\LocaleCode;
use App\View\Components\Ui\Text\Highlight;
use Collator;
use Flux\Flux;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use RuntimeException;

trait BrowsesTranslationFiles
{
    public string $translationFilesSection = 'project';

    public array $fileFilters = ['group' => '', 'locale' => '', 'status' => '', 'perPage' => 25];

    public string $translationFileDetail = '';

    public string $translationFileKeySearch = '';

    public int $translationFileKeysPerPage = 25;

    public bool $translationFileKeysOnlyUnused = false;

    public array $selectedTranslationFileKeys = [];

    #[Locked]
    public ?string $translationFileKeysSort = null;

    #[Locked]
    public string $translationFileKeysDirection = 'asc';

    public bool $translationFileSortOpen = false;

    public bool $translationFileRemovalOpen = false;

    public bool $translationFileRemovalConfirmed = false;

    public string $translationFileRemovalReason = '';

    public string $translationFileRemovalReasonLocale = 'en';

    #[Locked]
    public array $translationFileRemoval = [];

    #[Locked]
    public string $translationFileToSort = '';

    public bool $translationFileMigrationOpen = false;

    public bool $translationFileMigrationOnlyActive = false;

    #[Locked]
    public string $translationFileMigrationPath = '';

    #[Locked]
    public ?string $translationFileMigrationSort = null;

    #[Locked]
    public string $translationFileMigrationDirection = 'asc';

    public function showTranslationFileMigration(string $relative): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        abort_unless($this->tab === 'translation-files', 403);

        $this->translationFileMigrationPath = $relative;
        $this->reset('translationFileMigrationSort', 'translationFileMigrationDirection', 'translationFileMigrationOnlyActive');
        $this->resetPage('translationFileMigrationPage');
        $this->translationFileMigrationOpen = true;
    }

    public function sortTranslationFileMigration(string $column): void
    {
        if (! $this->translationFileMigrationOpen || ! in_array($column, ['key', 'findings'], true)) {
            return;
        }

        $this->translationFileMigrationDirection = $this->translationFileMigrationSort === $column
            && $this->translationFileMigrationDirection === 'asc' ? 'desc' : 'asc';
        $this->translationFileMigrationSort = $column;
        $this->resetPage('translationFileMigrationPage');
    }

    public function updatedTranslationFileMigrationOnlyActive(): void
    {
        $this->resetPage('translationFileMigrationPage');
    }

    private function translationFileMigrationData(GenerationEditor $repository, array $files): ?array
    {
        if (! $this->translationFileMigrationOpen) {
            return null;
        }
        app(TranslationWorkbenchEditorAccess::class)->authorize();

        $file = collect($files)->where('status', 'migration')->firstWhere('relative', $this->translationFileMigrationPath);
        if ($file === null) {
            return null;
        }

        $keys = $file['keys'];
        if ($this->translationFileMigrationOnlyActive) {
            $keys = array_filter($keys, fn ($entry) => $entry['findings'] > 0);
        }
        $activeKeys = array_column(array_filter($keys, fn ($entry) => $entry['findings'] > 0), 'key');
        $inProgress = $file['error'] === null && $activeKeys !== []
            ? array_fill_keys($repository->migratingSourceKeys($activeKeys, $this->reasonTargetLocale()), true)
            : [];
        $sort = $this->translationFileMigrationSort;
        $prioritizeOpen = $this->translationFileMigrationOnlyActive || $sort === 'findings';
        if ($sort !== null || $prioritizeOpen) {
            $keys = $this->sortLanguageFileEntries(
                $keys,
                $sort ?? 'key',
                $this->translationFileMigrationDirection,
                $file['locale'],
                $prioritizeOpen ? $inProgress : [],
            );
        }
        $perPage = 25;
        $total = count($keys);
        $page = max(1, min((int) $this->getPage('translationFileMigrationPage'), (int) ceil($total / $perPage)));
        $pageKeys = array_slice($keys, ($page - 1) * $perPage, $perPage);

        return [
            'path' => $file['relative'],
            'error' => $file['error'],
            'total_keys' => count($file['keys']),
            'active_findings' => array_sum(array_column($file['keys'], 'findings')),
            'in_progress' => $inProgress,
            'keys' => new LengthAwarePaginator(
                $pageKeys,
                $total,
                $perPage,
                $page,
                ['pageName' => 'translationFileMigrationPage'],
            ),
        ];
    }

    public function updatedFileFilters(): void
    {
        $this->resetPage('translationFilesPage');
        $this->translationFileDetail = '';
    }

    public function showTranslationFile(string $relative): void
    {
        $this->translationFileDetail = $relative;
        $this->translationFileKeySearch = '';
        $this->reset('translationFileKeysSort', 'translationFileKeysDirection', 'translationFileKeysOnlyUnused');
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
        if (! $this->translationFileSortOpen || $this->translationFileToSort === '') {
            return;
        }

        $relative = $this->translationFileToSort;
        $this->resetValidation('translationFileSort');
        try {
            $result = app(GenerationPublisher::class)->sortLanguageFile($relative, (int) auth()->id());
            $this->cancelTranslationFileSort();
            Flux::toast(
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

    public function updatedTranslationFileKeysOnlyUnused(): void
    {
        $this->resetPage('translationFileKeysPage');
    }

    public function updatedTranslationFileKeysPage(): void
    {
        $this->reset('selectedTranslationFileKeys');
    }

    public function reviewTranslationFileEntryRemoval(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        abort_unless($this->tab === 'translation-files' && $this->testToken === '', 403);
        $this->reset('translationFileRemoval', 'translationFileRemovalReason', 'translationFileRemovalConfirmed', 'translationFileRemovalOpen');
        $this->translationFileRemovalReasonLocale = $this->reasonTargetLocale();
        try {
            $path = $this->translationFileDetail;
            $review = app(GenerationPublisher::class)->reviewLanguageEntryRemoval($path, $this->selectedTranslationFileKeys);
            unset($review['bytes']);
            $this->translationFileRemoval = $review + ['path' => $path, 'operation' => (string) Str::uuid()];
            $this->translationFileRemovalOpen = true;
        } catch (RuntimeException $error) {
            Flux::toast(heading: __('Translation entry removal could not be reviewed'), text: $error->getMessage(), variant: 'danger');
        }
    }

    public function reviewTranslationFileRemoval(string $path): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        abort_unless($this->tab === 'translation-files' && $this->testToken === '', 403);
        $this->reset('translationFileRemoval', 'translationFileRemovalReason', 'translationFileRemovalConfirmed');
        $this->translationFileRemovalReasonLocale = $this->reasonTargetLocale();
        try {
            $review = app(GenerationPublisher::class)->reviewLanguageFileRemoval($path);
            $this->translationFileRemoval = $review + ['path' => $path, 'operation' => (string) Str::uuid()];
            $this->translationFileRemovalOpen = true;
        } catch (RuntimeException $error) {
            Flux::toast(heading: __('Language file removal could not be reviewed'), text: $error->getMessage(), variant: 'danger');
        }
    }

    public function removeTranslationFile(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        abort_unless($this->tab === 'translation-files' && $this->testToken === '', 403);
        $review = $this->translationFileRemoval;
        if (! $this->translationFileRemovalOpen || empty($review['ready']) || ! $this->translationFileRemovalConfirmed) {
            return;
        }
        $reason = trim($this->translationFileRemovalReason);
        if (mb_strlen($reason) < 3 || mb_strlen($reason) > 2000) {
            Flux::toast(heading: __('Check the removal reason'), text: __('Enter a reason between 3 and 2000 characters.'), variant: 'danger');

            return;
        }
        if (! in_array($this->translationFileRemovalReasonLocale, ['en', $this->reasonTargetLocale()], true)) {
            Flux::toast(heading: __('Check the removal reason'), text: __('translation-workbench.language.choose_a_valid_input_language'), variant: 'danger');

            return;
        }
        $publisher = app(GenerationPublisher::class);
        $entryRemoval = isset($review['entries']);
        try {
            $removed = $entryRemoval
                ? $publisher->removeLanguageEntries(
                    $review['operation'], $review['path'], array_column($review['entries'], 'key'), $review['sha256'],
                    $review['scan'], (int) auth()->id(), $reason, $this->translationFileRemovalReasonLocale,
                )
                : $publisher->removeLanguageFile(
                    $review['operation'], $review['path'], $review['sha256'], $review['scan'], (int) auth()->id(), $reason,
                    $this->translationFileRemovalReasonLocale,
                );
            $this->reset('translationFileRemovalOpen', 'translationFileRemoval', 'translationFileRemovalReason', 'translationFileRemovalReasonLocale', 'translationFileRemovalConfirmed');
            if ($entryRemoval) {
                $this->resetPage('translationFileKeysPage');
            } elseif ($this->translationFileDetail === $review['path']) {
                $this->translationFileDetail = '';
            }
            $this->dispatch('workbench-tab-counts-invalidated');
            Flux::toast(
                heading: $entryRemoval ? __('Selected translation entries removed') : __('Language file removed'),
                text: __('Backup saved as :path.', ['path' => 'lang/'.$removed['archive']]),
                variant: 'success',
            );
        } catch (RuntimeException $error) {
            Flux::toast(
                heading: $entryRemoval ? __('Translation entries could not be removed') : __('Language file could not be removed'),
                text: $error->getMessage(),
                variant: 'danger',
            );
        }
    }

    public function updatedTranslationFileKeysPerPage(): void
    {
        if (! in_array($this->translationFileKeysPerPage, [10, 25, 50, 100], true)) {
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
        $this->translationFileMigrationOpen = false;
        $this->tab = 'findings';
        $this->status = $archived ? 'obsolete' : 'active';
        $this->includeArchived = $archived;
        $this->reset('sourceArea');
        $this->findingId = '';
        $this->search = $key;
        $this->fileKeyFindingsSearch = $key;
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
            if (! isset($languageSummary[$locale])) {
                continue;
            }
            $languageSummary[$locale]['total']++;
            $languageSummary[$locale][$file['status']]++;
        }
        $rows = array_values(array_filter($files, fn ($file) => ($this->fileFilters['group'] === '' || $file['group'] === $this->fileFilters['group'])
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
        $pattern = Highlight::pattern(
            $search,
            $this->textSearchOptions['translationFileKeySearch']['case'] ?? false,
            $this->textSearchOptions['translationFileKeySearch']['word'] ?? false,
        );
        $keys = array_values(array_filter($detail['keys'] ?? [], fn ($entry) => (! $this->translationFileKeysOnlyUnused || $entry['findings'] === 0)
            && ($search === '' || preg_match($pattern, $entry['key']) === 1 || preg_match($pattern, $entry['value']) === 1)
        ));
        if ($this->translationFileKeysSort !== null && $detail !== null) {
            $keys = $this->sortLanguageFileEntries($keys, $this->translationFileKeysSort, $this->translationFileKeysDirection, $detail['locale']);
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
            'migration' => $this->translationFileMigrationData($repository, $files),
            'sortLocale' => $sortFile['locale'] ?? null,
            'keys' => new LengthAwarePaginator(array_slice($keys, ($keyPage - 1) * $keysPerPage, $keysPerPage), count($keys), $keysPerPage, $keyPage, ['pageName' => 'translationFileKeysPage']),
        ];
    }

    private function sortLanguageFileEntries(array $keys, string $sort, string $direction, string $locale, array $inProgress = []): array
    {
        $direction = $direction === 'desc' ? -1 : 1;
        $collator = $sort === 'value' && class_exists(Collator::class)
            ? Collator::create(LocaleCode::toIcu($locale))
            : null;
        usort($keys, static function (array $left, array $right) use ($sort, $direction, $collator, $inProgress): int {
            $progressOrder = isset($inProgress[$left['key']]) <=> isset($inProgress[$right['key']]);
            if ($progressOrder !== 0) {
                return $progressOrder;
            }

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

        return $keys;
    }
}
