<?php

namespace Gunreip\TranslationWorkbench\Generation;

/** Reconcile only the residual removals and creations after same-file matching. */
final class CrossFileRelocations
{
    public function reconcile(array &$files, array $byFile, array $contextWindows): array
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

        $reviews = $changed = $reviewPaths = [];
        foreach (array_intersect_key($sources, $targets) as $expression => $origins) {
            $candidates = [];
            foreach ($targets[$expression] as [$path, $index]) {
                $row = $files[$path]['created'][$index];
                $candidates[] = ['path' => $path, 'line' => $row['source_line'], 'column' => $row['source_column']];
            }
            [$destination, $targetIndex] = $targets[$expression][0];
            $capture = $files[$destination]['created'][$targetIndex];
            foreach ($origins as [$old, $offset]) {
                $source = $old['path'];
                if (count($origins) === 1 && count($candidates) === 1 && $source !== $destination
                    && in_array($files[$source]['state'], ['ready', 'missing_confirmed'], true)
                    && $files[$destination]['state'] === 'ready'
                    && ! isset($files[$source]['position_preview'][$old['id']])
                    && isset($contextWindows[$capture['source_window']])
                    && $this->matches($old, $capture)) {
                    unset($files[$source]['removed'][$offset], $files[$destination]['created'][$targetIndex]);
                    $files[$destination]['moved'][] = [
                        'predecessor' => $old['id'], 'capture' => $capture,
                        'evidence' => ['method' => 'cross_file_window', 'from' => $source, 'to' => $destination, 'window' => $capture['source_window']],
                    ];
                    $changed[$source] = $changed[$destination] = true;

                    continue;
                }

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
