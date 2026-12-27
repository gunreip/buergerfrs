<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;

trait ManagesSourceIssues
{
    public string $sourceIssueSearch = '';

    public array $sourceIssueFilters = ['finding' => '', 'key' => '', 'observation' => '', 'status' => 'open', 'perPage' => 25];

    #[Locked]
    public array $selectedSourceIssues = [];

    public bool $sourceIssueArchiveOpen = false;

    public string $sourceIssueArchiveReason = '';

    public bool $sourceIssueArchiveConfirmed = false;

    #[Locked]
    public array $sourceIssueArchivePreview = [];

    public function updatedSourceIssueFilters(): void
    {
        if (! $this->showsManualSourceDecisions() && $this->sourceIssueFilters['observation'] === 'manually_decided') {
            $this->sourceIssueFilters['observation'] = '';
        }
        $this->resetPage('sourceIssuesPage');
    }

    private function showsResolvedSourceIssues(): bool
    {
        return ($this->sourceIssueFilters['status'] ?? '') === 'resolved';
    }

    private function showsManualSourceDecisions(): bool
    {
        return ($this->sourceIssueFilters['status'] ?? '') === 'open-with-manual-decisions';
    }

    public function updatedSourceIssueSearch(): void
    {
        $this->resetEmptyTextSearch('sourceIssueSearch');
        $this->resetPage('sourceIssuesPage');
    }

    private function sourceIssuePage(GenerationEditor $repository, array $cases, bool $resolved = false, bool $describeMoves = false, array $manualDecisions = []): array
    {
        $finding = trim($this->sourceIssueFilters['finding']);
        $key = trim($this->sourceIssueFilters['key']);
        $search = trim($this->sourceIssueSearch);
        $options = $this->textSearchOptions['sourceIssueSearch'] ?? [];
        $literal = preg_quote($search, '~');
        $pattern = ! empty($options['word']) ? '(?<![\pL\pN])'.$literal.'(?![\pL\pN])' : $literal;
        $pattern = '~'.$pattern.'~u'.(empty($options['case']) ? 'i' : '');
        $matchesSearch = static function ($case) use ($finding, $key, $search, $pattern) {
            $resolved = isset($case['resolution']);
            $affected = $case['affected'] ?? [];
            $related = $resolved ? $finding === (string) ($case['successor'] ?? '') : isset($affected[$finding]);
            if ($finding !== '' && $finding !== (string) $case['id'] && ! $related) {
                return false;
            }
            $keys = $resolved ? [$case['key_id']] : $affected;
            if ($key !== '' && ! in_array($key, array_map('strval', $keys), true)) {
                return false;
            }

            return $search === '' || preg_match($pattern, $case['path']) || preg_match($pattern, $case['raw_expression'] ?? '');
        };
        $decidedIds = array_fill_keys(array_column($manualDecisions, 'id'), true);
        $cases = array_values(array_filter($cases, static fn ($case) => ! isset($decidedIds[$case['id']]) && $matchesSearch($case)));
        $cases = $cases === [] || $resolved ? $cases : $repository->describeSourceIssueRows($cases);
        $cases = [...array_filter($manualDecisions, $matchesSearch), ...$cases];
        $observationCounts = ['' => count($cases)];
        $selected = $resolved ? '' : $this->sourceIssueFilters['observation'];
        $matching = [];
        $archivable = [];
        foreach ($cases as $case) {
            $observations = array_filter($case['observations'] ?? []);
            if (! empty($case['retained'])) {
                $observations['duplicate'] = true;
            }
            if (isset($case['resolution']) && ! $resolved) {
                $observations['manually_decided'] = true;
            }
            foreach (array_keys($observations) as $observation) {
                $observationCounts[$observation] = ($observationCounts[$observation] ?? 0) + 1;
            }
            if ($selected === '' || isset($observations[$selected])) {
                $matching[] = $case;
                if (isset($observations['expression_missing']) && empty($case['pending_run'])) {
                    $archivable[] = (string) $case['id'];
                }
            }
        }
        $size = (int) $this->sourceIssueFilters['perPage'];
        $size = in_array($size, [10, 25, 50, 100], true) ? $size : 25;
        $page = max(1, min((int) $this->getPage('sourceIssuesPage'), (int) ceil(count($matching) / $size)));
        $rows = array_slice($matching, ($page - 1) * $size, $size);
        if ($describeMoves && array_filter(array_column($rows, 'source_hash'))) {
            $rows = $repository->describeSourceIssueScanMoves($rows);
        }

        return [
            new LengthAwarePaginator($rows, count($matching), $size, $page, ['pageName' => 'sourceIssuesPage']),
            $observationCounts,
            $archivable,
        ];
    }

    private function archivableSourceIssueIds(GenerationEditor $editor): array
    {
        if ($this->showsResolvedSourceIssues()) {
            return [];
        }
        [, , $archivable] = $this->sourceIssuePage($editor, $editor->sourceIssues($this->testToken));

        return $archivable;
    }

    public function toggleAllSourceIssues(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        $archivable = $this->archivableSourceIssueIds(app(GenerationEditor::class));
        $this->selectedSourceIssues = array_diff($archivable, $this->selectedSourceIssues) === [] ? [] : $archivable;
    }

    public function toggleSourceIssue(int $id): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        $id = (string) $id;
        $this->selectedSourceIssues = in_array($id, $this->selectedSourceIssues, true)
            ? array_values(array_diff($this->selectedSourceIssues, [$id]))
            : [...$this->selectedSourceIssues, $id];
    }

    public function prepareSourceIssueArchive(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        $editor = app(GenerationEditor::class);
        $selection = array_intersect($this->archivableSourceIssueIds($editor), $this->selectedSourceIssues);
        $this->sourceIssueArchivePreview = [];
        $this->sourceIssueArchiveReason = '';
        $this->sourceIssueArchiveConfirmed = false;
        $this->resetValidation(['sourceIssueArchiveReason', 'sourceIssueArchiveConfirmed']);

        $skipped = [];
        foreach ($selection as $id) {
            try {
                $comparison = $editor->sourceReplacementComparison((int) $id, null);
                $decision = $comparison['decision'];
                if (empty($decision['can_remove']) || $decision['evidence']['state'] !== 'expression_missing') {
                    $skipped[] = $id;

                    continue;
                }
                $this->sourceIssueArchivePreview[$id] = [
                    'finding' => $comparison['finding'],
                    'fingerprint' => $decision['fingerprint'],
                    'operation' => (string) Str::uuid(),
                ];
            } catch (\RuntimeException) {
                $skipped[] = $id;
            }
        }
        $this->sourceIssueArchiveOpen = $this->sourceIssueArchivePreview !== [];
        if ($skipped !== []) {
            $this->notifySkippedSourceIssues($skipped);
        } elseif (! $this->sourceIssueArchiveOpen) {
            $this->notifySkippedSourceIssues($this->selectedSourceIssues);
        }
    }

    public function applySourceIssueArchive(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        if (! $this->sourceIssueArchiveOpen || $this->sourceIssueArchivePreview === []) {
            return;
        }
        $this->sourceIssueArchiveReason = trim($this->sourceIssueArchiveReason);
        $this->validate([
            'sourceIssueArchiveReason' => 'required|string|min:3|max:2000',
            'sourceIssueArchiveConfirmed' => 'accepted',
        ]);

        $editor = app(GenerationEditor::class);
        $archived = [];
        $skipped = [];
        foreach ($this->sourceIssueArchivePreview as $id => $entry) {
            try {
                $editor->applySourcePositionDecision($entry['operation'], (int) $id, $entry['finding']['key_id'],
                    $entry['fingerprint'], 'removed', (int) auth()->id(), $this->sourceIssueArchiveReason);
                $archived[] = $id;
            } catch (\RuntimeException) {
                $skipped[] = $id;
            }
        }
        $this->selectedSourceIssues = array_values(array_diff($this->selectedSourceIssues, $archived));
        $this->sourceIssueArchiveOpen = false;
        $this->sourceIssueArchivePreview = [];
        if ($archived !== []) {
            $this->successToast(__('translation-workbench.source.source_position_decision_saved'), __('Archived findings: :count.', ['count' => count($archived)]));
        }
        if ($skipped !== []) {
            $this->notifySkippedSourceIssues($skipped);
        }
    }

    private function notifySkippedSourceIssues(array $ids): void
    {
        $text = $ids === []
            ? __('Select findings with no matching call first.')
            : __('Review these findings again before archiving: :ids.', ['ids' => '#'.implode(', #', $ids)]);
        $this->dispatch('toast-show', slots: ['heading' => __('translation-workbench.tabs.source_issues'), 'text' => $text], dataset: ['variant' => 'danger']);
    }

    public function openSourceIssue(int $finding): void
    {
        $cases = app(GenerationEditor::class)->sourceIssues($this->testToken);
        $previewCauses = array_column(array_column($this->sourcePreview['items'] ?? [], 'blocking_finding'), 'finding');
        if (! in_array($finding, array_column($cases, 'id')) && ! in_array($finding, $previewCauses)) {
            $this->reportSourcePositionFailure(__('This finding no longer has an open source issue.'), __('translation-workbench.source.source_comparison'));

            return;
        }
        $this->showSourceComparison($finding, null);
    }

    private function sourceIssueData(GenerationEditor $repository): array
    {
        $sourceIssues = null;
        $sourceIssueObservationCounts = [];
        $archivableSourceIssueIds = [];
        $resolvedSourceIssues = $this->showsResolvedSourceIssues();
        $showsManualSourceDecisions = $this->showsManualSourceDecisions();
        $cases = [];
        $manualSourceDecisions = [];
        if ($this->tab === 'source-issues') {
            $cases = $resolvedSourceIssues ? $repository->resolvedSourceIssues() : $repository->sourceIssues($this->testToken);
            $manualSourceDecisions = $showsManualSourceDecisions ? $repository->resolvedSourceIssues(recentManualOnly: true) : [];
            [$sourceIssues, $sourceIssueObservationCounts, $archivableSourceIssueIds] = $this->sourceIssuePage(
                $repository, $cases, $resolvedSourceIssues, describeMoves: ! $resolvedSourceIssues,
                manualDecisions: $manualSourceDecisions,
            );
        }

        return [
            'sourceIssues' => $sourceIssues,
            'resolvedSourceIssues' => $resolvedSourceIssues,
            'showsManualSourceDecisions' => $showsManualSourceDecisions,
            'sourceIssueObservationCounts' => $sourceIssueObservationCounts,
            'archivableSourceIssueIds' => $archivableSourceIssueIds,
            'sourceIssueTotal' => count($cases) + count($manualSourceDecisions),
            'openSourceIssueTotal' => $resolvedSourceIssues ? 0 : count($cases),
        ];
    }
}
