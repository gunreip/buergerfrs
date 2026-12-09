<?php

namespace Gunreip\TranslationWorkbench\Livewire;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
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

    public function render(): View
    {
        app(WorkbenchTestEnvironment::class)->activate($this->testToken);
        $archive = app(GenerationEditor::class)->languageFileArchive();
        $records = $archive->records();
        $pageName = 'languageArchivePage';
        $page = max(1, min((int) $this->getPage($pageName), (int) ceil(count($records) / 25)));
        $rows = array_slice($records, ($page - 1) * 25, 25);
        $actors = [];
        foreach ($rows as &$row) {
            $row['state'] = $archive->status($row);
            if ($id = $row['actor'] ?? null) {
                if (! array_key_exists($id, $actors)) {
                    $actors[$id] = app(WorkbenchUserSummary::class)->find((int) $id)['name'] ?? null;
                }
                $row['actorName'] = $actors[$id];
            }
        }
        unset($row);

        $record = $this->detailsOpen ? ($records[$this->selected] ?? null) : null;
        $mode = match ($this->detailMode) {
            'snapshot', 'comparison' => $this->detailMode,
            default => ($record['kind'] ?? '') === 'language_entries_removed' ? 'removed' : 'snapshot',
        };

        return view('translation-workbench::livewire.translation-workbench.tabs.translation-files.archive', [
            'rows' => new LengthAwarePaginator($rows, count($records), 25, $page, ['pageName' => $pageName]),
            'record' => $record,
            'mode' => $mode,
            'detail' => $record === null ? null : $archive->detail($record, $mode),
        ]);
    }
}
