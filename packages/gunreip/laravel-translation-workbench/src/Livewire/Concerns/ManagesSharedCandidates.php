<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Livewire\Attributes\Locked;

trait ManagesSharedCandidates
{
    public bool $sharedOpen = false;

    #[Locked]
    public bool $returnToSharedAfterAssignment = false;

    #[Locked]
    public int $sharedFinding = 0;

    #[Locked]
    public array $sharedReference = [];

    public array $sharedSelection = [];

    public int $sharedPerPage = 25;

    public string $sharedSort = '';

    public string $sharedDirection = 'asc';

    public function sortSharedFindings(string $column): void
    {
        if (! in_array($column, ['finding', 'literal', 'source', 'suggested_key', 'translation_key'], true)) {
            return;
        }
        $this->sharedDirection = $this->sharedSort === $column && $this->sharedDirection === 'asc' ? 'desc' : 'asc';
        $this->sharedSort = $column;
        $this->resetPage('sharedFindingsPage');
    }

    public function updatedSharedPerPage(): void
    {
        if (! in_array($this->sharedPerPage, [10, 25, 50, 100], true)) {
            $this->sharedPerPage = 25;
        }
        $this->resetPage('sharedFindingsPage');
    }

    public string $sharedReason = '';

    #[Locked]
    public bool $assignmentReasonForShared = false;

    public bool $sharedConfirmOpen = false;

    #[Locked]
    public array $sharedAssignmentPlan = [];

    #[Locked]
    public string $sharedConfirmedReason = '';

    #[Locked]
    public ?string $sharedConfirmedReasonLocale = null;

    private function selectableSharedIds(iterable $rows): array
    {
        return collect($rows)->filter(fn ($match) => ($this->sharedReference['status'] ?? null) === 'active'
            && ! empty($this->sharedReference['key_id'])
            && $match['key_id'] != $this->sharedReference['key_id']
            && trim((string) ($this->sharedReference['literal'] ?? '')) !== ''
            && $match['literal'] === $this->sharedReference['literal'])
            ->map(fn ($match) => (string) $match['id'])->values()->all();
    }

    private function allSelectableSharedIds(GenerationEditor $repository): array
    {
        if (
            ! $this->sharedOpen || ($this->sharedReference['status'] ?? null) !== 'active'
            || empty($this->sharedReference['key_id']) || trim((string) ($this->sharedReference['literal'] ?? '')) === ''
        ) {
            return [];
        }

        return array_map('strval', $repository->selectableSharedFindingIds($this->sharedFinding, (int) $this->sharedReference['key_id']));
    }

    private function selectedSharedCount(array $eligible): int
    {
        $selected = array_filter($this->sharedSelection, fn ($id) => is_string($id) || is_int($id));

        return count(array_intersect($eligible, $selected));
    }

    public function toggleAllSharedSelection(): void
    {
        $eligible = $this->allSelectableSharedIds(app(GenerationEditor::class));
        if ($eligible === []) {
            return;
        }
        $this->sharedSelection = $this->selectedSharedCount($eligible) === count($eligible) ? [] : $eligible;
        $this->updatedNotifiesWorkbenchFormErrors('sharedSelection');
        $this->resetValidation(['sharedSelection', 'sharedAssignment']);
        $this->updatedSharedSelection();
    }

    public function updatedSharedSelection(): void
    {
        $this->sharedConfirmOpen = false;
        $this->sharedAssignmentPlan = [];
    }

    public function reviewSharedAssignment(): void
    {
        $this->sharedConfirmOpen = false;
        $this->sharedAssignmentPlan = [];
        $this->resetValidation('sharedAssignment');
        $this->sharedReason = trim($this->sharedReason);
        $this->validate([
            'sharedSelection' => 'required|array|min:1',
            'sharedSelection.*' => 'required|integer|min:1|distinct',
            'sharedReason' => 'required|string|min:3|max:2000',
        ]);
        try {
            $this->sharedAssignmentPlan = app(GenerationEditor::class)->previewSharedAssignment($this->sharedFinding, $this->sharedSelection);
            $this->sharedConfirmedReason = $this->sharedReason;
            $this->sharedConfirmedReasonLocale = $this->selectedReasonLocale('assignment', $this->sharedReason);
            $this->sharedConfirmOpen = true;
        } catch (\RuntimeException $error) {
            $this->addError('sharedAssignment', $error->getMessage());
        }
    }

    public function updatedSharedReason(): void
    {
        $this->sharedConfirmOpen = false;
        $this->sharedAssignmentPlan = [];
    }

    public function assignSharedFindings(): void
    {
        $ids = array_map('intval', $this->sharedSelection);
        sort($ids, SORT_NUMERIC);
        if (
            ! $this->sharedConfirmOpen || $this->sharedAssignmentPlan === []
            || $ids !== array_map('intval', array_column($this->sharedAssignmentPlan['findings'], 'id'))
            || $this->sharedReason !== $this->sharedConfirmedReason
            || $this->selectedReasonLocale('assignment', $this->sharedReason) !== $this->sharedConfirmedReasonLocale
        ) {
            $this->sharedConfirmOpen = false;
            $this->addError('sharedAssignment', __('translation-workbench.assignment.the_proposed_assignment_changed_review_it_again_before_confirming'));

            return;
        }
        try {
            $assignment = app(GenerationEditor::class)->assignShared($this->sharedAssignmentPlan, (int) auth()->id(), $this->sharedConfirmedReason, ...$this->reasonLocaleArguments('assignment', $this->sharedConfirmedReason));
            $this->sharedSelection = [];
            $this->sharedAssignmentPlan = [];
            $this->sharedConfirmOpen = false;
            $this->sharedOpen = false;
            $this->sharedReference = app(GenerationEditor::class)->sharedSummaries([$this->sharedFinding])[$this->sharedFinding] ?? [];
            if ($this->editorOpen && $this->selected === $this->sharedFinding) {
                // Preserve unsaved drafts and revision snapshots.
                $this->context['history'] = $this->findingHistoryOpen
                    ? app(GenerationEditor::class)->recentHistory($this->selected)
                    : null;
                if ($this->value !== '' && $this->value === $this->sourceLanguageValue && $this->targetTranslationIsMissing()) {
                    $this->dispatch('workbench-select-translation-draft');
                }
            }
            $this->dispatch('buergerfrs:remove-notice', id: 'workbench-response:'.$this->getId().':assignSharedFindings');
            $this->successToast(
                __('Shared key assignment confirmed'),
                __('Findings linked: :count · Key record #:key.', ['count' => count($ids), 'key' => $assignment['key']])
            );
            $this->resetValidation('sharedAssignment');
        } catch (\RuntimeException $error) {
            $this->addError('sharedAssignment', $error->getMessage());
        }
    }

    public function openShared(int $finding): void
    {
        $editor = app(GenerationEditor::class);
        $this->sharedReference = $editor->sharedSummaries([$finding])[$finding] ?? [];
        abort_if($this->sharedReference === [], 404);
        $this->returnToSharedAfterAssignment = false;
        $this->sharedSelection = [];
        $this->sharedReason = $this->manualReason($editor->sharedAssignmentReason($finding));
        $this->sharedAssignmentPlan = [];
        $this->sharedConfirmOpen = false;
        $this->resetValidation(['sharedAssignment', 'sharedSelection', 'sharedReason']);
        $this->sharedFinding = $finding;
        $this->resetPage('sharedFindingsPage');
        $this->sharedOpen = true;

        // A click inside the editor island must also populate its sibling dialog.
        $this->forceRender();
    }

    public function assignSharedReferenceKey(): void
    {
        if (! $this->sharedOpen || ($this->sharedReference['status'] ?? null) !== 'active'
            || ! empty($this->sharedReference['key_id'])) {
            return;
        }

        $this->editKeyFinding($this->sharedFinding);
        $this->sharedOpen = false;
        $this->returnToSharedAfterAssignment = true;
    }

    private function sharedCandidateData(GenerationEditor $repository): array
    {
        $sharedRows = $this->sharedOpen ? $repository->sharedFindings($this->sharedFinding, (int) $this->getPage('sharedFindingsPage'), $this->sharedPerPage, $this->sharedSort, $this->sharedDirection) : null;
        $sharedCounts = $sharedRows?->hasPages() && ! empty($this->sharedReference['key_id'])
            ? $repository->selectableSharedFindingCounts($this->sharedFinding, (int) $this->sharedReference['key_id'], $this->sharedSelection)
            : ['total' => 0, 'selected' => 0];

        return [
            'sharedRows' => $sharedRows,
            'selectableSharedIds' => $this->selectableSharedIds($sharedRows?->items() ?? []),
            'allSharedCount' => $sharedCounts['total'],
            'allSharedSelected' => $sharedCounts['selected'],
        ];
    }
}
