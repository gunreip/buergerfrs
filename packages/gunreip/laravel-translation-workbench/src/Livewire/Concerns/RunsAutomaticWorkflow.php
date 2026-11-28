<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\AutomaticWorkflow;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use RuntimeException;

trait RunsAutomaticWorkflow
{
    public array $automaticWorkflowKeys = [];

    public bool $automaticWorkflowOpen = false;

    public bool $automaticWorkflowApplySource = false;

    #[Locked]
    public string $automaticWorkflowDraft = '';

    #[Locked]
    public array $automaticWorkflowSelection = [];

    #[Locked]
    public string $automaticWorkflowRun = '';

    #[Locked]
    public array $automaticWorkflowResults = [];

    #[Locked]
    public ?string $automaticWorkflowLastExecutedAt = null;

    #[Locked]
    public array $automaticWorkflowSourceScan = [];

    public function prepareAutomaticWorkflow(): void
    {
        $this->authorizeAutomaticWorkflow();
        $this->resetValidation('automaticWorkflow');
        $selection = $this->validate([
            'automaticWorkflowKeys' => 'required|array|min:1',
            'automaticWorkflowKeys.*' => 'required|integer|min:1',
        ]);
        $locales = app(TranslationWorkbenchEditorLocales::class)->resolve();
        $items = app(AutomaticWorkflow::class)->selection(
            array_values(array_unique(array_map('intval', $selection['automaticWorkflowKeys']))),
            $locales['active'],
            $locales['sub'],
        );
        $this->automaticWorkflowDraft = (string) Str::uuid();
        session()->put('workbench.automatic-draft', ['id' => $this->automaticWorkflowDraft, 'items' => $items]);
        $this->automaticWorkflowSelection = $this->automaticWorkflowRows($items);
        $this->automaticWorkflowApplySource = false;
        $this->automaticWorkflowOpen = true;
    }

    public function startAutomaticWorkflow(): void
    {
        $actor = $this->authorizeAutomaticWorkflow();
        $this->resetValidation('automaticWorkflow');
        $draft = session('workbench.automatic-draft');
        if (!$this->automaticWorkflowOpen || !$draft || $draft['id'] !== $this->automaticWorkflowDraft) {
            $this->addError('automaticWorkflow', __('translation-workbench.selection.the_selection_changed_check_it_again_before_starting'));

            return;
        }

        try {
            app(AutomaticWorkflow::class)->start($draft['id'], $draft['items'], $actor, $this->automaticWorkflowApplySource);
        } catch (RuntimeException $error) {
            $this->addError('automaticWorkflow', $error->getMessage());

            return;
        }

        $this->automaticWorkflowRun = $draft['id'];
        $this->automaticWorkflowOpen = false;
        $this->automaticWorkflowKeys = [];
        session()->forget('workbench.automatic-draft');
        session()->put('workbench.automatic-run', $this->automaticWorkflowRun);
        $this->resumeAutomaticWorkflow();
    }

    public function resumeAutomaticWorkflow(): void
    {
        $actor = $this->authorizeAutomaticWorkflow();
        $this->resetValidation('automaticWorkflow');
        if ($this->automaticWorkflowRun === '') {
            return;
        }

        try {
            $this->setAutomaticWorkflowResults(app(AutomaticWorkflow::class)->run($this->automaticWorkflowRun, $actor));
        } catch (RuntimeException $error) {
            $this->addError('automaticWorkflow', $error->getMessage());
        }
    }

    public function openAutomaticSourcePreview(int $key): void
    {
        $this->authorizeAutomaticWorkflow();
        $this->resetValidation('automaticWorkflow');
        if (!collect($this->automaticWorkflowResults)->contains(fn ($item) => $item['key'] === $key && ($item['preview'] ?? false))) {
            return;
        }

        try {
            $finding = app(GenerationEditor::class)->workflowFindingForKey($key);
            $this->releaseSourceReplacementGroup();
            $this->selectSourceReplacementGroup($finding);
            $this->tab = 'source-replacement';
            $this->previewSelectedSourceGroup();
        } catch (RuntimeException $error) {
            $this->addError('automaticWorkflow', $error->getMessage());
        }
    }

    private function restoreAutomaticWorkflow(): void
    {
        if ($this->testToken !== '' || !auth()->id()) {
            return;
        }

        // A request can stop after start() committed but before the session recorded the run.
        $runs = array_unique(array_filter([session('workbench.automatic-draft.id'), session('workbench.automatic-run')]));
        foreach ($runs as $run) {
            try {
                $this->setAutomaticWorkflowResults(app(AutomaticWorkflow::class)->status($run, (int) auth()->id()));
                $this->automaticWorkflowRun = $run;

                return;
            } catch (RuntimeException) {
                // An unconfirmed draft has no run to restore.
            }
        }
    }

    private function setAutomaticWorkflowResults(array $run): void
    {
        $this->automaticWorkflowLastExecutedAt = $run['last_executed_at'] ?? null;
        $this->automaticWorkflowSourceScan = $run['source_scan'] ?? [];
        $this->automaticWorkflowResults = array_map(
            fn ($item) => $item + ($run['outcomes'][$item['key']] ?? []),
            $this->automaticWorkflowRows($run['selection']),
        );
    }

    private function automaticWorkflowSourceStatuses(GenerationEditor $editor): array
    {
        $keys = array_column(array_filter($this->automaticWorkflowResults, fn ($item) => $item['source_replaced'] ?? false), 'key');

        return $keys === [] ? [] : $editor->sourceScanStatusForKeys($keys);
    }

    private function automaticWorkflowRows(array $selection): array
    {
        return array_map(fn ($item) => [
            'key' => $item['key'],
            'name' => $item['name'],
            'finding_count' => $item['finding_count'] ?? 0,
            'error' => $item['error'],
            'languages' => array_map(fn ($revision) => $revision['id'], $item['revisions']),
        ], $selection);
    }

    private function authorizeAutomaticWorkflow(): int
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        abort_if($this->testToken !== '' || !auth()->id(), 403);

        return (int) auth()->id();
    }
}
