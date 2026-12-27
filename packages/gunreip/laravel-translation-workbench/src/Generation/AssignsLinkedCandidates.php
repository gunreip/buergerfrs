<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Support\Str;
use PDO;
use RuntimeException;

trait AssignsLinkedCandidates
{
    public static function linkedCandidateReason(): string
    {
        return __('Link an additional occurrence with the same meaning to the existing translation key.', locale: 'en').' ('.__('Automatic workflow shared candidates', locale: 'en').')';
    }

    public function linkedCandidates(string $locale, string $sourceArea = 'all'): array
    {
        // Check for a single target before checking the language or key rules.
        // Filtering earlier could make an ambiguous literal appear unique.
        $area = FindingSourceArea::condition($sourceArea);
        $rows = $this->query(<<<SQL
            WITH candidates AS MATERIALIZED (
                SELECT f.id,f.source_file_id,f.source_line,f.source_column,f.raw_expression,COALESCE(f.raw_literal,f.suggested_literal) AS literal,
                    groups.value::bigint AS expression_group,l.key_id AS assigned,min(l.key_id) OVER matches AS key_id,
                    max(l.key_id) OVER matches AS last_key,count(l.key_id) OVER matches AS linked
                FROM translation_workbench_findings f
                JOIN jsonb_each_text(?::jsonb) groups ON groups.key::bigint=f.id
                LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
                WHERE f.status='active' AND trim(COALESCE(f.raw_literal,f.suggested_literal))<>''
                WINDOW matches AS (PARTITION BY groups.value)
            )
            SELECT c.id,s.path,c.source_line,c.source_column,c.raw_expression,c.literal,c.expression_group,c.key_id,c.linked,n.id AS name_id,n.full_name
            FROM candidates c
            JOIN translation_workbench_source_files s ON s.id=c.source_file_id
            JOIN translation_workbench_key_names n ON n.key_id=c.key_id AND n.valid_to IS NULL AND n.namespace=''
            WHERE ($area) AND c.assigned IS NULL AND c.key_id=c.last_key AND c.key_id IN (
                SELECT key_id FROM translation_workbench_value_slots
                WHERE kind='scalar' AND locale=? AND current_revision_id IS NOT NULL
                UNION ALL
                SELECT e.key_id FROM published_value_evidence e
                JOIN translation_workbench_key_names name ON name.key_id=e.key_id AND name.valid_to IS NULL
                    AND name.full_name=e.full_name AND name.namespace=''
                WHERE e.locale=? AND e.state='linked'
            )
            ORDER BY c.id DESC
            SQL, [json_encode((object) $this->candidateGroups(), JSON_THROW_ON_ERROR), $locale, $locale]);
        $segments = TranslationKeySegments::configured();
        $result = [];
        while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
            if ($segments->allows($row['full_name'])) {
                $result[$row['id']] = $row;
            }
        }

        return $result;
    }

    public function linkedCandidateDetails(int $key, string $name, string $locale, array $candidateIds): array
    {
        $groups = $this->candidateGroups($candidateIds);
        $selected = array_intersect_key($groups, array_flip($candidateIds));
        $matching = array_keys(array_intersect($groups, $selected));
        $linked = $this->query(<<<'SQL'
            SELECT f.id,f.raw_expression,s.path,f.source_line,f.source_column
            FROM translation_workbench_key_findings l
            JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
            JOIN translation_workbench_source_files s ON s.id=f.source_file_id
            JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
            WHERE l.key_id=? AND l.valid_to IS NULL AND n.namespace='' AND n.full_name=?
                AND f.id IN (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb))
            ORDER BY f.id
            SQL, [$key, $name, json_encode($matching, JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_ASSOC);

        $revision = $this->scalarRevision($key, $locale);
        $values = $this->translationEditorValues($key, $name, '', $locale, $revision);
        $current = array_values(array_filter($values['published'], static fn (array $row) => $row['current']));

        return [
            'linked' => $linked,
            'source' => $values['sourceText'],
            'target' => $revision['value'] ?? $values['fileValue']['value'] ?? (count($current) === 1 ? $current[0]['value'] : null),
        ];
    }

    public function assignLinkedCandidates(array $selection, string $locale, int $actor, string $sourceArea = 'all'): int
    {
        if ($actor < 1 || $selection === []) {
            throw new RuntimeException(__('Select at least one matching finding.'));
        }

        $operation = (string) Str::uuid();
        $reason = self::linkedCandidateReason();
        (new BaselineOperation($this->db))->run($operation, 'shared_key_assignment', [$selection, $locale, $actor, $reason],
            function () use ($selection, $locale, $actor, $operation, $reason, $sourceArea) {
                // Lock competing assignments for the same literals in finding order.
                $literals = array_values(array_unique(array_column($selection, 'literal')));
                $this->query("SELECT id FROM translation_workbench_findings
                    WHERE status='active' AND COALESCE(raw_literal,suggested_literal) IN
                        (SELECT jsonb_array_elements_text(?::jsonb)) ORDER BY id FOR UPDATE",
                    [json_encode($literals, JSON_THROW_ON_ERROR)]);
                $this->query('SELECT id FROM translation_workbench_keys WHERE id IN
                    (SELECT value::bigint FROM jsonb_array_elements_text(?::jsonb)) ORDER BY id FOR UPDATE',
                    [json_encode(array_column($selection, 'key_id'), JSON_THROW_ON_ERROR)]);

                $current = $this->linkedCandidates($locale, $sourceArea);
                $links = [];
                foreach ($selection as $id => $row) {
                    if (($current[$id] ?? null) !== $row) {
                        throw new RuntimeException(__('The shared candidates changed. Reopen the list and review your selection.'));
                    }
                    $links[] = $this->writeKeyAssignment((int) $id, (int) $row['key_id'], null,
                        $operation, $actor, $reason, eventIndex: count($links), reasonLocale: 'en');
                }

                $drafts = new InitialTranslationDrafts($this->db, $this);
                $tasks = (new WorkInProgress($this->db))->tasksForFindings(array_keys($selection), $locale);
                $initial = [];
                foreach (array_unique(array_column($selection, 'key_id')) as $key) {
                    if (! isset($tasks[$key])) {
                        continue;
                    }
                    $revisions = $drafts->saveForAssignment($tasks[$key], $locale, $actor);
                    if ($revisions) {
                        $initial[$key] = $revisions;
                    }
                }

                return ['links' => $links, 'initial_revisions' => $initial];
            });

        return count($selection);
    }
}
