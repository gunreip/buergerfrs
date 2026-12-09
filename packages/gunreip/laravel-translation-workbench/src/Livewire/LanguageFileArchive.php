<?php

namespace Gunreip\TranslationWorkbench\Livewire;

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

    public function render(): View
    {
        app(WorkbenchTestEnvironment::class)->activate($this->testToken);
        $archive = app(GenerationEditor::class)->languageFileArchive();
        $records = $archive->records();
        $actors = [];
        $this->sortRecords($records, $actors);
        $page = max(1, min((int) $this->getPage(self::PAGE_NAME), (int) ceil(count($records) / 25)));
        $rows = array_slice($records, ($page - 1) * 25, 25);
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
            'rows' => new LengthAwarePaginator($rows, count($records), 25, $page, ['pageName' => self::PAGE_NAME]),
            'flagCountries' => TranslationWorkbenchEditorLocales::flagCountries(array_filter(array_column($rows, 'locale'))),
            'record' => $record,
            'mode' => $mode,
            'detail' => $record === null ? null : $archive->detail($record, $mode),
        ]);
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
