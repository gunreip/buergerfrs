<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use RuntimeException;

/** Compose all selected edits against the same original bytes and recapture affected calls once. */
final class SourceReplacementFilePlan
{
    public function build(string $path, string $before, array $rows, array $previews, TranslationWorkbenchScanner $scanner): array
    {
        $selected = array_column($previews, null, 'finding');
        $stored = array_column($rows, null, 'id');
        $edits = array_column($previews, 'edit', 'finding');
        uasort($edits, fn ($a, $b) => $a['offset'] <=> $b['offset']);
        $end = -1;
        foreach ($edits as $edit) {
            if ($edit['offset'] < $end) {
                throw new RuntimeException('Selected source edits overlap. Review them separately.');
            }
            $end = $edit['offset'] + $edit['length'];
        }
        $after = $before;
        foreach (array_reverse($edits) as $edit) {
            $after = substr_replace($after, $edit['replacement'], $edit['offset'], $edit['length']);
        }
        $lines = explode("\n", $before);
        $scanned = $scanner->scanSource($path, $after)->groupBy(fn ($item) => $item->meta['source_offset'] ?? -1);
        $adapter = new CopiedSourceCapture;
        $afterHash = hash('sha256', $after);
        $transitions = $nestedCalls = [];
        foreach ($rows as $row) {
            $id = (int) $row['id'];
            $line = (int) $row['source_line'];
            $column = (int) $row['source_column'];
            $offset = array_sum(array_map('strlen', array_slice($lines, 0, $line - 1))) + $line - 1 + $column - 1;
            if ($line < 1 || $column < 1 || ! isset($lines[$line - 1]) || $column > strlen($lines[$line - 1]) + 1
                || $row['raw_expression'] === '' || substr($before, $offset, strlen($row['raw_expression'])) !== $row['raw_expression']) {
                if (! isset($selected[$id]) && $this->outsideEditedLines($before, $after, $line, $row['raw_expression'], $edits)) {
                    continue;
                }
                throw new SourceScanRequired($id, $path, $line, $column);
            }
            $preview = $selected[$id] ?? null;
            $newOffset = $offset;
            $expressionEdits = [];
            $end = $offset + strlen($row['raw_expression']);
            foreach ($edits as $editedFinding => $edit) {
                $ownEdit = $id === (int) $editedFinding;
                $editEnd = $edit['offset'] + $edit['length'];
                if ($offset < $editEnd && $end > $edit['offset']) {
                    if ($offset < $edit['offset'] && $editEnd <= $end) {
                        if (! $ownEdit) {
                            if ($row['raw_source_code_literal'] === null || ! isset($stored[$editedFinding])
                                || ! self::containsStoredCall($row, $stored[$editedFinding])) {
                                throw new NestedSourceReplacement($id, (int) $editedFinding, $line, $column);
                            }
                            $nestedCalls[$editedFinding][] = [
                                'outer_finding' => $id, 'outer_line' => $line, 'outer_column' => $column,
                            ];
                        }
                        $expressionEdits[] = $edit;
                    } else {
                        throw new RuntimeException('Another stored call overlaps the edited argument: finding #'.$id.'.');
                    }
                }
                if ($editEnd <= $offset) {
                    $newOffset += strlen($edit['replacement']) - $edit['length'];
                }
            }
            $expectedExpression = $row['raw_expression'];
            foreach (array_reverse($expressionEdits) as $edit) {
                $expectedExpression = substr_replace($expectedExpression, $edit['replacement'], $edit['offset'] - $offset, $edit['length']);
            }
            $nestedUpdate = $preview === null && $expectedExpression !== $row['raw_expression'];
            $prefix = substr($after, 0, $newOffset);
            $newLine = substr_count($prefix, "\n") + 1;
            $lastBreak = strrpos($prefix, "\n");
            $newColumn = $newOffset - ($lastBreak === false ? -1 : $lastBreak);
            if ($preview === null && ! $nestedUpdate && $newLine === $line && $newColumn === $column) {
                continue;
            }
            $matches = $scanned->get($newOffset, collect());
            if ($matches->count() !== 1) {
                throw new RuntimeException('The changed call cannot be uniquely recaptured by the scanner: #'.$id.'.');
            }
            $evidence = $preview === null ? [] : [$preview['key'] => ['value' => $preview['published_value'],
                'provenance' => ['path' => $preview['language_path'], 'sha256' => $preview['language_sha256'], 'locale' => $preview['source_locale']]]];
            $capture = $adapter->capture($matches->first(), $after, $afterHash, $evidence);
            if ($capture['source_context']['state'] !== 'confirmed_call') {
                throw new RuntimeException('Scanner did not confirm an active source call.');
            }
            if ($capture['raw_expression'] !== $expectedExpression) {
                throw new RuntimeException('Scanner did not confirm the expected rewritten call: #'.$id.'.');
            }
            if ($preview !== null && $capture['found_translation_key'] !== $preview['key']) {
                throw new RuntimeException('Scanner did not confirm the proposed key call.');
            }
            if ($preview === null && ($capture['raw_literal'] !== $row['raw_literal'] || $capture['raw_source_code_literal'] !== $row['raw_source_code_literal'])) {
                throw new RuntimeException('Moved finding content changed: #'.$id.'.');
            }
            $transitions[] = ['predecessor' => $id, 'before_expression' => $row['raw_expression'],
                'key' => $row['key_id'] === null ? null : (int) $row['key_id'], 'movement' => $preview === null, 'capture' => $capture]
                + ($nestedUpdate ? ['changed_expression' => $expectedExpression, 'nested_update' => true] : []);
        }
        if (count(array_filter($transitions, fn ($t) => ! $t['movement'])) !== count($previews)) {
            throw new RuntimeException('Not all selected findings were recaptured.');
        }
        usort($transitions, fn ($a, $b) => [$a['movement'], $a['predecessor']] <=> [$b['movement'], $b['predecessor']]);

        return ['after' => $after, 'transitions' => $transitions, 'nested_calls' => $nestedCalls];
    }

    public static function containsStoredCall(array $outer, array $inner): bool
    {
        $line = (int) $inner['source_line'] - (int) $outer['source_line'];
        $column = (int) $inner['source_column'] - ($line === 0 ? (int) $outer['source_column'] : 1);
        if ($line < 0 || $column < 0 || ($line === 0 && $column === 0) || $inner['raw_expression'] === '') {
            return false;
        }
        $lines = explode("\n", $outer['raw_expression']);
        if (! isset($lines[$line]) || $column >= strlen($lines[$line])) {
            return false;
        }
        $offset = $line + array_sum(array_map('strlen', array_slice($lines, 0, $line))) + $column;

        return substr($outer['raw_expression'], $offset, strlen($inner['raw_expression'])) === $inner['raw_expression'];
    }

    /** For single-line edits, coordinates outside the edited lines are invariant. */
    private function outsideEditedLines(string $before, string $after, int $storedLine, string $expression, array $edits): bool
    {
        if ($expression === '' || $storedLine < 1) {
            return false;
        }
        $editedLines = [];
        foreach ($edits as $edit) {
            if (str_contains($edit['replacement'], "\n") || str_contains(substr($before, $edit['offset'], $edit['length']), "\n")) {
                return false;
            }
            $editedLines[] = 1 + substr_count(substr($before, 0, $edit['offset']), "\n");
        }
        $occurrences = [];
        foreach ([$before, $after] as $bytes) {
            $starts = [];
            $offset = 0;
            while (($match = strpos($bytes, $expression, $offset)) !== false) {
                $starts[] = 1 + substr_count(substr($bytes, 0, $match), "\n");
                $offset = $match + 1;
            }
            $occurrences[] = $starts;
        }
        // A stale coordinate is not evidence that this call occupies the edited line.
        // Ignore it only when all actual text matches survive on the same lines.
        if ($occurrences[0] !== $occurrences[1]) {
            return false;
        }
        $starts = $occurrences[0] === [] ? [$storedLine] : $occurrences[0];
        $span = substr_count($expression, "\n");
        foreach ($starts as $start) {
            foreach ($editedLines as $edited) {
                if ($start <= $edited && $edited <= $start + $span) {
                    return false;
                }
            }
        }

        return true;
    }
}
