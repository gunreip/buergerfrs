<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Flux\Flux;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\ScanCacheMaintenance;
use Gunreip\TranslationWorkbench\Generation\ScanResultFreshness;
use Gunreip\TranslationWorkbench\Generation\ScanRunCoordinator;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Gunreip\TranslationWorkbench\Livewire\ScanStatus;
use Livewire\Attributes\Locked;

trait ManagesScanWorkflow
{
    #[Locked]
    public array $scanStorage = [];

    public function refreshScanStorage(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        if (! $this->scanWorkflowOpen || $this->testToken !== '') {
            return;
        }
        try {
            $this->scanStorage = app(GenerationEditor::class)->scanStorageSummary();
            $this->scanStorage['cache'] = app(ScanCacheMaintenance::class)->summary();
        } catch (\Throwable $error) {
            $this->addError('scanWorkflow', $error->getMessage());
        }
    }

    public bool $scanWorkflowOpen = false;

    #[Locked]
    public string $scanWorkflowId = '';

    #[Locked]
    public array $scanWorkflow = [];

    #[Locked]
    public array $scanFreshness = [];

    // openCurrentScan may fall back to the dialog in the same request.
    private bool $scanFreshnessChecked = false;

    private function refreshScanFreshness(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        $this->scanFreshnessChecked = true;
        $this->scanFreshness = ['reusable' => false];
        if ($this->testToken !== '') {
            return;
        }
        try {
            $this->scanFreshness = app(ScanResultFreshness::class)->inspect();
        } catch (\Throwable $error) {
            $this->scanFreshness['reason'] = __('translation-workbench.literal.the_latest_scan_could_not_be_verified_open_the_scan_dialog_to_check_the_source');
            report($error);
        }
    }

    private function scanAction(array $requirement): array
    {
        if ($requirement['required']) {
            return ['reusable' => false, 'reason' => __('translation-workbench.literal.stored_finding_positions_need_to_be_checked_by_a_new_scan')];
        }

        return $this->scanFreshness;
    }

    public function openCurrentScan(): void
    {
        $this->refreshScanFreshness();
        $action = $this->scanAction(app(GenerationEditor::class)->scanRequirementSummary());
        if ($action['reusable'] ?? false) {
            $this->openScan($action['run']);

            return;
        }
        $this->openNewSourceScan();
    }

    public function openLastScan(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        $requirement = app(GenerationEditor::class)->scanRequirementSummary();
        $run = $requirement['last_scan_id'] ?? null;
        $expires = ScanResultFreshness::expiresAt($requirement['last_scan_at'] ?? null);

        if ($run === null) {
            return;
        }

        if ($expires === null || now()->getTimestamp() >= $expires) {
            Flux::toast(
                heading: __('translation-workbench.buttons.run_new_scan'),
                text: __('translation-workbench.buttons.tooltips.the_last_scan_has_reached_the_configured_age_limit'),
                variant: 'warning',
            );

            return;
        }

        $this->openScan($run);
    }

    public function openNewSourceScan(): void
    {
        if ($this->automaticWorkflowFollowUpRunning()) {
            return;
        }
        $this->openScanWorkflow();
        if ($this->testToken !== '') {
            return;
        }
        // Keep running work or a prepared preview; do not reopen an obsolete completed result.
        if (($this->scanWorkflow['state'] ?? '') === 'complete') {
            $this->scanWorkflowId = '';
            session()->forget('workbench.scan_workflow');
            $this->scanWorkflow = ['state' => 'idle', 'target' => app(WorkingScanService::class)->target()];
        }
    }

    public function openScanWorkflow(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        if (! $this->scanFreshnessChecked) {
            $this->refreshScanFreshness();
        }
        $this->resetValidation('scanWorkflow');
        $this->scanWorkflowOpen = true;
        if ($this->testToken !== '') {
            $this->addError('scanWorkflow', __('translation-workbench.literal.regular_source_scans_are_available_for_working_data_ui_test_fixtures_are_reset_throug'));

            return;
        }
        try {
            if ($this->scanWorkflowId === '') {
                $this->scanWorkflowId = (string) session('workbench.scan_workflow', '');
            }
            if ($this->scanWorkflowId !== '') {
                $this->pollScanWorkflow();

                return;
            }
            $this->scanWorkflow = ['state' => 'idle', 'target' => app(WorkingScanService::class)->target()];
        } catch (\Throwable $error) {
            $this->addError('scanWorkflow', $error->getMessage());
        }
    }

    public function startScanPreview(): void
    {
        $this->startScan(false);
    }

    public function startScanAndSave(): void
    {
        $this->startScan(true);
    }

    private function startScan(bool $save): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        if (! $this->scanWorkflowOpen || $this->testToken !== '' || $this->automaticWorkflowFollowUpRunning()) {
            return;
        }
        if (in_array($this->scanWorkflow['state'] ?? '', ['queued_preview', 'scanning', 'queued_apply', 'applying'], true)) {
            return;
        }
        try {
            $this->resetValidation('scanWorkflow');
            $this->scanPositionPath = '';
            $this->scanPositionFinding = null;
            $this->resetPage('scanPositionPage');
            $this->scanWorkflowId = app(ScanRunCoordinator::class)->start((int) auth()->id(), $save);
            session(['workbench.scan_workflow' => $this->scanWorkflowId]);
            $this->pollScanWorkflow();
        } catch (\Throwable $error) {
            $this->addError('scanWorkflow', $error->getMessage());
        }
    }

    public function confirmScan(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        if (! $this->scanWorkflowOpen || $this->testToken !== '' || $this->automaticWorkflowFollowUpRunning()) {
            return;
        }
        try {
            $this->resetValidation('scanWorkflow');
            app(ScanRunCoordinator::class)->confirm($this->scanWorkflowId, (int) auth()->id());
            $this->pollScanWorkflow();
        } catch (\Throwable $error) {
            $this->addError('scanWorkflow', $error->getMessage());
        }
    }

    public function pollScanWorkflow(): void
    {
        if (! $this->scanWorkflowOpen || $this->scanWorkflowId === '' || $this->testToken !== '') {
            return;
        }
        try {
            $previous = $this->scanWorkflow['state'] ?? '';
            $this->scanWorkflow = app(ScanRunCoordinator::class)->status($this->scanWorkflowId, (int) auth()->id());
            if (in_array($this->scanWorkflow['state'], ['preview_ready', 'changed'], true) && $previous !== $this->scanWorkflow['state']) {
                $this->sourceReplacementCheckVersion++;
            }
            if ($this->scanWorkflow['state'] === 'complete' && $previous !== 'complete') {
                $this->refreshAfterSavedScan();
            }
        } catch (\Throwable $error) {
            $this->scanWorkflowId = '';
            session()->forget('workbench.scan_workflow');
            $this->scanWorkflow = ['state' => 'failed', 'error' => $error->getMessage()];
        }
    }

    private function refreshAfterSavedScan(): void
    {
        $this->sourceReplacementCheckVersion++;
        app(GenerationEditor::class)->scanRequirementSummary(true);
        $this->releaseSourceReplacementGroup();
        $this->refreshScanFreshness();
        $this->dispatch('workbench-tab-counts-invalidated');
    }

    public function showWorkflowScanResult(): void
    {
        $this->pollScanWorkflow();
        if (($this->scanWorkflow['state'] ?? '') !== 'complete') {
            return;
        }
        $run = $this->scanWorkflow['result']['scan'];
        $this->scanWorkflowOpen = false;
        $this->openScan($run);
    }

    public function refreshScanRequirement(): void
    {
        app(GenerationEditor::class)->scanRequirementSummary(true);
    }

    private function scanWorkflowData(GenerationEditor $repository): array
    {
        $scanRequirement = $repository->scanRequirementSummary();

        return [
            'scanFingerprint' => ScanStatus::fingerprint($scanRequirement),
            'scanRequirement' => $scanRequirement,
            'automaticWorkflowFollowUpRunning' => $this->automaticWorkflowFollowUpRunning(),
            'lastScanExpires' => ScanResultFreshness::expiresAt($scanRequirement['last_scan_at'] ?? null),
            'scanAction' => $this->scanAction($scanRequirement),
        ];
    }
}
