<?php

namespace Gunreip\TranslationWorkbench\Generation;

use PhpParser\Error;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\NodeFinder;
use PhpParser\ParserFactory;

/** Resolve repeated calls using unchanged methods or corroborating neighbouring calls. */
final class ShiftedSourceBlocks
{
    public static function methods(string $source): array
    {
        try {
            $nodes = (new ParserFactory)->createForHostVersion()->parse($source);
        } catch (Error) {
            return [];
        }

        $methods = [];
        foreach ((new NodeFinder)->findInstanceOf($nodes ?? [], ClassMethod::class) as $method) {
            $methods[] = [$method->getStartLine(), $method->getEndLine(), $method->name->toString()];
        }

        return $methods;
    }

    public static function methodAt(array $methods, int $line): ?string
    {
        foreach ($methods as [$start, $end, $name]) {
            if ($start <= $line && $line <= $end) {
                return $name;
            }
        }

        return null;
    }

    public function pairs(array $pending, array $old, array $ordered, array $blocked, string $source, ?HistoricalRescanContext $history, \Closure $compatible, array $observations = []): array
    {
        $phpIds = [];
        foreach ($pending as $findings) {
            if (count($findings) < 2) {
                continue;
            }
            foreach ($findings as $finding) {
                if (($finding['captured_context'] ?? null) === 'php_file') {
                    $phpIds[] = $finding['id'];
                }
            }
        }
        $historical = $phpIds ? $history?->phpMethods($phpIds) : [];
        $windows = [];
        $targets = [];
        foreach ($ordered as $index => $row) {
            $targets[$row['raw_expression']][] = $index;
            $windows[$row['source_window']] = true;
        }
        usort($old, fn ($a, $b) => [$a['source_line'], $a['source_column']] <=> [$b['source_line'], $b['source_column']]);
        $groups = [];
        foreach ($old as $index => $finding) {
            $groups[$finding['raw_expression']][] = $index;
        }

        $result = [];
        $candidates = [];
        foreach ($pending as $expression => $findings) {
            $indices = $groups[$expression];
            if (count($indices) !== count($targets[$expression] ?? []) || count($findings) < 2) {
                continue;
            }

            $offset = null;
            $pairs = [];
            foreach ($indices as $rank => $index) {
                $id = $old[$index]['id'];
                $target = $targets[$expression][$rank];
                $row = $ordered[$target];
                $position = $row['source_line'].':'.$row['source_column'];
                if (! isset($findings[$id])) {
                    // A call resolved earlier in this scan must retain its rank at its proven destination.
                    $observation = $observations[$id] ?? null;
                    $expected = $observation['to'] ?? $old[$index]['source_line'].':'.$old[$index]['source_column'];
                    if ($position !== $expected || isset($blocked[$position]) || ($observation['state'] ?? null) === 'review') {
                        continue 2;
                    }

                    continue;
                }

                $finding = $findings[$id];
                $method = null;
                $context = $finding['captured_context'] ?? null;
                $hash = $finding['capture_hash'] ?? null;
                $shift = $row['source_line'] - $finding['source_line'];
                $window = ($finding['source_window'] ?? null) === $row['source_window'];
                if (! $hash || ! $shift || ($offset !== null && $offset !== $shift)
                    || isset($blocked[$position]) || (int) $finding['source_column'] !== $row['source_column']
                    || ! in_array($context, ['php_file', 'blade_echo', 'blade_php_block', 'blade_bound_attribute'], true)
                    || $context !== $row['source_context']['context']
                    || ! $compatible($finding, $row)
                    || (! $window && isset($windows[$finding['source_window'] ?? '']))
                    || ($row['found_translation_key'] !== null && ! ($finding['source_uses_assigned_key'] ?? false))) {
                    continue 2;
                }

                if ($context === 'php_file') {
                    $oldMethod = $historical[$id] ?? null;
                    $current ??= self::methods($source);
                    $method = self::methodAt($current, $row['source_line']);
                    if ($oldMethod !== null && $oldMethod !== $method) {
                        continue 2;
                    }
                }
                $offset = $shift;
                $pairs[$index] = compact('id', 'target', 'position', 'offset', 'expression')
                    + ['method' => $method, 'window' => $window];
            }
            $candidates += $pairs;
            // Confirmed occurrences already constrain the rank above. Their neighbours
            // may have moved in a previous scan, leaving no second pending group.
            foreach ($pairs as $pair) {
                if ($pair['method'] === null || ! $history?->sameMethod($findings[$pair['id']], $pair['offset'], $pair['method'], $current)) {
                    continue 2;
                }
            }
            foreach ($pairs as $pair) {
                $result[$expression][$pair['id']] = [$pair['id'], $pair['position'], [
                    'method' => 'unchanged_php_method', 'source_method' => $pair['method'], 'line_offset' => $pair['offset'],
                ]];
            }
        }

        // Replacing a neighbouring literal with a key can change one of the two windows.
        $support = [];
        foreach ($candidates as $index => $pair) {
            $other = $candidates[$index + 1] ?? null;
            if (! $other || $other['expression'] === $pair['expression']
                || $other['offset'] !== $pair['offset'] || $other['target'] !== $pair['target'] + 1
                || $other['method'] !== $pair['method'] || ! ($pair['window'] || $other['window'])) {
                continue;
            }
            $support[$pair['expression']][$other['expression']][] = [$pair, $other];
        }

        // Accept a pair of expressions only if the same adjacency holds for every occurrence.
        foreach ($support as $left => $neighbours) {
            foreach ($neighbours as $right => $links) {
                if (count($links) !== count($pending[$left]) || count($links) !== count($pending[$right])) {
                    continue;
                }
                foreach ($links as [$first, $second]) {
                    foreach ([[$first, $second], [$second, $first]] as [$pair, $other]) {
                        $result[$pair['expression']][$pair['id']] = [$pair['id'], $pair['position'], [
                            'method' => 'source_block_shift', 'line_offset' => $pair['offset'],
                            'neighbour' => $other['id'], 'source_method' => $pair['method'],
                        ]];
                    }
                }
            }
        }

        return $result;
    }
}
