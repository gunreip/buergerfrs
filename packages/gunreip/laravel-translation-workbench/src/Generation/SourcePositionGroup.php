<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use PDO;
use RuntimeException;

/** Compare every active finding for one expression with the scanner's calls in the same file. */
final class SourcePositionGroup
{
    public function __construct(private PDO $db, private string $root) {}

    public function inspect(array $finding, array $evidence, array $occupied): array
    {
        if (! in_array($evidence['state'], ['possible_move', 'ambiguous_matches'], true)) {
            return [];
        }

        $query = $this->db->prepare("SELECT f.id,f.source_line,f.source_column,f.raw_expression,scan.created_at AS captured_at,l.key_id,
            capture.context->>'context' AS captured_context,
            capture.context->'blade_attribute'->>'name' AS attribute_name, capture.context->'blade_attribute'->>'model' AS field_binding
            FROM translation_workbench_findings f
            JOIN translation_workbench_scan_runs scan ON scan.id=f.captured_scan_id
            LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            CROSS JOIN LATERAL (SELECT COALESCE(f.provenance->'capture'->'source_context',f.provenance->'source_context') AS context) capture
            WHERE f.source_file_id=? AND f.status='active' AND f.raw_expression=?
            ORDER BY f.source_line,f.source_column,f.id");
        $query->execute([$finding['source_file_id'], $finding['raw_expression']]);
        $stored = $query->fetchAll(PDO::FETCH_ASSOC);
        if (count($stored) < 2 && count($evidence['positions']) < 2) {
            return [];
        }

        try {
            $path = (new SourceReplacementPreview)->path($this->root, $finding['path']);
        } catch (RuntimeException) {
            return [];
        }
        $bytes = @file_get_contents($path);
        if ($bytes === false || hash('sha256', $bytes) !== $evidence['sha256']) {
            return [];
        }

        $lines = explode("\n", $bytes);
        $current = [];
        $targets = array_fill_keys(array_map(
            static fn ($position) => $position['line'].':'.$position['column'],
            $evidence['positions'],
        ), true);
        $adapter = new CopiedSourceCapture;
        $calls = app(TranslationWorkbenchScanner::class)->scanSource($finding['path'], $bytes);
        foreach ($calls as $call) {
            $position = $call->sourceLine.':'.$call->sourceColumn;
            if (! isset($targets[$position]) || $call->rawExpression !== $finding['raw_expression']
                || ($call->meta['source_context'] ?? null) === 'commented_out') {
                continue;
            }
            $capture = $adapter->capture($call, $bytes, $evidence['sha256'], []);
            if ($capture['source_context']['state'] !== 'confirmed_call') {
                continue;
            }
            if (isset($current[$position])) {
                return [];
            }
            $occupants = $occupied[$position] ?? [];
            $slice = array_slice($lines, max(0, $capture['source_line'] - 2), 3, true);
            $nonBlank = array_filter($slice, static fn ($text) => trim($text) !== '');
            $indent = $nonBlank === [] ? 0 : min(array_map(static fn ($text) => strspn($text, " \t"), $nonBlank));
            $current[$position] = ['line' => $capture['source_line'], 'column' => $capture['source_column'],
                'context' => $capture['source_context']['context'],
                'lines' => SourceOccurrenceCheck::previewLines(
                    $slice, $capture['source_line'], $capture['source_column'], strlen($capture['raw_expression'] ?? ''), $indent,
                ),
                'occupants' => array_column($occupants, 'id'),
                'confirmed' => array_column(array_filter($occupants, fn ($other) => $other['expression'] === $capture['raw_expression']), 'id')];
        }

        if ($current === [] || @hash_file('sha256', $path) !== $evidence['sha256']) {
            return [];
        }
        uasort($current, static fn ($a, $b) => [$a['line'], $a['column']] <=> [$b['line'], $b['column']]);
        $covered = array_filter($current, fn ($position) => $position['confirmed'] !== []);
        $confirmedIds = array_merge([], ...array_column($covered, 'confirmed'));
        foreach ($stored as &$record) {
            $record['confirmed'] = in_array((int) $record['id'], $confirmedIds, true);
        }
        unset($record);

        return ['stored' => $stored, 'current' => $current,
            'fully_covered' => count($covered) === count($current) && count($current) === count($evidence['positions'])];
    }

    public function withCapturedContext(string $path, array $group): array
    {
        if ($group === []) {
            return [];
        }

        $versions = new CommittedSourceVersions($this->root, $path);
        $snapshots = [];
        $history = collect((new FindingCaptureHistory($this->db))->forFindings(array_column($group['stored'], 'id')))
            ->groupBy('root');
        foreach ($group['stored'] as &$record) {
            $record['snippet'] = null;
            foreach ($history->get($record['id'], []) as $capture) {
                $hash = $capture['capture_hash'];
                if (! $hash) {
                    continue;
                }
                if (! array_key_exists($hash, $snapshots)) {
                    $snapshots[$hash] = $versions->lines($hash);
                }
                $lines = $snapshots[$hash];
                if ($lines !== null && isset($lines[$capture['source_line'] - 1])) {
                    $record['snippet'] = self::snippet($lines, $capture['source_line']);
                    $record['snippet_finding'] = (int) $capture['id'];
                    $record['snippet_position'] = $capture['source_line'].':'.$capture['source_column'];
                    break;
                }
            }
        }
        unset($record);

        return $group;
    }

    private static function snippet(array $lines, int $line): string
    {
        $slice = array_slice($lines, max(0, $line - 2), 3, true);

        return implode("\n", array_map(
            static fn ($index, $text) => ($index + 1).' │ '.$text,
            array_keys($slice),
            $slice,
        ));
    }
}
