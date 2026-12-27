<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Generation\ScanRunCoordinator;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Locked;

trait ManagesScanPositions
{
    public string $scanPositionPath = '';

    #[Locked]
    public ?int $scanPositionFinding = null;

    public function previewComparisonPositions(): void
    {
        if (! $this->sourceComparisonOpen || empty($this->sourceComparison['finding']) || $this->testToken !== ''
            || $this->automaticWorkflowFollowUpRunning()) {
            return;
        }

        $finding = $this->sourceComparison['finding'];
        $this->openScanWorkflow();
        $this->sourceComparisonOpen = false;
        if (! in_array($this->scanWorkflow['state'] ?? '', ['queued_preview', 'scanning', 'preview_ready', 'queued_apply', 'applying'], true)) {
            $this->startScanPreview();
        }
        $this->scanPositionPath = $finding['path'];
        $this->scanPositionFinding = (int) $finding['id'];
        $this->resetPage('scanPositionPage');
    }

    public function updatedScanPositionPath(): void
    {
        $this->scanPositionFinding = null;
        $this->resetPage('scanPositionPage');
    }

    public function openScanPositionComparison(int $finding): void
    {
        if (
            ! $this->scanWorkflowOpen || $this->scanWorkflowId === ''
            || ! in_array($this->scanWorkflow['state'] ?? '', ['preview_ready', 'changed'], true)
        ) {
            return;
        }
        try {
            $positions = app(ScanRunCoordinator::class)
                ->positionPreview($this->scanWorkflowId, (int) auth()->id(), $this->scanPositionPath);
            if (($positions[$finding]['reason'] ?? null) === 'ambiguous') {
                $this->showSourceComparison($finding, null, true);
                if ($this->sourceComparisonOpen) {
                    $this->scanWorkflowOpen = false;
                }
            }
        } catch (\RuntimeException $error) {
            $this->addError('scanWorkflow', $error->getMessage());
        }
    }

    public function returnToScanPositions(): void
    {
        if ($this->sourceComparisonOpen && ($this->sourceComparison['from_scan_preview'] ?? false)) {
            $this->sourceComparisonOpen = false;
            $this->openScanWorkflow();
        }
    }

    private function scanPositionRows(): ?LengthAwarePaginator
    {
        if (! $this->scanWorkflowOpen
            || ! in_array($this->scanWorkflow['state'] ?? '', ['preview_ready', 'changed'], true)
            || ! in_array($this->scanPositionPath, $this->scanWorkflow['preview']['position_files'] ?? [], true)) {
            return null;
        }

        $positions = app(ScanRunCoordinator::class)
            ->positionPreview($this->scanWorkflowId, (int) auth()->id(), $this->scanPositionPath);
        if (isset($positions[$this->scanPositionFinding])) {
            $positions = [$this->scanPositionFinding => $positions[$this->scanPositionFinding]] + $positions;
        }
        $page = max(1, min((int) $this->getPage('scanPositionPage'), (int) ceil(count($positions) / 25)));

        return new LengthAwarePaginator(
            array_slice($positions, ($page - 1) * 25, 25, true),
            count($positions),
            25,
            $page,
            ['pageName' => 'scanPositionPage']
        );
    }
}
