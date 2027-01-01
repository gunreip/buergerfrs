<?php

namespace Gunreip\TranslationWorkbench\Generation;

use PDO;

/** Read-only equivalence of reviewed usages across receipted source replacements. */
final class ReviewUsageContinuity
{
    // Inputs: review_usages (jsonb), review_key (bigint). Missing or additional usages
    // are not equivalent unless a completed scan records the removal. Only the original successor link created in the same
    // transaction as retirement is accepted, never a later reassignment.
    // Carry each finding's evidence through the walk so later checks need no second lookup.
    private const WALK_PREFIX = <<<'SQL'
        (WITH RECURSIVE usage_walk AS (
            SELECT l.id AS link, f.id AS finding, l.key_id, l.valid_to,
                f.status, f.retired_at, f.source_file_id,
                f.raw_expression, f.raw_source_code_literal, f.raw_literal,
                f.source_line, f.source_column, f.retired_reason
            FROM jsonb_array_elements(review_usages) u
            -- OFFSET 0 keeps the primary-key lookup separate from the per-review key filter.
            JOIN LATERAL (
                SELECT id, finding_id, key_id, valid_to
                FROM translation_workbench_key_findings
                WHERE id=(u->>'link')::bigint
                OFFSET 0
            ) l ON l.finding_id=(u->>'finding')::bigint AND l.key_id=review_key
            JOIN translation_workbench_findings f ON f.id=l.finding_id
            UNION ALL
            SELECT next_link.id, successor.id, next_link.key_id, next_link.valid_to,
                successor.status, successor.retired_at, successor.source_file_id,
                successor.raw_expression, successor.raw_source_code_literal, successor.raw_literal,
                successor.source_line, successor.source_column, successor.retired_reason
            FROM usage_walk w
            JOIN translation_workbench_findings successor ON successor.predecessor_id=w.finding
                AND successor.id>w.finding
            JOIN translation_workbench_operations receipt ON receipt.id=successor.captured_scan_id
                    AND (successor.source_file_id=w.source_file_id OR (
                        receipt.kind='complete_rescan' AND successor.raw_expression=w.raw_expression
                        AND receipt.result->'moved' @> jsonb_build_array(jsonb_build_object(
                            'predecessor',w.finding,'successor',successor.id,'evidence',jsonb_build_object('method','cross_file_window')))))
                AND (((receipt.kind='source_replacement_applied' OR (
                        receipt.kind='source_position_decision'
                        AND successor.raw_expression=w.raw_expression
                        AND successor.raw_source_code_literal IS NOT DISTINCT FROM w.raw_source_code_literal
                        AND successor.raw_literal IS NOT DISTINCT FROM w.raw_literal))
                    AND receipt.result->'successors' @> jsonb_build_array(jsonb_build_object('predecessor',w.finding,'successor',successor.id)))
                  OR (receipt.kind='complete_rescan'
                    AND (successor.raw_expression=w.raw_expression OR (
                        successor.source_line=w.source_line AND successor.source_column=w.source_column
                        AND receipt.result->'moved' @> jsonb_build_array(jsonb_build_object('predecessor',w.finding,
                            'successor',successor.id,'evidence',jsonb_build_object('method','formatting_only')))))
                    AND successor.raw_source_code_literal IS NOT DISTINCT FROM w.raw_source_code_literal
                    AND successor.raw_literal IS NOT DISTINCT FROM w.raw_literal
                    AND
        SQL;

    private const MOVEMENT = "receipt.result->'moved' @> jsonb_build_array(jsonb_build_object('predecessor',w.finding,'successor',successor.id))";

    private const WALK = self::WALK_PREFIX.' '.self::MOVEMENT.'))';

    // Only the generic pair check is indexed. File and formatting evidence still comes from the receipt.
    private const INDEXED_WALK = self::WALK_PREFIX.<<<'SQL'
         (CASE WHEN EXISTS (
            SELECT 1 FROM translation_workbench_scan_movements m
            WHERE m.scan_id=receipt.id AND m.predecessor_id=w.finding AND m.successor_id=successor.id
        ) THEN true ELSE
        SQL.' '.self::MOVEMENT.' END)))';

    private const WORKFLOW_MOVEMENT = <<<'SQL'
                AND receipt.kind='source_replacement_applied'
                AND successor.provenance->>'mode'='confirmed_movement'
                AND EXISTS (
                    SELECT 1 FROM translation_workbench_operations prepared
                    WHERE prepared.kind='source_replacement_prepared'
                        AND prepared.result->>'finish'=receipt.id::text
                        AND prepared.result->>'batch' IN (SELECT jsonb_array_elements_text(workflow_batches))
                )
        SQL;

    // Keep numeric JSONB IDs distinct from strings. Extract the array once per scan.
    private const REMOVED_IDS = <<<'SQL'
        SELECT jsonb_array_elements(CASE WHEN jsonb_typeof(ids.removed)='array'
            THEN ids.removed ELSE '[]'::jsonb END)
        FROM translation_workbench_operations scan
        CROSS JOIN LATERAL (SELECT scan.result->'removed' AS removed OFFSET 0) ids
        WHERE scan.kind='complete_rescan'
        SQL;

    // Bound timestamp probes per review (see performance roadmap P7j). For larger groups and
    // misses PostgreSQL can hash the uncorrelated set of all removal IDs once.
    private const RESOLVE = <<<'SQL'
            -- Select the first assignment before testing its key and timestamp.
            JOIN LATERAL (
                SELECT id, key_id, valid_from, valid_to
                FROM translation_workbench_key_findings
                WHERE finding_id=successor.id
                ORDER BY id LIMIT 1
            ) next_link ON next_link.key_id=w.key_id AND next_link.valid_from=w.valid_to
            WHERE w.valid_to IS NOT NULL AND w.status='obsolete' AND w.retired_at=w.valid_to
        )
        SELECT CASE WHEN count(*) > 0 AND count(*) + (
            SELECT count(*) FROM (
                SELECT retired.finding AS id, retired.retired_at, count(*) OVER () AS removals
                FROM usage_walk retired
                WHERE retired.valid_to IS NOT NULL
                    AND retired.status='obsolete' AND retired.retired_at=retired.valid_to
                    AND retired.retired_reason IN ('Absent from completed scan inventory',
                        'Surplus capture: all matching source occurrences already covered')
            ) candidate
            WHERE CASE WHEN candidate.removals<=32 AND to_jsonb(candidate.id) IN (
        SQL.self::REMOVED_IDS.<<<'SQL'
                AND scan.completed_at=candidate.retired_at
            ) THEN true ELSE to_jsonb(candidate.id) IN (
        SQL.self::REMOVED_IDS.<<<'SQL'
            ) END
        )=jsonb_array_length(review_usages)
            THEN COALESCE(jsonb_agg(jsonb_build_object('link',w.link,'finding',w.finding) ORDER BY w.link),'[]'::jsonb)
            ELSE NULL END
        FROM usage_walk w
        WHERE w.status='active' AND w.valid_to IS NULL)
        SQL;

    public const RESOLVED = self::WALK."\n".self::RESOLVE;

    public const INDEXED_RESOLVED = self::INDEXED_WALK."\n".self::RESOLVE;

    public static function contextMatches(PDO $db, array $expected, array $current, ?array $workflowBatches = null): bool
    {
        $usages = $expected['usages'];
        unset($expected['usages']);
        $actualUsages = $current['usages'];
        unset($current['usages']);
        if ($expected != $current) {
            return false;
        }
        if ($usages == $actualUsages) {
            return true;
        }
        if ($workflowBatches !== null && ($workflowBatches === [] || count($usages) !== count($actualUsages))) {
            return false;
        }

        $resolved = self::resolveUsages($db, $usages, $expected['key_id'], $workflowBatches);

        return $resolved !== null && $resolved == $actualUsages;
    }

    public static function resolveUsages(PDO $db, array $usages, int $key, ?array $workflowBatches): ?array
    {
        $params = [json_encode($usages, JSON_THROW_ON_ERROR), $key];
        $inputs = '?::jsonb AS review_usages, ?::bigint AS review_key';
        $resolvedSql = self::RESOLVED;
        if ($workflowBatches !== null) {
            $resolvedSql = self::WALK."\n".self::WORKFLOW_MOVEMENT."\n".self::RESOLVE;
            $inputs .= ', ?::jsonb AS workflow_batches';
            $params[] = json_encode($workflowBatches, JSON_THROW_ON_ERROR);
        }
        $query = $db->prepare('SELECT '.$resolvedSql.' FROM (SELECT '.$inputs.') inputs');
        $query->execute($params);
        $resolved = $query->fetchColumn();

        return $resolved !== null && $resolved !== false
            ? json_decode($resolved, true, flags: JSON_THROW_ON_ERROR) : null;
    }
}
