<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Closure;

/** Recover a bound Blade attribute from hash-verified captures in the same file. */
final class HistoricalRescanContext
{
    private CommittedSourceVersions $versions;

    private array $snapshots = [];

    private ?array $current = null;

    public function __construct(string $path, private array $lines, private Closure $captures)
    {
        $this->versions = new CommittedSourceVersions(base_path(), $path);
    }

    public function pairs(string $expression, array $ids, array $positions, array $rows, array $blocked): array
    {
        $this->current ??= $this->snapshot($this->lines);
        $targets = [];
        foreach ($rows as $row) {
            if ($row['raw_expression'] !== $expression || ($row['source_context']['context'] ?? null) !== 'blade_bound_attribute') {
                continue;
            }
            $position = $row['source_line'].':'.$row['source_column'];
            foreach ($this->anchors($this->current, $row['source_line'], $row['source_column'], $row['raw_expression']) as $anchor) {
                $targets[$anchor][] = $position;
            }
        }
        if ($targets === []) {
            return [];
        }

        $matches = [];
        $owners = [];
        foreach (($this->captures)($ids) as $capture) {
            $hash = $capture['capture_hash'];
            $snapshot = $hash ? $this->committedSnapshot($hash) : null;
            if ($snapshot === null) {
                continue;
            }
            foreach ($this->anchors($snapshot, $capture['source_line'], $capture['source_column'], $capture['raw_expression']) as $anchor) {
                if (count($targets[$anchor] ?? []) !== 1) {
                    continue;
                }
                $position = $targets[$anchor][0];
                $matches[$capture['root']][$position] ??= $capture;
                $owners[$position][$capture['root']] = true;
            }
        }

        // Include confirmed and blocked targets when checking for conflicting evidence.
        $pairs = [];
        foreach ($matches as $id => $candidates) {
            $position = array_key_first($candidates);
            if (count($candidates) !== 1 || count($owners[$position]) !== 1
                || ! in_array($position, $positions, true) || isset($blocked[$position])) {
                continue;
            }
            $capture = $candidates[$position];
            $pairs[] = [$id, $position, [
                'method' => 'historical_blade_attribute',
                'capture_finding' => $capture['id'],
                'capture_hash' => $capture['capture_hash'],
                'capture_position' => $capture['source_line'].':'.$capture['source_column'],
                'to' => $position,
            ]];
        }

        if (count($pairs) === count($positions)) {
            return $pairs;
        }
        if ($pairs === [] || count($ids) !== count($positions)) {
            return [];
        }

        // A proven pair can leave a single assignment after a change of Blade role.
        $leftIds = array_values(array_diff($ids, array_column($pairs, 0)));
        $leftPositions = array_values(array_diff($positions, array_column($pairs, 1)));
        if (count($leftIds) !== 1 || count($leftPositions) !== 1) {
            return [];
        }
        [$id] = $leftIds;
        [$position] = $leftPositions;
        if (isset($matches[$id]) || isset($owners[$position]) || isset($blocked[$position])) {
            return [];
        }

        $pairs[] = [$id, $position, [
            'method' => 'historical_remaining_occurrence',
            'matched_findings' => array_column($pairs, 0),
            'to' => $position,
        ]];

        return $pairs;
    }

    private function snapshot(array $lines): array
    {
        $normalized = array_map(static fn ($line) => trim($line, " \t\r"), $lines);
        $pairs = [];
        foreach ($normalized as $index => $line) {
            if (isset($normalized[$index + 1])) {
                $pairs[] = serialize([$line, $normalized[$index + 1]]);
            }
        }

        return ['lines' => $lines, 'normalized' => $normalized, 'counts' => array_count_values($pairs)];
    }

    private function anchors(array $snapshot, int $line, int $column, string $expression): array
    {
        $index = $line - 1;
        $text = $snapshot['lines'][$index] ?? '';
        $prefix = ltrim(substr($text, 0, $column - 1), " \t");
        if (! preg_match('/^:[\w.:-]+\s*=\s*["\']$/D', $prefix)
            || substr($text, $column - 1, strlen($expression)) !== $expression) {
            return [];
        }

        $lines = $snapshot['normalized'];
        $anchors = [];
        foreach ([-1, 1] as $direction) {
            $neighbor = $lines[$index + $direction] ?? '';
            if (! preg_match('/[\pL\pN_$]/u', $neighbor)) {
                continue;
            }
            $pair = serialize($direction < 0 ? [$neighbor, $lines[$index]] : [$lines[$index], $neighbor]);
            if (($snapshot['counts'][$pair] ?? 0) === 1) {
                $anchors[] = $direction.':'.$pair;
            }
        }

        return $anchors;
    }

    private function committedSnapshot(string $hash): ?array
    {
        if (array_key_exists($hash, $this->snapshots)) {
            return $this->snapshots[$hash];
        }

        $lines = $this->versions->lines($hash);

        return $this->snapshots[$hash] = $lines === null ? null : $this->snapshot($lines);
    }
}
