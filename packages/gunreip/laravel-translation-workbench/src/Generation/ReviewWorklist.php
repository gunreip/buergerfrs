<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;

/** Explicit submissions are history events tied to the exact saved review context. */
final class ReviewWorklist
{
    public function __construct(private PDO $db) {}

    // A changed value, key name, source link or later review decision invalidates a submission.
    private const SUBMISSION_PREFIX = <<<'SQL'
        SELECT r.id AS revision, s.key_id, s.locale, n.namespace, n.full_name,
            e.id AS submission, e.actor_id, e.occurred_at
        FROM translation_workbench_value_slots s
        JOIN translation_workbench_value_revisions r ON r.id=s.current_revision_id
        JOIN translation_workbench_key_names n ON n.key_id=s.key_id AND n.valid_to IS NULL
        JOIN LATERAL (
            SELECT * FROM translation_workbench_events
            WHERE event_type='revision_submitted' AND details->>'revision'=r.id::text
            ORDER BY id DESC LIMIT 1
        ) e ON true
        JOIN LATERAL (SELECT e.details->'context'->'usages' AS review_usages, s.key_id AS review_key) usage_inputs ON true
        WHERE s.kind='scalar'
            AND e.details->'context'->>'key_name_id'=n.id::text
        SQL.' AND ';

    private const SUBMISSION_MATCH = <<<'SQL'
             = (
                SELECT COALESCE(jsonb_agg(jsonb_build_object('link',l.id,'finding',f.id) ORDER BY l.id),'[]'::jsonb)
                FROM translation_workbench_key_findings l
                JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
                WHERE l.key_id=s.key_id AND l.valid_to IS NULL
            )
            AND jsonb_array_length(e.details->'context'->'usages')>0
        SQL;

    public const CURRENT_SUBMISSIONS = self::SUBMISSION_PREFIX.ReviewUsageContinuity::RESOLVED.self::SUBMISSION_MATCH;

    private const UNDECIDED = <<<'SQL'
            AND NOT EXISTS (
                SELECT 1 FROM translation_workbench_events d
                WHERE d.id>e.id AND d.details->>'revision'=r.id::text
                    AND d.event_type IN ('revision_approved','revision_approval_revoked')
            )
        SQL;

    public const PENDING = self::CURRENT_SUBMISSIONS.self::UNDECIDED;

    public const INDEXED_PENDING = self::SUBMISSION_PREFIX.ReviewUsageContinuity::INDEXED_RESOLVED.self::SUBMISSION_MATCH.self::UNDECIDED;

    private const LATEST_REVIEW = <<<'SQL'
        JOIN translation_workbench_value_revisions r ON r.id=s.current_revision_id
        JOIN translation_workbench_key_names n ON n.key_id=s.key_id AND n.valid_to IS NULL
        JOIN LATERAL (SELECT * FROM translation_workbench_reviews WHERE revision_id=r.id ORDER BY id DESC LIMIT 1) d ON true
        SQL;

    private const CURRENT_APPROVAL = <<<'SQL'
        WHERE s.kind='scalar' AND d.decision='approved'
            AND d.context_snapshot->>'key_name_id'=n.id::text
        SQL;

    private const PUBLISHED_REVISIONS = <<<'SQL'
        (SELECT revision FROM (
        SQL.PublishedWorklist::CURRENT_PUBLICATIONS.<<<'SQL'
            ) published WHERE working_state=0)
        SQL;

    // RESOLVED only returns active links of this key and requires continuity for
    // every reviewed usage. Only a current publication can cover additional links.
    private const APPROVAL_PREFIX = <<<'SQL'
        SELECT r.id AS revision,s.key_id,s.locale,n.namespace,n.full_name,
            NULL::bigint AS submission,d.actor_id,NULL::timestamptz AS occurred_at
        FROM translation_workbench_value_slots s
        SQL."\n".self::LATEST_REVIEW."\n".<<<'SQL'
        JOIN LATERAL (SELECT d.context_snapshot->'usages' AS review_usages, s.key_id AS review_key) usage_inputs ON true
        JOIN LATERAL (SELECT
        SQL;

    private const APPROVAL_MATCH = <<<'SQL'
            AS resolved OFFSET 0) continuity ON true
        SQL."\n".self::CURRENT_APPROVAL."\n".<<<'SQL'
            AND continuity.resolved IS NOT NULL
            AND (continuity.resolved = (
                SELECT COALESCE(jsonb_agg(jsonb_build_object('link',l.id,'finding',f.id) ORDER BY l.id),'[]'::jsonb)
                FROM translation_workbench_key_findings l
                JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
                WHERE l.key_id=s.key_id AND l.valid_to IS NULL
            ) OR r.id IN
        SQL;

    private const APPROVAL_QUERY = self::APPROVAL_PREFIX.ReviewUsageContinuity::RESOLVED.self::APPROVAL_MATCH;

    private const INDEXED_APPROVAL_QUERY = self::APPROVAL_PREFIX.ReviewUsageContinuity::INDEXED_RESOLVED.self::APPROVAL_MATCH;

    public const INDEXED_APPROVED = self::INDEXED_APPROVAL_QUERY.self::PUBLISHED_REVISIONS.')';

    public const APPROVED = self::APPROVAL_QUERY.self::PUBLISHED_REVISIONS.')';

    // Workflow states and tab counts share the current_publications CTE with their locale summary.
    private const CURRENT_REVISIONS = '(SELECT revision FROM current_publications WHERE working_state=0)';

    public const INDEXED_APPROVED_FOR_WORKFLOW = self::INDEXED_APPROVAL_QUERY.self::CURRENT_REVISIONS.')';

    public const APPROVED_FOR_WORKFLOW = self::APPROVAL_QUERY.self::CURRENT_REVISIONS.')';

    // wanted limits keys only. A review covers all active links, including
    // siblings outside the search. Locales may share a walk, never a decision.
    // Join the selected keys to scalar slots once before looking up the latest review.
    private const FINDING_REVIEWS = <<<'SQL'
        WITH active_links AS MATERIALIZED (
            SELECT l.key_id, jsonb_agg(jsonb_build_object('link',l.id,'finding',f.id) ORDER BY l.id) AS usages
            FROM translation_workbench_key_findings l
            JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
            WHERE l.valid_to IS NULL AND l.key_id IN (SELECT key_id FROM wanted)
            GROUP BY l.key_id
        ), linked_slots AS MATERIALIZED (
            SELECT s.key_id, s.current_revision_id, s.kind
            FROM active_links al
            JOIN translation_workbench_value_slots s ON s.key_id=al.key_id
            WHERE s.kind='scalar'
        ), reviews AS MATERIALIZED (
            SELECT r.id AS revision, s.key_id AS review_key, d.context_snapshot->'usages' AS review_usages
            FROM linked_slots s
        SQL."\n".self::LATEST_REVIEW."\n".self::CURRENT_APPROVAL."\n".<<<'SQL'
        ), resolved AS MATERIALIZED (
            SELECT review_key, review_usages,
        SQL;

    private const FINDING_APPROVALS = <<<'SQL'
                AS links
            FROM (SELECT DISTINCT review_key, review_usages FROM reviews) inputs
        )
        SELECT r.revision FROM reviews r JOIN resolved c USING (review_key,review_usages)
        JOIN active_links al ON al.key_id=r.review_key
        WHERE c.links IS NOT NULL AND (c.links=al.usages OR r.revision IN
        SQL.self::CURRENT_REVISIONS.')';

    public const APPROVED_FOR_FINDINGS = self::FINDING_REVIEWS.ReviewUsageContinuity::RESOLVED.self::FINDING_APPROVALS;

    public const INDEXED_APPROVED_FOR_FINDINGS = self::FINDING_REVIEWS.ReviewUsageContinuity::INDEXED_RESOLVED.self::FINDING_APPROVALS;

    public const INDEXED_PROGRESSED = self::INDEXED_PENDING.' UNION '.self::INDEXED_APPROVED;

    public const PROGRESSED = self::PENDING.' UNION '.self::APPROVED;

    /** Pending and approved revisions used by both the translation list and its queue count. */
    public static function progressed(bool $indexed, bool $hasPublicationContexts): string
    {
        if (! $hasPublicationContexts) {
            return $indexed ? self::INDEXED_PROGRESSED : self::PROGRESSED;
        }

        $pending = $indexed ? self::INDEXED_PENDING : self::PENDING;
        $approved = $indexed ? self::INDEXED_APPROVED_FOR_WORKFLOW : self::APPROVED_FOR_WORKFLOW;

        return 'WITH current_publications AS ('.PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS.') '
            .$pending.' UNION '.$approved;
    }

    public const PUBLICATION_PENDING = 'SELECT a.* FROM ('.self::APPROVED.') a WHERE '.self::UNPUBLISHED;

    private const MATCHING_PUBLICATION = <<<'SQL'
        WHERE p.state='complete'
            AND c->>'revision_id'=a.revision::text
            AND c->>'full_name'=a.full_name
            AND c->>'namespace'=a.namespace
        SQL;

    public const UNPUBLISHED = <<<'SQL'
        NOT EXISTS (
            SELECT 1 FROM translation_workbench_publication_runs p
            CROSS JOIN LATERAL jsonb_array_elements(p.plan::jsonb->'contexts') item
            CROSS JOIN LATERAL (SELECT item->'context' AS c) context

        SQL.self::MATCHING_PUBLICATION.')';

    public const UNPUBLISHED_FROM_CONTEXTS = 'NOT EXISTS (SELECT 1 FROM publication_contexts p '.self::MATCHING_PUBLICATION.')';

    public const PUBLICATION_SORTS = ['revision' => 'revision', 'key' => 'key_id', 'language' => 'locale'];

    public function publicationPage(string $search, int $page, int $perPage = 25, string $keyId = '', string $locale = '', string $sort = 'revision', string $direction = 'asc', bool $caseSensitive = false, bool $wholeWord = false): LengthAwarePaginator
    {
        if (! isset(self::PUBLICATION_SORTS[$sort]) || ! in_array($direction, ['asc', 'desc'], true)) {
            throw new RuntimeException('Invalid publication sort.');
        }
        $order = self::PUBLICATION_SORTS[$sort].' '.$direction.', revision '.$direction;

        return $this->workPage(self::PUBLICATION_PENDING, 'publicationPage', $search, $page, $perPage, $order, $keyId, $locale, $caseSensitive, $wholeWord);
    }

    public function inspectPublication(int $revision): array
    {
        if (! $this->query('SELECT 1 FROM ('.self::PUBLICATION_PENDING.') p WHERE revision=?', [$revision])->fetchColumn()) {
            throw new RuntimeException('This revision is no longer waiting for publication.');
        }

        return RevisionReviewContext::snapshot($this->db, $revision);
    }

    public function submit(array $expected, int $actor, string $reason = 'Submitted saved revision for review.'): array
    {
        if ($actor < 1 || $expected === []) {
            throw new RuntimeException('Saved revisions and an actor are required.');
        }
        $operation = (string) Str::uuid();

        return (new BaselineOperation($this->db))->run($operation, 'submit_revisions', [$expected, $actor, $reason], function () use ($operation, $expected, $actor, $reason) {
            $submitted = [];
            foreach ($expected as $revision => $fingerprint) {
                $key = $this->query('SELECT s.key_id FROM translation_workbench_value_revisions r JOIN translation_workbench_value_slots s ON s.id=r.slot_id WHERE r.id=?', [$revision])->fetchColumn();
                if ($key === false) {
                    throw new RuntimeException('Unknown revision');
                }
                $this->query('SELECT id FROM translation_workbench_keys WHERE id=? FOR UPDATE', [$key]);
                $snapshot = RevisionReviewContext::snapshot($this->db, (int) $revision);
                if (! hash_equals($snapshot['fingerprint'], $fingerprint)
                    || (int) $snapshot['context']['current_revision_id'] !== (int) $revision
                    || $snapshot['context']['usages'] === []) {
                    throw new RuntimeException('Review context changed');
                }
                if ((new BaselineRevisionReviewer($this->db))->approvalIsCurrent((int) $revision)) {
                    continue;
                }
                if ($this->query('SELECT 1 FROM ('.self::PENDING.') p WHERE revision=?', [$revision])->fetchColumn()) {
                    continue;
                }
                $this->query('INSERT INTO translation_workbench_events(operation_id,event_index,event_type,actor_id,reason,details) VALUES (?,?,?,?,?,?::jsonb)',
                    [$operation, count($submitted), 'revision_submitted', $actor, $reason,
                        json_encode(['revision' => (int) $revision, 'context' => $snapshot['context']], JSON_THROW_ON_ERROR)]);
                $submitted[] = (int) $revision;
            }

            return ['submitted' => $submitted];
        });
    }

    public const SORTS = ['key' => 'key_id', 'language' => 'locale', 'submitted' => 'occurred_at'];

    public function page(string $search, int $page, int $perPage = 25, string $sort = 'submitted', string $direction = 'asc', string $keyId = '', string $locale = '', bool $caseSensitive = false, bool $wholeWord = false): LengthAwarePaginator
    {
        if (! isset(self::SORTS[$sort]) || ! in_array($direction, ['asc', 'desc'], true)) {
            throw new RuntimeException('Invalid review sort.');
        }
        $order = self::SORTS[$sort].' '.$direction.' NULLS LAST, submission '.$direction.', revision '.$direction;

        return $this->workPage(self::PENDING, 'reviewPage', $search, $page, $perPage, $order, $keyId, $locale, $caseSensitive, $wholeWord);
    }

    private function workPage(string $query, string $pageName, string $search, int $page, int $perPage, string $order = 'submission ASC NULLS LAST, revision ASC', string $keyId = '', string $locale = '', bool $caseSensitive = false, bool $wholeWord = false): LengthAwarePaginator
    {
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        [$condition, $params] = TranslationTaskFilter::build($search, $keyId, $locale, caseSensitive: $caseSensitive, wholeWord: $wholeWord);
        $where = $condition === '' ? '' : ' WHERE '.$condition;
        // Resolve review eligibility once. The count also clamps requests beyond the last page.
        $sql = 'WITH eligible AS MATERIALIZED (SELECT * FROM ('.$query.') p'.$where.'),
            totals AS (SELECT count(*) AS total FROM eligible)
            SELECT page.*, totals.total AS filtered_total,
                (SELECT count(DISTINCT l.finding_id) FROM translation_workbench_key_findings l
                    JOIN translation_workbench_findings f ON f.id=l.finding_id
                    WHERE l.key_id=page.key_id AND l.valid_to IS NULL AND f.status=\'active\') AS active_findings_count
            FROM (SELECT * FROM eligible ORDER BY '.$order.' LIMIT ?
                OFFSET (SELECT LEAST(?::bigint, GREATEST(total - 1, 0) / ?) * ? FROM totals)) page
            CROSS JOIN totals ORDER BY '.$order;
        $rows = $this->query($sql, [...$params, $perPage, max(1, $page) - 1, $perPage, $perPage])->fetchAll(PDO::FETCH_ASSOC);
        $total = (int) ($rows[0]['filtered_total'] ?? 0);
        $page = max(1, min($page, (int) ceil($total / $perPage)));
        foreach ($rows as &$row) {
            unset($row['filtered_total']);
        }
        unset($row);

        return new LengthAwarePaginator($rows, $total, $perPage, $page, ['pageName' => $pageName]);
    }

    public function inspect(int $revision): array
    {
        if (! $this->query('SELECT 1 FROM ('.self::PENDING.') p WHERE revision=?', [$revision])->fetchColumn()) {
            throw new RuntimeException('This revision is no longer waiting for review.');
        }

        return RevisionReviewContext::snapshot($this->db, $revision);
    }

    public function decide(int $revision, string $fingerprint, bool $approve, int $actor, string $reason, ?string $reasonLocale = null): array
    {
        $this->inspect($revision);

        return (new BaselineRevisionReviewer($this->db))->decide((string) Str::uuid(), $revision, $fingerprint, $approve, $actor, $reason, $reasonLocale);
    }

    /** Apply the displayed batch atomically; stale submissions invalidate the entire batch. */
    public function decideMany(array $revisions, bool $approve, int $actor, string $reason, ?string $reasonLocale = null): array
    {
        if ($revisions === []) {
            throw new RuntimeException('Select at least one saved revision.');
        }
        ksort($revisions, SORT_NUMERIC);

        return (new BaselineOperation($this->db))->run((string) Str::uuid(), 'review_worklist_batch', [$revisions, $approve, $actor, $reason, $reasonLocale], function () use ($revisions, $approve, $actor, $reason, $reasonLocale) {
            $marks = implode(',', array_fill(0, count($revisions), '?'));
            $keys = $this->query("SELECT DISTINCT s.key_id FROM translation_workbench_value_revisions r JOIN translation_workbench_value_slots s ON s.id=r.slot_id WHERE r.id IN ($marks) ORDER BY s.key_id", array_keys($revisions))->fetchAll(PDO::FETCH_COLUMN);
            foreach ($keys as $key) {
                $this->query('SELECT id FROM translation_workbench_keys WHERE id=? FOR UPDATE', [$key]);
            }
            foreach ($revisions as $revision => $fingerprint) {
                $this->inspect((int) $revision);
            }

            return (new BaselineRevisionReviewer($this->db))->decideMany((string) Str::uuid(), $revisions, $approve, $actor, $reason, $reasonLocale);
        });
    }

    private function query(string $sql, array $params = []): \PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}
