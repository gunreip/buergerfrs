<?php

namespace Gunreip\TranslationWorkbench\Livewire;

use App\Support\Locale\LocaleCode;
use App\View\Components\Ui\Text\Highlight;
use Carbon\CarbonImmutable;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment;
use Gunreip\TranslationWorkbench\Support\WorkbenchUserSummary;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class LanguageFileArchive extends Component
{
    use WithPagination;

    private const PAGE_NAME = 'languageArchivePage';

    private const DEFAULT_PER_PAGE = 25;

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public string $search = '';

    public string $filterLanguage = '';

    public string $filterLocale = '';

    public string $filterActor = '';

    public int $perPage = self::DEFAULT_PER_PAGE;

    #[Locked]
    public string $sortColumn = 'completed_at';

    #[Locked]
    public string $sortDirection = 'desc';

    #[Locked]
    public string $testToken = '';

    #[Locked]
    public string $selected = '';

    public string $detailMode = 'removed';

    public bool $detailsOpen = false;

    public function boot(TranslationWorkbenchEditorAccess $access): void
    {
        $access->authorize();
    }

    public function openDetails(string $operation, string $mode): void
    {
        if (Str::isUuid($operation)) {
            $this->selected = $operation;
            $this->detailMode = $mode === 'removed' ? 'removed' : 'snapshot';
            $this->detailsOpen = true;
        }
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['path', 'locale', 'completed_at', 'actor'], true)) {
            return;
        }

        $this->sortDirection = $this->sortColumn === $column
            ? ($this->sortDirection === 'asc' ? 'desc' : 'asc')
            : ($column === 'completed_at' ? 'desc' : 'asc');
        $this->sortColumn = $column;
        $this->resetPage(self::PAGE_NAME);
    }

    public function updatedSearch(): void
    {
        $this->resetPage(self::PAGE_NAME);
    }

    public function updatedFilterLanguage(): void
    {
        $this->filterLocale = '';
        $this->resetPage(self::PAGE_NAME);
    }

    public function updatedFilterLocale(): void
    {
        $this->resetPage(self::PAGE_NAME);
    }

    public function updatedFilterActor(): void
    {
        $this->resetPage(self::PAGE_NAME);
    }

    public function updatedPerPage(): void
    {
        if (! in_array($this->perPage, self::PER_PAGE_OPTIONS, true)) {
            $this->perPage = self::DEFAULT_PER_PAGE;
        }

        $this->resetPage(self::PAGE_NAME);
    }

    public function render(): View
    {
        app(WorkbenchTestEnvironment::class)->activate($this->testToken);
        $archive = app(GenerationEditor::class)->languageFileArchive();
        $records = $archive->records();
        $actors = [];
        $locales = array_unique(array_filter(array_column($records, 'locale')));
        natcasesort($locales);
        $localesByLanguage = [];
        foreach ($locales as $locale) {
            $localesByLanguage[LocaleCode::parts($locale)['language']][] = $locale;
        }
        $languages = array_keys($localesByLanguage);
        $localeOptions = $localesByLanguage[$this->filterLanguage] ?? [];
        $allowedLocales = $this->filterLanguage === '' ? null : $localeOptions;
        if ($allowedLocales !== null && $this->filterLocale !== '') {
            $allowedLocales = array_intersect($allowedLocales, [$this->filterLocale]);
        }

        $editorOptions = [];
        foreach (array_unique(array_filter(array_column($records, 'actor'))) as $id) {
            $editorOptions[$id] = [
                'name' => $this->actorName($id, $actors),
                'hasProfile' => isset($actors[$id]),
                'avatarUrl' => $actors[$id]['avatar_url'] ?? null,
            ];
        }
        uasort($editorOptions, static fn (array $a, array $b) => strnatcasecmp($a['name'], $b['name']));

        $search = trim($this->search);
        $filtered = $this->filterRecords($records, $search, $allowedLocales, $actors);
        $this->sortRecords($filtered, $actors);
        $total = count($filtered);
        $page = max(1, min((int) $this->getPage(self::PAGE_NAME), (int) ceil($total / $this->perPage)));
        $rows = array_slice($filtered, ($page - 1) * $this->perPage, $this->perPage);
        foreach ($rows as &$row) {
            $row['state'] = $archive->status($row);
            $actorId = $row['actor'] ?? null;
            $row['actorName'] = $this->actorName($actorId, $actors);
            $row['actorHasProfile'] = isset($actors[$actorId]);
            $row['actorAvatarUrl'] = $actors[$actorId]['avatar_url'] ?? null;
        }
        unset($row);

        $record = $this->detailsOpen ? ($records[$this->selected] ?? null) : null;
        $mode = match ($this->detailMode) {
            'snapshot', 'comparison' => $this->detailMode,
            default => ($record['kind'] ?? '') === 'language_entries_removed' ? 'removed' : 'snapshot',
        };

        return view('translation-workbench::livewire.translation-workbench.tabs.translation-files.archive', [
            'rows' => new LengthAwarePaginator($rows, $total, $this->perPage, $page, ['pageName' => self::PAGE_NAME]),
            'searchTerm' => $search,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'languageOptions' => $languages,
            'localeOptions' => $localeOptions,
            'editorOptions' => $editorOptions,
            'flagCountries' => TranslationWorkbenchEditorLocales::flagCountries([...$languages, ...$locales]),
            'record' => $record,
            'mode' => $mode,
            'detail' => $record === null ? null : $archive->detail($record, $mode),
        ]);
    }

    private function filterRecords(array $records, string $search, ?array $locales, array &$actors): array
    {
        $pattern = $search === '' ? null : Highlight::pattern($search);

        return array_filter($records, function (array $row) use ($pattern, $locales, &$actors): bool {
            if (($locales !== null && ! in_array($row['locale'] ?? null, $locales, true))
                || ($this->filterActor !== '' && (string) ($row['actor'] ?? '') !== $this->filterActor)) {
                return false;
            }

            return $pattern === null
                || preg_match($pattern, ($row['path'] ?? '') ?: $row['archive']) === 1
                || preg_match($pattern, $row['locale'] ?? '') === 1
                || preg_match($pattern, $row['reason'] ?? '') === 1
                || preg_match($pattern, $this->actorName($row['actor'] ?? null, $actors) ?? '') === 1;
        });
    }

    private function sortRecords(array &$records, array &$actors): void
    {
        if ($this->sortColumn === 'completed_at' && $this->sortDirection === 'desc') {
            return; // The archive query already returns newest receipts first, then unlinked files.
        }

        $values = array_map(function (array $row) use (&$actors): ?string {
            return match ($this->sortColumn) {
                'path' => ($row['path'] ?? '') ?: $row['archive'],
                'locale' => $row['locale'] ?? null,
                'actor' => $this->actorName($row['actor'] ?? null, $actors),
                'completed_at' => isset($row['completed_at']) ? CarbonImmutable::parse($row['completed_at'])->format('U.u') : null,
            };
        }, $records);

        uksort($records, function (string $left, string $right) use ($values): int {
            $a = $values[$left];
            $b = $values[$right];
            if ($a === null || $b === null) {
                return ($a === null) <=> ($b === null);
            }

            $order = $this->sortColumn === 'completed_at' ? $a <=> $b : strnatcasecmp($a, $b);

            return $this->sortDirection === 'asc' ? $order : -$order;
        });
    }

    private function actorName(?int $id, array &$actors): ?string
    {
        if ($id === null || $id <= 0) {
            return null;
        }
        if (! array_key_exists($id, $actors)) {
            $actors[$id] = app(WorkbenchUserSummary::class)->find($id);
        }

        $name = $actors[$id]['name'] ?? '';

        return $name !== '' ? $name : '#'.$id;
    }
}
