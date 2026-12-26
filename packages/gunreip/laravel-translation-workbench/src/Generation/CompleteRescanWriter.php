<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Scanner\SuggestedKeyFactory;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Gunreip\TranslationWorkbench\Support\CopiedSourceContext;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;

/** Apply a fresh complete plan within the existing operation ledger. */
final class CompleteRescanWriter
{
    private const WRITE_BATCH_SIZE = 500;

    public const AUTOMATIC_CONFIRMATION = 'automatic_source_confirmation';

    public function __construct(private PDO $db, private TranslationWorkbenchScanner $scanner, private mixed $progress = null) {}

    public function prepare(array $paths, array $lang = []): array
    {
        $before = $this->state();
        $plan = $this->buildPlan($paths, $this->findings(), $lang);
        $plan = $this->suggestions($plan);
        if ($before !== $this->state()) {
            throw new RuntimeException('Database changed during planning');
        }

        $total = 2 * count($plan['inventory']['hashes']) + 1;
        $this->progress && ($this->progress)('preview_complete', $total, $total);

        return ['paths' => $paths, 'lang' => $lang, 'database' => $before, 'plan' => $plan];
    }

    public function previewFile(string $path, string $expectedHash, array $lang): array
    {
        $findings = $this->findings($path);
        $plan = $this->buildPlan([$path], $findings, $lang);
        if (($plan['inventory']['hashes'][$path] ?? null) !== $expectedHash || $findings !== $this->findings($path)) {
            throw new RuntimeException('Source or findings changed during comparison. Open it again.');
        }

        return $plan['files'][$path];
    }

    public function automaticConfirmationStatus(string $workflow, array $hashes): array
    {
        if ($hashes === []) {
            return ['files' => [], 'pending' => false, 'executed_at' => null];
        }
        $row = $this->q("SELECT result,completed_at FROM translation_workbench_operations
            WHERE kind=? AND result->>'workflow'=? ORDER BY completed_at DESC,id DESC LIMIT 1",
            [self::AUTOMATIC_CONFIRMATION, $workflow])->fetch(PDO::FETCH_ASSOC);
        $previous = $row ? json_decode($row['result'], true, flags: JSON_THROW_ON_ERROR)['files'] : [];
        $files = [];
        foreach ($hashes as $path => $hash) {
            $files[$path] = ($previous[$path]['hash'] ?? null) === $hash
                ? $previous[$path]
                : ['hash' => $hash, 'state' => 'pending'];
        }

        return [
            'files' => $files,
            'pending' => in_array('pending', array_column($files, 'state'), true),
            'executed_at' => $row['completed_at'] ?? null,
        ];
    }

    /** Confirm unchanged records in the written files, leaving any further reconciliation to the regular scan. */
    public function confirmAutomaticSource(string $workflow, array $hashes, int $actor): void
    {
        $lock = self::AUTOMATIC_CONFIRMATION.':'.$workflow;
        if ($hashes === [] || ! $this->q('SELECT pg_try_advisory_lock(hashtextextended(?,0))', [$lock])->fetchColumn()) {
            return;
        }
        try {
            $this->saveAutomaticConfirmation($workflow, $hashes, $actor);
        } finally {
            $this->q('SELECT pg_advisory_unlock(hashtextextended(?,0))', [$lock]);
        }
    }

    private function saveAutomaticConfirmation(string $workflow, array $hashes, int $actor): void
    {
        $previous = $this->automaticConfirmationStatus($workflow, $hashes);
        if (! $previous['pending']) {
            return;
        }

        $operation = (string) Str::uuid();
        (new BaselineOperation($this->db))->run($operation, self::AUTOMATIC_CONFIRMATION, [$workflow, $hashes, $actor], function () use ($operation, $workflow, $hashes, $actor) {
            $this->db->exec('LOCK TABLE translation_workbench_source_files, translation_workbench_findings,
                translation_workbench_key_findings, translation_workbench_scan_runs,
                translation_workbench_key_names, published_value_evidence, published_value_sources, translation_workbench_events IN SHARE ROW EXCLUSIVE MODE');
            $files = $this->automaticConfirmationStatus($workflow, $hashes)['files'];
            $lang = (new GenerationDatabase)->languageEvidence($this->db);
            $source = new SourceReplacementPreview;
            $confirmations = $confirmedHashes = [];

            $deadline = microtime(true) + 8;
            $processed = 0;
            foreach ($files as $path => &$file) {
                if ($file['state'] !== 'pending') {
                    continue;
                }
                if ($processed >= 32 || ($processed && microtime(true) >= $deadline)) {
                    break;
                }
                $processed++;
                try {
                    $absolute = $source->path(base_path(), $path);
                    $confirmations[$path] = ['file' => $absolute] + $this->confirmationPlanForFile($path, $absolute, $file['hash'], $lang);
                } catch (RuntimeException|\ErrorException|FileNotFoundException $error) {
                    $file += ['reason' => $error->getMessage()];
                    $file['state'] = 'blocked';
                }
            }
            unset($file);

            foreach ($confirmations as $path => $confirmation) {
                if (@hash_file('sha256', $confirmation['file']) !== $files[$path]['hash']) {
                    $files[$path]['state'] = 'blocked';
                    $files[$path]['reason'] = __('translation-workbench.source.the_file_changed_after_source_replacement_run_a_regular_scan');
                    unset($confirmations[$path]);

                    continue;
                }
                if (isset($confirmation['reason'])) {
                    $files[$path]['state'] = 'blocked';
                    $files[$path]['reason'] = $confirmation['reason'];
                } else {
                    $files[$path]['state'] = 'confirmed';
                }
                $files[$path]['count'] = count($confirmation['ids']);
                $confirmedHashes[$path] = $files[$path]['hash'];
            }

            if ($confirmedHashes !== []) {
                $snapshot = ['mode' => 'generation_rescan', 'scope' => self::AUTOMATIC_CONFIRMATION,
                    'workflow' => $workflow, 'actor' => $actor,
                    'inventory' => ['hashes' => $confirmedHashes, 'directories' => [], 'missing' => []]];
                $this->q("INSERT INTO translation_workbench_scan_runs VALUES (?,'completed',?::jsonb,now())",
                    [$operation, json_encode($snapshot, JSON_THROW_ON_ERROR)]);
                foreach ($confirmations as $confirmation) {
                    foreach (array_chunk($confirmation['ids'], self::WRITE_BATCH_SIZE) as $ids) {
                        $this->insertConfirmations($operation, $ids);
                    }
                }
            }
            $summary = ['workflow' => $workflow, 'files' => $files];
            $this->q('INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES (?, ?, ?, ?, ?::jsonb)',
                [$operation, self::AUTOMATIC_CONFIRMATION, $actor, 'Checked the files written by automatic source replacement.', json_encode($summary, JSON_THROW_ON_ERROR)]);

            return $summary;
        });
    }

    private function confirmationPlanForFile(string $path, string $absolute, string $hash, array $lang): array
    {
        if (@hash_file('sha256', $absolute) !== $hash) {
            throw new RuntimeException(__('translation-workbench.source.the_file_changed_after_source_replacement_run_a_regular_scan'));
        }
        $findings = $this->findings($path);
        $plan = $this->buildPlan([$path], $findings, $lang);
        $file = $plan['files'][$path] ?? [];
        if (! isset($plan['inventory']['hashes'][$path])) {
            throw new RuntimeException(__('This file could not be scanned in the configured source scope.'));
        }
        if ($plan['inventory']['hashes'][$path] !== $hash) {
            throw new RuntimeException(__('translation-workbench.source.the_file_changed_after_source_replacement_run_a_regular_scan'));
        }
        if (! empty($file['issues'][0])) {
            $issue = $file['issues'][0];
            $reason = isset($issue['line'], $issue['column'])
                ? __('translation-workbench.finding.the_finding_at_line_column_needs_review_reason', [
                    'line' => $issue['line'], 'column' => $issue['column'], 'reason' => Str::headline($issue['reason']),
                ])
                : Str::headline($issue['reason']);
            // Only exact, unchanged positions can be confirmed in a file under review.
            $ids = array_values(array_filter($file['confirmed'] ?? [], static fn ($id) => ($file['position_preview'][$id]['state'] ?? null) === 'unchanged'));
            if (($file['state'] ?? null) !== 'review' || ! $ids) {
                throw new RuntimeException($reason);
            }

            return ['ids' => $ids, 'reason' => $reason];
        }
        if (($file['state'] ?? null) !== 'ready' || ! empty($file['created']) || ! empty($file['moved']) || ! empty($file['removed'])
            || empty($file['confirmed']) || count($file['confirmed']) !== count($findings)) {
            throw new RuntimeException(__('translation-workbench.literal.the_scan_found_differences_beyond_position_confirmation_review_this_file_in_a_regular_scan'));
        }

        return ['ids' => $file['confirmed']];
    }

    public function apply(string $operation, array $request, ?callable $fault = null, ?int $actor = null): array
    {
        return (new BaselineOperation($this->db))->run($operation, 'complete_rescan', $actor === null ? $request : $request + ['actor' => $actor], function () use ($operation, $request, $fault, $actor) {
            $this->db->exec('LOCK TABLE translation_workbench_source_files, translation_workbench_findings,
                translation_workbench_key_findings, translation_workbench_scan_runs,
                translation_workbench_key_names, published_value_evidence, published_value_sources, translation_workbench_events IN SHARE ROW EXCLUSIVE MODE');
            if ($this->state() !== $request['database']) {
                throw new RuntimeException('Stale rescan database state');
            }
            $old = $this->findings();
            $plan = $this->buildPlan($request['paths'], $old, $request['lang']);
            $plan = $this->suggestions($plan);
            if ($plan !== $request['plan']) {
                throw new RuntimeException('Stale rescan source plan');
            }
            $byId = array_column($old, null, 'id');
            if ($plan['suggestion_initializations'] !== [] && ($actor === null || $actor < 1)) {
                throw new RuntimeException('A user ID is required to record missing SuggestedKey initialization.');
            }
            $reviews = array_filter($plan['files'], fn ($file) => in_array($file['state'], ['review', 'relocation_review'], true));
            foreach ($reviews as &$review) {
                unset($review['created'], $review['moved'], $review['confirmed'], $review['removed']);
            }
            unset($review);
            $this->q("INSERT INTO translation_workbench_scan_runs VALUES (?,'completed',?::jsonb,now())", [$operation,
                json_encode(['format_version' => 2, 'mode' => 'generation_rescan', 'configuration' => ScanResultFreshness::configuration(), 'actor' => $actor, 'inventory' => $plan['inventory'], 'reviews' => $reviews,
                    'relocations' => $plan['relocations'], 'relocations_applied' => true, 'states' => $plan['states']], JSON_THROW_ON_ERROR)]);
            // Usage decisions have one authoritative copy in the operation result, used by the UI.
            $result = ['format_version' => 2, 'scan' => $operation, 'confirmed' => 0, 'created' => [], 'moved' => [], 'removed' => [], 'review_files' => array_keys($reviews), 'key_assignments' => [], 'usage_decisions' => $plan['usage_decisions']];
            $result['suggested_keys_initialized'] = [];
            foreach ($plan['suggestion_initializations'] as $index => $initialization) {
                $this->q("INSERT INTO translation_workbench_events(operation_id,event_index,event_type,actor_id,reason,details) VALUES (?,?,'suggested_key_initialized',?,'Initialize missing SuggestedKey during regular scan',?::jsonb)",
                    [$operation, $index, $actor, json_encode($initialization, JSON_THROW_ON_ERROR)]);
                $this->q('UPDATE translation_workbench_findings SET suggested_key=? WHERE id=? AND suggested_key IS NULL', [$initialization['suggested_key'], $initialization['finding']]);
                $byId[$initialization['finding']]['suggested_key'] = $initialization['suggested_key'];
                $result['suggested_keys_initialized'][] = $initialization;
            }
            // Free source positions before any destination can reuse them, including swaps.
            $crossFile = [];
            foreach ($plan['files'] as $file) {
                foreach ($file['moved'] ?? [] as $move) {
                    if (($move['evidence']['method'] ?? null) === 'cross_file_window') {
                        $crossFile[$move['predecessor']] = true;
                    }
                }
            }
            $this->retireFindings(array_keys($crossFile), 'Verified cross-file movement');
            $observedKeys = [];
            $confirmationBatch = [];
            $savedFiles = 0;
            $this->progress && ($this->progress)('saving', 0, max(1, count($plan['files'])));
            foreach ($plan['files'] as $path => $file) {
                $this->progress && ($this->progress)('saving', ++$savedFiles, max(1, count($plan['files'])));
                if (! in_array($file['state'], ['ready', 'review', 'missing_confirmed', 'relocation_review'], true)) {
                    continue;
                }
                $moves = $file['moved'] ?? [];
                $links = [];
                $localIds = array_filter(array_column($moves, 'predecessor'), fn ($id) => ! isset($crossFile[$id]));
                foreach (array_chunk($localIds, self::WRITE_BATCH_SIZE) as $ids) {
                    $placeholders = implode(',', array_fill(0, count($ids), '?'));
                    $links += $this->q("SELECT finding_id,key_id FROM translation_workbench_key_findings WHERE finding_id IN ($placeholders) AND valid_to IS NULL", $ids)->fetchAll(PDO::FETCH_KEY_PAIR);
                }
                $surplus = array_keys(array_filter($file['position_preview'] ?? [], fn ($row) => $row['state'] === 'surplus'));
                $this->retireFindings($surplus, 'Surplus capture: all matching source occurrences already covered');
                $this->retireFindings(array_diff($file['removed'] ?? [], $surplus), 'Absent from completed scan inventory');
                $retirements = [];
                foreach ($moves as $move) {
                    $id = $move['predecessor'];
                    if (isset($crossFile[$id])) {
                        $links[$id] = $byId[$id]['current_key_id'];

                        continue;
                    }
                    $reason = ($move['evidence']['method'] ?? '') === 'formatting_only'
                        ? 'Source call reformatted at the same position' : 'Unique same-file movement';
                    $retirements[$reason][] = $move['predecessor'];
                }
                foreach ($retirements as $reason => $ids) {
                    $this->retireFindings($ids, $reason);
                }
                $result['removed'] = [...$result['removed'], ...($file['removed'] ?? [])];
                $confirmed = $file['confirmed'] ?? [];
                $result['confirmed'] += count($confirmed);
                $new = array_map(fn ($capture) => ['capture' => $capture, 'predecessor' => null], $file['created'] ?? []);
                $source = null;
                foreach ([...$moves, ...$new] as $change) {
                    $row = $change['capture'];
                    $predecessor = $change['predecessor'];
                    $original = $predecessor === null ? null : $byId[$predecessor];
                    $source ??= $this->q('SELECT id FROM translation_workbench_source_files WHERE path=?', [$path])->fetchColumn();
                    if ($source === false) {
                        $source = $this->q('INSERT INTO translation_workbench_source_files(path) VALUES (?) RETURNING id', [$path])->fetchColumn();
                    }
                    $id = (int) $this->q('INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,predecessor_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_literal,suggested_key,provenance) VALUES (?,?,?,?,?,?,?,?,?,?,?::jsonb) RETURNING id',
                        [$source, $operation, $predecessor, $row['source_line'], $row['source_column'], $row['raw_expression'],
                            $row['raw_source_code_literal'], $row['raw_literal'],
                            $original !== null ? $original['suggested_literal'] : $row['suggested_literal'],
                            $original !== null ? $original['suggested_key'] : $row['suggested_key'],
                            json_encode(['mode' => 'generation_rescan', 'capture' => $row], JSON_THROW_ON_ERROR)])->fetchColumn();
                    if ($predecessor !== null) {
                        if (isset($links[$predecessor])) {
                            $this->q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$id, $links[$predecessor]]);
                        }
                        $pair = ['predecessor' => $predecessor, 'successor' => $id];
                        if (isset($change['evidence'])) {
                            $pair['evidence'] = $change['evidence'];
                        }
                        $result['moved'][] = $pair;
                    } else {
                        $result['created'][] = $id;
                        $assignment = (new RescanCandidateRules)->existingKey($this->db, $row);
                        if ($assignment['key_id'] !== null) {
                            $this->q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$id, $assignment['key_id']]);
                            $observedKeys[] = [$row, $assignment];
                        }
                        $result['key_assignments'][$id] = $assignment;
                    }
                    $confirmed[] = $id;
                }
                foreach ($confirmed as $id) {
                    $confirmationBatch[] = $id;
                    if (count($confirmationBatch) === self::WRITE_BATCH_SIZE) {
                        $this->insertConfirmations($operation, $confirmationBatch);
                        $confirmationBatch = [];
                    }
                }
                if ($fault) {
                    $fault($path, $result);
                }
            }
            $this->insertConfirmations($operation, $confirmationBatch);
            $end = $this->scanner->scanInventory($request['paths'], array_unique(array_column($old, 'path')), $this->progress ? fn ($phase, $done, $total) => ($this->progress)('final_check', $done, max(1, $total)) : null);
            if ($end['file_hashes'] !== $plan['inventory']['hashes'] || $end['missing_paths'] !== $plan['inventory']['missing']
                || $end['scanned_directories'] !== $plan['inventory']['directories']) {
                throw new RuntimeException('Source changed during rescan application');
            }

            foreach ($observedKeys as [$capture, $assignment]) {
                if ((new RescanCandidateRules)->existingKey($this->db, $capture) !== $assignment) {
                    throw new RuntimeException('Key evidence changed during rescan application');
                }
            }
            // Preserve the groups observed at this scan, without copying immutable literal/key values.
            // Referenced findings remain available even after they are archived or moved.
            $result['shared_candidate_groups'] = array_map(
                static fn (array $group): array => $group['findings'],
                (new RescanCandidateRules)->sharedCandidates($this->db),
            );

            return $result;
        });
    }

    private function retireFindings(array $ids, string $reason): void
    {
        foreach (array_chunk($ids, self::WRITE_BATCH_SIZE) as $batch) {
            $placeholders = implode(',', array_fill(0, count($batch), '?'));
            $this->q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason=? WHERE id IN ($placeholders)", [$reason, ...$batch]);
            $this->q("UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id IN ($placeholders) AND valid_to IS NULL", $batch);
        }
    }

    private function insertConfirmations(string $operation, array $ids): void
    {
        if ($ids === []) {
            return;
        }
        $parameters = [];
        foreach ($ids as $id) {
            $parameters[] = $operation;
            $parameters[] = $id;
        }
        $values = implode(',', array_fill(0, count($ids), '(?,?)'));
        // Keep FK/unique violations visible; do not discard duplicates with ON CONFLICT.
        $this->q("INSERT INTO translation_workbench_scan_findings (scan_run_id,finding_id) VALUES $values", $parameters);
    }

    private function suggestions(array $plan): array
    {
        $allocator = new SuggestedKeyAllocator($this->db);
        $factory = new SuggestedKeyFactory;
        $all = $this->db->query('SELECT f.*,s.path FROM translation_workbench_findings f JOIN translation_workbench_source_files s ON s.id=f.source_file_id ORDER BY f.id')->fetchAll(PDO::FETCH_ASSOC);
        $byId = array_column($all, null, 'id');
        $plan['suggestion_initializations'] = [];
        foreach ($all as $finding) {
            if ($finding['status'] !== 'active' || $finding['suggested_key'] !== null
                || ! isset($plan['files'][$finding['path']]) || $plan['files'][$finding['path']]['state'] === 'outside_scope') {
                continue;
            }
            $ancestor = $finding;
            $inherited = null;
            while ($ancestor['predecessor_id'] !== null && isset($byId[$ancestor['predecessor_id']])) {
                $ancestor = $byId[$ancestor['predecessor_id']];
                if ($ancestor['suggested_key'] !== null) {
                    $inherited = $ancestor['suggested_key'];
                    break;
                }
            }
            $base = $finding['raw_literal'] !== null
                ? $factory->forLiteral($finding['raw_literal'], $finding['path'])->key
                : ($finding['raw_source_code_literal'] !== null
                    ? $factory->forExistingKeyAtSource($finding['raw_source_code_literal'], $finding['path'])->key
                    : $factory->forDynamicExpressionAtSource($finding['raw_expression'], $finding['path'])->key);
            $value = $inherited ?? $allocator->allocate($base);
            $byId[$finding['id']]['suggested_key'] = $value;
            $plan['suggestion_initializations'][] = ['finding' => (int) $finding['id'], 'suggested_key' => $value, 'previous' => null, 'inherited' => $inherited !== null];
        }

        foreach ($plan['files'] as &$file) {
            if (empty($file['created'])) {
                continue;
            }
            foreach ($file['created'] as &$capture) {
                $capture['suggested_key'] = $allocator->allocate($capture['suggested_key']);
            }
            unset($capture);
        }
        unset($file);

        return $plan;
    }

    private function findings(?string $path = null): array
    {
        // Retired neighbours still describe the file at capture time. Compute the
        // window before filtering by active status, never across different file hashes.
        $scope = $path === null ? '' : ' WHERE source_file_id=(SELECT id FROM translation_workbench_source_files WHERE path=?)';
        $sql = "WITH captures AS (
            SELECT f.*, COALESCE(provenance->>'source_sha256', provenance->'capture'->>'source_sha256') capture_hash
            FROM translation_workbench_findings f".$scope."
        ), neighbours AS (
            SELECT id, capture_hash,
                lag(id) OVER w previous_id, lag(raw_expression) OVER w previous_expression,
                lead(id) OVER w next_id, lead(raw_expression) OVER w next_expression
            FROM captures WHERE capture_hash IS NOT NULL
            WINDOW w AS (PARTITION BY source_file_id,capture_hash ORDER BY source_line,source_column,id)
        )
        SELECT f.*,s.path,COALESCE(f.provenance->'capture'->>'source_window', f.provenance->>'source_window') AS source_window,COALESCE(f.provenance->'capture'->'source_context'->>'context',
            f.provenance->'source_context'->>'context') AS captured_context,
            COALESCE(f.provenance->'capture'->'source_context',f.provenance->'source_context')->'blade_attribute' AS blade_attribute,
            n.previous_id,n.previous_expression,n.next_id,n.next_expression,l.key_id AS current_key_id,
            COALESCE(k.namespace='' AND k.full_name=f.raw_source_code_literal, FALSE) AS source_uses_assigned_key
        FROM captures f JOIN translation_workbench_source_files s ON s.id=f.source_file_id
        LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
        LEFT JOIN translation_workbench_key_names k ON k.key_id=l.key_id AND k.valid_to IS NULL
        LEFT JOIN neighbours n ON n.id=f.id WHERE f.status='active' ORDER BY f.id";
        $rows = ($path === null ? $this->db->query($sql) : $this->q($sql, [$path]))->fetchAll(PDO::FETCH_ASSOC);

        // Older replacement captures retain the exact post-replacement file in the prepared operation.
        $missing = [];
        foreach ($rows as $index => $row) {
            if ($row['blade_attribute'] !== null) {
                $rows[$index]['blade_attribute'] = json_decode($row['blade_attribute'], true, flags: JSON_THROW_ON_ERROR);
            }
            if (! $row['source_window'] && $row['capture_hash']) {
                $missing[$row['captured_scan_id']][] = $index;
            }
        }
        if (! $missing) {
            return $rows;
        }
        $snapshots = $this->db->prepare("SELECT result->>'finish' AS scan,result->>'path' AS path,result->>'after' AS bytes
            FROM translation_workbench_operations WHERE kind='source_replacement_prepared'
            AND result->>'finish' IN (SELECT jsonb_array_elements_text(?::jsonb))");
        $snapshots->execute([json_encode(array_keys($missing), JSON_THROW_ON_ERROR)]);
        $context = new CopiedSourceContext;
        foreach ($snapshots as $snapshot) {
            $hash = hash('sha256', $snapshot['bytes']);
            $lines = explode("\n", $snapshot['bytes']);
            foreach ($missing[$snapshot['scan']] as $index) {
                $row = $rows[$index];
                if ($row['capture_hash'] === $hash && $row['path'] === $snapshot['path']) {
                    $rows[$index]['source_window'] = CompleteRescanPlan::sourceWindow($lines, $row['source_line'], $row['source_column']);
                    if ($row['captured_context'] === 'blade_bound_attribute' && ! isset($row['blade_attribute']['array_key'])) {
                        $line = $row['source_line'] - 1;
                        $column = $row['source_column'] - 1;
                        if ($line < 0 || $column < 0 || $column >= strlen($lines[$line] ?? '')) {
                            continue;
                        }
                        $offset = array_sum(array_map('strlen', array_slice($lines, 0, $line))) + $line + $column;
                        if (substr($snapshot['bytes'], $offset, strlen($row['raw_expression'])) !== $row['raw_expression']) {
                            continue;
                        }
                        $attribute = $context->check($row['path'], $snapshot['bytes'], $offset)['blade_attribute'] ?? [];
                        if (isset($attribute['array_key'])) {
                            $rows[$index]['blade_attribute'] = $attribute;
                        }
                    }
                }
            }
        }

        return $rows;
    }

    private function buildPlan(array $paths, array $findings, array $lang): array
    {
        return (new CompleteRescanPlan)->build($this->scanner, $paths, $findings, $lang,
            (new ScanCaptureDecisions($this->db))->latest(), $this->progress, (new FindingCaptureHistory($this->db))->forFindings(...));
    }

    private function state(): array
    {
        // Hash each row before aggregation so large historical scan snapshots stay out of the aggregate.
        $hashes = [];
        foreach (['source_files', 'findings', 'key_findings', 'scan_runs'] as $table) {
            $hashes[$table] = $this->db->query('SELECT md5(coalesce(string_agg(md5(row_to_json(t)::text),\'\' ORDER BY id),\'\')) FROM translation_workbench_'.$table.' t')->fetchColumn();
        }

        foreach (['translation_workbench_key_names', 'published_value_evidence', 'published_value_sources'] as $table) {
            $hashes[$table] = $this->db->query('SELECT md5(coalesce(string_agg(md5(row_to_json(t)::text),\'\' ORDER BY md5(row_to_json(t)::text)),\'\')) FROM '.$table.' t')->fetchColumn();
        }

        $hashes['usage_decisions'] = $this->db->query("SELECT md5(coalesce(string_agg(md5(row_to_json(e)::text),'' ORDER BY id),''))
            FROM translation_workbench_events e WHERE event_type='scan_source_usage_decided'")->fetchColumn();

        return $hashes;
    }

    private function q(string $sql, array $parameters): \PDOStatement
    {
        $q = $this->db->prepare($sql);
        $q->execute($parameters);

        return $q;
    }
}
