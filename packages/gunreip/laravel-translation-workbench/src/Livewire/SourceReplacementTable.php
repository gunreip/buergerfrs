<?php

namespace Gunreip\TranslationWorkbench\Livewire;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\ScanRunCoordinator;
use Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Reactive;
use Livewire\Component;
use Livewire\WithPagination;
use RuntimeException;

class SourceReplacementTable extends Component
{
    use WithPagination;

    #[Locked]
    public string $testToken = '';

    #[Locked]
    public bool $completed = false;

    #[Reactive]
    public string $search = '';

    #[Reactive]
    public bool $caseSensitive = false;

    #[Reactive]
    public bool $wholeWord = false;

    #[Reactive]
    public string $findingId = '';

    #[Reactive]
    public string $keyId = '';

    #[Reactive]
    public ?string $translationSearch = null;

    #[Reactive]
    public ?bool $translationCaseSensitive = null;

    #[Reactive]
    public ?bool $translationWholeWord = null;

    #[Locked]
    public array $previousFilters = [];

    #[Reactive]
    public int $perPage = 25;

    // Refresh the displayed checks after a recorded change or an explicit group check.
    #[Reactive]
    public int $lastEvent = 0;

    #[Reactive]
    public int $checkVersion = 0;

    #[Locked]
    public string $sortColumn = 'finding';

    #[Locked]
    public string $sortDirection = 'asc';

    public bool $includeAwaitingScan = false;

    public function updatedIncludeAwaitingScan(): void
    {
        $this->resetPage('sourceReplacementPage');
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['finding', 'key_id', 'key', 'source', 'expression'], true)) {
            return;
        }
        $this->sortDirection = $this->sortColumn === $column && $this->sortDirection === 'asc' ? 'desc' : 'asc';
        $this->sortColumn = $column;
        $this->resetPage($this->completed ? 'completedPage' : 'sourceReplacementPage');
    }

    public function boot(TranslationWorkbenchEditorAccess $access): void
    {
        $access->authorize();
    }

    public function hydrate(): void
    {
        app(WorkbenchTestEnvironment::class)->activate($this->testToken);
    }

    public function updatedSearch(): void
    {
        $this->resetPage($this->completed ? 'completedPage' : 'sourceReplacementPage');
    }

    public function updatedPerPage(): void
    {
        $this->resetPage($this->completed ? 'completedPage' : 'sourceReplacementPage');
    }

    private function showPlannedPositions(LengthAwarePaginator $tasks): void
    {
        $run = (string) session('workbench.scan_workflow', '');
        if ($this->completed || $run === '') {
            return;
        }
        $candidates = $tasks->getCollection()->where('check_state', 'scan_required');
        $sourceHashes = $candidates->pluck('source_check_sha256', 'path')->filter()->all();
        if ($sourceHashes === []) {
            return;
        }
        try {
            $planned = app(ScanRunCoordinator::class)->plannedPositions($run, (int) auth()->id(), $sourceHashes);
        } catch (RuntimeException) {
            return;
        }
        $tasks->getCollection()->transform(function (array $task) use ($planned, $sourceHashes): array {
            $position = $planned[$task['path']][$task['id']] ?? null;
            if ($task['check_state'] !== 'scan_required' || ! $position
                || ($task['source_check_sha256'] ?? null) !== $sourceHashes[$task['path']]
                || $position['from'] !== $task['source_line'].':'.$task['source_column']) {
                return $task;
            }
            if ($position['state'] === 'review') {
                $task['check_state'] = 'ambiguous_matches';
                $task['check_detail'] = 'Several findings or positions match this expression.';

                return $task;
            }
            $task['position_candidates'] = [];
            $task['check_state'] = $position['state'] === 'surplus' ? 'scan_surplus' : 'scan_move';
            $task['planned_position'] = $position['to'] ?? null;
            $task['check_detail'] = $position['state'] === 'surplus'
                ? 'Every current occurrence already has a matching active finding.'
                : 'Saving the scan applies the move and keeps the existing translation key assignment.';

            return $task;
        });
    }

    public function render()
    {
        $translationFilters = [$this->translationSearch ?? '', $this->translationCaseSensitive ?? false, $this->translationWholeWord ?? false];
        $filters = [$this->search, $this->perPage, $this->caseSensitive, $this->wholeWord, $this->findingId, $this->keyId];
        if ($this->completed) {
            array_push($filters, ...$translationFilters);
        }
        if ($this->previousFilters !== [] && $this->previousFilters !== $filters) {
            $this->resetPage($this->completed ? 'completedPage' : 'sourceReplacementPage');
        }
        $this->previousFilters = $filters;

        $targetLocale = app(TranslationWorkbenchEditorLocales::class)->resolve()['active'];
        $tasks = app(GenerationEditor::class)->sourceReplacementPage(
            $this->search, (int) $this->getPage($this->completed ? 'completedPage' : 'sourceReplacementPage'), $this->perPage, $this->sortColumn, $this->sortDirection, $this->caseSensitive, $this->wholeWord, $this->findingId, $this->keyId, $this->completed, $targetLocale, $this->includeAwaitingScan,
            ...($this->completed ? $translationFilters : [])
        );
        $this->showPlannedPositions($tasks);

        return view($this->completed ? 'translation-workbench::livewire.translation-workbench.tabs.completed.table' : 'translation-workbench::livewire.translation-workbench.tabs.source-replacement.table', [
            'sourceReplacementTasks' => $tasks,
            'targetLocale' => $targetLocale,
            'translationFlagCountries' => $this->completed
                ? TranslationWorkbenchEditorLocales::flagCountries($tasks->getCollection()->pluck('published_translations')->collapse()->pluck('locale')->all())
                : [],
        ]);
    }
}
