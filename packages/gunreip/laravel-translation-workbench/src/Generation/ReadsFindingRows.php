<?php

namespace Gunreip\TranslationWorkbench\Generation;

/** Shared joins for findings and their current key assignment. */
trait ReadsFindingRows
{
    private const FINDINGS = ' FROM translation_workbench_findings f
        JOIN translation_workbench_source_files s ON s.id=f.source_file_id
        LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
        LEFT JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL';

    private function query(string $sql, array $parameters = []): \PDOStatement
    {
        $query = $this->db->prepare($sql);
        $query->execute($parameters);

        return $query;
    }
}
