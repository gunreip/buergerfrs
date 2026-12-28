<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Flux\Flux;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\AutomaticWorkflow;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\ScanRunCoordinator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use RuntimeException;
use Throwable;

trait RunsAutomaticWorkflow
{
    public array $automaticWorkflowKeys = [];

    public bool $automaticWorkflowOpen = false;

    public bool $automaticWorkflowApplySource = true;

    #[Locked]
    public string $automaticWorkflowDraft = '';

    #[Locked]
    public array $automaticWorkflowSelection = [];

    #[Locked]
    public string $automaticWorkflowRun = '';

    #[Locked]
    public array $automaticWorkflowResults = [];

    #[Locked]
    public array $automaticWorkflowContinuation = [];

    #[Locked]
    public ?string $automaticWorkflowLastExecutedAt = null;

    #[Locked]
    public array $automaticWorkflowSourceScan = [];

    #[Locked]
    public array $automaticWorkflowFollowUp = [];

    private function automaticWorkflowEligible(?LengthAwarePaginator $tasks): Collection
    {
        return collect($this->testToken === '' ? $tasks?->items() : [])
            ->filter(fn ($work) => $work['finding_id'] && ! in_array($work['step'], ['archived', 'complete'], true))
            ->keyBy('key_id');
    }

    private function retainVisibleAutomaticWorkflowKeys(Collection $eligible): void
    {
        $keys = array_filter($this->automaticWorkflowKeys, fn ($key) => is_string($key) || is_int($key));
        $this->automaticWorkflowKeys = array_values(array_unique(array_map(
            'strval', array_intersect($keys, $eligible->keys()->all()),
        )));
    }

    public function prepareAutomaticWorkflow(): void
    {
        $this->authorizeAutomaticWorkflow();
        $this->resetValidation('automaticWorkflow');
        $this->retainVisibleAutomaticWorkflowKeys($this->automaticWorkflowEligible($this->currentWorkLists['page']));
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
        $this->automaticWorkflowApplySource = true;
        $this->automaticWorkflowOpen = true;
    }

    public function openAutomaticDraftFinding(int $key): void
    {
        $this->authorizeAutomaticWorkflow();
        $item = collect($this->automaticWorkflowSelection)->firstWhere('key', $key);
        $finding = $item['missing_draft_finding_id'] ?? null;
        abort_unless($this->automaticWorkflowOpen && $finding > 0, 404);

        $this->open($finding);
        $this->automaticWorkflowOpen = false;
    }

    public function startAutomaticWorkflow(): void
    {
        $actor = $this->authorizeAutomaticWorkflow();
        $this->resetValidation('automaticWorkflow');
        $draft = session('workbench.automatic-draft');
        if (! $this->automaticWorkflowOpen || ! $draft || $draft['id'] !== $this->automaticWorkflowDraft) {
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
        $this->automaticWorkflowFollowUp = [];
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
            $workflow = app(AutomaticWorkflow::class);
            $offset = $this->automaticWorkflowContinuation[$this->automaticWorkflowRun] ?? 0;
            $run = $offset
                ? $workflow->run($this->automaticWorkflowRun, $actor, $offset)
                : $workflow->run($this->automaticWorkflowRun, $actor);
            $this->automaticWorkflowContinuation = [];
            $this->setAutomaticWorkflowResults($run);
            $this->dispatch('workbench-tab-counts-invalidated');
            if (isset($run['next_offset'])) {
                $this->automaticWorkflowContinuation = [$this->automaticWorkflowRun => $run['next_offset']];
                $this->js('if ($wire.automaticWorkflowRun === '.json_encode($this->automaticWorkflowRun).') $wire.resumeAutomaticWorkflow()');

                return;
            }
            $this->notifyAutomaticWorkflowBlockers();
            if (isset($run['selection'][0]['linked_usages'])) {
                $this->modal('workbench-automatic-workflow-results')->show();

                return;
            }
        } catch (RuntimeException $error) {
            Flux::toast(heading: __('Automatic workflow interrupted'), text: $error->getMessage(), variant: 'warning');
            $this->addError('automaticWorkflow', $error->getMessage());

            return;
        }

        if (! ($run['applySource'] ?? false) || ($this->automaticWorkflowSourceScan['pending'] ?? false)) {
            return;
        }

        try {
            if (app(GenerationEditor::class)->scanRequirementSummary(true)['required']) {
                $this->updateAutomaticWorkflowFollowUp(app(ScanRunCoordinator::class)
                    ->startAutomaticFollowUp($this->automaticWorkflowRun, $actor));
            }
        } catch (Throwable $error) {
            report($error);
            $message = __('The automatic follow-up scan could not be started. You can start a new scan manually.');
            $this->automaticWorkflowFollowUp = ['state' => 'failed', 'error' => $message];
            $this->addError('automaticWorkflow', $message);
        }
    }

    public function pollAutomaticWorkflowFollowUp(): void
    {
        if (! $this->automaticWorkflowFollowUpRunning()) {
            $this->skipRender();

            return;
        }

        $actor = $this->authorizeAutomaticWorkflow();
        $status = app(ScanRunCoordinator::class)->automaticFollowUpStatus($this->automaticWorkflowRun, $actor);
        if ($status === $this->automaticWorkflowFollowUp) {
            $this->skipRender();

            return;
        }

        $this->updateAutomaticWorkflowFollowUp($status ?: [
            'state' => 'failed',
            'error' => __('The follow-up scan status is unavailable. Check the last saved scan.'),
        ]);
    }

    private function automaticWorkflowFollowUpRunning(): bool
    {
        return in_array($this->automaticWorkflowFollowUp['state'] ?? null, ['queued_apply', 'applying'], true);
    }

    private function updateAutomaticWorkflowFollowUp(array $status): void
    {
        $previousState = $this->automaticWorkflowFollowUp['state'] ?? null;
        $this->automaticWorkflowFollowUp = $status;
        if ($previousState !== 'complete' && $status['state'] === 'complete') {
            $this->refreshAfterSavedScan();
            Flux::toast(
                heading: __('translation-workbench.scan.automatic_follow_up_completed'),
                text: __('translation-workbench.scan.automatic_follow_up_saved'),
                variant: 'success',
            );
        }
    }

    public function openAutomaticWorkflowScanResults(): void
    {
        $this->authorizeAutomaticWorkflow();
        $scan = $this->automaticWorkflowFollowUp['result']['scan'] ?? null;
        if ($scan !== null) {
            $this->openScan($scan);
            if ($this->scanOpen) {
                $this->modal('workbench-automatic-workflow-results')->close();
            }
        }
    }

    private function notifyAutomaticWorkflowBlockers(): void
    {
        $blocked = count(array_filter($this->automaticWorkflowResults,
            fn ($item) => $item['error'] !== null || ($item['state'] ?? null) === 'blocked'));
        $notice = 'automatic-workflow-blockers:'.$this->getId();
        if ($blocked === 0) {
            $this->dispatch('buergerfrs:remove-notice', id: $notice);

            return;
        }

        $this->dispatch(
            'toast-show',
            slots: [
                'heading' => __('Automatic workflow has blocked entries'),
                'text' => __('translation-workbench.blocked.blocked_entries_count_open_the_results_to_see_the_affected_keys_and_steps', ['count' => $blocked]),
            ],
            dataset: ['variant' => 'warning', 'noticeId' => $notice, 'replaceNoticeId' => $notice],
            duration: 0,
            action: [
                'label' => __('translation-workbench.workflow.last_workflow_results'),
                'event' => 'workbench-open-automatic-workflow-results',
                'params' => ['component' => $this->getId()],
            ]
        );
    }

    public function openAutomaticSourcePreview(int $key): void
    {
        $this->authorizeAutomaticWorkflow();
        $this->resetValidation('automaticWorkflow');
        if (! collect($this->automaticWorkflowResults)->contains(fn ($item) => $item['key'] === $key && ($item['preview'] ?? false))) {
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
        if ($this->testToken !== '' || ! auth()->id()) {
            return;
        }

        // A request can stop after start() committed but before the session recorded the run.
        $runs = array_unique(array_filter([session('workbench.automatic-draft.id'), session('workbench.automatic-run')]));
        foreach ($runs as $run) {
            try {
                $status = app(AutomaticWorkflow::class)->status($run, (int) auth()->id());
                $this->setAutomaticWorkflowResults($status);
                $this->automaticWorkflowRun = $run;

                break;
            } catch (RuntimeException) {
                // An unconfirmed draft has no run to restore.
            }
        }

        if ($status['applySource'] ?? false) {
            try {
                $this->automaticWorkflowFollowUp = app(ScanRunCoordinator::class)
                    ->automaticFollowUpStatus($this->automaticWorkflowRun, (int) auth()->id());
            } catch (Throwable $error) {
                report($error);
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
        $keys = array_column(array_filter($this->automaticWorkflowResults, fn ($item) => ($item['source_replaced'] ?? false) && ! ($item['linked_only'] ?? false)), 'key');

        return $keys === [] ? [] : $editor->sourceScanStatusForKeys($keys);
    }

    private function automaticWorkflowRows(array $selection): array
    {
        return array_map(fn ($item) => [
            'key' => $item['key'],
            'name' => $item['name'],
            'linked_only' => isset($item['linked_usages']),
            'finding_count' => $item['finding_count'] ?? 0,
            'source_pending' => $item['source_pending'] ?? 0,
            'scan_pending' => $item['scan_pending'] ?? 0,
            'missing_draft_finding_id' => $item['missing_draft_finding_id'] ?? null,
            'error' => $item['error'],
            'languages' => array_map(fn ($revision) => $revision['id'], $item['revisions'])
                + array_fill_keys($item['initial']['locales'] ?? [], null),
        ], $selection);
    }

    private function authorizeAutomaticWorkflow(): int
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        abort_if($this->testToken !== '' || ! auth()->id(), 403);

        return (int) auth()->id();
    }
}
