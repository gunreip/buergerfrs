<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Closure;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Gunreip\TranslationWorkbench\Support\GenerationCaseDecisions;
use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;

/** Repository for the new schema only. No legacy model or file-export writes. */
class GenerationEditor
{
    use AssignsLinkedCandidates;
    use ReadsFindingRows;

    public function __construct(private PDO $db, private ?string $sourceRoot = null, private ?string $languageRoot = null) {}

    public function inspectorFinding(string $path, int $line, int $column, string $hash): ?int
    {
        $rows = $this->query("SELECT f.id,s.path,f.source_line,f.source_column,f.raw_expression
            FROM translation_workbench_findings f JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            WHERE f.status='active' AND s.path=? AND f.source_line=? AND f.source_column=? LIMIT 2",
            [$path, $line, $column])->fetchAll(PDO::FETCH_ASSOC);

        if (count($rows) !== 1 || hash('sha256', $rows[0]['raw_expression']) !== $hash) {
            return null;
        }

        $check = (new SourceLocationSummary)->inspect($rows, $this->sourceRoot ?? base_path());

        return $check['required'] ? null : (int) $rows[0]['id'];
    }

    /** @return array{id: int, name: string, count: int}|null */
    public function inspectorAssignment(int $finding): ?array
    {
        $row = $this->query("SELECT l.key_id, n.namespace, n.full_name, count(*) AS active_count
            FROM translation_workbench_key_findings l
            JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
            JOIN translation_workbench_key_findings linked ON linked.key_id=l.key_id AND linked.valid_to IS NULL
            JOIN translation_workbench_findings f ON f.id=linked.finding_id AND f.status='active'
            WHERE l.finding_id=? AND l.valid_to IS NULL
            GROUP BY l.key_id, n.namespace, n.full_name", [$finding])->fetch(PDO::FETCH_ASSOC);

        return $row ? [
            'id' => (int) $row['key_id'],
            'name' => ($row['namespace'] ? $row['namespace'].'::' : '').$row['full_name'],
            'count' => (int) $row['active_count'],
        ] : null;
    }

    public function scanRequirementSummary(bool $refresh = false): array
    {
        $identity = $this->query('SELECT current_database() AS database, current_schema() AS schema')->fetch(PDO::FETCH_ASSOC);
        $latestScan = $this->latestCompletedScan();
        $version = $this->query("SELECT count(*) AS active, max(id) AS latest
            FROM translation_workbench_findings WHERE status='active'")->fetch(PDO::FETCH_ASSOC);
        $root = $this->sourceRoot ?? base_path();
        $key = 'tw-source-location-summary:'.hash('sha256', json_encode([$identity, $version, $latestScan, $root]));
        if ($refresh) {
            cache()->forget($key);
        }

        return cache()->remember($key, 30, function () use ($root, $latestScan) {
            // Only preserved findings need the saved inventory to verify their source.
            $snapshot = $latestScan ? $this->sourceLocationSnapshot($latestScan['id']) : [];

            $rows = $this->query("SELECT f.id, s.path, f.source_line, f.source_column, f.raw_expression
                FROM translation_workbench_findings f JOIN translation_workbench_source_files s ON s.id=f.source_file_id
                WHERE f.status='active' ORDER BY s.path, f.id");

            return (new SourceLocationSummary)->inspect($rows, $root, $snapshot);
        }) + ['last_scan_at' => $latestScan['completed_at'] ?? null, 'last_scan_id' => $latestScan['id'] ?? null];
    }

    public function hasSavedRegularScan(string $id, int $actor): bool
    {
        return (bool) $this->query("SELECT 1 FROM translation_workbench_operations o
            JOIN translation_workbench_scan_runs s ON s.id=o.id
            WHERE o.id=? AND o.kind='complete_rescan' AND o.completed_at IS NOT NULL
            AND s.status='completed' AND s.scope_snapshot->>'actor'=?",
            [$id, (string) $actor])->fetchColumn();
    }

    /**
     * Map active findings to the first ID with the same call. For a page or
     * selection only load its literals. Global filters need repeated calls only.
     */
    private function candidateGroups(?array $ids = null): array
    {
        $scope = $ids === null
            ? "WHERE status='active' GROUP BY COALESCE(raw_literal,suggested_literal) HAVING count(*)>1"
            : 'WHERE id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))';
        $query = $this->query("SELECT id,raw_expression,COALESCE(raw_literal,suggested_literal) AS literal
            FROM translation_workbench_findings
            WHERE status='active' AND trim(COALESCE(raw_literal,suggested_literal))<>''
                AND COALESCE(raw_literal,suggested_literal) IN (
                    SELECT COALESCE(raw_literal,suggested_literal) FROM translation_workbench_findings $scope
                ) ORDER BY id", $ids === null ? [] : [json_encode(array_values($ids), JSON_THROW_ON_ERROR)]);
        $first = $groups = [];
        while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
            $id = (int) $row['id'];
            $signature = CandidateExpression::signature($row['raw_expression'], $row['literal']);
            $leader = $first[$signature] ??= $id;
            if ($ids !== null || $leader !== $id) {
                $groups[$leader] = $leader;
                $groups[$id] = $leader;
            }
        }

        return $groups;
    }

    private function candidateIdsJson(int $reference): string
    {
        $groups = $this->candidateGroups([$reference]);

        return json_encode(array_keys($groups, $groups[$reference] ?? null, true), JSON_THROW_ON_ERROR);
    }

    public const FINDING_SORTS = [
        'id' => ['f.id'],
        'source' => ['s.path', 'f.source_line', 'f.source_column'],
        'expression' => ['f.raw_expression'],
        'suggested_key' => ['f.suggested_key'],
        'key' => ['n.full_name'],
    ];

    public function page(string $search, string $id, string $status, int $page, string $sort = 'id', string $direction = 'desc', int $perPage = 25, bool $unassignedOnly = false, bool $includeArchived = true, bool $caseSensitive = false, bool $wholeWord = false, string $target = 'en', bool $wholeLiteral = false, bool $exactFileKey = false, string $sourceArea = 'all'): LengthAwarePaginator
    {
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        if (! isset(self::FINDING_SORTS[$sort]) || ! in_array($direction, ['asc', 'desc'], true)) {
            throw new RuntimeException('Invalid findings sort.');
        }
        $columns = self::FINDING_SORTS[$sort];
        if ($sort !== 'id') {
            $columns[] = 'f.id';
        }
        $order = array_map(fn ($column) => $column.' '.$direction.' NULLS LAST', $columns);
        $orderBy = ' ORDER BY '.implode(', ', $order);
        // Test the join column so PostgreSQL can use an anti join for paginated results.
        $where = $unassignedOnly ? ['l.finding_id IS NULL'] : [];
        $parameters = [];
        if ($sourceArea !== 'all') {
            $where[] = FindingSourceArea::condition($sourceArea);
        }
        if (! in_array($status, ['all', 'all_compact'], true) || ! $includeArchived) {
            $where[] = 'f.status=?';
            $parameters[] = $status === 'obsolete' ? 'obsolete' : 'active';
        }
        if ($status === 'shared_candidates') {
            $where[] = 'f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))';
            $parameters[] = json_encode(array_keys($this->candidateGroups()), JSON_THROW_ON_ERROR);
            $where[] = "NOT EXISTS (
                SELECT 1 FROM translation_workbench_key_findings sibling
                JOIN translation_workbench_findings other ON other.id=sibling.finding_id AND other.status='active'
                WHERE sibling.key_id=l.key_id AND sibling.valid_to IS NULL AND sibling.finding_id<>f.id
            )";
        }
        if (trim($id) !== '') {
            if (! ctype_digit($id) || strlen($id) > 18) {
                $where[] = 'FALSE';
            } else {
                $where[] = 'f.id=?';
                $parameters[] = $id;
            }
        }
        if ($exactFileKey) {
            $where[] = "(f.raw_source_code_literal = ? OR COALESCE(NULLIF(n.namespace, '') || '::', '') || n.full_name = ?)";
            array_push($parameters, $search, $search);
        } elseif ($wholeLiteral && trim($search) !== '') {
            $literal = 'COALESCE(f.raw_source_code_literal, f.raw_literal)';
            $where[] = $caseSensitive ? "$literal = ?" : "lower($literal) = lower(?)";
            $parameters[] = $search;
        } elseif (trim($search) !== '') {
            [$operator, $term] = FindingSearch::condition($search, $caseSensitive, $wholeWord);
            $where[] = "(s.path {$operator} ? OR f.raw_expression {$operator} ? OR n.full_name {$operator} ?)";
            array_push($parameters, $term, $term, $term);
        }
        $filters = $where ? ' WHERE '.implode(' AND ', $where) : '';
        $sql = self::FINDINGS.$filters;
        $publicationsJson = null;
        if ($status === 'open' && ! $unassignedOnly) {
            // Keep the indexed single-finding lookup independent of the full publication set.
            $publicationsJson = trim($id) === '' ? $this->currentPublicationsJson() : null;
            $published = $publicationsJson === null ? self::HAS_PUBLICATION : self::HAS_PUBLICATION_ROW;
            $completionParams = $publicationsJson === null ? $parameters : [...$parameters, $publicationsJson];
            $completion = $this->sourceCompletion($sql.' AND '.$published, $completionParams, $target, $publicationsJson);
            if ($completion['finished']) {
                $sql .= ' AND f.id NOT IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))';
                $parameters[] = json_encode($completion['finished'], JSON_THROW_ON_ERROR);
            }
        }
        $prefix = '';
        $compactCount = '1';
        if (in_array($status, ['active_compact', 'all_compact'], true)) {
            // Unique, archived and unresolved findings retain their own row.
            array_unshift($parameters, json_encode((object) $this->candidateGroups(), JSON_THROW_ON_ERROR));
            $group = 'COALESCE(matches.value::bigint, f.id)';
            $prefix = 'WITH candidate_groups AS (SELECT f.id, min(f.id) OVER (PARTITION BY '.$group.') AS representative,
                count(*) OVER (PARTITION BY '.$group.') AS finding_count'.self::FINDINGS.'
                LEFT JOIN jsonb_each_text(?::jsonb) matches ON matches.key::bigint=f.id'.$filters.') ';
            $sql = self::FINDINGS.' JOIN candidate_groups g ON g.id=f.id WHERE g.id=g.representative';
            $compactCount = 'g.finding_count';
        }
        $fields = $compactCount." AS compact_count,f.id,f.status,f.retired_reason,f.raw_expression,f.suggested_key,s.path,f.source_line,f.source_column,l.key_id,n.full_name,
            (SELECT next.id FROM translation_workbench_findings next WHERE next.predecessor_id=f.id) AS successor_id,
            (SELECT CASE WHEN next.provenance->>'mode'='confirmed_rewrite' THEN 'replaced'
                WHEN next.provenance->>'mode'='confirmed_nested_update' THEN 'nested_updated'
                WHEN next.raw_expression=f.raw_expression OR next.provenance->>'mode'='confirmed_movement' THEN 'moved'
                ELSE 'replaced' END FROM translation_workbench_findings next WHERE next.predecessor_id=f.id) AS successor_kind";
        if ($status === 'open') {
            // Materialize only IDs and sort columns. Clamp the offset before multiplying, even for oversized page requests.
            $pageIndex = max(1, $page) - 1;
            $pageOrder = implode(', ', array_map(fn ($part) => Str::after($part, '.'), $order));
            $rows = $this->query('WITH eligible AS MATERIALIZED (
                    SELECT '.implode(', ', $columns).$sql."
                ), bounds AS (
                    SELECT count(*) AS total, least($pageIndex, greatest(count(*) - 1, 0) / $perPage) AS page_index
                    FROM eligible
                ),
                chosen AS (
                    SELECT id FROM eligible
                    ORDER BY $pageOrder LIMIT $perPage
                    OFFSET (SELECT page_index * $perPage FROM bounds)
                )
                SELECT bounds.total, bounds.page_index, ".$fields.self::FINDINGS.' JOIN chosen ON chosen.id=f.id CROSS JOIN bounds'.$orderBy, $parameters)->fetchAll(PDO::FETCH_ASSOC);
            $count = (int) ($rows[0]['total'] ?? 0);
            $page = 1 + (int) ($rows[0]['page_index'] ?? 0);
            foreach (array_keys($rows) as $index) {
                unset($rows[$index]['total'], $rows[$index]['page_index']);
            }
        } else {
            $count = (int) $this->query($prefix.'SELECT count(*)'.$sql, $parameters)->fetchColumn();
            $page = max(1, min($page, max(1, (int) ceil($count / $perPage))));
            $rows = $this->query($prefix.'SELECT '.$fields.$sql.$orderBy.' LIMIT '.$perPage.' OFFSET '.(($page - 1) * $perPage), $parameters)->fetchAll(PDO::FETCH_ASSOC);
        }

        $result = new FindingPage($this->withNestedFindings($rows), $count, $perPage, $page, ['pageName' => 'findingsPage']);
        if ($publicationsJson !== null) {
            $linked = array_filter($rows, static fn ($row) => isset($row['key_id']));
            $result->workflowStates = $this->readWorkflowStates(array_column($linked, 'id'), true, $publicationsJson);
        }

        return $result;
    }

    private function withNestedFindings(array $rows): array
    {
        $paths = array_values(array_unique(array_column(array_filter($rows, fn ($row) => $row['status'] === 'active'), 'path')));
        if ($paths === []) {
            return $rows;
        }
        $marks = implode(',', array_fill(0, count($paths), '?'));
        $callsByPath = [];
        foreach ($this->query("SELECT s.path,f.id,f.source_line,f.source_column,f.raw_expression
            FROM translation_workbench_findings f JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            WHERE f.status='active' AND s.path IN ($marks)
            ORDER BY f.source_line,f.source_column,f.id", $paths)->fetchAll(PDO::FETCH_ASSOC) as $call) {
            $callsByPath[$call['path']][] = $call;
        }
        foreach ($rows as &$row) {
            if ($row['status'] !== 'active') {
                continue;
            }
            foreach ($callsByPath[$row['path']] ?? [] as $call) {
                if (SourceReplacementFilePlan::containsStoredCall($row, $call)) {
                    $row['nested_members'][] = (int) $call['id'];
                }
                if (SourceReplacementFilePlan::containsStoredCall($call, $row)) {
                    $row['nested_parents'][] = (int) $call['id'];
                }
            }
        }
        unset($row);

        return $rows;
    }

    public const TRANSLATION_SORTS = ['key', 'namespace', 'findings'];

    public const TRANSLATION_TASKS = " FROM translation_workbench_key_names n
            JOIN translation_workbench_key_findings l ON l.key_id=n.key_id AND l.valid_to IS NULL
            JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
            WHERE n.valid_to IS NULL AND (
                NOT EXISTS (SELECT 1 FROM translation_workbench_value_slots vs WHERE vs.key_id=n.key_id AND vs.kind='scalar' AND vs.current_revision_id IS NOT NULL)
                OR EXISTS (SELECT 1 FROM translation_workbench_value_slots vs WHERE vs.key_id=n.key_id AND vs.kind='scalar' AND vs.current_revision_id IS NOT NULL
                    AND NOT EXISTS (SELECT 1 FROM progressed WHERE progressed.revision=vs.current_revision_id))
            )";

    private function translationProgress(): string
    {
        $indexed = WorkingGenerationSchema::hasScanMovements($this->db);
        $contexts = WorkingGenerationSchema::hasPublicationContexts($this->db);
        $progressed = ReviewWorklist::progressed($indexed, $contexts);

        return 'WITH progressed AS MATERIALIZED ('.$progressed.') ';
    }

    /** One task per assigned key, regardless of the number of active source occurrences. */
    public function translationTasks(string $search, int $page, int $perPage = 25, string $sort = 'key', string $direction = 'desc', string $keyId = '', bool $caseSensitive = false, bool $wholeWord = false): LengthAwarePaginator
    {
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        if (! in_array($sort, self::TRANSLATION_SORTS, true) || ! in_array($direction, ['asc', 'desc'], true)) {
            throw new RuntimeException('Invalid translations sort.');
        }
        $order = match ($sort) {
            'key' => 'n.key_id '.$direction,
            'findings' => 'findings_count '.$direction.', n.key_id '.$direction,
            default => "(CASE WHEN n.namespace='' THEN n.full_name ELSE n.namespace || '::' || n.full_name END) ".$direction.', n.key_id '.$direction,
        };
        [$condition, $parameters] = TranslationTaskFilter::build($search, $keyId, prefix: 'n.', caseSensitive: $caseSensitive, wholeWord: $wholeWord);
        $where = $condition === '' ? '' : ' AND '.$condition;
        $from = self::TRANSLATION_TASKS.$where;
        // Share the eligibility calculation between the total and the requested page.
        $rows = $this->query($this->translationProgress().', eligible AS MATERIALIZED (
                SELECT n.key_id,n.namespace,n.full_name,count(*) AS findings_count,min(f.id) AS finding_id'.$from.
                ' GROUP BY n.key_id,n.namespace,n.full_name), totals AS (SELECT count(*) AS total FROM eligible)
            SELECT n.*,totals.total AS filtered_total FROM eligible n CROSS JOIN totals
            ORDER BY '.$order.' LIMIT ?
            OFFSET (SELECT LEAST(?::bigint, GREATEST(total - 1, 0) / ?) * ? FROM totals)',
            [...$parameters, $perPage, max(1, $page) - 1, $perPage, $perPage])->fetchAll(PDO::FETCH_ASSOC);
        $count = (int) ($rows[0]['filtered_total'] ?? 0);
        $page = max(1, min($page, max(1, (int) ceil($count / $perPage))));
        foreach ($rows as &$row) {
            unset($row['filtered_total']);
        }
        unset($row);
        $languages = [];
        if ($rows !== []) {
            $ids = array_column($rows, 'key_id');
            $marks = implode(',', array_fill(0, count($ids), '?'));
            foreach ($this->query("SELECT key_id,locale,current_revision_id AS revision FROM translation_workbench_value_slots WHERE key_id IN ($marks) AND kind='scalar' AND current_revision_id IS NOT NULL ORDER BY locale", $ids)->fetchAll(PDO::FETCH_ASSOC) as $language) {
                $languages[$language['key_id']][] = $language;
            }
        }
        foreach ($rows as &$row) {
            $row['locales'] = $languages[$row['key_id']] ?? [];
        }
        unset($row);

        return new LengthAwarePaginator($rows, $count, $perPage, $page, ['pageName' => 'translationsPage']);
    }

    /** Exact captured text is evidence for a candidate, never an automatic assignment. */
    /** Per-locale progress for the visible active findings, using the same rules as the workflow tabs. */
    public function recentWork(string $target, int $actor): array
    {
        return (new WorkInProgress($this->db))->recent($target, $actor);
    }

    public function workTasks(string $target, ?int $actor, string $search, int $page, int $perPage = 25, bool $caseSensitive = false, bool $wholeWord = false, string $findingId = '', string $keyId = ''): LengthAwarePaginator
    {
        return (new WorkInProgress($this->db))->page($target, $actor, $search, $page, $perPage, $caseSensitive, $wholeWord, $findingId, $keyId);
    }

    /** @return array{page: LengthAwarePaginator, recent: array} */
    public function workTasksWithRecent(string $target, int $actor, string $search, int $page, int $perPage = 25, bool $caseSensitive = false, bool $wholeWord = false, string $findingId = '', string $keyId = ''): array
    {
        return (new WorkInProgress($this->db))->lists($target, $actor, $search, $page, $perPage, $caseSensitive, $wholeWord, $findingId, $keyId, includeRecent: true);
    }

    public function workItem(int $key, string $target): ?array
    {
        return (new WorkInProgress($this->db))->find($key, $target);
    }

    public function inProgressFindingIds(array $findingIds, string $target): array
    {
        return (new WorkInProgress($this->db))->findingIds($findingIds, $target);
    }

    public function migratingSourceKeys(array $sourceKeys, string $target): array
    {
        return (new WorkInProgress($this->db))->migratingSourceKeys($sourceKeys, $target);
    }

    public function workflowFindingForKey(int $key): int
    {
        $id = $this->query("SELECT f.id FROM translation_workbench_key_findings l JOIN translation_workbench_findings f ON f.id=l.finding_id WHERE l.key_id=? AND l.valid_to IS NULL AND f.status='active' ORDER BY f.id LIMIT 1", [$key])->fetchColumn();
        if ($id === false) {
            throw new RuntimeException('No active finding linked to this key.');
        }

        return (int) $id;
    }

    public function workflowOverview(int $finding, string $target): array
    {
        $context = $this->inspectForEditor($finding, 'en');
        $row = $context['finding'];
        $states = array_column($this->workflowStates([$finding])[$finding] ?? [], null, 'locale');
        $states = $this->withPublishedEvidence($row['key_id'], $row['namespace'] ?? '', $row['full_name'] ?? '', $states);
        // Include source, current main language and saved variants; unused variants are not tasks.
        $locales = array_values(array_unique(['en', $target, ...array_keys($states)]));
        $files = [];
        if ($row['key_id'] && ($row['namespace'] ?? '') === '') {
            try {
                $files = array_column($this->translationFiles((int) $row['key_id'], $row['full_name'], $locales), null, 'locale');
            } catch (RuntimeException $error) {
                // An unsupported key must not prevent viewing the existing workflow facts.
            }
        }
        $languages = [];
        foreach ($locales as $locale) {
            $languages[] = ['locale' => $locale, 'state' => $states[$locale]['state'] ?? 'missing', 'revision' => $states[$locale]['revision'] ?? null,
                'file' => $files[$locale] ?? null];
        }
        $sourceSet = $confirmed = false;
        $sourceIssue = null;
        if ($row['status'] === 'active' && $row['key_id']) {
            try {
                $source = (new SourceReplacementPreview)->inspect($context, 'en', $this->sourceRoot ?? base_path(), $this->languageRoot ?? lang_path());
                $sourceSet = $source['already_set'];
                if ($sourceSet) {
                    $confirmed = (bool) $this->currentScanConfirmedFindingIds([['id' => $finding, 'path' => $row['path'], 'hash' => $source['source_sha256']]]);
                } elseif (! $source['ready']) {
                    $sourceIssue = $source['blocker'];
                }
            } catch (RuntimeException $error) {
                $sourceIssue = $error->getMessage();
            }
        }

        return [
            'finding' => $row,
            'successor' => $context['successor'],
            'shared' => $this->sharedSummaries([$finding])[$finding] ?? [],
            'languages' => $languages,
            'steps' => (new WorkflowProgress)->steps($row, $languages, $sourceSet, $confirmed, $sourceIssue),
        ];
    }

    private function withPublishedEvidence(?int $key, string $namespace, string $name, array $states): array
    {
        if ($key && $namespace === '') {
            $evidence = $this->query("SELECT locale,full_name,value,path FROM published_value_evidence WHERE key_id=? AND full_name=? AND state='linked'", [$key, $name])->fetchAll(PDO::FETCH_ASSOC);
            // Current working revisions always take precedence over imported publications.
            $states += (new WorkflowFileEvidence)->languages($evidence, $this->languageRoot ?? lang_path());
        }

        return $states;
    }

    public function workflowStates(array $ids, bool $includePending = true): array
    {
        return $this->readWorkflowStates($ids, $includePending, null);
    }

    private function readWorkflowStates(array $ids, bool $includePending, ?string $publicationsJson): array
    {
        if ($ids === []) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $indexed = WorkingGenerationSchema::hasScanMovements($this->db);
        $pending = $indexed ? ReviewWorklist::INDEXED_PENDING : ReviewWorklist::PENDING;
        $pendingState = $includePending ? "WHEN p.revision IS NOT NULL THEN 'review'" : '';
        $pendingJoin = $includePending ? 'LEFT JOIN pending p ON p.revision=r.id' : '';
        $scope = $includePending ? 'pending AS ('.$pending.'), ' : "wanted AS MATERIALIZED (
            SELECT finding_id,key_id FROM translation_workbench_key_findings
            WHERE valid_to IS NULL AND finding_id IN ($marks)
        ), ";
        $approved = match (true) {
            $includePending => $indexed ? ReviewWorklist::INDEXED_APPROVED_FOR_WORKFLOW : ReviewWorklist::APPROVED_FOR_WORKFLOW,
            $indexed => ReviewWorklist::INDEXED_APPROVED_FOR_FINDINGS,
            default => ReviewWorklist::APPROVED_FOR_FINDINGS,
        };
        $findings = $includePending ? $marks : 'SELECT finding_id FROM wanted';
        // Avoid repeating the review join for each revision in the indexed completion query.
        $approvalHint = $indexed && ! $includePending && $publicationsJson !== null ? 'MATERIALIZED ' : '';
        $publications = $publicationsJson === null ? PublishedWorklist::CURRENT_PUBLICATIONS : self::PUBLICATION_ROWS;
        $sql = 'WITH current_publications AS MATERIALIZED (
                SELECT key_id,locale,revision,working_state
                FROM ('.$publications.') publications
            ), '.$scope.'approved AS '.$approvalHint.'('.$approved."),
            scalar_slots AS MATERIALIZED (
                SELECT v.key_id,v.locale,v.current_revision_id,max(pub.revision) AS published_revision,
                    max(pub.revision) FILTER (WHERE pub.working_state=0) AS current_revision
                FROM translation_workbench_value_slots v
                LEFT JOIN current_publications pub ON pub.key_id=v.key_id AND pub.locale=v.locale
                WHERE v.kind='scalar'
                GROUP BY v.id
            )
            SELECT f.id AS finding_id,s.locale,r.id AS revision,
                CASE WHEN a.revision IS NOT NULL AND s.current_revision IS NOT NULL THEN 'published'
                    WHEN a.revision IS NOT NULL THEN 'approved'
                    $pendingState
                    ELSE 'draft' END AS state,
                s.published_revision
            FROM translation_workbench_findings f
            JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            JOIN scalar_slots s ON s.key_id=l.key_id
            JOIN translation_workbench_value_revisions r ON r.id=s.current_revision_id
            $pendingJoin
            LEFT JOIN approved a ON a.revision=r.id
            WHERE f.status='active' AND f.id IN ($findings)
            ORDER BY f.id,s.locale";
        if ($publicationsJson !== null) {
            array_unshift($ids, $publicationsJson);
        }
        $result = [];
        foreach ($this->query($sql, $ids)->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $result[$row['finding_id']][] = $row;
        }

        return $result;
    }

    public function sharedSummaries(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $groups = json_encode((object) $this->candidateGroups($ids), JSON_THROW_ON_ERROR);
        $rows = $this->query("WITH matches AS (
            SELECT key::bigint AS finding, value::bigint AS leader FROM jsonb_each_text(?::jsonb)
        ), requested AS (
            SELECT * FROM translation_workbench_findings WHERE id IN ($marks)
        ), literal_keys AS (
            SELECT m.leader,l.key_id,count(*) AS total,min(m.finding) AS finding_id
            FROM matches m
            LEFT JOIN translation_workbench_key_findings l ON l.finding_id=m.finding AND l.valid_to IS NULL
            GROUP BY m.leader,l.key_id
        ), texts AS (
            SELECT g.leader,sum(g.total)::bigint AS total,coalesce(sum(g.total) FILTER (WHERE g.key_id IS NOT NULL),0)::bigint AS linked,
                count(g.key_id) AS key_count,CASE WHEN count(g.key_id)=1 THEN min(g.key_id) END AS single_key,
                jsonb_agg(jsonb_build_object('finding',g.finding_id,'key',g.key_id,'name',
                    concat(nullif(n.namespace,'') || '::',n.full_name)) ORDER BY g.key_id)
                    FILTER (WHERE g.key_id IS NOT NULL) AS linked_targets
            FROM literal_keys g LEFT JOIN translation_workbench_key_names n ON n.key_id=g.key_id AND n.valid_to IS NULL
            GROUP BY g.leader
        ), usages AS (
            SELECT l.key_id,count(*) AS total FROM translation_workbench_key_findings l
            JOIN translation_workbench_findings f ON f.id=l.finding_id
            WHERE l.valid_to IS NULL AND f.status='active'
                AND l.key_id IN (SELECT assigned.key_id FROM requested
                    JOIN translation_workbench_key_findings assigned ON assigned.finding_id=requested.id AND assigned.valid_to IS NULL)
            GROUP BY l.key_id
        ) SELECT f.id,f.status,l.key_id,n.namespace,n.full_name,COALESCE(raw_literal,suggested_literal) AS literal,
            CASE WHEN f.status='active' AND length(trim(COALESCE(raw_literal,suggested_literal)))>0
                THEN COALESCE(t.total,0) ELSE 0 END AS candidates,
            CASE WHEN f.status='active' THEN COALESCE(u.total,0) ELSE 0 END AS shared,
            t.linked,t.key_count,t.single_key,CASE WHEN l.key_id IS NULL THEN t.linked_targets END AS linked_targets,linked_name.full_name AS linked_name,linked_name.namespace AS linked_namespace
            FROM requested f
            LEFT JOIN matches m ON m.finding=f.id
            LEFT JOIN texts t ON t.leader=m.leader
            LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            LEFT JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
            LEFT JOIN translation_workbench_key_names linked_name ON linked_name.key_id=t.single_key AND linked_name.valid_to IS NULL
            LEFT JOIN usages u ON u.key_id=l.key_id", [$groups, ...$ids])->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['linked_targets'] = json_decode($row['linked_targets'] ?? '[]', true, flags: JSON_THROW_ON_ERROR);
        }
        unset($row);

        return array_column($rows, null, 'id');
    }

    public function sharedFindings(int $finding, int $page, int $perPage = 25, string $sort = '', string $direction = 'asc'): LengthAwarePaginator
    {
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        $where = " WHERE f.status='active' AND (f.id=? OR
            f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))
            OR l.key_id=(SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL))";
        $params = [$finding, $this->candidateIdsJson($finding), $finding];
        $count = (int) $this->query('SELECT count(*)'.self::FINDINGS.$where, $params)->fetchColumn();
        $page = max(1, min($page, max(1, (int) ceil($count / $perPage))));
        $direction = $direction === 'desc' ? 'DESC' : 'ASC';
        $order = match ($sort) {
            'finding' => "f.id $direction",
            'literal' => "literal $direction NULLS LAST, f.id",
            'source' => "s.path $direction, f.source_line $direction, f.source_column $direction, f.id",
            'suggested_key' => "f.suggested_key $direction NULLS LAST, f.id",
            'translation_key' => "n.full_name $direction NULLS LAST, f.id",
            default => null,
        };
        $params[] = $finding;
        if ($order === null) {
            $order = 'CASE WHEN l.key_id=(SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL) THEN 1 ELSE 0 END, f.id';
            $params[] = $finding;
        }
        $rows = $this->query('SELECT f.id,f.suggested_key,s.path,f.source_line,f.source_column,COALESCE(f.raw_literal,f.suggested_literal) AS literal,l.key_id,n.full_name, (SELECT e.reason FROM translation_workbench_events e WHERE e.event_type IN (\'key_assigned\',\'key_created_and_assigned\') AND e.details->>\'link\'=l.id::text ORDER BY e.id DESC LIMIT 1) AS assignment_reason'.self::FINDINGS.$where.' ORDER BY (f.id=?) DESC, '.$order.' LIMIT '.$perPage.' OFFSET '.(($page - 1) * $perPage), $params)->fetchAll(PDO::FETCH_ASSOC);

        return new LengthAwarePaginator($rows, $count, $perPage, $page, ['pageName' => 'sharedFindingsPage']);
    }

    private const SELECTABLE_SHARED_FINDINGS = <<<'SQL'
            SELECT candidate.id
            FROM translation_workbench_findings reference
            JOIN translation_workbench_key_findings target
                ON target.finding_id=reference.id AND target.valid_to IS NULL AND target.key_id=?
            JOIN translation_workbench_findings candidate
                ON candidate.status='active'
                AND candidate.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))
            LEFT JOIN translation_workbench_key_findings assigned
                ON assigned.finding_id=candidate.id AND assigned.valid_to IS NULL
            WHERE reference.id=? AND reference.status='active'
                AND length(trim(COALESCE(reference.raw_literal,reference.suggested_literal)))>0
                AND assigned.key_id IS DISTINCT FROM target.key_id
            SQL;

    public function selectableSharedFindingIds(int $reference, int $target): array
    {
        return $this->query(self::SELECTABLE_SHARED_FINDINGS.' ORDER BY candidate.id', [$target, $this->candidateIdsJson($reference), $reference])->fetchAll(PDO::FETCH_COLUMN);
    }

    public function selectableSharedFindingCounts(int $reference, int $target, array $selected): array
    {
        $selected = array_filter($selected, fn ($id) => is_string($id) || is_int($id));
        $counts = $this->query('SELECT count(*) AS total, count(*) FILTER (
                WHERE id::text IN (SELECT value FROM jsonb_array_elements_text(?::jsonb))
            ) AS selected FROM ('.self::SELECTABLE_SHARED_FINDINGS.') candidates',
            [json_encode(array_values($selected), JSON_THROW_ON_ERROR), $target, $this->candidateIdsJson($reference), $reference])->fetch(PDO::FETCH_ASSOC);

        return ['total' => (int) $counts['total'], 'selected' => (int) $counts['selected']];
    }

    public function scanStorageSummary(): array
    {
        return $this->query("SELECT
            (SELECT count(*) FROM translation_workbench_operations WHERE kind='complete_rescan') AS scans,
            (SELECT count(*) FROM translation_workbench_scan_findings f JOIN translation_workbench_operations o ON o.id=f.scan_run_id WHERE o.kind='complete_rescan') AS confirmations,
            (SELECT COALESCE(sum(pg_column_size(s.scope_snapshot)),0) FROM translation_workbench_scan_runs s JOIN translation_workbench_operations o ON o.id=s.id WHERE o.kind='complete_rescan') AS snapshot_bytes,
            (SELECT COALESCE(sum(pg_column_size(result)),0) FROM translation_workbench_operations WHERE kind='complete_rescan') AS result_bytes")->fetch(PDO::FETCH_ASSOC);
    }

    public function recentScans(int $limit = 20): array
    {
        return $this->query("SELECT id,completed_at,result->>'confirmed' AS confirmed,
            jsonb_array_length(result->'created') AS created,jsonb_array_length(result->'moved') AS moved,
            jsonb_array_length(result->'removed') AS removed,jsonb_array_length(result->'review_files') AS review_files,
            COALESCE(jsonb_array_length(result->'usage_decisions'),0) AS usage_decisions
            FROM translation_workbench_operations WHERE kind='complete_rescan' ORDER BY completed_at DESC,id DESC LIMIT ?", [$limit])->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Search captured source evidence and current assigned keys without duplicating findings. */
    private function scanFindingSearch(string $search, array &$params): string
    {
        if (trim($search) === '') {
            return '';
        }
        $search = trim($search);
        $pattern = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search).'%';
        $params = [...$params, ltrim($search, '#'), $pattern, $pattern, $pattern];

        return " AND (f.id::text=? OR s.path ILIKE ? OR f.raw_source_code_literal ILIKE ?
            OR EXISTS (SELECT 1 FROM translation_workbench_key_findings l
                JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
                WHERE l.finding_id=f.id AND l.valid_to IS NULL
                    AND (CASE WHEN n.namespace='' THEN n.full_name ELSE n.namespace||'::'||n.full_name END) ILIKE ?))";
    }

    /** Current completion needs among findings confirmed or preserved by the selected scan. */
    private function missingImmutablePage(string $run, int $page, string $search = '', int $perPage = 25): LengthAwarePaginator
    {
        if (! Str::isUuid($run) || ! $this->query("SELECT 1 FROM translation_workbench_operations WHERE id=? AND kind='complete_rescan'", [$run])->fetchColumn()) {
            throw new RuntimeException('Scan not found.');
        }
        $scope = "WITH referenced AS (
            SELECT finding_id AS id FROM translation_workbench_scan_findings WHERE scan_run_id=?
            UNION
            SELECT preserved.value::bigint FROM translation_workbench_scan_runs s,
                LATERAL jsonb_each(CASE WHEN jsonb_typeof(s.scope_snapshot->'reviews')='object' THEN s.scope_snapshot->'reviews' ELSE '{}'::jsonb END) review,
                LATERAL jsonb_array_elements_text(COALESCE(review.value->'preserved','[]'::jsonb)) preserved(value)
            WHERE s.id=?
        ) ";
        $from = "FROM referenced r JOIN translation_workbench_findings f ON f.id=r.id
            JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            WHERE f.status='active' AND f.raw_literal IS NULL AND f.suggested_literal IS NULL
                AND f.raw_source_code_literal ~ '^[a-zA-Z0-9_-]+(\\.[a-zA-Z0-9_-]+){2,}$'";
        $params = [$run, $run];
        $from .= $this->scanFindingSearch($search, $params);
        $total = (int) $this->query($scope.'SELECT count(*) '.$from, $params)->fetchColumn();
        $page = max(1, min($page, max(1, (int) ceil($total / $perPage))));
        $rows = $this->query($scope.'SELECT f.id,s.path,f.source_line,f.raw_source_code_literal AS captured_key,
            NULL AS predecessor '.$from.' ORDER BY f.raw_source_code_literal,s.path,f.source_line,f.id LIMIT '.$perPage.' OFFSET '.(($page - 1) * $perPage), $params)->fetchAll(PDO::FETCH_ASSOC);

        return new LengthAwarePaginator($rows, $total, $perPage, $page, ['pageName' => 'scanResultsPage']);
    }

    public function scanCategoryCounts(string $run): array
    {
        if (! Str::isUuid($run)) {
            throw new RuntimeException('Invalid scan.');
        }
        $row = $this->query("SELECT COALESCE((result->>'confirmed')::int,0) AS confirmed,
            jsonb_array_length(result->'created') AS created,jsonb_array_length(result->'moved') AS moved,
            jsonb_array_length(result->'removed') AS removed,jsonb_array_length(result->'review_files') AS review_files,
            COALESCE(jsonb_array_length(result->'usage_decisions'),0) AS usage_decisions
            FROM translation_workbench_operations WHERE id=? AND kind='complete_rescan'", [$run])->fetch(PDO::FETCH_ASSOC);
        if (! $row) {
            throw new RuntimeException('Scan not found.');
        }
        $row['missing_immutable'] = $this->missingImmutablePage($run, 1)->total();

        return array_map('intval', $row);
    }

    private function confirmedScanPage(string $run, int $page, string $search = '', int $perPage = 25): LengthAwarePaginator
    {
        if (! Str::isUuid($run) || ! $this->query("SELECT 1 FROM translation_workbench_operations WHERE id=? AND kind='complete_rescan'", [$run])->fetchColumn()) {
            throw new RuntimeException('Scan not found.');
        }
        // New captures and moved successors also have scan links, but are separate result categories.
        $from = ' FROM translation_workbench_scan_findings sf
            JOIN translation_workbench_findings f ON f.id=sf.finding_id
            JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            WHERE sf.scan_run_id=? AND f.captured_scan_id<>?';
        $params = [$run, $run];
        $from .= $this->scanFindingSearch($search, $params);
        $total = (int) $this->query('SELECT count(*)'.$from, $params)->fetchColumn();
        $page = max(1, min($page, max(1, (int) ceil($total / $perPage))));
        $rows = $this->query('SELECT f.id,s.path,f.source_line,NULL AS predecessor'.$from.
            ' ORDER BY s.path,f.source_line,f.id LIMIT '.$perPage.' OFFSET '.(($page - 1) * $perPage), $params)->fetchAll(PDO::FETCH_ASSOC);

        return new LengthAwarePaginator($rows, $total, $perPage, $page, ['pageName' => 'scanResultsPage']);
    }

    public function scanPage(string $run, string $category, int $page, string $search = '', int $perPage = 25): LengthAwarePaginator
    {
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        if ($category === 'confirmed') {
            return $this->confirmedScanPage($run, $page, $search, $perPage);
        }
        if ($category === 'missing_immutable') {
            return $this->missingImmutablePage($run, $page, $search, $perPage);
        }
        if (! Str::isUuid($run) || ! in_array($category, ['created', 'moved', 'removed', 'review_files', 'usage_decisions'], true)) {
            throw new RuntimeException('Invalid scan or result category.');
        }
        $total = $this->query("SELECT jsonb_array_length(result->?) FROM translation_workbench_operations WHERE id=? AND kind='complete_rescan'", [$category, $run])->fetchColumn();
        if ($total === false) {
            throw new RuntimeException('Scan not found.');
        }
        $params = [$category, $run];
        $from = " FROM translation_workbench_operations o,
            LATERAL jsonb_array_elements(o.result->?) WITH ORDINALITY AS entries(item,position)
            WHERE o.id=? AND o.kind='complete_rescan'";
        if (trim($search) !== '') {
            if (in_array($category, ['review_files', 'usage_decisions'], true)) {
                $params[] = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], trim($search)).'%';
                $from .= $category === 'review_files' ? " AND (item #>> '{}') ILIKE ?" : " AND item->>'path' ILIKE ?";
            } else {
                $id = $category === 'moved' ? "(item->>'successor')::bigint" : "(item #>> '{}')::bigint";
                $from .= ' AND EXISTS (SELECT 1 FROM translation_workbench_findings f
                    JOIN translation_workbench_source_files s ON s.id=f.source_file_id WHERE f.id='.$id
                    .$this->scanFindingSearch($search, $params).')';
            }
            $total = (int) $this->query('SELECT count(*)'.$from, $params)->fetchColumn();
        }
        $page = max(1, min($page, max(1, (int) ceil($total / $perPage))));
        $items = $this->query('SELECT item::text'.$from.' ORDER BY position LIMIT '.$perPage.' OFFSET '.(($page - 1) * $perPage), $params)->fetchAll(PDO::FETCH_COLUMN);
        $rows = [];
        foreach ($items as $json) {
            $item = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
            if ($category === 'usage_decisions') {
                $rows[] = ['id' => null, 'predecessor' => null, 'path' => $item['path'], 'source_line' => $item['line'],
                    'usage_decision' => $item['decision'], 'decision_event_id' => $item['event_id']];

                continue;
            }
            if ($category === 'review_files') {
                $review = $this->query("SELECT scope_snapshot->'reviews'->?->>'state' AS state,
                    COALESCE(scope_snapshot->'reviews'->?->'issues','[]'::jsonb)::text AS issues,
                    COALESCE(jsonb_array_length(scope_snapshot->'reviews'->?->'preserved'),0) AS preserved_count
                    FROM translation_workbench_scan_runs WHERE id=?", [$item, $item, $item, $run])->fetch(PDO::FETCH_ASSOC);
                $issues = $review ? json_decode($review['issues'], true, flags: JSON_THROW_ON_ERROR) : [];
                if (($review['state'] ?? null) === 'relocation_review') {
                    array_unshift($issues, ['reason' => 'relocation_review']);
                }
                if ($issues === []) {
                    $issues[] = ['reason' => 'review_details_unavailable'];
                }
                $rows[] = ['id' => null, 'predecessor' => null, 'path' => $item, 'source_line' => null,
                    'issues' => $issues, 'preserved_count' => $review ? (int) $review['preserved_count'] : null];

                continue;
            }
            $id = $category === 'moved' ? $item['successor'] : $item;
            $row = $this->query('SELECT f.id,s.path,f.source_line FROM translation_workbench_findings f JOIN translation_workbench_source_files s ON s.id=f.source_file_id WHERE f.id=?', [$id])->fetch(PDO::FETCH_ASSOC);
            if (! $row) {
                throw new RuntimeException('A finding referenced by this scan is missing.');
            }
            $rows[] = $row + ['predecessor' => $category === 'moved' ? $item['predecessor'] : null];
        }

        return new LengthAwarePaginator($rows, (int) $total, $perPage, $page, ['pageName' => 'scanResultsPage']);
    }

    public function preservedFindingsPage(string $run, string $path, int $page): LengthAwarePaginator
    {
        if (! Str::isUuid($run)) {
            throw new RuntimeException('Invalid scan.');
        }
        $count = $this->query("SELECT COALESCE(jsonb_array_length(s.scope_snapshot->'reviews'->?->'preserved'),0)
            FROM translation_workbench_scan_runs s JOIN translation_workbench_operations o ON o.id=s.id
            WHERE s.id=? AND o.kind='complete_rescan' AND o.result->'review_files' @> ?::jsonb",
            [$path, $run, json_encode([$path], JSON_THROW_ON_ERROR)])->fetchColumn();
        if ($count === false) {
            throw new RuntimeException('This file is not part of the selected scan review.');
        }
        $page = max(1, min($page, max(1, (int) ceil($count / 25))));
        $rows = $this->query("WITH preserved AS (
            SELECT value::bigint AS finding,position,s.scope_snapshot->'reviews'->?->'position_preview'->value AS observation FROM translation_workbench_scan_runs s,
            LATERAL jsonb_array_elements_text(COALESCE(s.scope_snapshot->'reviews'->?->'preserved','[]'::jsonb)) WITH ORDINALITY AS ids(value,position)
            WHERE s.id=? ORDER BY position LIMIT 25 OFFSET ".(($page - 1) * 25).")
            SELECT f.id,f.status,f.source_line,f.source_column,f.raw_source_code_literal,n.full_name,
                p.observation->>'state' AS preview_state,p.observation->>'to' AS preview_to,p.observation->>'reason' AS preview_reason
            FROM preserved p JOIN translation_workbench_findings f ON f.id=p.finding
            LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            LEFT JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL ORDER BY p.position", [$path, $path, $run])->fetchAll(PDO::FETCH_ASSOC);

        return new LengthAwarePaginator($rows, (int) $count, 25, $page, ['pageName' => 'preservedFindingsPage']);
    }

    public function scanCapturesPage(string $run, string $path, int $page): LengthAwarePaginator
    {
        if (! Str::isUuid($run)) {
            throw new RuntimeException('Invalid scan.');
        }
        $count = $this->query("SELECT COALESCE(jsonb_array_length(s.scope_snapshot->'reviews'->?->'captures'),0)
            FROM translation_workbench_scan_runs s JOIN translation_workbench_operations o ON o.id=s.id
            WHERE s.id=? AND o.kind='complete_rescan' AND o.result->'review_files' @> ?::jsonb",
            [$path, $run, json_encode([$path], JSON_THROW_ON_ERROR)])->fetchColumn();
        if ($count === false) {
            throw new RuntimeException('This file is not part of the selected scan review.');
        }
        $page = max(1, min($page, max(1, (int) ceil($count / 25))));
        $rows = $this->query("SELECT (position-1)::integer AS capture_index,capture->>'raw_expression' AS raw_expression,
            capture->>'source_line' AS source_line,capture->>'source_column' AS source_column,
            capture->>'raw_literal' AS raw_literal,capture->>'found_translation_key' AS found_translation_key,
            capture->>'reason' AS reason,capture->>'source_sha256' AS source_sha256,
            capture->>'source_offset' AS source_offset,capture->>'source_path' AS source_path,
            capture->'source_context'->>'state' AS context_state
            FROM translation_workbench_scan_runs s,
            LATERAL jsonb_array_elements(COALESCE(s.scope_snapshot->'reviews'->?->'captures','[]'::jsonb)) WITH ORDINALITY AS entries(capture,position)
            WHERE s.id=? ORDER BY position LIMIT 25 OFFSET ".(($page - 1) * 25), [$path, $run])->fetchAll(PDO::FETCH_ASSOC);

        $identities = [];
        foreach ($rows as $index => $row) {
            $rows[$index]['can_classify'] = $row['reason'] === 'dynamic_or_nonliteral_argument'
                && $row['context_state'] === 'confirmed_call';
            if ($rows[$index]['can_classify']) {
                $identities[$index] = ScanCaptureDecisions::identity([
                    ...$row, 'source_context' => ['state' => $row['context_state']],
                ]);
            }
        }
        $decisions = (new ScanCaptureDecisions($this->db, $this->sourceRoot))->forIdentities($identities);
        foreach ($rows as $index => $row) {
            $rows[$index]['usage_decision'] = isset($identities[$index]) ? ($decisions[$identities[$index]] ?? null) : null;
        }

        return new LengthAwarePaginator($rows, (int) $count, 25, $page, ['pageName' => 'scanCapturesPage']);
    }

    public function consideredScanUsage(string $run, int $event): array
    {
        if (! Str::isUuid($run) || $event < 1) {
            throw new RuntimeException('Invalid scan decision.');
        }
        $json = $this->query("SELECT e.details FROM translation_workbench_events e
            JOIN translation_workbench_operations o ON o.id=? AND o.kind='complete_rescan'
            WHERE e.id=? AND e.event_type='scan_source_usage_decided'
                AND o.result->'usage_decisions' @> ?::jsonb",
            [$run, $event, json_encode([['event_id' => $event]], JSON_THROW_ON_ERROR)])->fetchColumn();
        if (! $json) {
            throw new RuntimeException('This decision was not considered by the selected scan.');
        }
        $details = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        $context = $this->scanUsage($details['scan'], $details['source_path'], (int) $details['capture_index']);
        if ($context['identity'] !== $details['identity']) {
            throw new RuntimeException('Decision source evidence does not match.');
        }

        return $context;
    }

    public function scanUsageReasons(string $decision): array
    {
        return (new ScanCaptureDecisions($this->db, $this->sourceRoot))->reasons($decision);
    }

    public function scanUsage(string $run, string $path, int $index): array
    {
        return (new ScanCaptureDecisions($this->db, $this->sourceRoot))->inspect($run, $path, $index);
    }

    public function decideScanUsage(string $run, string $path, int $index, string $decision, string $reason, int $actor, int $expected): array
    {
        return (new ScanCaptureDecisions($this->db, $this->sourceRoot))->save($run, $path, $index, $decision, $reason, $actor, $expected);
    }

    public function keys(): array
    {
        return $this->query('SELECT key_id,namespace,full_name FROM translation_workbench_key_names WHERE valid_to IS NULL ORDER BY full_name,key_id')->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Match an exact branch if the search ends in a dot, or list matching child segments. */
    public function assignmentKeyChildren(string $prefix, string $search, int $limit): array
    {
        if (! in_array(explode('.', $prefix, 2)[0], TranslationKeySegments::configured()->options([]), true)) {
            return [];
        }

        $name = $prefix.$search;
        $pattern = strtr($name, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
        if (str_ends_with($search, '.')) {
            $exists = $this->query("SELECT 1 FROM translation_workbench_key_names
                WHERE valid_to IS NULL AND namespace='' AND full_name LIKE ? ESCAPE '!' AND full_name <> ? LIMIT 1",
                [$pattern, $name],
            )->fetchColumn();

            return $exists ? [$name] : [];
        }

        $rows = $this->query("SELECT split_part(suffix,'.',1) AS segment, bool_or(strpos(suffix,'.')=0) AS complete
            FROM (SELECT substr(full_name, char_length(?::text)+1) AS suffix FROM translation_workbench_key_names
                WHERE valid_to IS NULL AND namespace='' AND full_name LIKE ? ESCAPE '!') names
            GROUP BY segment ORDER BY segment LIMIT ?",
            [$prefix, $pattern, $limit],
        )->fetchAll(PDO::FETCH_ASSOC);

        return array_map(static fn ($row) => $prefix.$row['segment'].($row['complete'] ? '' : '.'), $rows);
    }

    private function readCache(string $testToken): WorkflowReadCache
    {
        return new WorkflowReadCache($this->db, $this->sourceRoot ?? base_path(), $this->languageRoot ?? lang_path(), $testToken);
    }

    /** One case per active finding, with the replacements actually blocked by it. */
    public function sourceIssues(string $testToken): array
    {
        return $this->cachedSourceIssues($this->readCache($testToken));
    }

    private const PUBLICATION_ROWS = 'SELECT * FROM jsonb_to_recordset(?::jsonb) AS snapshot(
        key_id bigint, locale text, revision bigint, working_state integer)';

    private const PUBLICATION_DETAILS = 'SELECT * FROM jsonb_to_recordset(?::jsonb) AS snapshot(
        key_id bigint, locale text, revision bigint, working_state integer,
        full_name text, namespace text, current_name text, current_namespace text, value text)';

    private function currentPublicationsJson(bool $withTranslations = false): string
    {
        $publications = WorkingGenerationSchema::hasPublicationContexts($this->db)
            ? PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS
            : PublishedWorklist::CURRENT_PUBLICATIONS;
        $fields = 'key_id,locale,revision,working_state';
        if ($withTranslations) {
            $fields .= ',full_name,namespace,current_name,current_namespace,value';
        }

        return $this->query("SELECT coalesce(json_agg(rows), '[]'::json) FROM (
            SELECT ".$fields.' FROM ('.$publications.') p
        ) rows')->fetchColumn();
    }

    private function publishedSourceRows(?string $publicationsJson = null): array
    {
        $from = self::SOURCE_FIELDS.self::FINDINGS." WHERE f.status='active' AND ";
        if ($publicationsJson === null) {
            return $this->query($from.self::HAS_PUBLICATION)->fetchAll(PDO::FETCH_ASSOC);
        }

        return $this->query($from.self::HAS_PUBLICATION_ROW, [$publicationsJson])->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Build display contexts from one consistent snapshot, never for preparing a write. */
    private function sourceIssueContexts(array $groups): array
    {
        if (! $groups) {
            return [];
        }
        // A caller-owned transaction may use READ COMMITTED. Keep individual checks there.
        $ownsSnapshot = ! $this->db->inTransaction();
        if ($ownsSnapshot) {
            $this->db->beginTransaction();
        }
        try {
            $approved = null;
            if ($ownsSnapshot) {
                $this->db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
                $approved = $this->sourceIssueApprovals(array_keys($groups));
            }
            $rows = $this->query('SELECT f.*,s.path,l.id AS link_id,l.key_id,n.full_name,n.namespace'.self::FINDINGS.'
                WHERE f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))',
                [json_encode(array_merge(...array_values($groups)), JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_ASSOC);
            $byKey = $contexts = [];
            foreach ($rows as $row) {
                $key = $row['key_id'];
                if (! isset($groups[$key])) {
                    continue;
                }
                if (! isset($byKey[$key])) {
                    $revision = $this->scalarRevision((int) $key, 'en');
                    $byKey[$key] = ['revision' => $revision, 'review' => $this->findingRevisionReview($revision, $approved)];
                }
                $contexts[$key][$row['id']] = ['finding' => $row] + $byKey[$key];
            }
            if ($ownsSnapshot) {
                $this->db->commit();
            }

            return $contexts;
        } catch (\Throwable $error) {
            if ($ownsSnapshot && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    /** @return array<int, true> Approved revision IDs for the current source issue snapshot. */
    private function sourceIssueApprovals(array $keys): array
    {
        $approvals = WorkingGenerationSchema::hasScanMovements($this->db)
            ? ReviewWorklist::INDEXED_APPROVED_FOR_FINDINGS
            : ReviewWorklist::APPROVED_FOR_FINDINGS;
        $publications = WorkingGenerationSchema::hasPublicationContexts($this->db)
            ? PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS
            : PublishedWorklist::CURRENT_PUBLICATIONS;
        $approved = $this->query('WITH wanted AS (
                SELECT value::bigint AS key_id FROM jsonb_array_elements_text(?::jsonb)
            ), current_publications AS MATERIALIZED (
                SELECT revision,working_state FROM ('.$publications.') p
            ) SELECT revision FROM ('.$approvals.') approved',
            [json_encode($keys, JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_COLUMN);

        return array_fill_keys($approved, true);
    }

    private function cachedSourceIssues(WorkflowReadCache $cache, ?Closure $loadPublished = null): array
    {
        return $cache->remember('source-issues', [], function () use ($loadPublished) {
            $root = $this->sourceRoot ?? base_path();
            $rows = $this->query("WITH chosen AS MATERIALIZED (
                SELECT o.id FROM translation_workbench_operations o JOIN translation_workbench_scan_runs s USING (id)
                WHERE o.kind='complete_rescan' ORDER BY o.completed_at DESC,o.id DESC LIMIT 1
            ), latest AS MATERIALIZED (
                SELECT s.scope_snapshot->'reviews' AS reviews FROM chosen JOIN translation_workbench_scan_runs s USING (id)
            ) SELECT f.id,f.raw_expression,s.path,f.source_line,f.source_column,file.value->'position_preview'->p.id->>'reason' AS reason
                FROM latest CROSS JOIN LATERAL jsonb_each(CASE WHEN jsonb_typeof(reviews)='object' THEN reviews END) file
                CROSS JOIN LATERAL jsonb_array_elements_text(file.value->'preserved') p(id)
                JOIN translation_workbench_findings f ON f.id=p.id::bigint AND f.status='active'
                JOIN translation_workbench_source_files s ON s.id=f.source_file_id AND s.path=file.key")->fetchAll(PDO::FETCH_ASSOC);
            $cases = array_column($rows, null, 'id');
            $writer = new SourceReplacementWriter($this->db, $root, $this->languageRoot ?? lang_path(),
                app(TranslationWorkbenchScanner::class));
            $published = $loadPublished ? $loadPublished() : $this->publishedSourceRows();
            $assigned = array_column($this->sourceReplacementGroups()->verifiedAssignedOccurrences($published), null, 'id');
            $groups = [];
            foreach ($published as $row) {
                if (! isset($assigned[$row['id']])) {
                    $groups[$row['key_id']][] = (int) $row['id'];
                }
            }
            $contexts = $this->sourceIssueContexts($groups);
            foreach ($groups as $key => $ids) {
                sort($ids);
                try {
                    $preview = $writer->previewBatch($key, $ids, $contexts[$key] ?? []);
                } catch (RuntimeException $error) {
                    // A concurrent assignment can invalidate this group between reads.
                    $currentIds = $this->remainingSourceGroupIds($key);
                    if ($ids === $currentIds) {
                        throw $error;
                    }
                    $ids = $currentIds;
                    if (! $ids) {
                        continue;
                    }
                    $preview = $writer->previewBatch($key, $ids);
                }
                foreach ($preview['items'] as $item) {
                    if ($item['ready'] || $item['already_set']) {
                        continue;
                    }
                    $cause = $item['blocking_finding'] ?? $item['scan_required'] ?? $item;
                    $id = $cause['finding'];
                    $cases[$id] ??= ['id' => $id, 'path' => $cause['path'], 'source_line' => $cause['line'],
                        'source_column' => $cause['column'], 'raw_expression' => $cause['expression'] ?? ($id === $item['finding'] ? $item['before'] : null),
                        'reason' => null];
                    $cases[$id]['affected'][$item['finding']] = (int) $key;
                    $cases[$id]['blocker'] = $item['blocker'];
                    if (isset($item['pending_run'])) {
                        $cases[$id]['pending_run'] = $item['pending_run'];
                    }
                }
            }
            // List blocking cases first, with a stable order across pages.
            usort($cases, static fn ($a, $b) => [empty($a['affected']), $a['path'], $a['source_line'], $a['id']]
                <=> [empty($b['affected']), $b['path'], $b['source_line'], $b['id']]);

            return $cases;
        });
    }

    public function describeSourceIssueRows(array $cases): array
    {
        if (! $cases) {
            return [];
        }
        $ids = array_column($cases, 'id');
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $rows = $this->query("SELECT f.id,f.source_file_id,l.key_id,s.path,f.source_line,f.source_column,f.raw_expression,f.raw_source_code_literal,f.raw_literal
            FROM translation_workbench_findings f JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            WHERE f.status='active' AND f.id IN ($marks)", $ids)->fetchAll(PDO::FETCH_ASSOC);
        $checks = (new SourceOccurrenceCheck)->inspectGroup($rows, $this->sourceRoot ?? base_path(), includeChangedCalls: true);
        $hashes = array_column($checks, 'sha256', 'id');
        $findings = array_column($rows, null, 'id');
        $observations = [];
        $targets = [];
        foreach ($checks as $check) {
            $id = $check['id'];
            $finding = $findings[$id];
            $counts = [];
            foreach ($check['positions'] as $position) {
                if (isset($position['change'])) {
                    $kind = $position['change'];
                    $counts[$kind] = ($counts[$kind] ?? 0) + 1;
                }
                if ($position['line'] !== (int) $finding['source_line'] || $position['column'] !== (int) $finding['source_column']) {
                    $counts['moved'] = ($counts['moved'] ?? 0) + 1;
                }
                $targets[] = ['id' => $id, 'file' => $finding['source_file_id'], 'line' => $position['line'], 'col' => $position['column']];
            }
            if (count($check['positions']) > 1) {
                $counts['ambiguous'] = count($check['positions']);
            }
            if (in_array($check['state'], ['expression_missing', 'source_unavailable', 'source_changed'], true)) {
                $counts[$check['state']] = 1;
            }
            $observations[$id] = $counts;
        }
        $retained = [];
        if ($targets) {
            $occupied = $this->query("SELECT t.id AS issue,t.line,t.col,f.id,f.raw_expression AS expression,l.key_id
                FROM jsonb_to_recordset(?::jsonb) AS t(id bigint,file bigint,line int,col int)
                JOIN translation_workbench_findings f ON f.source_file_id=t.file AND f.source_line=t.line
                    AND f.source_column=t.col AND f.status='active' AND f.id<>t.id
                LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL",
                [json_encode($targets, JSON_THROW_ON_ERROR)]);
            $occupants = [];
            foreach ($occupied as $row) {
                $occupants[$row['issue']][] = $row;
            }
            $states = array_column($checks, 'state', 'id');
            foreach ($occupants as $id => $matches) {
                $coordinates = array_map(static fn ($row) => $row['line'].':'.$row['col'], $matches);
                $observations[$id]['occupied'] = count(array_unique($coordinates));
                $retained[$id] = SourcePositionDecision::duplicateFinding($findings[$id], $states[$id], $matches);
                if ($states[$id] === 'ambiguous_matches') {
                    $exact = array_filter($matches, fn ($row) => $row['expression'] === $findings[$id]['raw_expression']);
                    $covered = array_unique(array_map(static fn ($row) => $row['line'].':'.$row['col'], $exact));
                    if (count($covered) === $observations[$id]['ambiguous']) {
                        $observations[$id] = ['covered' => count($covered)];
                    }
                }
            }
        }
        foreach ($cases as $index => $case) {
            $cases[$index]['source_hash'] = $hashes[$case['id']] ?? null;
            $cases[$index]['retained'] = $retained[$case['id']] ?? null;
            $cases[$index]['observations'] = $observations[$case['id']] ?? [];
            if (isset($cases[$index]['observations']['covered'])) {
                $cases[$index]['reason'] = 'covered';
            }
        }

        return $cases;
    }

    public function describeSourceIssueScanMoves(array $cases): array
    {
        $plans = [];
        $languageEvidence = null;
        foreach ($cases as &$case) {
            if (empty($case['source_hash']) || empty($case['observations']['moved']) || isset($case['pending_run'])) {
                continue;
            }
            $path = $case['path'];
            if (! array_key_exists($path, $plans)) {
                try {
                    $plans[$path] = [
                        'hash' => $case['source_hash'],
                        'moves' => CompleteRescanPlan::actionablePositions($this->sourceScanPlan($path, $case['source_hash'], $languageEvidence)),
                    ];
                } catch (RuntimeException) {
                    $plans[$path] = [];
                }
            }
            $position = ($plans[$path]['hash'] ?? null) === $case['source_hash'] ? $plans[$path]['moves'][$case['id']] ?? null : null;
            if (($position['state'] ?? null) === 'unique_move') {
                $case['scan_move'] = $position['to'];
            }
        }
        unset($case);

        return $cases;
    }

    /** Read completed source-position work from the decisions and scan receipts. */
    public function resolvedSourceIssues(bool $recentManualOnly = false): array
    {
        return $this->query(<<<'SQL'
            WITH options AS (
                SELECT ?::boolean AS recent_manual_only
            ), prior_issues AS (
                SELECT p.id::bigint AS finding, max(o.completed_at) AS observed_at
                FROM translation_workbench_operations o
                JOIN translation_workbench_scan_runs s USING (id)
                CROSS JOIN LATERAL jsonb_each(
                    CASE WHEN jsonb_typeof(s.scope_snapshot->'reviews')='object' THEN s.scope_snapshot->'reviews' END
                ) AS file
                CROSS JOIN LATERAL jsonb_array_elements_text(file.value->'preserved') AS p(id)
                WHERE o.kind='complete_rescan' AND o.completed_at IS NOT NULL
                    AND NOT (SELECT recent_manual_only FROM options)
                GROUP BY p.id
            ), resolutions AS (
                SELECT COALESCE(e.details->>'finding', e.details->'successors'->0->>'predecessor')::bigint AS finding,
                    COALESCE(e.details->>'retained', e.details->'successors'->0->>'successor')::bigint AS successor,
                    e.event_type AS resolution, o.completed_at AS resolved_at,
                    (e.details->>'key')::bigint AS key_id
                FROM translation_workbench_events e
                JOIN translation_workbench_operations o ON o.id=e.operation_id
                WHERE o.kind='source_position_decision' AND o.completed_at IS NOT NULL
                    AND e.event_type IN ('source_movement_reconciled', 'source_removal_confirmed', 'duplicate_source_capture_archived')
                    AND (NOT (SELECT recent_manual_only FROM options) OR o.completed_at > COALESCE((
                        SELECT max(scan.completed_at)
                        FROM translation_workbench_operations scan
                        JOIN translation_workbench_scan_runs s ON s.id=scan.id
                        WHERE scan.kind='complete_rescan' AND s.status='completed'
                    ), '-infinity'))
                UNION ALL
                SELECT (m.value->>'predecessor')::bigint, (m.value->>'successor')::bigint,
                    'complete_rescan', o.completed_at, NULL
                FROM translation_workbench_operations o
                CROSS JOIN LATERAL jsonb_array_elements(o.result->'moved') AS m
                LEFT JOIN prior_issues p ON p.finding=(m.value->>'predecessor')::bigint
                WHERE o.kind='complete_rescan' AND o.completed_at IS NOT NULL
                    AND NOT (SELECT recent_manual_only FROM options)
                    AND (p.observed_at < o.completed_at OR m.value->'evidence'->>'method'='historical_blade_accordion')
                UNION ALL
                SELECT p.finding, NULL, 'complete_rescan', o.completed_at, NULL
                FROM translation_workbench_operations o
                CROSS JOIN LATERAL jsonb_array_elements_text(o.result->'removed') AS r(id)
                JOIN prior_issues p ON p.finding=r.id::bigint AND p.observed_at < o.completed_at
                WHERE o.kind='complete_rescan' AND o.completed_at IS NOT NULL
                UNION ALL
                SELECT p.finding, NULL, 'complete_rescan', min(o.completed_at), NULL
                FROM prior_issues p
                JOIN translation_workbench_scan_findings sf ON sf.finding_id=p.finding
                JOIN translation_workbench_operations o ON o.id=sf.scan_run_id
                WHERE o.kind='complete_rescan' AND o.completed_at > p.observed_at
                GROUP BY p.finding
            )
            SELECT f.id,f.raw_expression,s.path,f.source_line,f.source_column,
                r.resolution,r.resolved_at,r.successor,
                COALESCE(r.key_id, assignment.key_id) AS key_id
            FROM (
                SELECT DISTINCT ON (finding) * FROM resolutions
                ORDER BY finding,resolved_at DESC,successor NULLS LAST
            ) r
            JOIN translation_workbench_findings f ON f.id=r.finding
            JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            LEFT JOIN LATERAL (
                SELECT key_id FROM translation_workbench_key_findings
                WHERE finding_id=f.id AND valid_from <= r.resolved_at
                ORDER BY valid_from DESC,id DESC LIMIT 1
            ) assignment ON true
            ORDER BY r.resolved_at DESC,f.id DESC
            SQL, [$recentManualOnly ? 'true' : 'false'])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function workflowQueueCounts(): array
    {
        return [
            'translations' => (int) $this->db->query($this->translationProgress().'SELECT count(DISTINCT n.key_id)'.self::TRANSLATION_TASKS)->fetchColumn(),
            'review' => (int) $this->db->query('SELECT count(*) FROM ('.ReviewWorklist::PENDING.') eligible')->fetchColumn(),
            'publication' => (int) $this->db->query('SELECT count(*) FROM ('.ReviewWorklist::PUBLICATION_PENDING.') eligible')->fetchColumn(),
        ];
    }

    public function pendingSourceReplacementFiles(): int
    {
        return (int) $this->db->query("SELECT count(*) FROM translation_workbench_operations prepared
            WHERE prepared.kind='source_replacement_prepared'
              AND NOT EXISTS (
                SELECT 1 FROM translation_workbench_operations receipt WHERE receipt.id=(prepared.result->>'finish')::uuid
              )")->fetchColumn();
    }

    /** Scalar workflow coverage for keys with a current name and at least one active finding. */
    private const LANGUAGE_PROGRESS = <<<'SQL'
            WITH eligible_keys AS MATERIALIZED (
                SELECT n.key_id, n.namespace, n.full_name
                FROM translation_workbench_key_names n
                WHERE n.valid_to IS NULL AND EXISTS (
                    SELECT 1 FROM translation_workbench_key_findings l
                    JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
                    WHERE l.key_id=n.key_id AND l.valid_to IS NULL
                )
                AND (
                    EXISTS (SELECT 1 FROM translation_workbench_value_slots s WHERE s.key_id=n.key_id AND s.kind='scalar')
                    OR NOT EXISTS (SELECT 1 FROM translation_workbench_value_slots s WHERE s.key_id=n.key_id AND s.kind='option')
                )
            ), working AS (
                SELECT s.key_id, s.locale, s.current_revision_id
                FROM translation_workbench_value_slots s JOIN eligible_keys k USING (key_id)
                WHERE s.kind='scalar' AND s.current_revision_id IS NOT NULL
            ), recorded AS (
                SELECT p.key_id, p.locale, p.revision
                FROM (
            SQL.PublishedWorklist::CURRENT_PUBLICATIONS.<<<'SQL'
                ) p
                JOIN eligible_keys k USING (key_id)
                JOIN translation_workbench_publication_runs r ON r.id=p.run
                WHERE p.working_state IN (0, 1) AND r.plan::jsonb->>'directory'=?
            )
            SQL;

    private function languageProgressDirectory(): string
    {
        $directory = $this->languageRoot ?? lang_path();

        return realpath($directory) ?: $directory;
    }

    public function languageProgress(array $configuredLocales): array
    {
        $sql = self::LANGUAGE_PROGRESS.<<<'SQL'
            , progress AS (
                SELECT locale, count(p.key_id) AS published,
                    count(w.key_id) FILTER (WHERE w.current_revision_id IS DISTINCT FROM p.revision) AS open_revisions
                FROM working w FULL JOIN recorded p USING (key_id, locale)
                GROUP BY locale
            ), locales AS (
                SELECT value AS locale FROM jsonb_array_elements_text(?::jsonb)
                UNION SELECT locale FROM progress
            ), totals AS (
                SELECT count(*) AS keys FROM eligible_keys
            )
            SELECT l.locale, t.keys, coalesce(p.published, 0) AS published,
                coalesce(p.open_revisions, 0) AS open_revisions,
                t.keys - coalesce(p.published, 0) AS unpublished
            FROM locales l CROSS JOIN totals t LEFT JOIN progress p USING (locale)
            ORDER BY l.locale
            SQL;

        return $this->query($sql, [$this->languageProgressDirectory(), json_encode(array_values($configuredLocales), JSON_THROW_ON_ERROR)])
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function languageProgressPage(string $locale, string $category, int $page): LengthAwarePaginator
    {
        $condition = match ($category) {
            'unpublished' => 'p.revision IS NULL',
            'open_revisions' => 'w.current_revision_id IS NOT NULL AND w.current_revision_id IS DISTINCT FROM p.revision',
            default => throw new RuntimeException('Invalid language progress category.'),
        };
        $perPage = 25;
        $page = max(1, $page);
        $sql = self::LANGUAGE_PROGRESS.<<<'SQL'
            , filtered AS MATERIALIZED (
                SELECT k.key_id, k.namespace, k.full_name, w.current_revision_id, p.revision AS published_revision
                FROM eligible_keys k CROSS JOIN (SELECT ?::text AS locale) target
                LEFT JOIN working w ON w.key_id=k.key_id AND w.locale=target.locale
                LEFT JOIN recorded p ON p.key_id=k.key_id AND p.locale=target.locale
                WHERE
            SQL.' '.$condition.<<<'SQL'
            ), totals AS (SELECT count(*) AS total FROM filtered)
            SELECT f.*, totals.total FROM filtered f CROSS JOIN totals
            ORDER BY f.namespace, f.full_name, f.key_id
            LIMIT ? OFFSET (SELECT LEAST(?::bigint, GREATEST(total - 1, 0) / ?) * ? FROM totals)
            SQL;
        $rows = $this->query($sql, [$this->languageProgressDirectory(), $locale, $perPage, $page - 1, $perPage, $perPage])
            ->fetchAll(PDO::FETCH_ASSOC);
        $total = (int) ($rows[0]['total'] ?? 0);
        $page = min($page, max(1, (int) ceil($total / $perPage)));

        return new LengthAwarePaginator($rows, $total, $perPage, $page, ['pageName' => 'languageProgressPage']);
    }

    public function tabCounts(string $target, ?int $actor, string $testToken): array
    {
        $cache = $this->readCache($testToken);
        $issueCount = null;
        $counts = $cache->remember('tab-counts', [$target, $actor], function () use ($target, $actor, $cache, &$issueCount) {
            // Share only within this build. On a double miss, wait for the issue lock before reading.
            $published = null;
            $publicationsJson = null;
            $loadPublished = function () use (&$publicationsJson, &$published): array {
                $publicationsJson ??= $this->currentPublicationsJson();

                return $published ??= $this->publishedSourceRows($publicationsJson);
            };
            $issueCount = count($this->cachedSourceIssues($cache, $loadPublished));
            $published = $loadPublished();
            $completion = $this->sourceCompletionForRows($published, $target, $publicationsJson);
            $complete = count($completion['finished']);
            $awaitingScan = count($completion['verified']) - count($completion['confirmed']);
            $active = (int) $this->db->query("SELECT count(*) FROM translation_workbench_findings WHERE status='active'")->fetchColumn();
            $counts = [
                'findings' => $active - $complete,
                ...(new WorkInProgress($this->db))->tabCounts($target, $actor),
                'source-replacement' => count($published) - $complete - $awaitingScan,
                'completed' => $complete,
            ];
            try {
                $service = app(GenerationCaseDecisions::class);
                $snapshot = $service->snapshot();
                $counts['source-usage'] = count(array_diff_key($snapshot['cases'], $service->decisions($service->connection($snapshot))));
            } catch (\Throwable $error) {
                report($error);
                $counts['source-usage'] = null;
            }

            return $counts;
        });

        $counts['source-issues'] = $issueCount ?? count($this->cachedSourceIssues($cache));
        $fileCounts = (new TranslationFileInventory)->statusCounts($this->languageRoot ?? lang_path(), $this->db);
        $counts['translation-files'] = $fileCounts['warning'] ?: $fileCounts['allowed'];
        $counts['translation-files-warning'] = $fileCounts['warning'];
        $counts['translation-files-discrepancy'] = $fileCounts['discrepancy'];

        return $counts;
    }

    public function translationFileInventory(): array
    {
        return (new TranslationFileInventory)->inspect($this->languageRoot ?? lang_path(), $this->db);
    }

    public function languageFileArchive(): LanguageFileArchive
    {
        return new LanguageFileArchive($this->db, $this->languageRoot ?? lang_path());
    }

    public function totals(): array
    {
        return $this->db->query("SELECT current_database() AS database,
            (SELECT count(*) FROM translation_workbench_findings WHERE status='active') AS active,
            (SELECT count(*) FROM translation_workbench_findings WHERE status='obsolete') AS archived,
            (SELECT count(*) FROM translation_workbench_keys) AS keys,
            (SELECT count(*) FROM translation_workbench_value_revisions) AS revisions")->fetch(PDO::FETCH_ASSOC);
    }

    /** Inspect imported values without loading publication history for every key in a batch. */
    public function initialTranslationFiles(string $name, array $locales): array
    {
        return (new TranslationFileOverview)->inspect($this->languageRoot ?? lang_path(), $name, $locales, [], []);
    }

    public function translationFiles(int $key, string $name, array $locales): array
    {
        $root = $this->languageRoot ?? lang_path();
        $publications = $this->query('SELECT published.* FROM ('.PublishedWorklist::CURRENT_PUBLICATIONS.
            ") published JOIN translation_workbench_publication_runs p ON p.id=published.run WHERE published.key_id=? AND p.plan::jsonb->>'directory'=?",
            [$key, realpath($root) ?: $root])->fetchAll(PDO::FETCH_ASSOC);

        return (new TranslationFileOverview)->inspect($root, $name, $locales,
            array_values($this->savedLanguageVariants($key, $locales)), $publications);
    }

    public function savedLanguageVariants(int $key, array $locales): array
    {
        if ($locales === []) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($locales), '?'));
        $rows = $this->query("SELECT s.locale,r.id,r.value FROM translation_workbench_value_slots s
            JOIN translation_workbench_value_revisions r ON r.id=s.current_revision_id
            WHERE s.key_id=? AND s.kind='scalar' AND s.locale IN ($marks)", [$key, ...$locales])->fetchAll(PDO::FETCH_ASSOC);

        return array_column($rows, null, 'locale');
    }

    public function inspect(int $finding, string $locale): array
    {
        return $this->inspectFinding($finding, $locale, forSourceReplacement: false);
    }

    public function inspectForEditor(int $finding, string $locale): array
    {
        return $this->inspectFinding($finding, $locale, forSourceReplacement: false, includeHistory: false);
    }

    public function inspectForSourceReplacement(int $finding, string $locale): array
    {
        return $this->inspectFinding($finding, $locale, forSourceReplacement: true);
    }

    private function inspectFinding(int $finding, string $locale, bool $forSourceReplacement, bool $includeHistory = true): array
    {
        $this->db->beginTransaction();
        try {
            $this->db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
            $assignmentReason = $forSourceReplacement ? '' : ", (
                SELECT e.reason FROM translation_workbench_events e
                WHERE e.event_type IN ('key_assigned','key_created_and_assigned')
                  AND e.details->>'link'=l.id::text ORDER BY e.id DESC LIMIT 1
            ) AS assignment_reason";
            $row = $this->query('SELECT f.*,s.path,l.id AS link_id,l.key_id,n.full_name,n.namespace'
                .$assignmentReason.self::FINDINGS.' WHERE f.id=?', [$finding])->fetch(PDO::FETCH_ASSOC);
            if (! $row) {
                throw new RuntimeException('Finding not found.');
            }
            if (! $forSourceReplacement && $row['assignment_reason'] === null && $row['link_id'] !== null && $row['predecessor_id'] !== null) {
                $row['assignment_reason'] = $this->inheritedAssignmentReason((int) $row['link_id']);
            }
            $revision = $this->scalarRevision(isset($row['key_id']) ? (int) $row['key_id'] : null, $locale);
            $review = $this->findingRevisionReview($revision);
            if ($forSourceReplacement) {
                $this->db->commit();

                return ['finding' => $row, 'revision' => $revision, 'review' => $review];
            }

            $values = $this->translationEditorValues(
                isset($row['key_id']) ? (int) $row['key_id'] : null,
                $row['full_name'],
                $row['namespace'],
                $locale,
                $revision,
            );

            $usageCount = (int) $this->query('SELECT count(*) FROM translation_workbench_key_findings WHERE key_id=? AND valid_to IS NULL', [$row['key_id']])->fetchColumn();
            $successor = $this->query('SELECT id FROM translation_workbench_findings WHERE predecessor_id=?', [$finding])->fetchColumn();
            $history = $includeHistory ? $this->findingHistory($finding, $row['key_id']) : null;
            $publication = $this->latestPublication($row['key_id'], $locale);
            $this->db->commit();

            return ['finding' => $row, ...$values, 'revision' => $revision, 'usageCount' => $usageCount, 'successor' => $successor ?: null, 'history' => $history, 'review' => $review, 'publication' => $publication];
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    private function latestPublication(?int $key, string $locale): ?array
    {
        $params = [];
        $filter = '';
        if (WorkingGenerationSchema::hasPublicationKeyIndex($this->db)) {
            // The index narrows the plans. Key and locale must still match in the same context.
            $filter = "jsonb_path_query_array(p.plan::jsonb, '$.contexts[*].context.key_id') @> ?::jsonb AND ";
            $params[] = json_encode([$key], JSON_THROW_ON_ERROR);
        }
        $params[] = json_encode(['contexts' => [['context' => ['key_id' => $key, 'locale' => $locale]]]], JSON_THROW_ON_ERROR);

        return $this->query("SELECT p.id,p.state FROM translation_workbench_publication_runs p
            JOIN translation_workbench_operations o ON o.id=p.id
            WHERE {$filter}p.plan::jsonb @> ?::jsonb
            ORDER BY o.completed_at DESC LIMIT 1", $params)->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private function scalarRevision(?int $key, string $locale): ?array
    {
        if ($key === null) {
            return null;
        }

        return $this->query("SELECT r.* FROM translation_workbench_value_slots s JOIN translation_workbench_value_revisions r ON r.id=s.current_revision_id WHERE s.key_id=? AND s.locale=? AND s.kind='scalar'", [$key, $locale])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private function translationEditorValues(?int $key, ?string $name, ?string $namespace, string $locale, ?array $revision): array
    {
        if ($name === null) {
            return ['sourceText' => null, 'sourceRevision' => null, 'fileValue' => null, 'published' => []];
        }

        $published = $this->query("SELECT e.value,e.path,s.sha256 FROM published_value_evidence e JOIN published_value_sources s USING(baseline_hash,path,locale) WHERE e.key_id=? AND e.locale=? AND e.state='linked' AND e.full_name=?", [$key, $locale, $name])->fetchAll(PDO::FETCH_ASSOC);
        foreach ($published as &$evidence) {
            $evidence['current'] = ! str_starts_with($evidence['path'], '/') && ! in_array('..', explode('/', $evidence['path']), true)
                && @hash_file('sha256', ($this->sourceRoot ?? base_path()).'/'.$evidence['path']) === $evidence['sha256'];
        }
        unset($evidence);
        $sourceRevision = $locale === 'en' ? $revision : $this->scalarRevision($key, 'en');
        $fileValue = null;
        $sourceFileValue = null;
        if (($revision === null || $sourceRevision === null) && ($namespace ?? '') === ''
            && preg_match('/^[a-z0-9_-]+\.[a-zA-Z0-9_.-]+$/D', $name)) {
            foreach ($this->translationFiles((int) $key, $name, array_unique([$locale, 'en'])) as $file) {
                if (array_key_exists('value', $file)) {
                    if ($file['locale'] === $locale && $revision === null) {
                        $fileValue = $file;
                    }
                    if ($file['locale'] === 'en') {
                        $sourceFileValue = $file['value'];
                    }
                }
            }
        }
        $sourceText = $sourceRevision['value'] ?? $sourceFileValue;
        if ($key !== null && $sourceText === null) {
            $sourceEvidence = $this->query("SELECT e.value,e.path,s.sha256 FROM published_value_evidence e JOIN published_value_sources s USING(baseline_hash,path,locale) WHERE e.key_id=? AND e.locale='en' AND e.state='linked' AND e.full_name=?", [$key, $name])->fetchAll(PDO::FETCH_ASSOC);
            if (count($sourceEvidence) === 1) {
                $e = $sourceEvidence[0];
                if (! str_starts_with($e['path'], '/') && ! in_array('..', explode('/', $e['path']), true)
                    && @hash_file('sha256', ($this->sourceRoot ?? base_path()).'/'.$e['path']) === $e['sha256']) {
                    $sourceText = $e['value'];
                }
            }
        }

        return ['sourceText' => $sourceText, 'sourceRevision' => $sourceRevision['id'] ?? null, 'fileValue' => $fileValue, 'published' => $published];
    }

    private function openShortTrackSource(int $finding): ?string
    {
        $row = $this->query("SELECT COALESCE(f.raw_literal,f.suggested_literal) AS source
            FROM translation_workbench_findings f
            WHERE f.id=? AND f.status='active' AND NOT EXISTS (
                SELECT 1 FROM translation_workbench_key_findings l WHERE l.finding_id=f.id AND l.valid_to IS NULL
            )", [$finding])->fetch(PDO::FETCH_ASSOC);

        return $row['source'] ?? null;
    }

    public function shortTrackFindingIsOpen(int $finding): bool
    {
        return $this->openShortTrackSource($finding) !== null;
    }

    private const SHORT_TRACK_CANDIDATES = " WHERE f.id<>? AND f.status='active' AND l.id IS NULL
        AND f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))";

    private const SHORT_TRACK_FINDING_FIELDS = 'SELECT f.id,s.path,f.source_line,f.source_column';

    public function shortTrackCandidates(int $finding, int $page): LengthAwarePaginator
    {
        $source = $this->openShortTrackSource($finding);
        $perPage = 25;
        $rows = [];
        $count = 0;
        if ($source !== null && trim($source) !== '') {
            $from = self::FINDINGS.self::SHORT_TRACK_CANDIDATES;
            $matches = $this->candidateIdsJson($finding);
            $count = (int) $this->query('SELECT count(*)'.$from, [$finding, $matches])->fetchColumn();
            $page = max(1, min($page, (int) ceil($count / $perPage)));
            $rows = $this->query(self::SHORT_TRACK_FINDING_FIELDS.',f.raw_expression'.$from.' ORDER BY f.id LIMIT ? OFFSET ?',
                [$finding, $matches, $perPage, ($page - 1) * $perPage])->fetchAll(PDO::FETCH_ASSOC);
        }

        return new LengthAwarePaginator($rows, $count, $perPage, $page, ['pageName' => 'shortTrackCandidatesPage']);
    }

    public function shortTrackCandidateIds(int $finding): array
    {
        $source = $this->openShortTrackSource($finding);
        if ($source === null || trim($source) === '') {
            return [];
        }

        return array_map('strval', $this->query(
            'SELECT f.id'.self::FINDINGS.self::SHORT_TRACK_CANDIDATES.' ORDER BY f.id',
            [$finding, $this->candidateIdsJson($finding)],
        )->fetchAll(PDO::FETCH_COLUMN));
    }

    public function shortTrackFindingSelection(int $finding, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $ids = array_values(array_unique(array_map('intval', $ids)));
        $source = $this->openShortTrackSource($finding);
        $rows = $source === null || trim($source) === '' ? [] : $this->query(
            self::SHORT_TRACK_FINDING_FIELDS.self::FINDINGS.self::SHORT_TRACK_CANDIDATES.
            ' AND f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb)) ORDER BY f.id',
            [$finding, $this->candidateIdsJson($finding), json_encode($ids, JSON_THROW_ON_ERROR)],
        )->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows) !== count($ids)) {
            throw new RuntimeException(__('Select open findings with the same source text, translation function and arguments.'));
        }

        return $rows;
    }

    public function shortTrackPreview(int $finding, ?int $key, string $name, string $locale): array
    {
        $captured = $this->openShortTrackSource($finding);
        if ($captured === null) {
            throw new RuntimeException(__('translation-workbench.short-track.short_track_requires_an_active_unassigned_finding_with_captured_source_text'));
        }

        return $this->shortTrackTranslationContext($finding, $captured, $key, $name, $locale);
    }

    private function shortTrackTranslationContext(int $finding, string $captured, ?int $key, string $name, string $locale): array
    {
        if ($key !== null && ! $this->query("SELECT 1 FROM translation_workbench_key_names WHERE key_id=? AND namespace='' AND full_name=? AND valid_to IS NULL", [$key, $name])->fetchColumn()) {
            throw new RuntimeException(__('The selected translation key changed. Choose the key again.'));
        }

        $revision = $this->scalarRevision($key, $locale);
        $values = $this->translationEditorValues($key, $name, '', $locale, $revision);
        $published = array_values(array_filter($values['published'], static fn (array $evidence) => $evidence['current']));
        $target = $revision['value'] ?? $values['fileValue']['value'] ?? null;
        if ($target === null && count($published) > 1) {
            throw new RuntimeException(__('Multiple published values are available for this translation. Review them in the finding editor.'));
        }
        $target ??= $published[0]['value'] ?? null;
        $others = $key === null ? 0 : (int) $this->query("SELECT count(*) FROM translation_workbench_key_findings l JOIN translation_workbench_findings f ON f.id=l.finding_id WHERE l.key_id=? AND l.valid_to IS NULL AND f.status='active' AND f.id<>?", [$key, $finding])->fetchColumn();

        return [
            'source' => (string) ($values['sourceText'] ?? $captured),
            'sourceRevision' => isset($values['sourceRevision']) ? (int) $values['sourceRevision'] : null,
            'target' => $target === null ? null : (string) $target,
            'targetRevision' => isset($revision['id']) ? (int) $revision['id'] : null,
            'otherFindings' => $others,
        ];
    }

    public static function shortTrackAdditionalAssignmentReason(): string
    {
        return __('Initial assigning of shared / ui translations translation key for shared / ui candidates.', locale: 'en');
    }

    public function saveShortTrack(string $operation, int $finding, array $selection, string $locale, array $preview, ?string $value, int $actor, ?string $reason, ?string $reasonLocale, array $additionalFindings = []): array
    {
        return (new BaselineOperation($this->db))->run($operation, 'short_track',
            [$finding, $selection, $locale, $preview, $value, $actor, $reason, $reasonLocale, $additionalFindings],
            function () use ($operation, $finding, $selection, $locale, $preview, $value, $actor, $reason, $reasonLocale, $additionalFindings) {
                $additionalIds = array_map('intval', array_column($additionalFindings, 'id'));
                $ids = array_unique([$finding, ...$additionalIds]);
                sort($ids, SORT_NUMERIC);
                foreach ($ids as $id) {
                    $this->activeLink($id, null);
                }
                if ($this->shortTrackFindingSelection($finding, $additionalIds) !== $additionalFindings) {
                    throw new RuntimeException(__('The reviewed findings changed. Review the selection again.'));
                }
                $captured = $this->openShortTrackSource($finding);
                if ($captured === null) {
                    throw new RuntimeException(__('translation-workbench.short-track.short_track_requires_an_active_unassigned_finding_with_captured_source_text'));
                }

                $key = $selection['key'];
                $name = $selection['name'];
                $assignment = $this->assign($finding, (int) $key, null, $actor, $selection['reason'], $key === null ? $name : null, $selection['reason_locale']);

                if ($this->shortTrackTranslationContext($finding, $captured, $assignment['key'], $name, $locale) !== $preview) {
                    throw new RuntimeException(__('The source text, translation or linked findings changed. Review the current values before saving.'));
                }

                $additionalReason = self::shortTrackAdditionalAssignmentReason();
                foreach ($additionalIds as $index => $id) {
                    $this->writeKeyAssignment($id, $assignment['key'], null, $operation, $actor, $additionalReason,
                        eventIndex: $index, reasonLocale: 'en');
                }

                if ($key === null) {
                    if ($value === null || $reason === null) {
                        throw new RuntimeException(__('Enter a translation draft and reason for the new key.'));
                    }

                    $drafts = [
                        'en' => ['value' => $preview['source'], 'revision' => $preview['sourceRevision']],
                        $locale => ['value' => $value, 'revision' => $preview['targetRevision']],
                    ];
                    $this->saveDrafts($finding, $assignment['key'], $assignment['link'], $drafts, $actor, $reason, $reasonLocale);
                }

                return $assignment;
            });
    }

    public function linkedFindings(int $key, int $page, int $perPage, string $pageName = 'linkedFindingsPage', bool $activeOnly = false): LengthAwarePaginator
    {
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        $from = ' FROM translation_workbench_key_findings l
            JOIN translation_workbench_findings f ON f.id=l.finding_id
            WHERE l.key_id=? AND l.valid_to IS NULL'.($activeOnly ? " AND f.status='active'" : '');
        $count = (int) $this->query('SELECT count(*)'.$from, [$key])->fetchColumn();
        $page = max(1, min($page, (int) ceil($count / $perPage)));
        $active = $activeOnly ? " AND f.status='active'" : '';
        $rows = $this->query('SELECT f.id,f.status,s.path,f.source_line FROM translation_workbench_key_findings l
            JOIN translation_workbench_findings f ON f.id=l.finding_id JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            WHERE l.key_id=? AND l.valid_to IS NULL'.$active.' ORDER BY f.id LIMIT ? OFFSET ?',
            [$key, $perPage, ($page - 1) * $perPage])->fetchAll(PDO::FETCH_ASSOC);

        return new LengthAwarePaginator($rows, $count, $perPage, $page, ['pageName' => $pageName]);
    }

    /** Read current-generation history without resolving a legacy timeline-chain ID. */
    public function workingFindingHistory(int $finding, string $locale, int $page): ?array
    {
        $history = (new WorkingFindingHistory($this->db))->page($finding, $locale, $page);
        if ($history === null) {
            return null;
        }

        $row = $history['finding'];
        $values = [];
        if ($row['key_id'] !== null) {
            $locales = array_unique(['en', $locale]);
            $values = $this->savedLanguageVariants((int) $row['key_id'], $locales);
            $missing = array_diff($locales, array_keys($values));
            if ($missing !== [] && ($row['namespace'] ?? '') === ''
                && preg_match('/^[a-z0-9_-]+\.[a-zA-Z0-9_.-]+$/D', $row['full_name'] ?? '')) {
                foreach ($this->translationFiles((int) $row['key_id'], $row['full_name'], $missing) as $file) {
                    if (array_key_exists('value', $file)) {
                        $values[$file['locale']] = $file;
                    }
                }
            }
        }

        return $history + [
            'sourceLiteral' => $values['en']['value'] ?? $row['raw_literal'] ?? $row['suggested_literal'],
            'targetLiteral' => $values[$locale]['value'] ?? null,
        ];
    }

    private function findingRevisionReview(?array $revision, ?array $sourceIssueApprovals = null): ?array
    {
        if ($revision === null) {
            return null;
        }

        $review = RevisionReviewContext::snapshot($this->db, (int) $revision['id']);
        $review['latest'] = $this->query('SELECT decision,actor_id,reason,occurred_at FROM translation_workbench_reviews WHERE id=?', [$review['latest_decision']])->fetch(PDO::FETCH_ASSOC) ?: null;
        $review['approved'] = (new BaselineRevisionReviewer($this->db))->approvalIsCurrent((int) $revision['id'], $sourceIssueApprovals);

        return $review;
    }

    public function recentHistory(int $finding): array
    {
        $this->db->beginTransaction();
        try {
            $this->db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ, READ ONLY');
            $row = $this->query('SELECT l.key_id'.self::FINDINGS.' WHERE f.id=?', [$finding])->fetch(PDO::FETCH_ASSOC);
            if (! $row) {
                throw new RuntimeException('Finding not found.');
            }
            $history = $this->findingHistory($finding, $row['key_id']);
            $this->db->commit();

            return $history;
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    private function findingHistory(int $finding, ?int $key): array
    {
        $history = $this->query("SELECT id,event_type,actor_id,reason,occurred_at,details FROM translation_workbench_events WHERE details->>'finding'=? OR details @> ?::jsonb OR details @> ?::jsonb OR details->>'key'=? OR details->>'revision' IN (SELECT r.id::text FROM translation_workbench_value_revisions r JOIN translation_workbench_value_slots s ON s.id=r.slot_id WHERE s.key_id=?) OR operation_id IN (SELECT id FROM translation_workbench_publication_runs WHERE plan::jsonb @> ?::jsonb) ORDER BY id DESC LIMIT 50", [(string) $finding, json_encode(['successors' => [['predecessor' => $finding]]], JSON_THROW_ON_ERROR), json_encode(['successors' => [['successor' => $finding]]], JSON_THROW_ON_ERROR), (string) ($key ?? ''), $key, json_encode(['contexts' => [['context' => ['key_id' => $key]]]], JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_ASSOC);
        foreach ($history as &$event) {
            $details = json_decode($event['details'], true, flags: JSON_THROW_ON_ERROR);
            $event['successors'] = $details['successors'] ?? [];
        }
        unset($event);
        // Read the full JSON value once. OFFSET 0 prevents inlining the extraction for each predicate.
        $scans = $this->query("SELECT id,result,completed_at FROM translation_workbench_operations o
            CROSS JOIN LATERAL (SELECT o.result #> '{}' AS doc OFFSET 0) r
            WHERE kind='complete_rescan' AND (r.doc @> ?::jsonb OR r.doc @> ?::jsonb OR r.doc @> ?::jsonb OR r.doc @> ?::jsonb)
            ORDER BY completed_at DESC,id DESC LIMIT 50", [
            json_encode(['created' => [$finding]], JSON_THROW_ON_ERROR),
            json_encode(['removed' => [$finding]], JSON_THROW_ON_ERROR),
            json_encode(['moved' => [['predecessor' => $finding]]], JSON_THROW_ON_ERROR),
            json_encode(['moved' => [['successor' => $finding]]], JSON_THROW_ON_ERROR),
        ])->fetchAll(PDO::FETCH_ASSOC);
        foreach ($scans as $scan) {
            $result = json_decode($scan['result'], true, flags: JSON_THROW_ON_ERROR);
            $pairs = array_values(array_filter($result['moved'] ?? [], fn ($pair) => (int) $pair['predecessor'] === $finding || (int) $pair['successor'] === $finding));
            $type = $pairs !== [] ? 'scan_finding_moved' : (in_array($finding, $result['created'] ?? [], true) ? 'scan_finding_created' : 'scan_finding_removed');
            $history[] = ['id' => $scan['id'], 'event_type' => $type, 'actor_id' => null,
                'occurred_at' => $scan['completed_at'], 'successors' => $pairs,
                'reason' => match ($type) {
                    'scan_finding_moved' => 'Position changed in the same source file; predecessor and successor are linked.',
                    'scan_finding_created' => 'Source occurrence captured by the scanner.',
                    default => 'Source occurrence absent from the completed scan scope; finding archived.',
                }];
        }
        usort($history, fn ($left, $right) => strcmp($right['occurred_at'], $left['occurred_at']) ?: strcmp((string) $right['id'], (string) $left['id']));

        return array_slice($history, 0, 50);
    }

    public function sourcePreview(int $finding, int $key, int $link, string $sourceLocale): array
    {
        $context = $this->inspectForSourceReplacement($finding, $sourceLocale);
        if ((int) $context['finding']['key_id'] !== $key || (int) $context['finding']['link_id'] !== $link) {
            throw new RuntimeException('The key assignment changed. Reopen the finding before previewing its source.');
        }

        $preview = (new SourceReplacementPreview)->inspect($context, $sourceLocale, $this->sourceRoot ?? base_path(), $this->languageRoot ?? lang_path());
        $current = $this->inspectForSourceReplacement($finding, $sourceLocale);
        if ($current['finding'] !== $context['finding'] || ($current['review']['fingerprint'] ?? null) !== ($context['review']['fingerprint'] ?? null)) {
            throw new RuntimeException('Finding or approval changed during preview. Reopen the finding.');
        }

        return $preview;
    }

    public function review(int $revision, string $fingerprint, bool $approve, int $actor, string $reason, ?string $reasonLocale = null): array
    {
        return (new BaselineRevisionReviewer($this->db))->decide((string) Str::uuid(), $revision, $fingerprint, $approve, $actor, $reason, $reasonLocale);
    }

    public function reviewMany(array $revisions, bool $approve, int $actor, string $reason, ?string $reasonLocale = null): array
    {
        return (new BaselineRevisionReviewer($this->db))->decideMany((string) Str::uuid(), $revisions, $approve, $actor, $reason, $reasonLocale);
    }

    private function activeLink(int $finding, ?int $expected): ?array
    {
        $status = $this->query('SELECT status FROM translation_workbench_findings WHERE id=? FOR UPDATE', [$finding])->fetchColumn();
        if ($status !== 'active') {
            throw new RuntimeException('This finding is no longer active. Reload its current source occurrence.');
        }
        $link = $this->query('SELECT id,key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$finding])->fetch(PDO::FETCH_ASSOC) ?: null;
        if (($link ? (int) $link['id'] : null) !== $expected) {
            throw new RuntimeException('The key assignment changed. Reopen the finding before saving.');
        }

        return $link;
    }

    /** Unknown or conflicting historical language evidence is never guessed. */
    public function reasonLocales(string $kind): array
    {
        if ($kind === 'publication') {
            $rows = $this->query("SELECT plan::jsonb->>'reason' AS reason, CASE
                WHEN count(*) FILTER (WHERE plan::jsonb->>'reasonLocale' IS NULL) = 0
                    AND count(DISTINCT plan::jsonb->>'reasonLocale') = 1
                THEN min(plan::jsonb->>'reasonLocale') ELSE NULL END AS locale
                FROM translation_workbench_publication_runs GROUP BY plan::jsonb->>'reason'")->fetchAll(PDO::FETCH_ASSOC);

            return array_column($rows, 'locale', 'reason');
        }
        $types = match ($kind) {
            'change' => ['value_changed'],
            'review' => ['revision_approved', 'revision_approval_revoked'],
            'assignment' => ['key_assigned', 'key_created_and_assigned'],
            default => throw new RuntimeException('Unknown reason category.'),
        };
        $marks = implode(',', array_fill(0, count($types), '?'));
        $rows = $this->query("SELECT reason, CASE
            WHEN count(*) FILTER (WHERE details->>'reason_locale' IS NULL) = 0
                AND count(DISTINCT details->>'reason_locale') = 1
            THEN min(details->>'reason_locale') ELSE NULL END AS locale
            FROM translation_workbench_events WHERE event_type IN ($marks)
            GROUP BY reason", $types)->fetchAll(PDO::FETCH_ASSOC);

        return array_column($rows, 'locale', 'reason');
    }

    private function validateReasonLocale(?string $locale): void
    {
        if ($locale !== null && ! preg_match('/^[a-z]{2,3}(?:[-_][a-zA-Z0-9]{2,8})*$/D', $locale)) {
            throw new RuntimeException('Invalid reason language.');
        }
    }

    public function changeReasons(): array
    {
        return $this->query("SELECT reason FROM translation_workbench_events WHERE event_type='value_changed'
            AND length(trim(reason)) BETWEEN 3 AND 2000 GROUP BY reason ORDER BY max(id) DESC LIMIT 100")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function workflowReasons(string $kind): array
    {
        if ($kind === 'source') {
            return $this->query(<<<'SQL'
                SELECT prepared.result->>'reason' AS reason
                FROM translation_workbench_operations prepared
                WHERE prepared.kind='source_replacement_prepared'
                    AND length(trim(prepared.result->>'reason')) BETWEEN 3 AND 2000
                    AND NOT EXISTS (
                        SELECT 1
                        FROM translation_workbench_operations workflow
                        CROSS JOIN LATERAL jsonb_array_elements(workflow.result->'selection') AS item
                        WHERE workflow.kind='automatic_workflow_started'
                            AND workflow.result->>'applySource'='true'
                            AND item->>'source'=prepared.result->>'batch'
                    )
                GROUP BY prepared.result->>'reason'
                ORDER BY max(prepared.completed_at) DESC LIMIT 100
                SQL)->fetchAll(PDO::FETCH_COLUMN);
        }
        if ($kind === 'publication') {
            return $this->query("SELECT plan::jsonb->>'reason' AS reason FROM translation_workbench_publication_runs p
                JOIN translation_workbench_operations o ON o.id=p.id
                WHERE length(trim(plan::jsonb->>'reason')) BETWEEN 3 AND 2000
                AND trim(plan::jsonb->>'reason') !~ ?
                GROUP BY plan::jsonb->>'reason' ORDER BY max(o.completed_at) DESC LIMIT 100",
                ['^Automatically published approved revisions \(automatic workflow [[:xdigit:]]{8}(-[[:xdigit:]]{4}){3}-[[:xdigit:]]{12}, key #[0-9]+\)\.$']
            )->fetchAll(PDO::FETCH_COLUMN);
        }
        $types = match ($kind) {
            'review' => ['revision_approved', 'revision_approval_revoked'],
            'closure' => ['publication_closed_without_writing'],
            'source_closure' => ['source_replacement_closed'],
            'source_position' => ['source_movement_reconciled', 'source_removal_confirmed', 'duplicate_source_capture_archived'],
            'source_position_moved' => ['source_movement_reconciled'],
            'source_position_removed' => ['source_removal_confirmed'],
            'source_position_duplicate' => ['duplicate_source_capture_archived'],
            default => throw new RuntimeException('Unknown reason category.'),
        };
        $marks = implode(',', array_fill(0, count($types), '?'));
        $manualReviewOnly = '';
        if ($kind === 'review') {
            $manualReviewOnly = "AND (event_type <> 'revision_approved' OR trim(reason) !~ ?)";
            $types[] = '^Automatically approved saved revision \(automatic workflow [[:xdigit:]]{8}(-[[:xdigit:]]{4}){3}-[[:xdigit:]]{12}, key #[0-9]+\)\.$';
        }

        return $this->query("SELECT reason FROM translation_workbench_events WHERE event_type IN ($marks)
            AND length(trim(reason)) BETWEEN 3 AND 2000 $manualReviewOnly
            GROUP BY reason ORDER BY max(id) DESC LIMIT 100", $types)->fetchAll(PDO::FETCH_COLUMN);
    }

    public function assignmentReasons(): array
    {
        return $this->query(
            "SELECT reason FROM translation_workbench_events WHERE event_type IN ('key_assigned', 'key_created_and_assigned') AND length(trim(reason)) BETWEEN 3 AND 2000 GROUP BY reason ORDER BY max(id) DESC LIMIT 100"
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function sharedAssignmentReason(int $finding): ?string
    {
        $assignment = $this->query(<<<'SQL'
            SELECT target.id AS link_id, COALESCE(batch.reason, own.reason) AS reason
            FROM translation_workbench_findings reference
            JOIN translation_workbench_key_findings target ON target.finding_id=reference.id AND target.valid_to IS NULL
            LEFT JOIN LATERAL (
                SELECT e.reason FROM translation_workbench_key_findings l
                JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
                JOIN translation_workbench_events e ON e.details->>'link'=l.id::text AND e.event_type='key_assigned'
                JOIN translation_workbench_operations o ON o.id=e.operation_id AND o.kind='shared_key_assignment'
                WHERE l.key_id=target.key_id AND l.valid_to IS NULL
                  AND f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))
                ORDER BY e.id DESC LIMIT 1
            ) batch ON true
            LEFT JOIN LATERAL (
                SELECT e.reason FROM translation_workbench_events e
                WHERE e.details->>'link'=target.id::text AND e.event_type IN ('key_assigned','key_created_and_assigned')
                ORDER BY e.id DESC LIMIT 1
            ) own ON true
            WHERE reference.id=? AND reference.status='active'
            SQL, [$this->candidateIdsJson($finding), $finding])->fetch(PDO::FETCH_ASSOC);

        return $assignment ? ($assignment['reason'] ?? $this->inheritedAssignmentReason((int) $assignment['link_id'])) : null;
    }

    private function inheritedAssignmentReason(int $link): ?string
    {
        $reason = $this->query(<<<'SQL'
            WITH RECURSIVE assignment_links AS (
                SELECT id, finding_id, key_id, valid_from, 0 AS distance
                FROM translation_workbench_key_findings WHERE id=?
                UNION ALL
                SELECT previous_link.id, previous_link.finding_id, previous_link.key_id, previous_link.valid_from, current_link.distance+1
                FROM assignment_links current_link
                JOIN translation_workbench_findings successor ON successor.id=current_link.finding_id
                JOIN translation_workbench_findings predecessor ON predecessor.id=successor.predecessor_id
                    AND predecessor.id<successor.id
                JOIN translation_workbench_key_findings previous_link ON previous_link.finding_id=predecessor.id
                    AND previous_link.key_id=current_link.key_id
                    AND previous_link.valid_to=current_link.valid_from AND previous_link.valid_to=predecessor.retired_at
                JOIN translation_workbench_operations receipt ON receipt.id=successor.captured_scan_id
                    AND (successor.source_file_id=predecessor.source_file_id OR (
                        receipt.kind='complete_rescan' AND successor.raw_expression=predecessor.raw_expression
                        AND receipt.result->'moved' @> jsonb_build_array(jsonb_build_object(
                            'predecessor',predecessor.id,'successor',successor.id,'evidence',jsonb_build_object('method','cross_file_window')))))
                CROSS JOIN LATERAL (SELECT jsonb_build_array(jsonb_build_object('predecessor',predecessor.id,'successor',successor.id)) AS pair) transition
                WHERE current_link.id=(SELECT min(id) FROM translation_workbench_key_findings WHERE finding_id=successor.id)
                  AND (
                    (receipt.kind='complete_rescan' AND receipt.result->'moved' @> transition.pair)
                    OR (receipt.kind IN ('source_replacement_applied','source_position_decision','confirmed_source_rewrite')
                        AND receipt.result->'successors' @> transition.pair)
                  )
            )
            SELECT event.reason
            FROM assignment_links link
            JOIN translation_workbench_events event ON event.details->>'link'=link.id::text
            WHERE link.distance>0 AND event.event_type IN ('key_assigned','key_created_and_assigned')
            ORDER BY link.distance,event.id DESC LIMIT 1
            SQL, [$link])->fetchColumn();

        return $reason === false ? null : $reason;
    }

    public function assign(int $finding, int $key, ?int $expectedLink, int $actor, string $reason, ?string $newName = null, ?string $reasonLocale = null): array
    {
        $this->validateReasonLocale($reasonLocale);
        if ($actor < 1 || trim($reason) === '') {
            throw new RuntimeException('An actor and a reason are required.');
        }
        if ($newName !== null && ! preg_match(TranslationKeyInput::PATTERN, $newName)) {
            throw new RuntimeException('Use a group and at least two key segments, for example ui.button.save.');
        }
        if ($newName !== null) {
            TranslationKeySegments::configured()->assertAllowed($newName);
        } else {
            $name = $this->query('SELECT namespace,full_name FROM translation_workbench_key_names WHERE key_id=? AND valid_to IS NULL', [$key])->fetch(PDO::FETCH_ASSOC);
            TranslationKeySegments::configured()->assertAllowed(($name['namespace'] ?? '') === '' ? ($name['full_name'] ?? '') : '');
        }
        $operation = (string) Str::uuid();

        return (new BaselineOperation($this->db))->run($operation, 'key_assignment', [$finding, $key, $expectedLink, $actor, $reason, $newName, $reasonLocale], function () use ($operation, $finding, $key, $expectedLink, $actor, $reason, $newName, $reasonLocale) {
            $link = $this->activeLink($finding, $expectedLink);
            if ($newName !== null) {
                $this->query('SELECT pg_advisory_xact_lock(hashtextextended(?,0))', ['key-name:default-namespace']);
                if ($this->query("SELECT 1 FROM translation_workbench_key_names WHERE namespace='' AND full_name=? AND valid_to IS NULL", [$newName])->fetchColumn()) {
                    throw new RuntimeException('This key already exists. Select the existing key explicitly.');
                }
                if ($this->query("SELECT 1 FROM translation_workbench_key_names WHERE namespace='' AND valid_to IS NULL AND (left(full_name,length(?)+1)=?||'.' OR left(?,length(full_name)+1)=full_name||'.')", [$newName, $newName, $newName])->fetchColumn()) {
                    throw new RuntimeException('The key conflicts with an existing scalar or parent key. Choose a different key path.');
                }
                $key = (int) $this->query('INSERT INTO translation_workbench_keys DEFAULT VALUES RETURNING id')->fetchColumn();
                $this->query('INSERT INTO translation_workbench_key_names(key_id,full_name) VALUES (?,?)', [$key, $newName]);
            }
            $lock = array_unique([$key, ...($link ? [(int) $link['key_id']] : [])]);
            sort($lock, SORT_NUMERIC);
            foreach ($lock as $id) {
                if (! $this->query('SELECT id FROM translation_workbench_keys WHERE id=? FOR UPDATE', [$id])->fetchColumn()) {
                    throw new RuntimeException('Unknown key.');
                }
            }

            return $this->writeKeyAssignment($finding, $key, $link, $operation, $actor, $reason, $newName !== null, reasonLocale: $reasonLocale);
        });
    }

    /** Build a reviewable assignment plan; a text match never assigns a key automatically. */
    public function previewSharedAssignment(int $reference, array $ids): array
    {
        if ($ids === []) {
            throw new RuntimeException('Select at least one matching finding.');
        }
        foreach ($ids as $id) {
            if (! ctype_digit((string) $id) || (int) $id < 1 || strlen((string) $id) > 18) {
                throw new RuntimeException('Invalid finding selection.');
            }
        }
        $ids = array_values(array_unique(array_map('intval', $ids)));
        sort($ids, SORT_NUMERIC);
        $fields = 'SELECT f.id,f.status,f.raw_expression,f.suggested_key,s.path,f.source_line,f.source_column,
            COALESCE(f.raw_literal,f.suggested_literal) AS literal,l.id AS link_id,l.key_id,n.namespace,n.full_name';
        $source = $this->query($fields.self::FINDINGS.' WHERE f.id=?', [$reference])->fetch(PDO::FETCH_ASSOC);
        if (! $source || $source['status'] !== 'active' || ! $source['key_id'] || ! $source['full_name']) {
            throw new RuntimeException('Assign a key to the active reference finding first.');
        }
        TranslationKeySegments::configured()->assertAllowed($source['namespace'] === '' ? $source['full_name'] : '');
        $rows = $this->query($fields.self::FINDINGS.' WHERE f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb)) ORDER BY f.id',
            [json_encode($ids, JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_ASSOC);
        if (count($rows) !== count($ids)) {
            throw new RuntimeException('A selected finding no longer exists.');
        }
        $signature = CandidateExpression::signature($source['raw_expression'], (string) $source['literal']);
        foreach ($rows as $row) {
            $sameKey = (int) $row['key_id'] === (int) $source['key_id'];
            $sameExpression = trim((string) $source['literal']) !== '' && $row['literal'] === $source['literal']
                && CandidateExpression::signature($row['raw_expression'], $row['literal']) === $signature;
            if ($row['status'] !== 'active' || (! $sameKey && ! $sameExpression)) {
                throw new RuntimeException('Select active findings with matching translation calls or the same assigned key.');
            }
        }

        return ['reference' => $source, 'findings' => $rows];
    }

    /** All links are changed together, or none are changed if the reviewed state is stale. */
    public function assignShared(array $plan, int $actor, string $reason, ?string $reasonLocale = null): array
    {
        $this->validateReasonLocale($reasonLocale);
        if ($actor < 1 || strlen(trim($reason)) < 3 || strlen($reason) > 2000) {
            throw new RuntimeException('An actor and a reason are required.');
        }
        $reference = (int) ($plan['reference']['id'] ?? 0);
        $ids = array_column($plan['findings'] ?? [], 'id');
        if (! $reference || $ids === []) {
            throw new RuntimeException('Review the selected findings before confirming.');
        }
        $operation = (string) Str::uuid();

        return (new BaselineOperation($this->db))->run($operation, 'shared_key_assignment',
            [$plan, $actor, $reason, $reasonLocale], function () use ($plan, $reference, $ids, $actor, $reason, $operation, $reasonLocale) {
                $snapshots = [$plan['reference'], ...$plan['findings']];
                usort($snapshots, fn ($a, $b) => $a['id'] <=> $b['id']);
                foreach ($snapshots as $row) {
                    $this->activeLink((int) $row['id'], isset($row['link_id']) ? (int) $row['link_id'] : null);
                }
                $keys = array_values(array_unique(array_filter(array_column($snapshots, 'key_id'))));
                sort($keys, SORT_NUMERIC);
                foreach ($keys as $key) {
                    $this->query('SELECT id FROM translation_workbench_keys WHERE id=? FOR UPDATE', [$key]);
                }
                if ($this->previewSharedAssignment($reference, $ids) !== $plan) {
                    throw new RuntimeException('The reviewed findings or key changed. Review the selection again.');
                }
                $target = (int) $plan['reference']['key_id'];
                $links = [];
                foreach ($plan['findings'] as $row) {
                    $links[] = $this->writeKeyAssignment((int) $row['id'], $target,
                        $row['key_id'] ? ['key_id' => $row['key_id'], 'id' => $row['link_id']] : null,
                        $operation, $actor, $reason, eventIndex: count($links), reasonLocale: $reasonLocale);
                }

                return ['key' => $target, 'links' => $links];
            });
    }

    private function writeKeyAssignment(int $finding, int $key, ?array $link, string $operation, int $actor, string $reason, bool $created = false, int $eventIndex = 0, ?string $reasonLocale = null): array
    {
        if ($link && (int) $link['key_id'] === $key) {
            return ['key' => $key, 'link' => (int) $link['id']];
        }
        $this->query('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$finding]);
        $id = (int) $this->query('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?) RETURNING id', [$finding, $key])->fetchColumn();
        $this->query('INSERT INTO translation_workbench_events(operation_id,event_index,event_type,actor_id,reason,details) VALUES (?,?,?,?,?,?)', [$operation, $eventIndex, $created ? 'key_created_and_assigned' : 'key_assigned', $actor, $reason, json_encode(['finding' => $finding, 'key' => $key, 'previous_key' => $link['key_id'] ?? null, 'link' => $id, 'reason_locale' => $reasonLocale], JSON_THROW_ON_ERROR)]);

        return ['key' => $key, 'link' => $id];
    }

    private function sourceReplacementGroups(): SourceReplacementGroups
    {
        return new SourceReplacementGroups($this->db, $this->sourceRoot, $this->languageRoot);
    }

    public function remainingSourceGroupIds(int $key): array
    {
        return $this->sourceReplacementGroups()->remainingIds($key);
    }

    public function checkSourceReplacementGroup(int $key, array $expectedIds): array
    {
        return $this->sourceReplacementGroups()->check($key, $expectedIds);
    }

    public function sourceReplacementComparison(int $finding, ?int $key): array
    {
        $row = $this->query('SELECT f.id,f.suggested_key,f.raw_expression,f.raw_source_code_literal,f.raw_literal,f.source_line,f.source_column,s.path,l.key_id,n.full_name,scan.created_at AS captured_at'.
            self::FINDINGS." JOIN translation_workbench_scan_runs scan ON scan.id=f.captured_scan_id WHERE f.id=? AND f.status='active'".($key === null ? '' : ' AND l.key_id=?'), $key === null ? [$finding] : [$finding, $key])->fetch(PDO::FETCH_ASSOC);
        if (! $row) {
            throw new RuntimeException('The finding or its key assignment changed. Release the selection and check again.');
        }
        $check = (new SourceOccurrenceCheck)->inspect($row, $this->sourceRoot ?? base_path(), includeChangedCalls: true);
        $decision = (new SourcePositionDecision($this->db, $this->sourceRoot ?? base_path()))->prepare($finding, $row['key_id'] === null ? null : (int) $row['key_id']);
        if ($decision['evidence']['state'] !== $check['state'] || $decision['evidence']['sha256'] !== ($check['sha256'] ?? null)) {
            throw new RuntimeException('Source changed during comparison. Open it again.');
        }
        $root = $this->sourceRoot ?? base_path();
        $group = $decision['group'];
        if ($group && ! $group['fully_covered']) {
            $plan = $this->sourceScanPlan($row['path'], $check['sha256']);
            $positions = CompleteRescanPlan::actionablePositions($plan);
            $pending = array_column(array_filter($group['stored'], fn ($record) => ! $record['confirmed']), null, 'id');
            $moves = [];
            foreach (array_intersect_key($positions, $pending) as $id => $position) {
                if (isset($position['to'])) {
                    $moves[$id] = ['from' => $position['from'], 'to' => $position['to']];
                }
            }
            $checks = array_intersect_key($plan['window_checks'] ?? [], $pending);
            if ($checks) {
                $decision['window_checks'] = $checks;
                $decision['window_targets'] = array_flip(array_map(fn ($move) => $move['to'], array_intersect_key($moves, $checks)));
                $decision['planned_surplus'] = array_keys(array_filter(array_intersect_key($positions, $checks),
                    fn ($position) => $position['state'] === 'surplus'));
            }
            if ((isset($moves[$finding]) && (count($moves) === count($pending) || isset($checks[$finding])))
                || in_array($finding, $decision['planned_surplus'] ?? [], true)) {
                $decision['planned_moves'] = $moves;
                foreach ($plan['created'] ?? [] as $capture) {
                    $position = $capture['source_line'].':'.$capture['source_column'];
                    if (isset($group['current'][$position]) && $capture['raw_expression'] === $row['raw_expression']) {
                        $decision['planned_new'][$position] = true;
                    }
                }
            }
        }
        if ($group && (empty($decision['planned_moves']) || ! empty($decision['planned_new']) || ! empty($decision['window_checks']))) {
            $decision['group'] = (new SourcePositionGroup($this->db, $root))->withCapturedContext($row['path'], $group);
        }

        return ['finding' => $row, 'check' => $check, 'decision' => $decision];
    }

    private function sourceScanPlan(string $path, string $sourceHash, ?array &$languageEvidence = null): array
    {
        if (realpath($this->sourceRoot ?? base_path()) !== realpath(base_path())) {
            return [];
        }
        $languageEvidence ??= (new GenerationDatabase)->languageEvidence($this->db);
        $scanner = app(TranslationWorkbenchScanner::class);

        return (new CompleteRescanWriter($this->db, $scanner))->previewFile($path, $sourceHash, $languageEvidence);
    }

    public function applySourcePositionDecision(string $operation, int $finding, ?int $key, string $expected, string $decision, int $actor, string $reason, string $target = ''): array
    {
        return (new SourcePositionDecision($this->db, $this->sourceRoot ?? base_path()))->apply(
            $operation, $finding, $key, $expected, $decision, $actor, $reason, $target);
    }

    public function sourceReplacementPreviewForGroup(int $finding, int $key, array $expectedIds): array
    {
        $link = $this->sourceReplacementGroups()->previewLink($finding, $key, $expectedIds);

        return $this->sourcePreview($finding, $key, $link, 'en');
    }

    public function sourceReplacementGroup(int $finding): array
    {
        return $this->sourceReplacementGroups()->select($finding);
    }

    /** Read-only candidates, one row per active finding; inspect only the displayed page. */
    public function latestWorkingEventId(): int
    {
        return (int) $this->query('SELECT max(id) FROM translation_workbench_events')->fetchColumn();
    }

    private const HAS_PUBLICATION = 'EXISTS (SELECT 1 FROM ('.PublishedWorklist::CURRENT_PUBLICATIONS.') published WHERE published.key_id=l.key_id)';

    private const HAS_PUBLICATION_ROW = 'EXISTS (SELECT 1 FROM ('.self::PUBLICATION_ROWS.') published WHERE published.key_id=l.key_id)';

    private const SOURCE_FIELDS = 'SELECT f.id,f.status,s.path,f.source_line,f.source_column,f.raw_expression,
            f.raw_source_code_literal,l.key_id,l.id AS link_id,n.namespace,n.full_name';

    private function sourceCompletion(string $from, array $params, string $target, ?string $publicationsJson): array
    {
        $candidates = $this->query(self::SOURCE_FIELDS.$from." AND f.raw_source_code_literal=n.full_name AND n.namespace=''", $params)->fetchAll(PDO::FETCH_ASSOC);

        return $this->sourceCompletionForRows($candidates, $target, $publicationsJson);
    }

    private function sourceCompletionForRows(array $candidates, string $target, ?string $publicationsJson): array
    {
        // verifiedAssignedOccurrences already checks the literal and the empty namespace.
        $verified = $this->sourceReplacementGroups()->verifiedAssignedOccurrences($candidates);

        // Lists and counters share the same hash check and historical fallback.
        $confirmed = $this->currentScanConfirmedFindingIds($verified);
        $finished = $this->completedSourceFindings($candidates, $target, $confirmed, $publicationsJson);

        return compact('verified', 'confirmed', 'finished');
    }

    /** Current scan evidence for keys displayed in an automatic workflow result. */
    public function sourceScanStatusForKeys(array $keys): array
    {
        if ($keys === []) {
            return [];
        }

        $marks = implode(',', array_fill(0, count($keys), '?'));
        $rows = $this->query(self::SOURCE_FIELDS.self::FINDINGS." WHERE f.status='active' AND l.key_id IN ($marks)", $keys)
            ->fetchAll(PDO::FETCH_ASSOC);
        $changedKeys = [];
        $verified = $this->sourceReplacementGroups()->verifiedAssignedOccurrences($rows, static function (array $row, RuntimeException $error) use (&$changedKeys) {
            if (in_array($error->getMessage(), [SourceReplacementPreview::POSITION_CHANGED, SourceReplacementPreview::OCCURRENCE_CHANGED], true)) {
                $changedKeys[$row['key_id']] = true;
            }
        });
        $verifiedIds = array_fill_keys(array_column($verified, 'id'), true);
        $confirmedIds = array_fill_keys($this->scanConfirmedFindingIds($verified), true);
        $statuses = array_fill_keys($keys, 'needs_review');
        foreach (collect($rows)->groupBy('key_id') as $key => $findings) {
            if ($findings->every(fn ($row) => isset($confirmedIds[$row['id']]))) {
                $statuses[$key] = 'confirmed';
            } elseif ($findings->every(fn ($row) => isset($verifiedIds[$row['id']]))) {
                $statuses[$key] = 'awaiting_scan';
            } elseif (isset($changedKeys[$key])) {
                $statuses[$key] = 'source_changed';
            }
        }

        return $statuses;
    }

    public function sourceReplacementPage(string $search, int $page, int $perPage = 25, string $sort = 'finding', string $direction = 'asc', bool $caseSensitive = false, bool $wholeWord = false, string $findingId = '', string $keyId = '', bool $completed = false, string $target = 'en', bool $includeAwaitingScan = false, string $translationSearch = '', bool $translationCaseSensitive = false, bool $translationWholeWord = false): LengthAwarePaginator
    {
        $columns = ['finding' => 'f.id', 'key_id' => 'l.key_id', 'key' => 'n.full_name', 'source' => 's.path', 'expression' => 'f.raw_expression'];
        $order = $columns[$sort] ?? $columns['finding'];
        $direction = $direction === 'desc' ? 'DESC' : 'ASC';
        $order .= ' '.$direction;
        if ($sort === 'source') {
            $order .= ', f.source_line '.$direction.', f.source_column '.$direction;
        }
        $order .= ', f.id ASC';
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;
        $where = " WHERE f.status='active' AND ";
        $params = [];
        $translationCondition = '';
        $translationParams = [];
        if ($completed && trim($translationSearch) !== '') {
            [$operator, $pattern] = FindingSearch::condition($translationSearch, $translationCaseSensitive, $translationWholeWord);
            $translationCondition = ' AND published.value '.$operator.' ?';
            $translationParams = [$pattern];
            $where .= 'EXISTS (SELECT 1 FROM ('.self::PUBLICATION_DETAILS.') published
                WHERE published.key_id=l.key_id AND published.full_name=n.full_name AND published.namespace=n.namespace'
                .$translationCondition.')';
            $params = $translationParams;
        } else {
            $where .= self::HAS_PUBLICATION_ROW;
        }
        if (trim($search) !== '') {
            [$operator, $pattern] = FindingSearch::condition($search, $caseSensitive, $wholeWord);
            $where .= " AND (n.full_name {$operator} ? OR s.path {$operator} ?)";
            array_push($params, $pattern, $pattern);
        }
        foreach (['f.id' => $findingId, 'l.key_id' => $keyId] as $column => $id) {
            if (trim($id) === '') {
                continue;
            }
            $id = trim($id);
            if (! ctype_digit($id) || strlen($id) > 18) {
                return $completed
                    ? new LengthAwarePaginator([], 0, $perPage, 1, ['pageName' => 'completedPage'])
                    : new SourceReplacementPage([], 0, $perPage, 1, ['pageName' => 'sourceReplacementPage']);
            }
            $where .= " AND {$column}=?";
            $params[] = $id;
        }
        // Share one publication snapshot across eligibility, workflow states, paging and displayed values.
        $publicationsJson = $this->currentPublicationsJson(withTranslations: $completed);
        array_unshift($params, $publicationsJson);
        $from = self::FINDINGS.$where;
        ['verified' => $verified, 'confirmed' => $confirmed, 'finished' => $finished] = $this->sourceCompletion($from, $params, $target, $publicationsJson);
        $waiting = array_diff(array_column($verified, 'id'), $confirmed);
        $excluded = $includeAwaitingScan ? $finished : array_merge($finished, $waiting);
        $from .= $completed ? ' AND f.id IN' : ' AND f.id NOT IN';
        $from .= ' (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))';
        $params[] = json_encode($completed ? $finished : $excluded, JSON_THROW_ON_ERROR);
        $total = $completed ? count($finished) : (int) $this->query('SELECT count(*)'.$from, $params)->fetchColumn();
        $page = max(1, min($page, max(1, (int) ceil($total / $perPage))));
        $rows = $this->query(self::SOURCE_FIELDS.$from.' ORDER BY '.$order.' LIMIT '.$perPage.' OFFSET '.(($page - 1) * $perPage), $params)->fetchAll(PDO::FETCH_ASSOC);
        if ($completed) {
            $rows = $this->withCompletedTranslations($rows, $publicationsJson, $translationCondition, $translationParams);

            return new LengthAwarePaginator($rows, $total, $perPage, $page, ['pageName' => 'completedPage']);
        }

        $keyContexts = [];
        $previewer = new SourceReplacementPreview;
        foreach ($rows as &$row) {
            $occurrence = (new SourceOccurrenceCheck)->inspect($row, $this->sourceRoot ?? base_path());
            $row['position_candidates'] = $occurrence['positions'];
            $row['source_check_sha256'] = $occurrence['sha256'] ?? null;
            if ($occurrence['state'] !== 'position_confirmed') {
                $hasCandidates = in_array($occurrence['state'], ['possible_move', 'ambiguous_matches'], true);
                $row['check_state'] = $hasCandidates ? 'scan_required' : $occurrence['state'];
                $row['check_detail'] = $hasCandidates
                    ? 'Run a scan to match the current occurrences with the active findings.'
                    : $occurrence['detail'];

                continue;
            }
            try {
                // This read-only table needs the English value and its approval, shared by all rows of a key.
                // Prepare and apply still verify the live assignment and review independently.
                $key = (int) $row['key_id'];
                if (! isset($keyContexts[$key])) {
                    $revision = $this->query("SELECT r.id,r.value FROM translation_workbench_value_slots s
                        JOIN translation_workbench_value_revisions r ON r.id=s.current_revision_id
                        WHERE s.key_id=? AND s.locale='en' AND s.kind='scalar'", [$key])->fetch(PDO::FETCH_ASSOC);
                    $keyContexts[$key] = ['revision' => $revision, 'review' => [
                        'context' => ['locale' => 'en'],
                        'approved' => $revision && (new BaselineRevisionReviewer($this->db))->approvalIsCurrent((int) $revision['id']),
                    ]];
                }
                $preview = $previewer->inspect(['finding' => $row] + $keyContexts[$key], 'en',
                    $this->sourceRoot ?? base_path(), $this->languageRoot ?? lang_path());
                if ($preview['source_sha256'] !== $occurrence['sha256']) {
                    $row['check_state'] = 'source_changed';
                    $row['check_detail'] = 'The source file changed during inspection. Check it again.';

                    continue;
                }
                $row['check_state'] = $preview['already_set'] ? 'already_set' : ($preview['ready'] ? 'ready' : 'blocked');
                $row['check_detail'] = $preview['blocker'] ?? 'The captured occurrence matches the current source and the replacement prerequisites are satisfied.';
            } catch (RuntimeException $error) {
                $row['check_state'] = 'blocked';
                $row['check_detail'] = $error->getMessage();
            }
        }
        unset($row);
        $confirmedIds = array_fill_keys($confirmed, true);
        foreach ($rows as &$item) {
            $item['needs_scan'] = $item['check_state'] === 'already_set' && ! isset($confirmedIds[$item['id']]);
        }
        unset($item);
        $result = new SourceReplacementPage($this->withNestedFindings($rows), $total, $perPage, $page, ['pageName' => 'sourceReplacementPage']);
        $matchingTotal = $total + ($includeAwaitingScan ? 0 : count($waiting));
        $result->allAssigned = $matchingTotal > 0 && $matchingTotal === count($verified) - count($finished);
        $result->awaitingScan = count($waiting);

        return $result;
    }

    private function withCompletedTranslations(array $rows, string $publicationsJson, string $match, array $params): array
    {
        if ($rows === []) {
            return [];
        }

        $keyIds = array_values(array_unique(array_column($rows, 'key_id')));
        $marks = implode(',', array_fill(0, count($keyIds), '?'));
        $translations = $this->query('SELECT DISTINCT published.key_id,published.locale,published.value
            FROM ('.self::PUBLICATION_DETAILS.") published WHERE published.key_id IN ($marks)
                AND published.full_name=published.current_name AND published.namespace=published.current_namespace"
            .$match.' ORDER BY published.key_id,published.locale,published.value', [$publicationsJson, ...$keyIds, ...$params])->fetchAll(PDO::FETCH_ASSOC);
        $byKey = [];
        foreach ($translations as $translation) {
            $byKey[$translation['key_id']][] = ['locale' => $translation['locale'], 'value' => $translation['value']];
        }

        return array_map(static fn ($row) => $row + ['published_translations' => $byKey[$row['key_id']] ?? []], $rows);
    }

    private function completedSourceFindings(array $assigned, string $target, array $confirmed, ?string $publicationsJson): array
    {
        $assigned = array_intersect_key(array_column($assigned, null, 'id'), array_flip($confirmed));
        if (! $assigned) {
            return [];
        }

        // Shared members have the same revisions. Only published states can complete a key.
        $keys = array_column($assigned, null, 'key_id');
        $states = $this->readWorkflowStates(array_column($keys, 'id'), false, $publicationsJson);
        $publishedKeys = [];
        $evidenceByKey = [];
        $marks = implode(',', array_fill(0, count($keys), '?'));
        foreach ($this->query("SELECT key_id,locale,full_name,value,path FROM published_value_evidence WHERE key_id IN ($marks) AND state='linked'", array_keys($keys))->fetchAll(PDO::FETCH_ASSOC) as $evidence) {
            if ($evidence['full_name'] === $keys[$evidence['key_id']]['full_name']) {
                $evidenceByKey[$evidence['key_id']][] = $evidence;
            }
        }
        $fileEvidence = new WorkflowFileEvidence;
        foreach ($keys as $key => $row) {
            $languages = array_column($states[$row['id']] ?? [], null, 'locale');
            $languages += $fileEvidence->languages($evidenceByKey[$key] ?? [], $this->languageRoot ?? lang_path());
            if (! isset($languages['en'], $languages[$target])) {
                continue;
            }
            if (! array_diff(array_column($languages, 'state'), ['published', 'existing_publication'])) {
                $publishedKeys[$key] = true;
            }
        }

        return array_column(array_filter($assigned, fn ($row) => isset($publishedKeys[$row['key_id']])), 'id');
    }

    private function currentScanConfirmedFindingIds(array $verified): array
    {
        if (! $verified || ! WorkingGenerationSchema::hasFindingConfirmations($this->db)) {
            return $this->scanConfirmedFindingIds($verified);
        }

        $confirmed = $this->query(<<<'SQL'
            SELECT c.finding_id
            FROM jsonb_to_recordset(?::jsonb) AS v(id bigint,hash text)
            JOIN translation_workbench_finding_confirmations c ON c.finding_id=v.id AND c.source_sha256=v.hash
            SQL, [json_encode($verified, JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_COLUMN);
        $remaining = array_diff_key(array_column($verified, null, 'id'), array_fill_keys($confirmed, true));

        // A reverted file can match an earlier confirmation of this occurrence.
        return [...$confirmed, ...$this->scanConfirmedFindingIds(array_values($remaining))];
    }

    private function scanConfirmedFindingIds(array $verified): array
    {
        if (! $verified) {
            return [];
        }

        $remaining = array_column($verified, null, 'id');
        // Try recent inventories before enumerating the entire confirmation history.
        $recent = $this->query("SELECT id FROM translation_workbench_scan_runs
            WHERE status='completed' ORDER BY created_at DESC,id DESC LIMIT 8")->fetchAll(PDO::FETCH_COLUMN);
        if (! $recent) {
            return [];
        }

        $confirmed = $this->confirmedIdsInScans($remaining, $recent);
        $remaining = array_diff_key($remaining, array_flip($confirmed));
        if (! $remaining) {
            return $confirmed;
        }

        // Only runs that recorded a confirmation can contain evidence for these findings.
        $scans = $this->query("SELECT s.id FROM translation_workbench_scan_runs s
            JOIN (
                SELECT DISTINCT sf.scan_run_id FROM translation_workbench_scan_findings sf
                JOIN jsonb_array_elements_text(?::jsonb) AS wanted(id) ON sf.finding_id=wanted.id::bigint
            ) confirmed_runs ON confirmed_runs.scan_run_id=s.id
            WHERE s.status='completed' ORDER BY s.created_at DESC,s.id DESC",
            [json_encode(array_keys($remaining), JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_COLUMN);
        foreach (array_chunk(array_diff($scans, $recent), 16) as $batch) {
            foreach ($this->confirmedIdsInScans($remaining, $batch) as $id) {
                $confirmed[] = $id;
                unset($remaining[$id]);
            }
            if (! $remaining) {
                break;
            }
        }

        return $confirmed;
    }

    private function confirmedIdsInScans(array $remaining, array $batch): array
    {
        return $this->query(<<<'SQL'
            WITH candidates AS MATERIALIZED (
                SELECT * FROM jsonb_to_recordset(?::jsonb) AS v(id bigint,path text,hash text)
            ), inventories AS MATERIALIZED (
                SELECT s.id AS scan_id,
                    jsonb_path_query_first(s.scope_snapshot, '$ ? (@.mode == "generation_rescan").inventory.hashes') AS hashes
                FROM translation_workbench_scan_runs s
                WHERE s.id IN (SELECT value::uuid FROM jsonb_array_elements_text(?::jsonb))
                  AND EXISTS (SELECT 1 FROM translation_workbench_scan_findings sf JOIN candidates v ON v.id=sf.finding_id
                              WHERE sf.scan_run_id=s.id)
            ), matching_files AS MATERIALIZED (
                SELECT s.scan_id,w.path,w.hash
                FROM inventories s
                JOIN (SELECT DISTINCT path,hash FROM candidates) w
                  ON jsonb_typeof(s.hashes)='object' AND s.hashes->>w.path=w.hash
            )
            SELECT DISTINCT v.id FROM candidates v
            JOIN matching_files m ON m.path=v.path AND m.hash=v.hash
            JOIN translation_workbench_scan_findings sf ON sf.scan_run_id=m.scan_id AND sf.finding_id=v.id
            SQL,
            [json_encode(array_values($remaining), JSON_THROW_ON_ERROR), json_encode($batch, JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_COLUMN);
    }

    public function publishedWorklist(): PublishedWorklist
    {
        return new PublishedWorklist($this->db);
    }

    public function reviewWorklist(): ReviewWorklist
    {
        return new ReviewWorklist($this->db);
    }

    /** Save all edited locales atomically with their originally loaded revision IDs. */
    public function saveDrafts(int $finding, int $key, ?int $link, array $drafts, int $actor, string $reason, ?string $reasonLocale = null): array
    {
        $this->validateReasonLocale($reasonLocale);
        if ($actor < 1 || trim($reason) === '' || $drafts === []) {
            throw new RuntimeException('An actor, drafts and reason are required.');
        }
        foreach ($drafts as $locale => $draft) {
            if (! preg_match('/^[a-zA-Z0-9_-]+$/D', (string) $locale)
                || ! is_array($draft) || ! is_string($draft['value'] ?? null)
                || ! array_key_exists('revision', $draft)
                || ($draft['revision'] !== null && ! is_int($draft['revision']))) {
                throw new RuntimeException('Invalid translation draft.');
            }
        }
        $operation = (string) Str::uuid();

        return (new BaselineOperation($this->db))->run($operation, 'save_translation_drafts',
            [$finding, $key, $link, $drafts, $actor, $reason, $reasonLocale], function () use ($operation, $finding, $key, $link, $drafts, $actor, $reason, $reasonLocale) {
                $current = $this->activeLink($finding, $link);
                if (! $current || (int) $current['key_id'] !== $key) {
                    throw new RuntimeException('The finding is not assigned to this key.');
                }
                $result = [];
                $writer = new BaselineDraftWriter($this->db);
                $eventIndex = 0;
                foreach ($drafts as $locale => $draft) {
                    $result[$locale] = $writer->save($operation, $key, $locale, $draft['value'], $draft['revision'], $actor, $reason, null, $eventIndex++, $reasonLocale);
                }

                return $result;
            });
    }

    public function save(int $finding, int $key, ?int $link, string $locale, string $value, ?int $revision, int $actor, string $reason): array
    {
        if ($actor < 1 || trim($reason) === '' || ! preg_match('/^[a-zA-Z0-9_-]+$/D', $locale)) {
            throw new RuntimeException('An actor, locale and reason are required.');
        }
        $operation = (string) Str::uuid();

        return (new BaselineOperation($this->db))->run($operation, 'save_translation_draft', [$finding, $key, $link, $locale, $value, $revision, $actor, $reason], function () use ($operation, $finding, $key, $link, $locale, $value, $revision, $actor, $reason) {
            $current = $this->activeLink($finding, $link);
            if (! $current || (int) $current['key_id'] !== $key) {
                throw new RuntimeException('The finding is not assigned to this key.');
            }

            return (new BaselineDraftWriter($this->db))->save($operation, $key, $locale, $value, $revision, $actor, $reason);
        });
    }

    private function sourceLocationSnapshot(string $scan): array
    {
        $snapshot = $this->query("SELECT CASE
                WHEN jsonb_path_exists(scope_snapshot->'reviews', '$.*.preserved[*]') THEN scope_snapshot
                ELSE '{}'::jsonb END
            FROM translation_workbench_scan_runs WHERE id=?", [$scan])->fetchColumn();

        return $snapshot === false ? [] : json_decode($snapshot, true, flags: JSON_THROW_ON_ERROR);
    }

    private function latestCompletedScan(): array|false
    {
        return $this->query("SELECT o.id,o.completed_at FROM translation_workbench_operations o
            JOIN translation_workbench_scan_runs s ON s.id=o.id
            WHERE o.kind='complete_rescan' AND s.status='completed' AND o.completed_at IS NOT NULL
            ORDER BY o.completed_at DESC,o.id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    }

    public function latestCompletedScanId(): ?string
    {
        return $this->latestCompletedScan()['id'] ?? null;
    }

    /** Compare published file groups with the active batch without reserving or publishing a ticket. */
    public function sourceEvidenceCoverage(string $generation, bool $details = false): ?array
    {
        $scan = $this->latestCompletedScanId();
        if ($scan === null) {
            return null;
        }

        $store = new SourceEvidenceStore($this->db, $generation);
        $state = $store->snapshot();
        $files = $this->publishedEvidenceFiles();
        if ($state != $store->snapshot() || $scan !== $this->latestCompletedScanId()) {
            throw new RuntimeException('Scan or evidence changed during the check. Run the check again.');
        }

        $known = $state['known'] ?? [];
        $missing = array_diff_key($files, $known);
        $matching = count($files) - count($missing);

        $coverage = [
            'scan' => $scan,
            'requested' => $state['requested_ticket'] ?? null,
            'active' => $state['active_ticket'] ?? null,
            'ticket' => match (true) {
                ($state['requested_scan'] ?? null) !== $scan => 'Not requested',
                $state['active_scan'] !== $scan || $state['requested_ticket'] !== $state['active_ticket'] => 'Pending',
                default => 'Published',
            },
            'expected' => count($files),
            'matching' => $matching,
            'missing' => count($missing),
            'extra' => count($known) - $matching,
        ];

        if ($details) {
            $paths = [];
            foreach ($missing as $file) {
                $paths[] = $file['rows'][0]['path'];
            }
            sort($paths, SORT_STRING);
            $coverage['missing_paths'] = $paths;
        }

        return $coverage;
    }

    /** Recover a missed dispatch, or refresh a changed set without disturbing a running job. */
    public function reserveEvidenceRenewal(string $scan, string $generation): ?int
    {
        $store = new SourceEvidenceStore($this->db, $generation);
        $state = $store->state($scan);
        if ($state === null) {
            return $store->reserve($scan);
        }

        $ticket = $state['ticket'];
        $reservation = cache()->lock(SourceEvidenceStore::lockKey($scan, $ticket), 300)->get(function () use ($store, $scan, $ticket) {
            // The previous worker may have committed between the first read and the lock.
            $state = $store->state($scan);
            if (! $state || $state['ticket'] !== $ticket) {
                return null;
            }
            if (! $state['pending']) {
                $files = $this->publishedEvidenceFiles();
                if (count($files) === count($state['known']) && ! array_diff_key($files, $state['known'])) {
                    return null;
                }
            }

            return $store->reserve($scan, $ticket);
        });

        return is_int($reservation) ? $reservation : null;
    }

    public function prepareSourceEvidence(string $scan, string $generation, int $ticket): void
    {
        $store = new SourceEvidenceStore($this->db, $generation);
        $state = $store->state($scan);
        if (! $state || ! $state['pending'] || $state['ticket'] !== $ticket || $this->latestCompletedScanId() !== $scan) {
            return;
        }

        $keys = $this->sourceReplacementGroups()->verifiedFingerprints($this->publishedEvidenceFiles(), $state['known']);
        $store->publish($scan, $ticket, $keys);
    }

    private function publishedEvidenceFiles(): array
    {
        $rows = $this->publishedSourceRows($this->currentPublicationsJson());

        return $this->sourceReplacementGroups()->evidenceFiles($rows, requireReadable: true)
            ?? throw new RuntimeException('Cannot identify the source evidence generation.');
    }

    public function warmSourceEvidence(string $scan, bool $renew = false): void
    {
        if ($this->latestCompletedScanId() !== $scan) {
            return;
        }

        $rows = $this->publishedSourceRows($this->currentPublicationsJson());
        $this->sourceReplacementGroups()->verifiedAssignedOccurrences($rows, renew: $renew);
    }
}
