<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Support\Str;
use PDO;
use RuntimeException;

class AutomaticWorkflow
{
    public function __construct(
        private PDO $db,
        private GenerationEditor $editor,
        private GenerationPublisher $publisher,
        private SourceReplacementWriter $source,
        private CompleteRescanWriter $scanner,
    ) {}

    public function selection(array $keys, string $target, array $variants): array
    {
        $selection = [];
        $required = array_unique(['en', $target]);
        $tasks = (new WorkInProgress($this->db))->tasksForKeys($keys, $target);
        $languages = $this->editor->workflowStates(array_filter(array_column($tasks, 'finding_id')));
        foreach ($keys as $key) {
            $item = ['key' => $key, 'name' => '', 'finding_count' => 0, 'revisions' => [], 'error' => null];
            try {
                $task = $tasks[$key] ?? null;
                if (! $task || empty($task['finding_id']) || in_array($task['step'], ['archived', 'complete'], true)) {
                    throw new RuntimeException(__('translation-workbench.automatic-workflow.no_active_work_item_is_available_for_this_key'));
                }
                $item['name'] = $task['full_name'];
                $item['finding_count'] = (int) $task['finding_count'];
                if ($task['open_publication'] || $task['open_source']) {
                    throw new RuntimeException(__('translation-workbench.automatic-workflow.finish_the_existing_publication_or_source_replacement_before_starting_automatic_work'));
                }

                $item['source_pending'] = (int) $task['source_pending'];
                $item['scan_pending'] = (int) $task['scan_pending'];
                $states = array_column($languages[$task['finding_id']] ?? [], null, 'locale');
                if (array_diff($required, array_keys($states))) {
                    $item['initial'] = (new InitialTranslationDrafts($this->db, $this->editor))->preview($task, $target);
                }
                foreach ($required as $locale) {
                    if (! isset($states[$locale]) && ! in_array($locale, $item['initial']['locales'] ?? [], true)) {
                        $item['missing_draft_finding_id'] = (int) $task['finding_id'];
                        throw new RuntimeException(__('translation-workbench.automatic-workflow.save_a_translation_draft_for_locale_first', ['locale' => $locale]));
                    }
                }
                foreach (array_intersect(array_keys($states), [...$required, ...$variants]) as $locale) {
                    $revision = (int) $states[$locale]['revision'];
                    $snapshot = RevisionReviewContext::snapshot($this->db, $revision);
                    $context = $snapshot['context'];
                    if ((int) $context['current_revision_id'] !== $revision || $context['usages'] === []) {
                        throw new RuntimeException(__('translation-workbench.automatic-workflow.the_saved_revisions_or_assignments_changed_select_the_key_again'));
                    }
                    if (trim($context['value']) === '' && in_array($states[$locale]['state'], ['draft', 'review'], true)) {
                        throw new RuntimeException(__('translation-workbench.automatic-workflow.the_draft_for_locale_is_empty_review_it_manually', ['locale' => $locale]));
                    }
                    $item['revisions'][$locale] = [
                        'id' => $revision,
                        'context' => $this->compactContext($context),
                    ];
                }
                $item['publication'] = (string) Str::uuid();
                $item['source'] = (string) Str::uuid();
            } catch (RuntimeException $error) {
                $item['error'] = $error->getMessage();
            }
            $selection[] = $item;
        }

        return $selection;
    }

    public function startLinkedSource(array $selection, string $locale, int $actor): string
    {
        $items = [];
        $locales = array_unique(['en', $locale]);
        foreach (collect($selection)->groupBy('key_id') as $key => $rows) {
            $name = $rows->first()['full_name'];
            $revisions = [];
            foreach ($this->editor->savedLanguageVariants($key, $locales) as $language => $saved) {
                $snapshot = RevisionReviewContext::snapshot($this->db, $saved['id']);
                $revisions[$language] = ['id' => (int) $saved['id'], 'context' => $this->compactContext($snapshot['context'])];
            }
            $ids = $rows->pluck('id')->all();
            $links = array_values(array_filter($revisions['en']['context']['usages'] ?? [],
                fn ($usage) => in_array($usage['finding'], $ids, true)));
            $items[] = [
                'key' => $key, 'name' => $name, 'finding_count' => count($ids),
                'linked_usages' => $links, 'revisions' => $revisions, 'source' => (string) Str::uuid(),
                'error' => count($revisions) !== count($locales)
                    ? __('Assignment saved. A published translation is required for both languages.')
                    : null,
            ];
        }
        $id = (string) Str::uuid();
        $this->start($id, $items, $actor, true);

        return $id;
    }

    public function start(string $id, array $selection, int $actor, bool $applySource): void
    {
        if ($actor < 1 || ! collect($selection)->contains(fn ($item) => $item['error'] === null || isset($item['linked_usages']))) {
            throw new RuntimeException(__('translation-workbench.automatic-workflow.select_at_least_one_entry_with_saved_drafts'));
        }
        (new BaselineOperation($this->db))->run(
            $id,
            'automatic_workflow_started',
            [$actor, $selection, $applySource],
            function () use ($id, $actor, $selection, $applySource) {
                $drafts = new InitialTranslationDrafts($this->db, $this->editor);
                foreach ($selection as $index => $item) {
                    if ($item['error'] !== null || empty($item['initial'])) {
                        continue;
                    }
                    $this->currentStates($item, []);
                    foreach ($drafts->save($item['initial'], $actor) as $locale => $revision) {
                        $snapshot = RevisionReviewContext::snapshot($this->db, $revision);
                        $selection[$index]['revisions'][$locale] = [
                            'id' => $revision,
                            'context' => $this->compactContext($snapshot['context']),
                        ];
                    }
                    unset($selection[$index]['initial']);
                }
                $this->event($id, 'automatic_workflow_started', $actor, 'Automatic workflow started.',
                    ['keys' => array_column($selection, 'key'), 'apply_source' => $applySource]);

                return compact('actor', 'selection', 'applySource');
            },
        );
    }

    public function status(string $id, int $actor): array
    {
        $record = $this->query("SELECT result,completed_at FROM translation_workbench_operations
            WHERE id=? AND kind='automatic_workflow_started'", [$id])->fetch(PDO::FETCH_ASSOC);
        $run = $record ? json_decode($record['result'], true, flags: JSON_THROW_ON_ERROR) : null;
        if (! $run || $run['actor'] !== $actor) {
            throw new RuntimeException(__('translation-workbench.automatic-workflow.this_automatic_workflow_is_unavailable'));
        }

        $outcomes = [];
        $lastExecutedAt = $record['completed_at'];
        $rows = $this->query("SELECT DISTINCT ON (details->>'key') details,occurred_at FROM translation_workbench_events
            WHERE event_type='automatic_workflow_item' AND details->>'run'=? ORDER BY details->>'key',id DESC", [$id])->fetchAll(PDO::FETCH_ASSOC);
        $sourceRuns = $this->query("SELECT id FROM translation_workbench_operations
            WHERE kind='source_replacement_batch_prepared' AND id IN (
                SELECT value::uuid FROM jsonb_array_elements_text(?::jsonb)
            )", [json_encode(array_column($run['selection'], 'source'), JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_COLUMN);
        $sourceByKey = array_column($run['selection'], 'source', 'key');
        foreach ($rows as $row) {
            $outcome = json_decode($row['details'], true, flags: JSON_THROW_ON_ERROR);
            $outcome['source_replaced'] = $outcome['state'] === 'complete'
                && in_array($sourceByKey[$outcome['key']] ?? null, $sourceRuns, true);
            $outcomes[$outcome['key']] = $outcome;
            $lastExecutedAt = max($lastExecutedAt, $row['occurred_at']);
        }

        $scan = $this->scanner->automaticConfirmationStatus($id, $this->automaticSourceHashes($run));

        return $run + ['outcomes' => $outcomes, 'source_scan' => $scan,
            'last_executed_at' => max($lastExecutedAt, $scan['executed_at'] ?? $lastExecutedAt)];
    }

    public function run(string $id, int $actor, int $offset = 0): array
    {
        $run = $this->status($id, $actor);
        $sourceBatches = array_column($run['selection'], 'source');
        $linked = isset($run['selection'][0]['linked_usages']);
        $deadline = microtime(true) + 8;
        $processed = 0;
        foreach (array_values($run['selection']) as $index => $item) {
            if ($index < $offset) {
                continue;
            }
            $key = $item['key'];
            if ($item['error'] !== null || ($linked && isset($run['outcomes'][$key])) || ($run['outcomes'][$key]['state'] ?? null) === 'complete') {
                continue;
            }
            // Automatic continuations pass blocked items once. A manual retry starts at zero.
            if ($processed >= 4 || ($processed && microtime(true) >= $deadline)) {
                return $this->status($id, $actor) + ['next_offset' => $index];
            }
            $processed++;
            $lock = 'automatic-workflow-key:'.$key;
            if (! $this->query('SELECT pg_try_advisory_lock(hashtextextended(?,0))', [$lock])->fetchColumn()) {
                continue;
            }
            try {
                $state = $this->query("SELECT details->>'state' FROM translation_workbench_events
                    WHERE event_type='automatic_workflow_item' AND details->>'run'=? AND details->>'key'=?
                    ORDER BY id DESC LIMIT 1", [$id, (string) $key])->fetchColumn();
                if ($state === 'complete') {
                    continue;
                }
                $stage = 'review';
                try {
                    $result = $this->advance($id, $item, $actor, $run['applySource'], $stage, $sourceBatches);
                    $state = 'complete';
                } catch (RuntimeException $error) {
                    $result = ['message' => $error->getMessage()];
                    $state = 'blocked';
                }
                $operation = (string) Str::uuid();
                $outcome = ['run' => $id, 'key' => $key, 'stage' => $stage, 'state' => $state,
                    'revisions' => array_column($item['revisions'], 'id'), ...$result];
                (new BaselineOperation($this->db))->run($operation, 'automatic_workflow_item', $outcome, function () use ($operation, $actor, $outcome, $state) {
                    $this->event($operation, 'automatic_workflow_item', $actor,
                        $state === 'complete' ? 'Automatic workflow step completed.' : 'Automatic workflow stopped at a blocked step.', $outcome);

                    return $outcome;
                });
            } finally {
                $this->query('SELECT pg_advisory_unlock(hashtextextended(?,0))', [$lock]);
            }
        }

        $hashes = $this->automaticSourceHashes($run);
        if ($hashes && $processed && microtime(true) >= $deadline) {
            return $this->status($id, $actor) + ['next_offset' => count($run['selection'])];
        }
        $this->scanner->confirmAutomaticSource($id, $hashes, $actor);
        $status = $this->status($id, $actor);
        if ($status['source_scan']['pending']) {
            $status['next_offset'] = count($run['selection']);
        }

        return $status;
    }

    private function automaticSourceHashes(array $run): array
    {
        return $run['applySource']
            ? $this->source->appliedFileHashesForBatches(array_column($run['selection'], 'source'))
            : [];
    }

    private function advance(string $id, array $item, int $actor, bool $applySource, string &$stage, array $sourceBatches): array
    {
        $key = $item['key'];
        $suffix = ' (automatic workflow '.$id.', key #'.$key.').';
        $existingSource = $this->operation($item['source'], 'source_replacement_batch_prepared');
        // Earlier keys can already have moved these findings while writing a shared file.
        $movementBatches = $existingSource === null ? $sourceBatches : null;
        $states = $this->currentStates($item, $movementBatches);

        if (! isset($item['linked_usages'])) {
            $this->publishRevisions($item, $states, $movementBatches, $actor, $suffix, $stage);
            $states = $this->currentStates($item, $movementBatches);
        }
        $stage = 'publication';
        if (array_filter($states, fn ($entry) => $entry['state'] !== 'published')) {
            if (isset($item['linked_usages'])) {
                throw new RuntimeException(__('Assignment saved. Publish the saved revisions in the regular workflow before replacing source code.'));
            }
            throw new RuntimeException(__('translation-workbench.automatic-workflow.a_selected_revision_is_no_longer_published'));
        }
        $files = array_column($this->editor->translationFiles($key, $item['name'], array_keys($item['revisions'])), null, 'locale');
        foreach (array_keys($item['revisions']) as $locale) {
            if (($files[$locale]['state'] ?? null) !== 'published') {
                throw new RuntimeException(__('translation-workbench.automatic-workflow.the_language_file_for_locale_does_not_match_the_published_revision', ['locale' => $locale]));
            }
        }

        $stage = 'source';
        if ($existingSource !== null) {
            $this->source->apply($item['source'], $actor);

            return ['message' => __('translation-workbench.source.source_replaced_a_scan_is_required_to_confirm_the_updated_positions')];
        }

        if (isset($item['linked_usages'])) {
            $links = ReviewUsageContinuity::resolveUsages($this->db, $item['linked_usages'], $key, $sourceBatches);
            if (count($links ?? []) !== $item['finding_count'] || $states[0]['snapshot']['context']['full_name'] !== $item['name']) {
                throw new RuntimeException(__('The selected assignments changed. Review the findings again.'));
            }
            $this->source->prepareLinkedBatch($key, array_column($links, 'finding'), $actor,
                'Automatically replaced selected shared candidates'.$suffix, $item['source']);
            $this->source->apply($item['source'], $actor);

            return ['message' => __('Source replaced for the selected findings.')];
        }

        $ids = $this->editor->remainingSourceGroupIds($key);
        if ($ids === []) {
            return ['message' => __('translation-workbench.source.the_assigned_key_is_already_used_in_source')];
        }
        $authorizedFindings = array_column($states[0]['snapshot']['context']['usages'], 'finding');
        if (array_diff($ids, $authorizedFindings) !== []) {
            throw new RuntimeException(__('translation-workbench.automatic-workflow.the_saved_revisions_or_assignments_changed_select_the_key_again'));
        }
        $preview = $this->source->previewBatch($key, $ids);
        if (! $preview['ready']) {
            $blocked = array_values(array_filter($preview['items'], fn ($entry) => ! $entry['ready'] && ! $entry['already_set']));
            $first = $blocked[0] ?? null;
            throw new RuntimeException($first
                ? __('translation-workbench.finding.blade-var.finding_id_reason', ['id' => $first['finding'], 'reason' => $first['blocker']])
                : __('translation-workbench.source.replacement.source_replacement_is_not_ready'));
        }
        if (! $applySource) {
            return ['message' => __('translation-workbench.source.source_replacement_preview_is_ready'), 'preview' => true];
        }

        $this->source->prepareBatch($key, $ids, $preview['fingerprint'], $actor,
            'Automatically replaced reviewed source occurrences'.$suffix, $item['source']);
        $this->source->apply($item['source'], $actor);

        return ['message' => __('translation-workbench.source.source_replaced_a_scan_is_required_to_confirm_the_updated_positions')];
    }

    private function publishRevisions(array $item, array $states, ?array $movementBatches, int $actor, string $suffix, string &$stage): void
    {
        $drafts = $pending = [];
        foreach ($states as $entry) {
            $revision = $entry['revision'];
            if ($entry['state'] === 'draft') {
                if ($entry['snapshot']['latest_decision'] !== null && ! $this->canReviewPublishedRevisionAgain($entry['snapshot'])) {
                    throw new RuntimeException(__('translation-workbench.automatic-workflow.a_previous_review_decision_needs_manual_attention'));
                }
                $drafts[$revision] = $entry['snapshot']['fingerprint'];
            }
            if (in_array($entry['state'], ['draft', 'review'], true)) {
                $pending[$revision] = $entry['snapshot']['fingerprint'];
            }
        }
        $review = $this->editor->reviewWorklist();
        if ($drafts !== []) {
            $review->submit($drafts, $actor, 'Automatically submitted saved revision for review'.$suffix);
        }
        if ($pending !== []) {
            $review->decideMany($pending, true, $actor, 'Automatically approved saved revision'.$suffix, 'en');
        }

        $stage = 'publication';
        $states = $this->currentStates($item, $movementBatches);
        $unpublished = array_filter($states, fn ($entry) => $entry['state'] !== 'published');
        if ($this->operation($item['publication'], 'publication_prepare')) {
            $publication = $this->publisher->inspect($item['publication']);
            $this->publisher->publish($publication['run'], $publication['fingerprint']);
        } elseif ($unpublished !== []) {
            $revisions = array_column($unpublished, 'revision');
            $fingerprints = array_map(fn ($entry) => $entry['snapshot']['fingerprint'], array_values($unpublished));
            $publication = $this->publisher->prepare($item['publication'], $revisions, $actor,
                'Automatically published approved revisions'.$suffix, $fingerprints, 'en');
            $this->publisher->publish($publication['run'], $publication['fingerprint']);
        }
    }

    private function canReviewPublishedRevisionAgain(array $snapshot): bool
    {
        $previous = $this->query("SELECT context_snapshot FROM translation_workbench_reviews
            WHERE id=? AND decision='approved'", [$snapshot['latest_decision']])->fetchColumn();
        if ($previous === false) {
            return false;
        }

        $previous = json_decode($previous, true, flags: JSON_THROW_ON_ERROR);
        $current = $snapshot['context'];
        $locale = $current['locale'];
        unset($previous['usages'], $current['usages']);
        if ($previous != $current) {
            return false;
        }

        $files = $this->editor->translationFiles((int) $current['key_id'], $current['full_name'], [$locale]);

        return ($files[0]['state'] ?? null) === 'published';
    }

    private function currentStates(array $item, ?array $movementBatches): array
    {
        $states = array_column($this->states($item['key']), null, 'locale');
        $result = [];
        foreach ($item['revisions'] as $locale => $selected) {
            $entry = $states[$locale] ?? null;
            if (! $entry || (int) $entry['revision'] !== $selected['id']) {
                throw new RuntimeException(__('translation-workbench.automatic-workflow.the_saved_revisions_or_assignments_changed_select_the_key_again'));
            }
            $snapshot = RevisionReviewContext::snapshot($this->db, $selected['id']);
            $context = $this->compactContext($snapshot['context']);
            if (! ReviewUsageContinuity::contextMatches($this->db, $selected['context'], $context, $movementBatches)) {
                throw new RuntimeException(__('translation-workbench.automatic-workflow.the_saved_revisions_or_assignments_changed_select_the_key_again'));
            }
            $result[] = ['revision' => $selected['id'], 'state' => $entry['state'], 'snapshot' => $snapshot];
        }

        return $result;
    }

    private function compactContext(array $context): array
    {
        $context['value'] = hash('sha256', $context['value']);

        return $context;
    }

    private function states(int $key): array
    {
        $finding = $this->editor->workflowFindingForKey($key);

        return $this->editor->workflowStates([$finding])[$finding] ?? [];
    }

    private function operation(string $id, string $kind): ?array
    {
        $result = $this->query('SELECT result FROM translation_workbench_operations WHERE id=? AND kind=?', [$id, $kind])->fetchColumn();

        return $result === false ? null : json_decode($result, true, flags: JSON_THROW_ON_ERROR);
    }

    private function event(string $id, string $type, int $actor, string $reason, array $details): void
    {
        $this->query('INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES (?,?,?,?,?::jsonb)',
            [$id, $type, $actor, $reason, json_encode($details, JSON_THROW_ON_ERROR)]);
    }

    private function query(string $sql, array $params): \PDOStatement
    {
        $query = $this->db->prepare($sql);
        $query->execute($params);

        return $query;
    }
}
