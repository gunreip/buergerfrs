<?php

namespace Gunreip\TranslationWorkbench\Generation;

use PDO;

/** Same-file ancestors of a capture that retain the exact recorded expression. */
final class FindingCaptureHistory
{
    public function __construct(private PDO $db) {}

    public function forFindings(array $ids, bool $includeMethods = false): array
    {
        $query = $this->db->prepare("WITH RECURSIVE ancestry(root, id) AS (
            SELECT id,id FROM translation_workbench_findings
            WHERE id IN (SELECT jsonb_array_elements_text(?::jsonb)::bigint)
            UNION
            SELECT a.root,p.id FROM ancestry a
            JOIN translation_workbench_findings f ON f.id=a.id
            JOIN translation_workbench_findings p ON p.id=f.predecessor_id
                AND p.source_file_id=f.source_file_id AND p.raw_expression=f.raw_expression
        )
        SELECT a.root,f.id,f.captured_scan_id,f.source_line,f.source_column,f.raw_expression,
            COALESCE(f.provenance->>'source_sha256',f.provenance->'capture'->>'source_sha256') AS capture_hash
        FROM ancestry a JOIN translation_workbench_findings f ON f.id=a.id
        ORDER BY a.root,f.id DESC");
        $query->execute([json_encode($ids, JSON_THROW_ON_ERROR)]);

        $rows = $query->fetchAll(PDO::FETCH_ASSOC);
        if (! $includeMethods) {
            return $rows;
        }

        // Load replacement snapshots only for unresolved PHP blocks, once per file.
        $roots = array_filter($rows, fn ($row) => $row['root'] === $row['id']);
        $snapshots = $this->db->prepare("SELECT result->>'after' AS bytes
            FROM translation_workbench_operations WHERE kind='source_replacement_prepared'
            AND result->>'finish' IN (SELECT jsonb_array_elements_text(?::jsonb))");
        $snapshots->execute([json_encode(array_values(array_unique(array_column($roots, 'captured_scan_id'))), JSON_THROW_ON_ERROR)]);
        $hashes = array_column($roots, 'capture_hash', 'capture_hash');
        $methods = [];
        foreach ($snapshots as $snapshot) {
            $hash = hash('sha256', $snapshot['bytes']);
            if (isset($hashes[$hash])) {
                $methods[$hash] = ShiftedSourceBlocks::methods($snapshot['bytes']);
            }
        }
        foreach ($roots as $index => $row) {
            $rows[$index]['source_method'] = ShiftedSourceBlocks::methodAt($methods[$row['capture_hash']] ?? [], $row['source_line']);
        }

        return $rows;
    }
}
