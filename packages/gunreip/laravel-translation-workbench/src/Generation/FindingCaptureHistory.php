<?php

namespace Gunreip\TranslationWorkbench\Generation;

use PDO;

/** Same-file ancestors of a capture that retain the exact recorded expression. */
final class FindingCaptureHistory
{
    public function __construct(private PDO $db) {}

    public function forFindings(array $ids): array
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
        SELECT a.root,f.id,f.source_line,f.source_column,f.raw_expression,
            COALESCE(f.provenance->>'source_sha256',f.provenance->'capture'->>'source_sha256') AS capture_hash
        FROM ancestry a JOIN translation_workbench_findings f ON f.id=a.id
        ORDER BY a.root,f.id DESC");
        $query->execute([json_encode($ids, JSON_THROW_ON_ERROR)]);

        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
