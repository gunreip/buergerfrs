<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use Illuminate\Pagination\LengthAwarePaginator;
use PDO;

/** Latest completed publication per scalar destination; not a live filesystem audit. */
final class PublishedWorklist
{
    public function __construct(private PDO $db) {}

    public const SORTS = ['key' => 'key_id', 'language' => 'locale', 'working' => 'working_state', 'published' => 'occurred_at'];

    private const LATEST_DESTINATIONS = <<<'SQL'
            WITH latest AS (
                SELECT DISTINCT ON (p.directory, c->>'namespace', c->>'full_name', c->>'locale')
                    p.id AS run, e.id AS event_id, e.occurred_at, e.actor_id,
                    (c->>'revision_id')::bigint AS revision, (c->>'key_id')::bigint AS key_id,
                    c->>'namespace' AS namespace, c->>'full_name' AS full_name,
                    c->>'locale' AS locale, c->>'value' AS value
            SQL;

    private const PUBLICATION_STATE = <<<'SQL'
                JOIN translation_workbench_events e ON e.operation_id=p.id AND e.event_type='revisions_published'
                WHERE p.state='complete' AND c->>'kind'='scalar'
                ORDER BY p.directory, c->>'namespace', c->>'full_name', c->>'locale', e.id DESC
            )
            SELECT p.*, s.current_revision_id,
                CASE WHEN n.full_name IS DISTINCT FROM p.full_name OR n.namespace IS DISTINCT FROM p.namespace THEN 2
                    WHEN s.current_revision_id IS DISTINCT FROM p.revision THEN 1 ELSE 0 END AS working_state,
                n.full_name AS current_name, n.namespace AS current_namespace,
                (SELECT min(f.id) FROM translation_workbench_key_findings l
                    JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
                    WHERE l.key_id=p.key_id AND l.valid_to IS NULL) AS finding_id
            FROM latest p
            LEFT JOIN translation_workbench_value_slots s ON s.key_id=p.key_id AND s.locale=p.locale AND s.kind='scalar'
            LEFT JOIN translation_workbench_key_names n ON n.key_id=p.key_id AND n.valid_to IS NULL
            SQL;

    public const CURRENT_PUBLICATIONS = self::LATEST_DESTINATIONS.<<<'SQL'

                FROM (
                    SELECT r.id,r.state,parsed.doc->>'directory' AS directory,item->'context' AS c
                    FROM translation_workbench_publication_runs r
                    CROSS JOIN LATERAL (SELECT r.plan::jsonb AS doc OFFSET 0) parsed
                    CROSS JOIN LATERAL jsonb_array_elements(parsed.doc->'contexts') item
                ) p

            SQL.self::PUBLICATION_STATE;

    public const CURRENT_FROM_CONTEXTS = self::LATEST_DESTINATIONS.' FROM publication_contexts p '.self::PUBLICATION_STATE;

    /** Readers must also match both the run ID and the plan hash. */
    public const VERIFIED_CONTEXTS = <<<'SQL'
            FROM translation_workbench_publication_contexts
            WHERE CASE WHEN jsonb_typeof(items)='array' THEN jsonb_array_length(items)=expected ELSE false END
              AND checksum=sha256(convert_to(jsonb_build_array(directory,items)::text,'UTF8'))
        SQL;

    /** Choose exactly one source per run, keeping publication order and working state live. */
    public const CURRENT_WITH_VERIFIED_CONTEXTS = <<<'SQL'
        WITH verified AS MATERIALIZED (
            SELECT id,plan_hash,directory,items
        SQL.' '.self::VERIFIED_CONTEXTS.<<<'SQL'
        ), publication_contexts AS (
            SELECT r.id,r.state,v.directory,c
            FROM translation_workbench_publication_runs r
            JOIN verified v USING (id,plan_hash)
            CROSS JOIN LATERAL jsonb_array_elements(v.items) c
            UNION ALL
            SELECT fallback.id,fallback.state,fallback.doc->>'directory',item->'context'
            FROM (
                SELECT r.id,r.state,r.plan::jsonb AS doc
                FROM translation_workbench_publication_runs r
                LEFT JOIN verified v USING (id,plan_hash)
                WHERE v.id IS NULL OFFSET 0
            ) fallback
            CROSS JOIN LATERAL jsonb_array_elements(fallback.doc->'contexts') item
        )
        SELECT * FROM (
        SQL.self::CURRENT_FROM_CONTEXTS.') current_rows';

    public function page(string $search, int $page, int $perPage = 25, string $keyId = '', string $locale = '', string $sort = 'published', string $direction = 'desc', bool $caseSensitive = false, bool $wholeWord = false): LengthAwarePaginator
    {
        if (! isset(self::SORTS[$sort]) || ! in_array($direction, ['asc', 'desc'], true)) {
            throw new \RuntimeException('Invalid published sort.');
        }
        $order = self::SORTS[$sort].' '.$direction.' NULLS LAST, event_id '.$direction.', revision '.$direction;
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        // Choose the latest destination BEFORE searching: older publications must not reappear.
        $sql = WorkingGenerationSchema::hasPublicationContexts($this->db)
            ? self::CURRENT_WITH_VERIFIED_CONTEXTS
            : self::CURRENT_PUBLICATIONS;
        [$condition, $params] = TranslationTaskFilter::build($search, $keyId, $locale, caseSensitive: $caseSensitive, wholeWord: $wholeWord);
        $where = $condition === '' ? '' : ' WHERE '.$condition;
        $from = ' FROM ('.$sql.') published'.$where;
        $total = (int) $this->query('SELECT count(*)'.$from, $params)->fetchColumn();
        $page = max(1, min($page, max(1, (int) ceil($total / $perPage))));
        $rows = $this->query('SELECT *'.$from.' ORDER BY '.$order.' LIMIT '.$perPage.' OFFSET '.(($page - 1) * $perPage), $params)->fetchAll(PDO::FETCH_ASSOC);

        return new LengthAwarePaginator($rows, $total, $perPage, $page, ['pageName' => 'publishedPage']);
    }

    private function query(string $sql, array $params): \PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}
