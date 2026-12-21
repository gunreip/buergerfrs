<?php

namespace Gunreip\TranslationWorkbench\Generation;

/** Lightweight position check only: does not classify, scan, or change findings. */
final class SourceLocationSummary
{
    public function inspect(iterable $findings, string $root, array $scan = []): array
    {
        $root = realpath($root);
        $count = 0;
        $files = [];
        $examples = [];
        $reviewFindings = 0;
        $lastPath = null;
        $bytes = false;
        $offsets = [];
        $preserved = [];
        foreach ($findings as $finding) {
            $relative = $finding['path'];
            if ($lastPath !== $relative) {
                $lastPath = $relative;
                $path = $root === false ? false : realpath($root.'/'.$relative);
                $bytes = $path !== false && str_starts_with($path, $root.DIRECTORY_SEPARATOR) && is_file($path)
                    ? @file_get_contents($path) : false;
                $preserved = $scan['reviews'][$relative]['preserved'] ?? [];
                if ($preserved !== [] && ! $this->matchesSavedSource($scan['inventory'] ?? [], $root, $relative, $bytes)) {
                    $preserved = [];
                }
                $preserved = array_fill_keys($preserved, true);
                $offsets = [1 => 0];
                if ($bytes !== false) {
                    $offset = 0;
                    foreach (explode("\n", $bytes) as $index => $line) {
                        $offsets[$index + 1] = $offset;
                        $offset += strlen($line) + 1;
                    }
                }
            }
            $line = (int) $finding['source_line'];
            $column = (int) $finding['source_column'];
            $expression = (string) $finding['raw_expression'];
            $start = ($offsets[$line] ?? 0) + $column - 1;
            $lineEnd = $offsets[$line + 1] ?? ($bytes === false ? 0 : strlen($bytes) + 1);
            if ($bytes !== false && isset($offsets[$line]) && $column > 0 && $start < $lineEnd && $expression !== ''
                && substr($bytes, $start, strlen($expression)) === $expression) {
                continue;
            }
            if (isset($preserved[$finding['id']])) {
                $reviewFindings++;

                continue;
            }
            $count++;
            $files[$relative] = true;
            if (count($examples) < 5) {
                $examples[] = ['finding' => (int) $finding['id'], 'path' => $relative, 'line' => $line, 'column' => $column];
            }
        }

        return ['required' => $count > 0, 'findings' => $count, 'files' => count($files), 'examples' => $examples,
            'review_findings' => $reviewFindings];
    }

    private function matchesSavedSource(array $inventory, string|false $root, string $relative, string|false $bytes): bool
    {
        if ($bytes !== false) {
            return ($inventory['hashes'][$relative] ?? null) === hash('sha256', $bytes);
        }
        if ($root === false || ! in_array($relative, $inventory['missing'] ?? [], true)) {
            return false;
        }

        $path = $root.'/'.$relative;
        $parent = realpath(dirname($path));

        return $parent !== false && ($parent === $root || str_starts_with($parent, $root.DIRECTORY_SEPARATOR))
            && is_readable($parent) && is_executable($parent) && ! file_exists($path) && ! is_link($path);
    }
}
