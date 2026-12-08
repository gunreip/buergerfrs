<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Pagination\LengthAwarePaginator;
use PDO;

final class WorkingFindingHistory
{
    private const PER_PAGE = 20;

    public function __construct(private readonly PDO $db) {}

    public function page(int $finding, string $locale, int $page): ?array
    {
        $context = $this->query(<<<'SQL'
            SELECT f.id, f.status, f.source_line, f.source_column, f.raw_literal, f.suggested_literal,
                p.path, link.key_id, n.namespace, n.full_name,
                concat(nullif(n.namespace, '') || '::', n.full_name) AS name,
                (SELECT count(*) FROM translation_workbench_key_findings shared
                    JOIN translation_workbench_findings active ON active.id=shared.finding_id AND active.status='active'
                    WHERE shared.key_id=link.key_id AND shared.valid_to IS NULL) AS active_usages
            FROM translation_workbench_findings f
            JOIN translation_workbench_source_files p ON p.id=f.source_file_id
            LEFT JOIN LATERAL (
                SELECT key_id FROM translation_workbench_key_findings
                WHERE finding_id=f.id ORDER BY (valid_to IS NULL) DESC, id DESC LIMIT 1
            ) link ON true
            LEFT JOIN LATERAL (
                SELECT namespace, full_name FROM translation_workbench_key_names
                WHERE key_id=link.key_id ORDER BY (valid_to IS NULL) DESC, id DESC LIMIT 1
            ) n ON true
            WHERE f.id=?
            SQL, [$finding])->fetch(PDO::FETCH_ASSOC);
        if ($context === false) {
            return null;
        }

        $rows = $this->query(self::EVENTS, [
            $finding, $context['key_id'], $locale, self::PER_PAGE,
            max(1, $page) - 1, self::PER_PAGE, self::PER_PAGE,
        ])->fetchAll(PDO::FETCH_ASSOC);
        $total = (int) ($rows[0]['total'] ?? 0);
        $page = max(1, min($page, (int) ceil($total / self::PER_PAGE)));

        $baselines = $this->query(<<<'SQL'
            SELECT path, full_name, value, baseline_hash FROM published_value_evidence
            WHERE key_id=? AND locale=? AND state='linked' ORDER BY full_name, path, baseline_hash
            SQL, [$context['key_id'], $locale])->fetchAll(PDO::FETCH_ASSOC);

        return [
            'finding' => $context,
            'events' => new LengthAwarePaginator($rows, $total, self::PER_PAGE, $page, ['pageName' => 'workingHistoryPage']),
            'baselines' => $baselines,
        ];
    }

    private const EVENTS = <<<'SQL'
        WITH RECURSIVE lineage(id) AS (
            SELECT id FROM translation_workbench_findings WHERE id=?
            UNION
            SELECT related.id FROM lineage l
            JOIN translation_workbench_findings f ON f.id=l.id
            JOIN translation_workbench_findings related ON related.id=f.predecessor_id OR related.predecessor_id=f.id
        ), revisions AS MATERIALIZED (
            SELECT r.id, r.value FROM translation_workbench_value_revisions r
            JOIN translation_workbench_value_slots s ON s.id=r.slot_id
            WHERE s.key_id=? AND s.locale=? AND s.kind='scalar'
        ), history AS MATERIALIZED (
            SELECT 'translation' AS scope, e.id::text AS event_id, e.id AS event_order, e.event_type,
                e.occurred_at, e.reason, r.id AS revision_id, r.value, NULL::text AS finding_ids
            FROM revisions r JOIN translation_workbench_events e ON e.details->>'revision'=r.id::text
            UNION ALL
            SELECT 'translation', e.id::text, e.id, e.event_type, e.occurred_at, e.reason, r.id, r.value, NULL
            FROM translation_workbench_publication_runs p
            JOIN translation_workbench_events e ON e.operation_id=p.id AND e.event_type='revisions_published'
            CROSS JOIN LATERAL jsonb_array_elements(p.plan::jsonb->'contexts') AS item
            JOIN revisions r ON r.id::text=item->'context'->>'revision_id'
            WHERE p.state='complete'
            UNION ALL
            SELECT 'source', e.id::text, e.id, e.event_type, e.occurred_at, e.reason, NULL, NULL, matched.finding_ids
            FROM translation_workbench_events e
            CROSS JOIN LATERAL (
                SELECT string_agg('#' || l.id, ', ' ORDER BY l.id) AS finding_ids FROM lineage l
                WHERE e.details->>'finding'=l.id::text
                    OR e.details->'successors' @> jsonb_build_array(jsonb_build_object('predecessor',l.id))
                    OR e.details->'successors' @> jsonb_build_array(jsonb_build_object('successor',l.id))
            ) matched
            WHERE matched.finding_ids IS NOT NULL AND e.details->>'revision' IS NULL
            UNION ALL
            SELECT 'source', o.id::text, NULL, 'scan_finding_recorded', o.completed_at, NULL, NULL, NULL, matched.finding_ids
            FROM translation_workbench_operations o
            CROSS JOIN LATERAL (
                SELECT string_agg('#' || l.id, ', ' ORDER BY l.id) AS finding_ids FROM lineage l
                WHERE o.result->'created' @> jsonb_build_array(l.id)
                    OR o.result->'removed' @> jsonb_build_array(l.id)
                    OR o.result->'moved' @> jsonb_build_array(jsonb_build_object('predecessor',l.id))
                    OR o.result->'moved' @> jsonb_build_array(jsonb_build_object('successor',l.id))
            ) matched
            WHERE o.kind='complete_rescan' AND matched.finding_ids IS NOT NULL
        ), totals AS (SELECT count(*) AS total FROM history)
        SELECT history.*, totals.total FROM history CROSS JOIN totals
        ORDER BY occurred_at DESC, event_order DESC NULLS LAST, event_id DESC, revision_id DESC
        LIMIT ? OFFSET (SELECT LEAST(?::bigint, GREATEST(total - 1, 0) / ?) * ? FROM totals)
        SQL;

    private function query(string $sql, array $parameters): \PDOStatement
    {
        $query = $this->db->prepare($sql);
        $query->execute($parameters);

        return $query;
    }
}
