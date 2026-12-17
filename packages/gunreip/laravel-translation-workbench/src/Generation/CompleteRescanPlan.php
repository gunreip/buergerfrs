<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Closure;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use RuntimeException;

/** Read-only scan planning: negative evidence comes from the scanner's completed inventory. */
final class CompleteRescanPlan
{
    public static function actionablePositions(array $file): array
    {
        $moves = array_fill_keys(array_column($file['moved'] ?? [], 'predecessor'), true);
        $removed = array_fill_keys($file['removed'] ?? [], true);

        return array_filter($file['position_preview'] ?? [], fn ($position, $id) => isset($moves[$id]) || (isset($removed[$id]) && $position['state'] === 'surplus'), ARRAY_FILTER_USE_BOTH);
    }

    public function build(TranslationWorkbenchScanner $scanner, array $paths, array $activeFindings, array $lang = [], array $decisions = [], ?callable $progress = null, ?Closure $historicalCaptures = null): array
    {
        $known = array_values(array_unique(array_column($activeFindings, 'path')));
        $manifest = $scanner->scanWithManifest($paths, $known, $progress ? fn ($phase, $done, $total) => $progress($phase, $done, 2 * $total + 1) : null);
        $byFile = [];
        foreach ($activeFindings as $finding) {
            $byFile[$finding['path']][] = $finding;
        }
        $items = $manifest['items']->groupBy('sourcePath');
        $files = [];
        $adapter = new CopiedSourceCapture;
        $appliedDecisions = [];
        $totalFiles = count($manifest['scanned_paths']);
        $comparedFiles = 0;
        $progress && $progress('comparing', $totalFiles, 2 * $totalFiles + 1);
        foreach ($manifest['scanned_paths'] as $path) {
            $bytes = file_get_contents(base_path($path));
            $hash = $manifest['file_hashes'][$path];
            if (hash('sha256', $bytes) !== $hash) {
                throw new RuntimeException('Source changed after discovery: '.$path);
            }
            $lines = explode("\n", $bytes);
            $rows = [];
            $issues = [];
            foreach ($items->get($path, collect()) as $item) {
                $row = $adapter->capture($item, $bytes, $hash, $lang);
                if (str_starts_with($row['status'], 'excluded_')) {
                    continue;
                }
                $row['source_window'] = self::sourceWindow($lines, $row['source_line'], $row['source_column']);
                $usage = $decisions === [] ? null : ($decisions[ScanCaptureDecisions::identity($row)] ?? null);
                if ($row['reason'] === 'dynamic_or_nonliteral_argument' && $row['source_context']['state'] === 'confirmed_call' && $usage) {
                    $appliedDecisions[] = ['path' => $path, 'line' => $row['source_line'], 'column' => $row['source_column'],
                        'event_id' => $usage['id'], 'decision' => $usage['decision']];
                    if ($usage['decision'] === 'database_value') {
                        $existing = array_filter($byFile[$path] ?? [], fn ($old) => ((int) $old['source_line'] === $row['source_line'] && (int) $old['source_column'] === $row['source_column'])
                            || $old['raw_expression'] === $row['raw_expression']);
                        if ($existing === []) {
                            continue;
                        }
                        $issues[] = ['line' => $row['source_line'], 'column' => $row['source_column'], 'reason' => 'database_value_finding_conflict'];
                    } else {
                        $issues[] = ['line' => $row['source_line'], 'column' => $row['source_column'], 'reason' => 'translation_work_required'];
                    }
                    $rows[] = $row;

                    continue;
                }
                if ($row['source_context']['state'] !== 'confirmed_call'
                    || ! in_array($row['reason'], ['literal_candidate', 'key_with_exact_lang_evidence'], true)) {
                    $issues[] = ['line' => $row['source_line'], 'column' => $row['source_column'], 'reason' => $row['reason']];
                }
                $rows[] = $row;
            }
            $versions = new CommittedSourceVersions(base_path(), $path);
            $history = $historicalCaptures === null ? null : new HistoricalRescanContext($versions, $lines, $historicalCaptures);
            $files[$path] = $this->compare($byFile[$path] ?? [], $rows, $issues, $versions, $history, $bytes);
            $progress && $progress('comparing', $totalFiles + ++$comparedFiles, 2 * $totalFiles + 1);
        }
        foreach ($manifest['missing_paths'] as $path) {
            $files[$path] = ['state' => 'missing_confirmed', 'removed' => array_column($byFile[$path] ?? [], 'id')];
        }
        foreach ($byFile as $path => $old) {
            if (! isset($files[$path])) {
                $files[$path] = ['state' => 'outside_scope', 'preserved' => array_column($old, 'id')];
            }
        }
        // An exact expression in a new file is a relocation candidate, never proof.
        // Record possible successors separately from the verified removals and captures.
        $destinations = [];
        foreach ($files as $path => $file) {
            foreach ($file['created'] ?? [] as $row) {
                $destinations[$row['raw_expression']][] = ['path' => $path, 'line' => $row['source_line'], 'column' => $row['source_column']];
            }
        }
        $relocations = [];
        foreach ($manifest['missing_paths'] as $path) {
            foreach ($byFile[$path] ?? [] as $old) {
                $matches = $destinations[$old['raw_expression']] ?? [];
                if ($matches !== []) {
                    $relocations[] = ['finding' => $old['id'], 'source' => $path, 'candidates' => $matches];
                    $files[$path]['state'] = 'relocation_review';
                    foreach ($matches as $match) {
                        $destination = $match['path'];
                        $files[$destination]['state'] = 'relocation_review';
                    }
                }
            }
        }
        // Revalidate read and negative evidence; never return a plan built over changing files.
        $again = $scanner->scanWithManifest($paths, $known);
        foreach (['file_hashes', 'scanned_paths', 'missing_paths', 'scanned_directories'] as $field) {
            if ($again[$field] !== $manifest[$field]) {
                throw new RuntimeException('Scan inventory changed during planning');
            }
        }
        ksort($files);

        return ['mode' => 'read_only_complete_rescan_plan', 'usage_decisions' => $appliedDecisions, 'files' => $files, 'relocations' => $relocations,
            'inventory' => ['hashes' => $manifest['file_hashes'], 'directories' => $manifest['scanned_directories'], 'missing' => $manifest['missing_paths']],
            'states' => array_count_values(array_column($files, 'state'))];
    }

    private function callTokens(string $expression): array
    {
        $tokens = [];
        foreach (token_get_all('<?php '.$expression) as $token) {
            if (is_array($token) && in_array($token[0], [T_OPEN_TAG, T_WHITESPACE], true)) {
                continue;
            }
            $tokens[] = is_array($token) ? [$token[0], $token[1]] : $token;
        }
        if (array_slice($tokens, -2) === [',', ')']) {
            array_splice($tokens, -2, 1);
        }

        return $tokens;
    }

    /** Compare a single quoted argument without changing any bytes inside the literal. */
    private function staticCallTokens(string $expression): array
    {
        $tokens = $this->callTokens($expression);
        $argument = $tokens[count($tokens) - 2] ?? null;
        if (! is_array($argument) || $argument[0] !== T_CONSTANT_ENCAPSED_STRING
            || array_slice($tokens, -3, 1) !== ['('] || end($tokens) !== ')'
            || count(array_filter($tokens, static fn ($token) => $token === '(')) !== 1) {
            return [];
        }

        return $tokens;
    }

    public static function sourceWindow(array $lines, int $line, int $column): string
    {
        return hash('sha256', serialize([$lines[$line - 2] ?? null, $lines[$line - 1] ?? null,
            $lines[$line] ?? null, $column]));
    }

    /** A disappearing occurrence must never win a tie by iteration order. */
    private function survivingWindows(array $ids, array $positions, array $old, array $rows, array $blocked, array &$checks): array
    {
        // A reformatted call is a potential successor, not proof of a deletion.
        $sample = $rows[$positions[0]];
        $tokens = $this->callTokens($sample['raw_expression']);
        foreach ($rows as $row) {
            if ($row['raw_expression'] !== $sample['raw_expression']
                && $row['raw_source_code_literal'] === $sample['raw_source_code_literal']
                && $this->callTokens($row['raw_expression']) === $tokens) {
                $checks += array_fill_keys($ids, 'reformatted');

                return [];
            }
        }

        $owners = $targets = [];
        foreach ($ids as $id) {
            $window = $old[$id]['source_window'] ?? null;
            if (! $window) {
                $checks += array_fill_keys($ids, 'incomplete');

                return [];
            }
            $owners[$window][] = $id;
        }
        foreach ($positions as $position) {
            $targets[$rows[$position]['source_window']][] = $position;
        }

        $pairs = [];
        foreach ($ids as $id) {
            $finding = $old[$id];
            $window = $finding['source_window'];
            $matches = $targets[$window] ?? [];
            if (count($matches) !== 1 || count($owners[$window]) !== 1) {
                $checks[$id] = $matches === [] ? 'different' : 'ambiguous';

                continue;
            }
            $position = $matches[0];
            $row = $rows[$position];
            if (isset($blocked[$position]) || $row['source_context']['state'] !== 'confirmed_call'
                || ($finding['captured_context'] ?? null) !== $row['source_context']['context']
                || ! $this->compatibleBladeAttributes($finding, $row)) {
                $checks[$id] = 'incompatible';

                continue;
            }
            $checks[$id] = 'unique';
            $pairs[] = [$id, $position, ['method' => 'source_window', 'window' => $window, 'to' => $position]];
        }

        return $pairs;
    }

    private function sourceWindowPairs(array $ids, array $positions, array $old, array $rows): array
    {
        if (! $ids || count($ids) > count($positions) || count($positions) < 2) {
            return [];
        }
        $targets = [];
        foreach ($positions as $position) {
            $window = $rows[$position]['source_window'];
            $targets[$window][] = $position;
        }
        $pairs = [];
        foreach ($ids as $id) {
            $window = $old[$id]['source_window'] ?? null;
            if (count($targets[$window] ?? []) !== 1) {
                return [];
            }
            $position = $targets[$window][0];
            $pairs[] = [$id, $position, ['method' => 'source_window', 'window' => $window,
                'from' => $old[$id]['source_line'].':'.$old[$id]['source_column'], 'to' => $position]];
            unset($targets[$window]);
        }

        return $pairs;
    }

    private function repeatedAdjacentCallPairs(array $ids, array $positions, array $old, array $rows): array
    {
        if (count($ids) < 2 || count($ids) !== count($positions)) {
            return [];
        }
        $capture = $old[$ids[0]];
        $expression = $capture['raw_expression'];
        $context = $capture['captured_context'] ?? null;
        if (! in_array($context, ['blade_echo', 'blade_php_block', 'php_file'], true)
            || empty($capture['capture_hash']) || $capture['previous_expression'] === $expression
            || $capture['next_expression'] === $expression) {
            return [];
        }

        usort($ids, fn ($a, $b) => [$old[$a]['source_line'], $old[$a]['source_column']] <=> [$old[$b]['source_line'], $old[$b]['source_column']]);
        usort($positions, fn ($a, $b) => [$rows[$a]['source_line'], $rows[$a]['source_column']] <=> [$rows[$b]['source_line'], $rows[$b]['source_column']]);
        $columns = [];
        foreach ($ids as $index => $id) {
            $finding = $old[$id];
            $row = $rows[$positions[$index]];
            $column = (int) $finding['source_column'];
            if (($finding['capture_hash'] ?? null) !== $capture['capture_hash']
                || ($finding['captured_context'] ?? null) !== $context
                || $row['source_context']['context'] !== $context
                || $column !== $row['source_column'] || isset($columns[$column])) {
                return [];
            }
            $columns[$column] = true;
        }

        return array_combine($ids, $positions);
    }

    private function bladeContextPairs(array $ids, array $positions, array $old, array $rows, array $blocked, array $neighbours): array
    {
        if ($ids !== [] && count($ids) < count($positions)) {
            return $this->bladeContextPairsWithAdditions($ids, $positions, $old, $rows, $blocked, $neighbours);
        }
        if (count($ids) > count($positions) && count($positions) === 1) {
            $position = $positions[0];
            $context = $rows[$position]['source_context']['context'];
            $bladeContexts = ['blade_echo', 'blade_bound_attribute'];
            $storedContexts = array_map(fn ($id) => $old[$id]['captured_context'] ?? '', $ids);
            if (isset($blocked[$position]) || ! in_array($context, $bladeContexts, true)
                || array_diff($storedContexts, $bladeContexts) !== []) {
                return [];
            }
            $owners = array_keys($storedContexts, $context, true);
            $targets = array_filter($rows, fn ($row) => $row['raw_expression'] === $rows[$position]['raw_expression'] && $row['source_context']['context'] === $context);
            if (count($owners) !== 1 || count($targets) !== 1) {
                return [];
            }

            return [[$ids[$owners[0]], $position, ['method' => 'blade_context', 'context' => $context, 'to' => $position]]];
        }
        if (count($ids) < 2 || count($ids) !== count($positions)) {
            return [];
        }
        $targets = [];
        foreach ($positions as $position) {
            $role = $rows[$position]['source_context']['context'] ?? null;
            if (! in_array($role, ['blade_echo', 'blade_bound_attribute', 'blade_directive_js', 'blade_loop_foreach'], true) || isset($targets[$role])) {
                return [];
            }
            $targets[$role] = $position;
        }
        $pairs = [];
        foreach ($ids as $id) {
            $role = $old[$id]['captured_context'] ?? null;
            if (! isset($targets[$role])) {
                return [];
            }
            $pairs[] = [$id, $targets[$role], ['method' => 'blade_context', 'context' => $role,
                'from' => $old[$id]['source_line'].':'.$old[$id]['source_column'], 'to' => $targets[$role]]];
            unset($targets[$role]);
        }

        return $pairs;
    }

    private function bladeContextPairsWithAdditions(array $ids, array $positions, array $old, array $rows, array $blocked, array $neighbours): array
    {
        $expression = $old[$ids[0]]['raw_expression'];
        $targets = [];
        foreach ($rows as $position => $row) {
            if ($row['raw_expression'] === $expression) {
                $targets[$row['source_context']['context'] ?? ''][] = $position;
            }
        }
        $roleCounts = array_count_values(array_filter(array_map(fn ($id) => $old[$id]['captured_context'] ?? null, $ids)));
        $expressionCounts = array_count_values(array_column($rows, 'raw_expression'));
        $matches = [];
        foreach ($ids as $id) {
            $finding = $old[$id];
            $role = $finding['captured_context'] ?? null;
            if (! in_array($role, ['blade_echo', 'blade_bound_attribute'], true)) {
                continue;
            }
            $candidates = $targets[$role] ?? [];
            $evidence = ['method' => 'blade_context', 'context' => $role];
            if (count($candidates) !== 1 || $roleCounts[$role] !== 1) {
                $candidates = array_values(array_filter($candidates, function ($position) use ($rows, $finding, $expression, $expressionCounts, $neighbours) {
                    if ((int) $finding['source_column'] !== $rows[$position]['source_column']) {
                        return false;
                    }
                    foreach (['previous_expression', 'next_expression'] as $index => $field) {
                        $neighbor = $finding[$field] ?? null;
                        if ($neighbor !== null && $neighbor !== $expression && ($expressionCounts[$neighbor] ?? 0) === 1
                            && ($neighbours[$position][$index] ?? null) === $neighbor) {
                            return true;
                        }
                    }

                    return false;
                }));
                $evidence['method'] = 'blade_context_neighbor';
            }
            if (count($candidates) !== 1 || ! in_array($candidates[0], $positions, true) || isset($blocked[$candidates[0]])) {
                continue;
            }
            $position = $candidates[0];
            $matches[$position][] = [$id, $position, $evidence + ['to' => $position]];
        }

        return array_map(fn ($pair) => $pair[0], array_values(array_filter($matches, fn ($pair) => count($pair) === 1)));
    }

    private function bladeAttributePairs(string $expression, array $ids, array $positions, array $old, array $rows, array $blocked): array
    {
        $stored = [];
        foreach ($old as $finding) {
            $identity = $this->bladeAttributeIdentity($finding['blade_attribute'] ?? []);
            if ($finding['raw_expression'] === $expression && $identity !== null) {
                $stored[serialize($identity)][] = $finding['id'];
            }
        }
        $current = $arrayKeys = [];
        foreach ($rows as $row) {
            $identity = $this->bladeAttributeIdentity($row['source_context']['blade_attribute'] ?? []);
            if ($row['raw_expression'] === $expression && $identity !== null) {
                $position = $row['source_line'].':'.$row['source_column'];
                $current[serialize($identity)][] = $position;
                $arrayKeys[$position] = $row['source_context']['blade_attribute']['array_key'] ?? null;
            }
        }

        $pairs = [];
        foreach ($stored as $identity => $findings) {
            $targets = $current[$identity] ?? [];
            if (count($findings) !== 1 || count($targets) !== 1 || ! in_array($findings[0], $ids, true)
                || ! in_array($targets[0], $positions, true) || isset($blocked[$targets[0]])) {
                continue;
            }
            $evidence = ['method' => 'blade_attribute', 'to' => $targets[0]];
            if (isset($arrayKeys[$targets[0]])) {
                $evidence['array_key'] = $arrayKeys[$targets[0]];
            }
            $pairs[] = [$findings[0], $targets[0], $evidence];
        }

        return $pairs;
    }

    private function bladeAttributeIdentity(array $attribute): ?array
    {
        if (isset($attribute['name'], $attribute['component'], $attribute['array_key'])) {
            return [$attribute['name'], $attribute['model'] ?? null, $attribute['component'], $attribute['array_key']];
        }

        return isset($attribute['name'], $attribute['model']) ? [$attribute['name'], $attribute['model']] : null;
    }

    private function compatibleBladeAttributes(array $finding, array $row): bool
    {
        $old = $finding['blade_attribute'] ?? null;
        $new = $row['source_context']['blade_attribute'] ?? null;
        if (isset($old['component'], $old['array_key'], $new['component'], $new['array_key'])
            && ($old['component'] !== $new['component'] || $old['array_key'] !== $new['array_key'])) {
            return false;
        }

        return ! isset($old['name'], $new['name'])
            || ($old['name'] === $new['name'] && (! isset($old['model'], $new['model']) || $old['model'] === $new['model']));
    }

    private function keyedBladeAttributeChange(array $finding, array $row): ?array
    {
        $old = $finding['blade_attribute'] ?? null;
        $new = $row['source_context']['blade_attribute'] ?? null;
        if (! ($finding['source_uses_assigned_key'] ?? false)
            || $row['reason'] !== 'key_with_exact_lang_evidence'
            || $row['found_translation_key'] !== $finding['raw_source_code_literal']
            || ! isset($old['name'], $new['name'])
            || $old['name'] === $new['name']
            || isset($old['model']) || isset($new['model'])) {
            return null;
        }

        return ['method' => 'keyed_blade_attribute_change', 'from_attribute' => $old['name'], 'to_attribute' => $new['name']];
    }

    // A single changed window can be inferred when every other occurrence is anchored in order.
    private function keyedRemainingWindowPairs(array $ids, array $positions, array $old, array $rows, array $blocked): array
    {
        $reference = $old[$ids[0]];
        $key = $reference['raw_source_code_literal'] ?? null;
        if ($key === null || empty($reference['current_key_id']) || empty($reference['capture_hash'])) {
            return [];
        }

        usort($ids, fn ($a, $b) => [$old[$a]['source_line'], $old[$a]['source_column']] <=> [$old[$b]['source_line'], $old[$b]['source_column']]);
        usort($positions, fn ($a, $b) => [$rows[$a]['source_line'], $rows[$a]['source_column']] <=> [$rows[$b]['source_line'], $rows[$b]['source_column']]);
        $windows = [];
        foreach ($positions as $position) {
            $windows[$rows[$position]['source_window']][] = $position;
        }

        $pairs = [];
        $remaining = null;
        foreach ($ids as $index => $id) {
            $finding = $old[$id];
            $position = $positions[$index];
            $row = $rows[$position];
            $context = $finding['captured_context'] ?? null;
            if (isset($blocked[$position]) || ! ($finding['source_uses_assigned_key'] ?? false)
                || ($finding['current_key_id'] ?? null) !== $reference['current_key_id']
                || ($finding['capture_hash'] ?? null) !== $reference['capture_hash']
                || $row['found_translation_key'] !== $key
                || ! in_array($context, ['php_file', 'blade_php_block', 'blade_echo', 'blade_bound_attribute'], true)
                || $row['source_context']['context'] !== $context || ! $this->compatibleBladeAttributes($finding, $row)) {
                return [];
            }

            $window = $finding['source_window'] ?? null;
            $matches = $windows[$window] ?? [];
            if ($matches === [] && $remaining === null) {
                $remaining = $id;
                $evidence = ['method' => 'keyed_remaining_occurrence', 'matched_findings' => array_values(array_diff($ids, [$id]))];
            } elseif ($matches === [$position]) {
                $evidence = ['method' => 'source_window', 'window' => $window];
            } else {
                return [];
            }
            $pairs[] = [$id, $position, $evidence + ['from' => $finding['source_line'].':'.$finding['source_column'], 'to' => $position]];
        }

        return $pairs;
    }

    private function keyedBladeBlockPairs(array $ids, array $positions, array $old, array $rows, array $blocked): array
    {
        $reference = $old[$ids[0]];
        $captureHash = $reference['capture_hash'] ?? null;
        $keyId = $reference['current_key_id'] ?? null;
        $key = $reference['raw_source_code_literal'] ?? null;
        if ($captureHash === null || $captureHash === '' || $keyId === null || $key === null) {
            return [];
        }

        $targets = [];
        foreach ($positions as $position) {
            $row = $rows[$position];
            $column = $row['source_column'];
            if (isset($targets[$column]) || isset($blocked[$position]) || $row['found_translation_key'] !== $key) {
                return [];
            }
            $targets[$column] = $position;
        }

        $pairs = [];
        $lineOffset = null;
        foreach ($ids as $id) {
            $finding = $old[$id];
            $column = (int) $finding['source_column'];
            $context = $finding['captured_context'] ?? null;
            if (! isset($targets[$column]) || ! ($finding['source_uses_assigned_key'] ?? false)
                || ($finding['current_key_id'] ?? null) !== $keyId || ($finding['capture_hash'] ?? null) !== $captureHash
                || ! in_array($context, ['blade_echo', 'blade_bound_attribute'], true)) {
                return [];
            }

            $position = $targets[$column];
            $row = $rows[$position];
            $offset = $row['source_line'] - $finding['source_line'];
            if ($offset === 0 || ($lineOffset !== null && $lineOffset !== $offset)
                || $context !== $row['source_context']['context']
                || ($context === 'blade_bound_attribute'
                    && ! isset($finding['blade_attribute']['name'], $row['source_context']['blade_attribute']['name']))
                || ! $this->compatibleBladeAttributes($finding, $row)) {
                return [];
            }

            $lineOffset = $offset;
            unset($targets[$column]);
            $pairs[] = [$id, $position, [
                'method' => 'keyed_blade_block_shift',
                'context' => $context,
                'line_offset' => $offset,
                'from' => $finding['source_line'].':'.$column,
                'to' => $position,
            ]];
        }

        return $pairs;
    }

    private function surplusPositions(array $unmatched, array $observations, array $blocked, array $currentCounts, array $coveredCounts, array $moves = []): array
    {
        foreach ($moves as $move) {
            if (! isset($move['evidence'])) {
                continue;
            }
            $expression = $move['capture']['raw_expression'];
            $coveredCounts[$expression] = ($coveredCounts[$expression] ?? 0) + 1;
        }
        $surplus = [];
        foreach ($unmatched as $id => $finding) {
            $expression = $finding['raw_expression'];
            $from = $observations[$id]['from'];
            if (isset($coveredCounts[$expression]) && $coveredCounts[$expression] === $currentCounts[$expression] && ! isset($blocked[$from])) {
                $surplus[$id] = ['from' => $from, 'state' => 'surplus'];
            }
        }

        return $surplus;
    }

    private function reformattedCandidates(array $unmatched, array $rows): array
    {
        if ($unmatched === []) {
            return [];
        }
        $byLiteral = [];
        foreach ($rows as $position => $row) {
            if ($row['raw_source_code_literal'] !== null) {
                $byLiteral[$row['raw_source_code_literal']][$position] = $row;
            }
        }

        $candidates = [];
        foreach ($unmatched as $id => $finding) {
            $literal = $finding['raw_source_code_literal'] ?? null;
            $context = $finding['captured_context'] ?? null;
            if ($literal === null || $context === null || ! isset($byLiteral[$literal])) {
                continue;
            }
            $tokens = $this->callTokens($finding['raw_expression']);
            $matches = array_filter($byLiteral[$literal], fn ($row) => $tokens === $this->callTokens($row['raw_expression']));
            $position = array_key_first($matches);
            if ($position === null || in_array($finding['raw_expression'], array_column($matches, 'raw_expression'), true)) {
                continue;
            }
            $row = $matches[$position];
            $currentContext = $row['source_context']['context'];
            $bladeContexts = ['blade_echo', 'blade_bound_attribute'];
            // Moving a call between a Blade echo and an attribute can leave an older capture behind.
            $compatibleContext = $context === $currentContext
                || (in_array($context, $bladeContexts, true) && in_array($currentContext, $bladeContexts, true));
            if (count($matches) > 1 || ($row['source_context']['state'] === 'confirmed_call'
                && $compatibleContext && $this->compatibleBladeAttributes($finding, $row))) {
                $candidates[$id] = array_keys($matches);
            }
        }

        return $candidates;
    }

    private function reformattedMoves(array $candidates, array $old, array $remaining, array $blocked): array
    {
        $candidateLiterals = [];
        foreach ($candidates as $id => $positions) {
            if (count($positions) === 1 && isset($remaining[$positions[0]]) && ! isset($blocked[$positions[0]])) {
                $candidateLiterals[$old[$id]['raw_source_code_literal']] = true;
            }
        }
        if ($candidateLiterals === []) {
            return [];
        }

        $storedCalls = [];
        foreach ($old as $finding) {
            $literal = $finding['raw_source_code_literal'] ?? null;
            if (isset($candidateLiterals[$literal])) {
                $signature = serialize($this->callTokens($finding['raw_expression']));
                $storedCalls[$literal][$signature] = ($storedCalls[$literal][$signature] ?? 0) + 1;
            }
        }

        $moves = [];
        foreach ($candidates as $id => $positions) {
            if (count($positions) !== 1 || ! isset($remaining[$positions[0]]) || isset($blocked[$positions[0]])) {
                continue;
            }
            $position = $positions[0];
            $finding = $old[$id];
            $row = $remaining[$position];
            $signature = serialize($this->callTokens($finding['raw_expression']));
            if ($storedCalls[$finding['raw_source_code_literal']][$signature] === 1
                && $finding['captured_context'] === $row['source_context']['context']
                && ($finding['raw_literal'] ?? null) === $row['raw_literal']) {
                $moves[$id] = $position;
            }
        }

        return $moves;
    }

    private function reformattedSurplus(array $candidates, array $old, array $observations, array $confirmed, array $moves, array $rows, array $blocked): array
    {
        if ($candidates === []) {
            return [];
        }
        $owners = [];
        foreach ([...$confirmed, ...array_column($moves, 'predecessor')] as $id) {
            $position = $observations[$id]['to'];
            if ($observations[$id]['state'] !== 'review' && $old[$id]['raw_expression'] === $rows[$position]['raw_expression']) {
                $owners[$position] = $old[$id];
            }
        }

        $surplus = [];
        foreach ($candidates as $id => $positions) {
            if (count($positions) !== 1) {
                continue;
            }
            [$position] = $positions;
            $from = $observations[$id]['from'];
            $key = $old[$id]['current_key_id'] ?? null;
            if (isset($owners[$position]) && ! isset($blocked[$from])
                && ($key === null || $key === ($owners[$position]['current_key_id'] ?? null))) {
                $surplus[$id] = ['from' => $from, 'state' => 'surplus'];
            }
        }

        return $surplus;
    }

    private function compare(array $old, array $rows, array $issues, CommittedSourceVersions $versions, ?HistoricalRescanContext $history, string $source): array
    {
        $blocked = [];
        foreach ($issues as $issue) {
            $blocked[$issue['line'].':'.$issue['column']] = $issue['reason'];
        }
        $observations = [];
        $remaining = [];
        foreach ($rows as $row) {
            $position = $row['source_line'].':'.$row['source_column'];
            if (isset($remaining[$position])) {
                if (! $issues) {
                    throw new RuntimeException('Duplicate captured position');
                }
                $blocked[$position] = 'duplicate_position';
            }
            $remaining[$position] = $row;
        }
        $currentPositions = $remaining;
        $ordered = array_values($remaining);
        usort($ordered, static fn ($a, $b) => [$a['source_line'], $a['source_column']] <=> [$b['source_line'], $b['source_column']]);
        $neighbours = [];
        foreach ($ordered as $index => $row) {
            $neighbours[$row['source_line'].':'.$row['source_column']] = [
                $ordered[$index - 1]['raw_expression'] ?? null, $ordered[$index + 1]['raw_expression'] ?? null,
            ];
        }
        $moves = [];
        $confirmed = [];
        $exactCounts = [];
        $unmatched = [];
        foreach ($old as $finding) {
            $position = $finding['source_line'].':'.$finding['source_column'];
            if (isset($remaining[$position]) && $remaining[$position]['raw_expression'] === $finding['raw_expression']
                && $this->compatibleBladeAttributes($finding, $remaining[$position])) {
                $confirmed[] = $finding['id'];
                $observations[$finding['id']] = ['from' => $position, 'to' => $position,
                    'state' => isset($blocked[$position]) ? 'review' : 'unchanged'];
                if (isset($blocked[$position])) {
                    $observations[$finding['id']]['reason'] = 'source_usage';
                } else {
                    $exactCounts[$finding['raw_expression']] = ($exactCounts[$finding['raw_expression']] ?? 0) + 1;
                }
                unset($remaining[$position]);
            } elseif (isset($remaining[$position]) && ! isset($blocked[$position])
                && $this->compatibleBladeAttributes($finding, $remaining[$position])
                && $remaining[$position]['raw_source_code_literal'] !== null
                && $remaining[$position]['raw_source_code_literal'] === ($finding['raw_source_code_literal'] ?? null)
                && $remaining[$position]['raw_literal'] === $finding['raw_literal']
                && ($tokens = $this->staticCallTokens($remaining[$position]['raw_expression'])) !== []
                && $tokens === $this->staticCallTokens($finding['raw_expression'])) {
                $moves[] = ['predecessor' => $finding['id'], 'capture' => $remaining[$position],
                    'evidence' => ['method' => 'formatting_only', 'from' => $position, 'to' => $position]];
                $observations[$finding['id']] = ['from' => $position, 'to' => $position, 'state' => 'reformatted'];
                unset($remaining[$position]);
            } else {
                $unmatched[$finding['id']] = $finding;
                $observations[$finding['id']] = ['from' => $position, 'state' => 'review', 'reason' => 'no_match'];
            }
        }
        $oldExpressions = [];
        $newExpressions = [];
        foreach ($unmatched as $id => $finding) {
            $oldExpressions[$finding['raw_expression']][] = $id;
        }
        foreach ($remaining as $position => $row) {
            $newExpressions[$row['raw_expression']][] = $position;
        }
        $currentCounts = array_count_values(array_column($ordered, 'raw_expression'));
        $oldCounts = array_count_values(array_column($old, 'raw_expression'));
        $windowChecks = [];
        $pendingBlocks = [];
        $snapshots = [];
        foreach ($newExpressions as $expression => $positions) {
            $ids = $oldExpressions[$expression] ?? [];
            $pairs = [];
            $accordionPairs = [];
            if (count($ids) === 1 && count($positions) === 1 && $this->compatibleBladeAttributes($unmatched[$ids[0]], $remaining[$positions[0]])) {
                $pairs[] = [$ids[0], $positions[0], null];
            } elseif ($ids !== []) {
                $windows = array_filter($this->sourceWindowPairs($ids, $positions, $unmatched, $remaining),
                    fn ($pair) => $this->compatibleBladeAttributes($unmatched[$pair[0]], $remaining[$pair[1]]));
                $attributes = $this->bladeAttributePairs($expression, $ids, $positions, $old, $ordered, $blocked);
                $pairs = (count($windows) >= count($attributes) ? $windows : $attributes)
                    ?: $this->bladeContextPairs($ids, $positions, $unmatched, $currentPositions, $blocked, $neighbours);
            }
            if ($ids !== [] && ! $pairs) {
                $accordionPairs = $history?->pairs($expression, $ids, $positions, $ordered, $blocked, accordion: true) ?? [];
                $pairs = $accordionPairs;
            }
            if ($ids !== [] && ! $pairs) {
                $oldContexts = $newContexts = [];
                foreach ($ids as $id) {
                    $f = $unmatched[$id];
                    if (isset($f['previous_expression'], $f['next_expression'])) {
                        $signature = serialize([$f['previous_expression'], $f['next_expression']]);
                        $oldContexts[$signature][] = $id;
                    }
                }
                foreach ($positions as $position) {
                    if (isset($neighbours[$position])) {
                        $newContexts[serialize($neighbours[$position])][] = $position;
                    }
                }
                foreach ($oldContexts as $signature => $candidates) {
                    $targets = $newContexts[$signature] ?? [];
                    $unique = count($candidates) === 1 && count($targets) === 1;
                    $matches = $unique ? [$candidates[0] => $targets[0]]
                        : $this->repeatedAdjacentCallPairs($candidates, $targets, $unmatched, $remaining);
                    foreach ($matches as $id => $position) {
                        $f = $unmatched[$id];
                        $pairs[] = [$id, $position, [
                            'method' => $unique ? 'adjacent_calls' : 'adjacent_calls_and_column',
                            'capture_hash' => $f['capture_hash'],
                            'from' => $observations[$id]['from'], 'to' => $position,
                            'previous_finding' => $f['previous_id'], 'next_finding' => $f['next_id'],
                            'previous_expression' => $f['previous_expression'], 'next_expression' => $f['next_expression'],
                        ]];
                    }
                }
            }
            // A uniquely captured assigned key can move between attributes without a wire:model binding.
            if ($pairs === [] && count($ids) === 1 && count($positions) === 1
                && $oldCounts[$expression] === 1 && $currentCounts[$expression] === 1
                && ! isset($blocked[$positions[0]])
                && ($evidence = $this->keyedBladeAttributeChange($unmatched[$ids[0]], $remaining[$positions[0]])) !== null) {
                $pairs[] = [$ids[0], $positions[0], $evidence + ['to' => $positions[0]]];
            }
            if (! $pairs && array_filter($ids, fn ($id) => ! isset($unmatched[$id]['blade_attribute']['model']))) {
                // Legacy captures can lack a window but still identify the exact file bytes.
                if (count($positions) > 1 || count($ids) > count($positions)) {
                    $recovered = false;
                    foreach ($ids as $id) {
                        $finding = $unmatched[$id];
                        if (! empty($finding['source_window']) || empty($finding['capture_hash'])) {
                            continue;
                        }
                        $hash = $finding['capture_hash'];
                        if (! array_key_exists($hash, $snapshots)) {
                            $snapshots[$hash] = $versions->lines($hash);
                        }
                        $lines = $snapshots[$hash];
                        $line = (int) $finding['source_line'];
                        $column = (int) $finding['source_column'];
                        if ($lines === null || ! isset($lines[$line - 1]) || $column < 1) {
                            continue;
                        }
                        $captured = implode("\n", array_slice($lines, $line - 1, substr_count($expression, "\n") + 1));
                        if (substr($captured, $column - 1, strlen($expression)) === $expression) {
                            $unmatched[$id]['source_window'] = self::sourceWindow($lines, $line, $column);
                            $recovered = true;
                        }
                    }
                    if ($recovered && count($ids) <= count($positions)) {
                        $allPositions = array_keys(array_filter($currentPositions, fn ($row) => $row['raw_expression'] === $expression));
                        $windows = $this->sourceWindowPairs($ids, $allPositions, $unmatched, $currentPositions);
                        if (array_diff(array_column($windows, 1), $positions) === []
                            && ! array_intersect_key($blocked, array_flip(array_column($windows, 1)))) {
                            $pairs = $windows;
                        }
                    }
                }
                $pairs = $pairs ?: ($history?->pairs($expression, $ids, $positions, $ordered, $blocked) ?? []);
            }
            if (! $pairs && count($ids) > count($positions)) {
                $pairs = $this->survivingWindows($ids, $positions, $unmatched, $remaining, $blocked, $windowChecks);
            }
            // Compare complete groups so an unchanged or newly duplicated call cannot hide a competing position.
            if ($pairs === [] && count($ids) > 1 && count($ids) === count($positions)
                && count($ids) === $oldCounts[$expression] && count($positions) === $currentCounts[$expression]) {
                $pairs = $this->keyedBladeBlockPairs($ids, $positions, $unmatched, $remaining, $blocked)
                    ?: $this->keyedRemainingWindowPairs($ids, $positions, $unmatched, $remaining, $blocked);
            }
            $pairs = array_values(array_filter($pairs, fn ($pair) => ($pair[2]['method'] ?? null) === 'keyed_blade_attribute_change'
                || $this->compatibleBladeAttributes($unmatched[$pair[0]], $remaining[$pair[1]])));
            // Apply the same one-to-one rule to what is left after proven pairs.
            // Otherwise the next identical scan would discover this move one pass later.
            $leftIds = array_values(array_diff($ids, array_column($pairs, 0)));
            $leftPositions = array_values(array_diff($positions, array_column($pairs, 1)));
            if ($accordionPairs === [] && count($leftIds) === 1 && count($leftPositions) === 1
                && $this->compatibleBladeAttributes($unmatched[$leftIds[0]], $remaining[$leftPositions[0]])) {
                $attributeMatches = array_filter($pairs, fn ($pair) => ($pair[2]['method'] ?? null) === 'blade_attribute');
                $evidence = $attributeMatches === [] ? null : [
                    'method' => 'blade_attribute_remaining_occurrence',
                    'matched_findings' => array_column($attributeMatches, 0),
                    'to' => $leftPositions[0],
                ];
                $pairs[] = [$leftIds[0], $leftPositions[0], $evidence];
                $leftPositions = [];
            }
            foreach ($pairs as [$id, $position, $evidence]) {
                unset($observations[$id]['reason']);
                if (isset($blocked[$position])) {
                    $observations[$id]['reason'] = 'source_usage';
                }
                $observations[$id]['to'] = $position;
                $observations[$id]['state'] = isset($blocked[$position]) ? 'review' : 'unique_move';
                $move = ['predecessor' => $id, 'capture' => $remaining[$position]];
                if ($evidence !== null) {
                    $move['evidence'] = $evidence + ['from' => $observations[$id]['from']];
                }
                $moves[] = $move;
                unset($unmatched[$id], $remaining[$position]);
            }
            $pending = array_values(array_filter($ids, fn ($id) => isset($unmatched[$id])));
            if ($pending === []) {
                unset($oldExpressions[$expression]);
            } elseif ($leftPositions !== []) {
                foreach ($pending as $id) {
                    $pendingBlocks[$expression][$id] = $unmatched[$id];
                    $observations[$id]['reason'] = 'ambiguous';
                }
            }
        }

        if (count($pendingBlocks) > 1) {
            $blocks = (new ShiftedSourceBlocks)->pairs($pendingBlocks, $old, $ordered, $blocked,
                $source, $history, $this->compatibleBladeAttributes(...));
            foreach ($blocks as $expression => $pairs) {
                foreach ($pairs as [$id, $position, $evidence]) {
                    $from = $observations[$id]['from'];
                    $observations[$id] = ['from' => $from, 'to' => $position, 'state' => 'unique_move'];
                    $moves[] = ['predecessor' => $id, 'capture' => $remaining[$position],
                        'evidence' => $evidence + ['from' => $from, 'to' => $position]];
                    unset($unmatched[$id], $remaining[$position]);
                }
                unset($oldExpressions[$expression], $pendingBlocks[$expression]);
            }
        }
        $ambiguous = $pendingBlocks !== [];
        $oldById = array_column($old, null, 'id');
        $reformatted = $this->reformattedCandidates($unmatched, $currentPositions);
        foreach ($this->reformattedMoves($reformatted, $oldById, $remaining, $blocked) as $id => $position) {
            $moves[] = ['predecessor' => $id, 'capture' => $remaining[$position], 'evidence' => [
                'method' => 'reformatted_move', 'from' => $observations[$id]['from'], 'to' => $position,
            ]];
            $observations[$id] = ['from' => $observations[$id]['from'], 'to' => $position, 'state' => 'unique_move'];
            unset($unmatched[$id], $remaining[$position], $reformatted[$id]);
        }
        // Exact coverage is available even before we know which proposed moves can be saved.
        $surplus = $this->surplusPositions($unmatched, $observations, $blocked, $currentCounts, $exactCounts);
        $coveredReformatted = $this->reformattedSurplus($reformatted, $oldById, $observations, $confirmed, $moves, $currentPositions, $blocked);
        foreach (array_diff_key($reformatted, $coveredReformatted) as $id => $positions) {
            $ambiguous = true;
            $observations[$id]['reason'] = 'ambiguous';
            foreach ($positions as $position) {
                $oldExpressions[$currentPositions[$position]['raw_expression']][] = $id;
            }
        }
        $observations = array_replace($observations, $surplus);

        if ($ambiguous) {
            $issues[] = ['reason' => 'ambiguous_movement'];
        }
        if ($issues) {
            // Keep unresolved predecessors in place. A move into one of those positions
            // must wait too, including when several proposed moves depend on each other.
            $held = [];
            $confirmed = array_values(array_filter($confirmed, fn ($id) => $observations[$id]['state'] === 'unchanged'));
            $moves = array_column($moves, null, 'predecessor');
            foreach ($observations as $id => $observation) {
                if ($observation['state'] === 'review') {
                    $held[$observation['from']] = true;
                    unset($moves[$id]);
                }
            }
            do {
                $previousCount = count($moves);
                foreach ($moves as $id => $move) {
                    if (isset($held[$observations[$id]['to']])) {
                        $observations[$id]['reason'] = 'occupied_destination';
                        $held[$observations[$id]['from']] = true;
                        unset($moves[$id]);
                    }
                }
            } while (count($moves) !== $previousCount);

            $surplus = $this->surplusPositions($unmatched, $observations, $blocked, $currentCounts, $exactCounts, $moves);
            $surplus += $this->reformattedSurplus($reformatted, $oldById, $observations, $confirmed, $moves, $currentPositions, $blocked);
            $observations = array_replace($observations, $surplus);
            $created = [];
            foreach ($remaining as $position => $row) {
                if (! isset($blocked[$position]) && ! isset($held[$position])
                    && ! isset($oldExpressions[$row['raw_expression']])) {
                    $created[] = $row;
                }
            }
            $preserved = array_values(array_filter(array_column($old, 'id'),
                fn ($id) => isset($held[$observations[$id]['from']]) && ! isset($surplus[$id])));

            return ['state' => 'review', 'issues' => $issues, 'captures' => $rows,
                ...($windowChecks ? ['window_checks' => $windowChecks] : []),
                'preserved' => $preserved, 'position_preview' => $observations,
                'confirmed' => $confirmed, 'moved' => array_values($moves), 'created' => $created,
                'removed' => array_keys($surplus)];
        }
        $surplus = $this->surplusPositions($unmatched, $observations, $blocked, $currentCounts, $exactCounts, $moves);
        $surplus += $coveredReformatted;
        $observations = array_replace($observations, $surplus);
        $positionPreview = array_intersect_key($observations, array_fill_keys(array_column($moves, 'predecessor'), true) + $surplus);

        return ['state' => 'ready', 'confirmed' => $confirmed, 'moved' => $moves,
            'created' => array_values($remaining), 'removed' => array_keys($unmatched),
            ...($windowChecks ? ['window_checks' => $windowChecks] : []),
            ...($positionPreview === [] ? [] : ['position_preview' => $positionPreview])];
    }
}
