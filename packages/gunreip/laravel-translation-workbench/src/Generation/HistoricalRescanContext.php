<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Closure;

/** Recover PHP and Blade context from hash-verified captures in the same file. */
final class HistoricalRescanContext
{
    private array $snapshots = [];

    private ?array $current = null;

    public function __construct(private CommittedSourceVersions $versions, private array $lines, private Closure $captures) {}

    public function phpMethods(array $ids): array
    {
        $methods = [];
        $versions = [];
        foreach (($this->captures)($ids, true) as $capture) {
            if ($capture['id'] !== $capture['root']) {
                continue;
            }
            $id = $capture['id'];
            if (isset($capture['source_method'])) {
                $methods[$id] = $capture['source_method'];
            } elseif ($hash = $capture['capture_hash'] ?? null) {
                if (! isset($versions[$hash])) {
                    $lines = $this->versions->lines($hash);
                    $versions[$hash] = $lines ? ShiftedSourceBlocks::methods(implode("\n", $lines)) : [];
                }
                $methods[$id] = ShiftedSourceBlocks::methodAt($versions[$hash], $capture['source_line']);
            }
        }

        return $methods;
    }

    public function pairs(string $expression, array $ids, array $positions, array $rows, array $blocked, bool $accordion = false): array
    {
        $this->current ??= $this->snapshot($this->lines);
        if ($accordion && $this->current['accordions'] === []) {
            return [];
        }
        $targets = [];
        $context = $accordion ? 'blade_echo' : 'blade_bound_attribute';
        foreach ($rows as $row) {
            if ($row['raw_expression'] !== $expression || ($row['source_context']['context'] ?? null) !== $context) {
                continue;
            }
            $position = $row['source_line'].':'.$row['source_column'];
            foreach ($this->anchors($this->current, $row['source_line'], $row['source_column'], $expression, $accordion) as $anchor) {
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
            foreach ($this->anchors($snapshot, $capture['source_line'], $capture['source_column'], $expression, $accordion) as $anchor) {
                if ($accordion) {
                    foreach ($targets[$anchor] ?? [] as $position) {
                        $owners[$position][$capture['root']] = true;
                        $matches[$capture['root']][$position] ??= $capture;
                    }

                    continue;
                }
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
                'method' => $accordion ? 'historical_blade_accordion' : 'historical_blade_attribute',
                'capture_finding' => $capture['id'],
                'capture_hash' => $capture['capture_hash'],
                'capture_position' => $capture['source_line'].':'.$capture['source_column'],
                'to' => $position,
            ]];
        }

        if ($accordion || count($pairs) === count($positions)) {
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

        return ['lines' => $lines, 'normalized' => $normalized, 'counts' => array_count_values($pairs), 'accordions' => $this->accordionBlocks($lines)];
    }

    private function accordionBlocks(array $lines): array
    {
        // Use explicit item boundaries and literal headings. Skip commented and verbatim examples.
        $source = implode("\n", $lines);
        if (! str_contains($source, '<flux:accordion.item')) {
            return [];
        }
        preg_match_all('~{{--.*?--}}|<!--.*?-->|@verbatim\b.*?@endverbatim\b|<flux:accordion\.item(?=[\s>])[^>]*>|</flux:accordion\.item\s*>|<flux:accordion\.heading\s*>\s*([\w.-]+)\s*</flux:accordion\.heading\s*>~s',
            $source, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        $blocks = $stack = [];
        $line = 1;
        $offset = 0;
        foreach ($tags as $match) {
            [$tag, $position] = $match[0];
            $heading = $match[1] ?? null;
            $line += substr_count($source, "\n", $offset, $position - $offset);
            $offset = $position;
            if (str_starts_with($tag, '<flux:accordion.item')) {
                $stack[] = ['start' => $line, 'heading' => null];
            } elseif (str_starts_with($tag, '</flux:accordion.item')) {
                $block = array_pop($stack);
                if ($block !== null && $block['heading'] !== null) {
                    $blocks[] = $block + ['end' => $line];
                }
            } elseif (isset($heading) && $stack !== []) {
                $index = array_key_last($stack);
                $stack[$index]['heading'] = $stack[$index]['heading'] === null ? $heading[0] : '';
            }
        }

        return $blocks;
    }

    private function anchors(array $snapshot, int $line, int $column, string $expression, bool $accordion): array
    {
        $index = $line - 1;
        $text = $snapshot['lines'][$index] ?? '';
        $prefix = ltrim(substr($text, 0, $column - 1), " \t");
        if (substr($text, $column - 1, strlen($expression)) !== $expression) {
            return [];
        }
        if ($accordion) {
            if (! preg_match('/(?<!@)\{\{\s*$/D', $prefix)) {
                return [];
            }
            $blocks = array_values(array_filter($snapshot['accordions'], static fn ($block) => $line > $block['start'] && $line < $block['end']));
            if (count($blocks) !== 1 || $blocks[0]['heading'] === '') {
                return [];
            }
            ['heading' => $name, 'start' => $start, 'end' => $end] = $blocks[0];
            $body = implode("\n", array_slice($snapshot['lines'], $start, $end - $start - 1));

            return count(array_keys(array_column($snapshot['accordions'], 'heading'), $name, true)) === 1
                && substr_count($body, $expression) === 1 ? [$name] : [];
        }
        if (! preg_match('/^:[\w.:-]+\s*=\s*["\']$/D', $prefix)) {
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
