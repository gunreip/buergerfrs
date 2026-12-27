<?php

namespace Gunreip\TranslationWorkbench\Generation;

/** Reconcile only the residual removals and creations after same-file matching. */
final class CrossFileRelocations
{
    public function reconcile(array &$files, array $byFile, array $contextWindows, array $currentWindowCounts = []): array
    {
        $targets = [];
        $sources = [];
        foreach ($files as $path => $file) {
            foreach ($file['created'] ?? [] as $index => $row) {
                $targets[$row['raw_expression']][] = [$path, $index];
            }
            $removed = array_flip($file['removed'] ?? []);
            if (! $removed) {
                continue;
            }
            foreach ($byFile[$path] as $old) {
                if (isset($removed[$old['id']])) {
                    $sources[$old['raw_expression']][] = [$old, $removed[$old['id']]];
                }
            }
        }

        $potentialMoves = array_intersect_key($sources, $targets);
        if (! $potentialMoves) {
            return [];
        }

        $previousWindowCounts = [];
        foreach ($byFile as $findings) {
            foreach ($findings as $finding) {
                $window = $finding['source_window'] ?? null;
                if ($window !== null) {
                    $previousWindowCounts[$window] = ($previousWindowCounts[$window] ?? 0) + 1;
                }
            }
        }

        $reviews = $changed = $reviewPaths = [];
        foreach ($potentialMoves as $expression => $origins) {
            $pairs = $this->verifiedPairs($files, $origins, $targets[$expression], $contextWindows, $previousWindowCounts, $currentWindowCounts);
            if ($pairs) {
                foreach ($pairs as [$old, $offset, $destination, $targetIndex]) {
                    $source = $old['path'];
                    $capture = $files[$destination]['created'][$targetIndex];
                    unset($files[$source]['removed'][$offset], $files[$source]['position_preview'][$old['id']], $files[$destination]['created'][$targetIndex]);
                    $files[$destination]['moved'][] = [
                        'predecessor' => $old['id'], 'capture' => $capture,
                        'evidence' => ['method' => 'cross_file_window', 'from' => $source, 'to' => $destination, 'window' => $capture['source_window']],
                    ];
                    $changed[$source] = $changed[$destination] = true;
                }

                continue;
            }

            $candidates = [];
            foreach ($targets[$expression] as [$path, $index]) {
                $row = $files[$path]['created'][$index];
                $candidates[] = ['path' => $path, 'line' => $row['source_line'], 'column' => $row['source_column']];
            }
            foreach ($origins as [$old]) {
                $source = $old['path'];
                $otherFiles = array_values(array_filter($candidates, fn ($candidate) => $candidate['path'] !== $source));
                if ($otherFiles) {
                    $reviews[] = ['finding' => $old['id'], 'source' => $source, 'candidates' => $otherFiles];
                    $reviewPaths[$source] = true;
                    foreach ($otherFiles as $candidate) {
                        $reviewPaths[$candidate['path']] = true;
                    }
                }
            }
        }
        foreach ($changed as $path => $_) {
            foreach (['created', 'removed'] as $field) {
                if (isset($files[$path][$field])) {
                    $files[$path][$field] = array_values($files[$path][$field]);
                }
            }
        }
        foreach ($reviewPaths as $path => $_) {
            $files[$path]['state'] = 'relocation_review';
        }

        return $reviews;
    }

    /** Validate the entire expression group before changing any file plan. */
    private function verifiedPairs(array $files, array $origins, array $targets, array $contextWindows, array $previousWindowCounts, array $currentWindowCounts): array
    {
        if (count($origins) !== count($targets)) {
            return [];
        }

        $byWindow = [];
        foreach ($targets as [$path, $index]) {
            $window = $files[$path]['created'][$index]['source_window'];
            if (! isset($contextWindows[$window]) || isset($byWindow[$window])) {
                return [];
            }
            $byWindow[$window] = [$path, $index];
        }

        $pairs = [];
        foreach ($origins as [$old, $offset]) {
            $source = $old['path'];
            $window = $old['source_window'] ?? null;
            if (! isset($byWindow[$window])) {
                return [];
            }
            [$destination, $index] = $byWindow[$window];
            unset($byWindow[$window]);

            $preview = $files[$source]['position_preview'][$old['id']] ?? null;
            if ($source === $destination
                || ! in_array($files[$source]['state'], ['ready', 'missing_confirmed'], true)
                || $files[$destination]['state'] !== 'ready'
                || ($preview !== null && ($preview['state'] ?? null) !== 'surplus')
                || ! $this->matches($old, $files[$destination]['created'][$index])) {
                return [];
            }

            // Repeated calls and local surpluses need unique windows even outside the residual group.
            if ((count($origins) > 1 || $preview !== null)
                && (($previousWindowCounts[$window] ?? 0) !== 1 || ($currentWindowCounts[$window] ?? 0) !== 1)) {
                return [];
            }
            $pairs[] = [$old, $offset, $destination, $index];
        }

        return $pairs;
    }

    private function matches(array $old, array $row): bool
    {
        $context = $row['source_context'];
        if (empty($old['source_window']) || $old['source_window'] !== $row['source_window']
            || $context['state'] !== 'confirmed_call' || empty($old['captured_context'])
            || $old['captured_context'] !== $context['context']
            || ($old['blade_attribute'] ?? null) != ($context['blade_attribute'] ?? null)
            || $old['raw_source_code_literal'] !== $row['raw_source_code_literal']
            || $old['raw_literal'] !== $row['raw_literal']) {
            return false;
        }

        return $row['reason'] === 'literal_candidate'
            || ($row['reason'] === 'key_with_exact_lang_evidence'
                && ($old['current_key_id'] === null || $old['source_uses_assigned_key']));
    }
}
