<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use Illuminate\Pagination\LengthAwarePaginator;
use PDO;

/** Read-only work queue derived from manual events and current workflow records. */
final class WorkInProgress
{
    public function __construct(private PDO $db) {}

    private const OPEN = " WHERE (step NOT IN ('complete','archived') OR open_publication IS NOT NULL OR open_source IS NOT NULL)";

    // Lists and counters share completed publications. Only wanted runs contribute to personal work.
    private const SHARED_PUBLICATIONS = <<<'SQL'
        publication_contexts AS MATERIALIZED (
            SELECT p.id,p.state,w.id IS NOT NULL AS wanted,parsed.doc->>'directory' AS directory,
                parsed.doc->>'actor' AS actor,item->'context' AS c
            FROM translation_workbench_publication_runs p
            LEFT JOIN wanted_runs w ON w.id=p.id
            CROSS JOIN LATERAL (SELECT p.plan::jsonb AS doc OFFSET 0) parsed
            CROSS JOIN LATERAL jsonb_array_elements(parsed.doc->'contexts') item
            WHERE p.state='complete' OR w.id IS NOT NULL
        )
        SQL.self::PUBLICATION_KEYS;

    // Reject both projections together so the actor and keys always come from the same plan.
    private const PROJECTED_PUBLICATIONS = <<<'SQL'
        verified AS MATERIALIZED (
            SELECT v.id,v.plan_hash,v.directory,v.items,a.actor
            FROM translation_workbench_publication_contexts v
            JOIN translation_workbench_publication_actors a USING (id,plan_hash)
            WHERE CASE WHEN jsonb_typeof(items)='array' THEN jsonb_array_length(items)=expected ELSE false END
              AND v.checksum=sha256(convert_to(jsonb_build_array(directory,items)::text,'UTF8'))
              AND a.checksum=sha256(convert_to(jsonb_build_array(a.id,a.plan_hash,a.actor)::text,'UTF8'))
        ), publication_contexts AS MATERIALIZED (
            SELECT p.id,p.state,w.id IS NOT NULL AS wanted,v.directory,v.actor,c
            FROM translation_workbench_publication_runs p
            JOIN verified v USING (id,plan_hash)
            LEFT JOIN wanted_runs w ON w.id=p.id
            CROSS JOIN LATERAL jsonb_array_elements(v.items) c
            WHERE p.state='complete' OR w.id IS NOT NULL
            UNION ALL
            SELECT f.id,f.state,f.wanted,f.doc->>'directory',f.doc->>'actor',item->'context'
            FROM (
                SELECT p.id,p.state,w.id IS NOT NULL AS wanted,p.plan::jsonb AS doc
                FROM translation_workbench_publication_runs p
                LEFT JOIN wanted_runs w ON w.id=p.id
                LEFT JOIN verified v ON v.id=p.id AND v.plan_hash=p.plan_hash
                WHERE v.id IS NULL AND (p.state='complete' OR w.id IS NOT NULL) OFFSET 0
            ) f
            CROSS JOIN LATERAL jsonb_array_elements(f.doc->'contexts') item
        )
        SQL.self::PUBLICATION_KEYS;

    private const PUBLICATION_KEYS = <<<'SQL'
        , publication_keys AS MATERIALIZED (
            SELECT id,actor,c->>'key_id' AS key_id FROM publication_contexts WHERE wanted
        )
        SQL;

    private const WORK_PUBLICATIONS = <<<'SQL'
        publication_keys AS MATERIALIZED (
            SELECT p.id,parsed.doc->>'actor' AS actor,c->'context'->>'key_id' AS key_id
            FROM translation_workbench_publication_runs p
            JOIN wanted_runs w ON w.id=p.id
            CROSS JOIN LATERAL (SELECT p.plan::jsonb AS doc OFFSET 0) parsed
            CROSS JOIN LATERAL jsonb_array_elements(parsed.doc->'contexts') c
        )
        SQL;

    public function countOpen(string $target, ?int $actor): int
    {
        [$sql, $params] = $this->tasks($target, $actor);

        return (int) $this->query($sql.' SELECT count(*) FROM tasks'.self::OPEN, $params)->fetchColumn();
    }

    /** Share the review and publication rows across tabs. Only tasks are actor-specific. */
    public function tabCounts(string $target, ?int $actor): array
    {
        [$sql, $params] = $this->tasks($target, $actor, forWorkQueue: true);

        $counts = $this->readWithoutJit($sql.', progressed AS MATERIALIZED (
                SELECT revision FROM pending UNION SELECT revision FROM approved
            )
            SELECT (SELECT count(*) FROM tasks'.self::OPEN.') AS "in-progress",
                (SELECT count(DISTINCT n.key_id)'.GenerationEditor::TRANSLATION_TASKS.') AS translations,
                (SELECT count(*) FROM pending) AS review,
                (SELECT count(*) FROM approved a WHERE '.ReviewWorklist::UNPUBLISHED_FROM_CONTEXTS.') AS publication,
                (SELECT count(*) FROM current_publications) AS published', $params);

        return array_map('intval', $counts[0]);
    }

    private function readWithoutJit(string $sql, array $params): array
    {
        // Limit SET LOCAL to the counter or page query, including when the caller owns the transaction.
        $savepoint = $this->db->inTransaction() ? 'tw_work_'.bin2hex(random_bytes(8)) : null;
        if ($savepoint !== null) {
            $this->db->exec('SAVEPOINT '.$savepoint);
        } else {
            $this->db->beginTransaction();
        }

        try {
            $this->db->exec('SET LOCAL jit=off');

            return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
        } finally {
            // Releasing a savepoint alone would leave JIT disabled in the caller's transaction.
            if ($savepoint !== null) {
                $this->db->exec('ROLLBACK TO SAVEPOINT '.$savepoint);
                $this->db->exec('RELEASE SAVEPOINT '.$savepoint);
            } else {
                $this->db->rollBack();
            }
        }
    }

    public function migratingSourceKeys(array $sourceKeys, string $target): array
    {
        if ($sourceKeys === []) {
            return [];
        }

        [$sql, $params] = $this->tasks($target, null, migrationSourceKeys: $sourceKeys);

        return $this->query($sql.' SELECT DISTINCT c.source_key
            FROM tasks JOIN migration_candidates c USING (key_id)'.self::OPEN."
            AND c.source_key <> CASE WHEN namespace='' THEN full_name ELSE namespace||'::'||full_name END",
            $params)->fetchAll(PDO::FETCH_COLUMN);
    }

    public function tasksForFindings(array $findingIds, string $target): array
    {
        if (! $findingIds) {
            return [];
        }
        [$sql, $params] = $this->tasks($target, null, findingIds: $findingIds);

        return array_column($this->query($sql.' SELECT * FROM tasks', $params)->fetchAll(PDO::FETCH_ASSOC), null, 'key_id');
    }

    public function findingIds(array $findingIds, string $target): array
    {
        if ($findingIds === []) {
            return [];
        }

        [$sql, $params] = $this->tasks($target, null, findingIds: $findingIds);

        return $this->query($sql.' SELECT DISTINCT active.id FROM active
            JOIN requested_findings ON requested_findings.id=active.id
            WHERE active.key_id IN (SELECT key_id FROM tasks'.self::OPEN.')
            ORDER BY active.id', $params)->fetchAll(PDO::FETCH_COLUMN);
    }

    public function page(string $target, ?int $actor, string $search, int $page, int $perPage = 25, bool $caseSensitive = false, bool $wholeWord = false, string $findingId = '', string $keyId = ''): LengthAwarePaginator
    {
        return $this->lists($target, $actor, $search, $page, $perPage, $caseSensitive, $wholeWord, $findingId, $keyId)['page'];
    }

    /** @return array{page: LengthAwarePaginator, recent: array} */
    public function lists(string $target, ?int $actor, string $search, int $page, int $perPage = 25, bool $caseSensitive = false, bool $wholeWord = false, string $findingId = '', string $keyId = '', bool $includeRecent = false): array
    {
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        $keyId = trim($keyId);
        $includeRecent = $includeRecent && $actor !== null;
        if ($keyId !== '' && (! ctype_digit($keyId) || strlen($keyId) > 18)) {
            return [
                'page' => new LengthAwarePaginator([], 0, $perPage, 1, ['pageName' => 'workPage']),
                'recent' => $includeRecent ? $this->recent($target, $actor) : [],
            ];
        }
        [$sql, $params] = $this->tasks($target, $actor, $includeRecent || $keyId === '' ? null : (int) $keyId, forWorkQueue: true);
        $where = self::OPEN;
        // A key filter belongs only to the page when the overview shares the tasks CTE.
        if ($includeRecent && $keyId !== '') {
            $where .= ' AND tasks.key_id=?';
            $params[] = (int) $keyId;
        }
        if (trim($search) !== '') {
            [$operator, $pattern] = FindingSearch::condition($search, $caseSensitive, $wholeWord);
            $where .= " AND (full_name {$operator} ? OR EXISTS (
                SELECT 1 FROM translation_workbench_key_findings search_link
                JOIN translation_workbench_findings search_finding ON search_finding.id=search_link.finding_id
                JOIN translation_workbench_source_files search_file ON search_file.id=search_finding.source_file_id
                WHERE search_link.key_id=tasks.key_id AND search_file.path {$operator} ?))";
            array_push($params, $pattern, $pattern);
        }
        $findingId = trim($findingId);
        if ($findingId !== '') {
            if (! ctype_digit($findingId) || strlen($findingId) > 18) {
                $where .= ' AND FALSE';
            } else {
                $where .= ' AND EXISTS (
                    SELECT 1 FROM translation_workbench_key_findings id_link
                    WHERE id_link.key_id=tasks.key_id AND id_link.finding_id=?)';
                $params[] = $findingId;
            }
        }
        $sql .= ', filtered AS MATERIALIZED (SELECT * FROM tasks'.$where.')
            (SELECT filtered.*, count(*) OVER () AS filtered_total FROM filtered
            ORDER BY occurred_at DESC,event_id DESC,key_id DESC LIMIT ?
            OFFSET (SELECT LEAST(?::bigint, GREATEST(count(*) - 1, 0) / ?) * ? FROM filtered))';
        if ($includeRecent) {
            // NULL distinguishes overview rows even when the filtered page is empty.
            $sql .= ' UNION ALL (SELECT tasks.*, NULL AS filtered_total FROM tasks'.self::RECENT.')
                ORDER BY occurred_at DESC,event_id DESC,key_id DESC';
        }
        $result = $this->readWithoutJit($sql, [...$params, $perPage, max(1, $page) - 1, $perPage, $perPage]);
        $rows = $recent = [];
        $total = 0;
        foreach ($result as $row) {
            $count = $row['filtered_total'];
            unset($row['filtered_total']);
            if ($count === null) {
                $recent[] = $row;
            } else {
                $total = (int) $count;
                $rows[] = $row;
            }
        }
        $page = max(1, min($page, (int) ceil($total / $perPage)));

        return [
            'page' => new LengthAwarePaginator($rows, $total, $perPage, $page, ['pageName' => 'workPage']),
            'recent' => $recent,
        ];
    }

    private const RECENT = ' ORDER BY occurred_at DESC,event_id DESC,key_id DESC LIMIT 5';

    public function recent(string $target, int $actor): array
    {
        [$sql, $params] = $this->tasks($target, $actor);

        return $this->query($sql.' SELECT * FROM tasks'.self::RECENT, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $key, string $target): ?array
    {
        [$sql, $params] = $this->tasks($target, null, $key);
        $row = $this->query($sql.' SELECT * FROM tasks', $params)->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function tasksForKeys(array $keys, string $target): array
    {
        if (! $keys) {
            return [];
        }
        [$sql, $params] = $this->tasks($target, null, array_values($keys));

        return array_column($this->query($sql.' SELECT * FROM tasks', $params)->fetchAll(PDO::FETCH_ASSOC), null, 'key_id');
    }

    private function tasks(string $target, ?int $actor, int|array|null $key = null, array $migrationSourceKeys = [], array $findingIds = [], bool $forWorkQueue = false): array
    {
        $params = [$target, $actor];
        $keyInput = $migrationCandidates = $requestedFindings = $lastWorkFilter = $reviewFilter = '';
        if (is_array($key)) {
            $params[] = json_encode($key, JSON_THROW_ON_ERROR);
            $keyInput = ', ?::jsonb AS requested_keys';
            $keys = 'SELECT jsonb_array_elements_text(requested_keys)::bigint FROM input';
            $lastWorkFilter = " WHERE key_id IN ($keys)";
            $reviewFilter = " AND s.key_id IN ($keys)";
        } elseif ($key !== null) {
            $params[] = $key;
            $keyInput = ', ?::bigint AS requested_key';
            $lastWorkFilter = ' WHERE key_id=(SELECT requested_key FROM input)';
            $reviewFilter = ' AND s.key_id=(SELECT requested_key FROM input)';
        }
        if ($migrationSourceKeys !== []) {
            $params[] = json_encode($migrationSourceKeys, JSON_THROW_ON_ERROR);
            $migrationCandidates = <<<'SQL'
                , migration_candidates AS (
                    SELECT DISTINCT f.raw_source_code_literal AS source_key, l.key_id
                    FROM translation_workbench_findings f
                    JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
                    WHERE f.status='active'
                        AND f.raw_source_code_literal IN (SELECT jsonb_array_elements_text(?::jsonb))
                )
                SQL;
            $lastWorkFilter = ' WHERE key_id IN (SELECT key_id FROM migration_candidates)';
        }
        if ($findingIds !== []) {
            $params[] = json_encode($findingIds, JSON_THROW_ON_ERROR);
            $requestedFindings = <<<'SQL'
                , requested_findings AS (
                    SELECT value::bigint AS id FROM jsonb_array_elements_text(?::jsonb)
                ), requested_keys AS (
                    SELECT DISTINCT l.key_id FROM requested_findings f
                    JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
                )
                SQL;
            $lastWorkFilter = ' WHERE key_id IN (SELECT key_id FROM requested_keys)';
            $reviewFilter = ' AND s.key_id IN (SELECT key_id FROM requested_keys)';
        }
        $publicationKeys = match (true) {
            ! $forWorkQueue => self::WORK_PUBLICATIONS,
            WorkingGenerationSchema::hasPublicationActors($this->db)
                && WorkingGenerationSchema::hasPublicationContexts($this->db) => self::PROJECTED_PUBLICATIONS,
            default => self::SHARED_PUBLICATIONS,
        };
        $currentPublications = $forWorkQueue ? PublishedWorklist::CURRENT_FROM_CONTEXTS : PublishedWorklist::CURRENT_PUBLICATIONS;
        $indexedReviews = $forWorkQueue && WorkingGenerationSchema::hasScanMovements($this->db);
        $pending = $indexedReviews ? ReviewWorklist::INDEXED_PENDING : ReviewWorklist::PENDING;
        $approved = match (true) {
            $indexedReviews => ReviewWorklist::INDEXED_APPROVED_FOR_WORKFLOW,
            $forWorkQueue => ReviewWorklist::APPROVED_FOR_WORKFLOW,
            default => ReviewWorklist::APPROVED,
        };
        $scanned = WorkingGenerationSchema::hasFindingConfirmations($this->db)
            ? 'EXISTS (SELECT 1 FROM translation_workbench_finding_confirmations c WHERE c.finding_id=f.id)'
            : <<<'SQL'
                EXISTS (SELECT 1 FROM translation_workbench_scan_findings sf
                    JOIN translation_workbench_scan_runs sr ON sr.id=sf.scan_run_id AND sr.status='completed'
                    JOIN translation_workbench_operations op ON op.id=sr.id
                        AND op.kind IN ('complete_rescan','automatic_source_confirmation')
                    WHERE sf.finding_id=f.id)
                SQL;
        $preparedSource = $this->preparedSource($forWorkQueue && WorkingGenerationSchema::hasPreparedReplacements($this->db));
        $sql = <<<'SQL'
            WITH input AS (SELECT ?::text AS target, ?::bigint AS actor
            SQL.$keyInput.<<<'SQL'
            )
            SQL.$migrationCandidates.$requestedFindings.<<<'SQL'
            , manual AS (
                SELECT e.* FROM translation_workbench_events e
                WHERE e.actor_id IS NOT NULL AND e.event_type IN (
                    'key_assigned','key_created_and_assigned','value_changed','revision_submitted',
                    'revision_approved','revision_approval_revoked','revisions_published',
                    'publication_closed_without_writing','source_movement_reconciled',
                    'source_rewrite_reconciled','source_removal_confirmed', 'duplicate_source_capture_archived','source_replacement_closed'
                )
                AND ((SELECT actor FROM input) IS NULL OR e.actor_id=(SELECT actor FROM input))
            ), wanted_runs AS (
                SELECT operation_id AS id FROM manual
                UNION
                SELECT id FROM translation_workbench_operations WHERE kind='publication_prepare'
            ),
            SQL.$publicationKeys.$preparedSource.<<<'SQL'
            , event_keys AS (
                SELECT e.id,e.occurred_at,e.actor_id,(e.details->>'key')::bigint AS key_id FROM manual e
                    WHERE e.details->>'key' ~ '^[0-9]+$'
                UNION
                SELECT e.id,e.occurred_at,e.actor_id,s.key_id FROM manual e
                    JOIN translation_workbench_value_revisions r ON r.id::text=e.details->>'revision'
                    JOIN translation_workbench_value_slots s ON s.id=r.slot_id
                UNION
                SELECT e.id,e.occurred_at,e.actor_id,p.key_id::bigint FROM manual e
                    JOIN publication_keys p ON p.id=e.operation_id
                UNION
                SELECT 0::bigint,o.completed_at,p.actor::bigint,p.key_id::bigint
                    FROM translation_workbench_operations o
                    JOIN publication_keys p ON p.id=o.id
                    WHERE o.kind='publication_prepare'
                        AND ((SELECT actor FROM input) IS NULL OR p.actor=(SELECT actor::text FROM input))
                UNION
                SELECT 0::bigint,o.completed_at,o.actor::bigint,o.key_id::bigint
                    FROM prepared_source o
                    WHERE o.key_id IS NOT NULL
                        AND ((SELECT actor FROM input) IS NULL OR o.actor=(SELECT actor::text FROM input))
            ), last_work AS (
                SELECT DISTINCT ON (key_id) key_id,id AS event_id,occurred_at,actor_id
                FROM event_keys
            SQL.$lastWorkFilter.<<<'SQL'

                ORDER BY key_id,occurred_at DESC,id DESC
            ), active AS MATERIALIZED (
                SELECT l.key_id,f.id,f.raw_source_code_literal,
                    (f.raw_source_code_literal IS NOT DISTINCT FROM
                        CASE WHEN n.namespace='' THEN n.full_name ELSE n.namespace||'::'||n.full_name END) AS source_set,
            SQL.' '.$scanned.<<<'SQL'
                     AS scanned
                FROM translation_workbench_key_findings l
                JOIN last_work w ON w.key_id=l.key_id
                JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
                JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
                WHERE l.valid_to IS NULL
            ), usages AS (
                SELECT key_id,count(*) AS finding_count,
                    (array_agg(id ORDER BY source_set,scanned,id))[1] AS finding_id,
                    count(*) FILTER (WHERE NOT source_set) AS source_pending,
                    count(*) FILTER (WHERE NOT scanned) AS scan_pending
                FROM active GROUP BY key_id
            ), current_publications AS (
                SELECT key_id,locale,revision,working_state FROM (
            SQL.$currentPublications.<<<'SQL'
                ) destinations
            ), pending AS (
            SQL.$pending.$reviewFilter.'), approved AS ('.$approved.$reviewFilter.<<<'SQL'
            ), languages AS (
                SELECT key_id,'en' AS locale FROM last_work
                UNION SELECT key_id,(SELECT target FROM input) FROM last_work
                UNION SELECT s.key_id,s.locale FROM translation_workbench_value_slots s JOIN last_work w USING(key_id) WHERE s.kind='scalar'
                UNION SELECT e.key_id,e.locale FROM published_value_evidence e JOIN last_work w USING(key_id) WHERE e.state='linked'
            ), language_states AS (
                SELECT wanted.key_id,wanted.locale,
                    CASE WHEN a.revision IS NOT NULL AND pub.revision IS NOT NULL THEN 4
                         WHEN a.revision IS NOT NULL THEN 3
                         WHEN p.revision IS NOT NULL THEN 2
                         WHEN s.current_revision_id IS NULL AND EXISTS (
                             SELECT 1 FROM published_value_evidence e WHERE e.key_id=wanted.key_id
                             AND e.locale=wanted.locale AND e.state='linked' AND e.full_name=n.full_name AND n.namespace=''
                         ) THEN 4 ELSE 1 END AS stage
                FROM languages wanted
                JOIN translation_workbench_key_names n ON n.key_id=wanted.key_id AND n.valid_to IS NULL
                LEFT JOIN translation_workbench_value_slots s ON s.key_id=wanted.key_id AND s.locale=wanted.locale AND s.kind='scalar'
                LEFT JOIN pending p ON p.revision=s.current_revision_id
                LEFT JOIN approved a ON a.revision=s.current_revision_id
                LEFT JOIN current_publications pub ON pub.key_id=wanted.key_id AND pub.locale=wanted.locale AND pub.working_state=0
            ), progress AS (
                SELECT key_id,min(stage) AS stage,string_agg(DISTINCT locale,', ' ORDER BY locale) AS locales
                FROM language_states GROUP BY key_id
            ), open_source_runs AS MATERIALIZED (
                SELECT DISTINCT ON (o.key_id) o.key_id,o.run
                FROM prepared_source o
                WHERE NOT EXISTS (SELECT 1 FROM translation_workbench_operations done WHERE done.id=o.finish::uuid)
                ORDER BY o.key_id,o.completed_at DESC
            ), tasks AS (
                SELECT w.*,n.namespace,n.full_name,COALESCE(u.finding_count,0) AS finding_count,
                    COALESCE(u.finding_id,(SELECT l.finding_id FROM translation_workbench_key_findings l WHERE l.key_id=w.key_id ORDER BY l.id DESC LIMIT 1)) AS finding_id,
                    COALESCE(u.source_pending,0) AS source_pending,COALESCE(u.scan_pending,0) AS scan_pending,
                    p.locales,
                    (SELECT run FROM open_source_runs WHERE key_id=w.key_id::text) AS open_source,
                    (SELECT run.id FROM translation_workbench_publication_runs run
                        WHERE run.state IN ('prepared','writing','interrupted')
                        AND EXISTS (SELECT 1 FROM jsonb_array_elements(run.plan::jsonb->'contexts') c
                            WHERE c->'context'->>'key_id'=w.key_id::text)
                        ORDER BY run.id LIMIT 1) AS open_publication,
                    CASE WHEN u.finding_count IS NULL THEN 'archived'
                         WHEN p.stage=1 THEN 'translations'
                         WHEN p.stage=2 THEN 'review'
                         WHEN p.stage=3 THEN 'publication'
                         WHEN u.source_pending>0 THEN 'source'
                         WHEN u.scan_pending>0 THEN 'scan'
                         ELSE 'complete' END AS step
                FROM last_work w
                JOIN translation_workbench_key_names n ON n.key_id=w.key_id AND n.valid_to IS NULL
                LEFT JOIN usages u ON u.key_id=w.key_id
                LEFT JOIN progress p ON p.key_id=w.key_id
            )
            SQL;

        return [$sql, $params];
    }

    /** Only event_keys filters by actor. An open run applies to every user of the key. */
    private function preparedSource(bool $projected): string
    {
        $verified = $projected ? <<<'SQL'
            , verified_replacements AS MATERIALIZED (
                SELECT id,actor,key_id,run,finish FROM translation_workbench_prepared_replacements
                WHERE checksum=sha256(convert_to(jsonb_build_array(id,actor,key_id,run,finish)::text,'UTF8'))
            )
            SQL : '';
        $known = $projected ? <<<'SQL'
                SELECT o.completed_at,v.actor,v.key_id,v.run,v.finish
                FROM translation_workbench_operations o
                JOIN verified_replacements v ON v.id=o.id
                WHERE o.kind='source_replacement_prepared'
                UNION ALL
            SQL : '';
        $missing = $projected ? ' AND NOT EXISTS (SELECT 1 FROM verified_replacements v WHERE v.id=o.id)' : '';

        return $verified.<<<SQL
            , prepared_source AS MATERIALIZED (
                $known
                SELECT o.completed_at,r.doc->>'actor' AS actor,r.doc->'preview'->>'key_id' AS key_id,
                    COALESCE(r.doc->>'batch',o.id::text) AS run,r.doc->>'finish' AS finish
                FROM translation_workbench_operations o
                -- OFFSET 0 prevents repeated decompression of the same receipt.
                CROSS JOIN LATERAL (SELECT o.result #> '{}' AS doc OFFSET 0) r
                WHERE o.kind='source_replacement_prepared'$missing
            )
            SQL;
    }

    private function query(string $sql, array $params): \PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}
