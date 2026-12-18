<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Support\Str;
use PDO;
use RuntimeException;

final class InitialTranslationDrafts
{
    public const REASON = 'Create initial translation drafts from verified language file values.';

    public function __construct(private PDO $db, private GenerationEditor $editor) {}

    /** Keep file contents out of the workflow session. */
    public function preview(array $task, string $target): ?array
    {
        $key = $task['key_id'];
        $name = $task['full_name'];
        $values = $this->verified($key, $name, $target, $task);

        return $values ? [
            'key' => $key, 'name' => $name, 'target' => $target,
            'locales' => array_keys($values),
            'fingerprint' => hash('sha256', json_encode($values, JSON_THROW_ON_ERROR)),
        ] : null;
    }

    /** A shared assignment already owns the key lock and has just added the new links. */
    public function saveForAssignment(array $task, string $target, int $actor): array
    {
        if (! $this->db->inTransaction()) {
            throw new RuntimeException('Shared assignment requires a transaction.');
        }

        $key = $task['key_id'];

        return $this->persist($key, $this->verified($key, $task['full_name'], $target, $task), $actor);
    }

    public function save(array $preview, int $actor): array
    {
        if (! $this->db->inTransaction()) {
            throw new RuntimeException('Draft confirmation requires a transaction.');
        }
        $key = $preview['key'];
        $this->query('SELECT id FROM translation_workbench_keys WHERE id=? FOR UPDATE', [$key]);
        $values = $this->verified($key, $preview['name'], $preview['target']);
        if (! $values || array_keys($values) !== $preview['locales']
            || hash('sha256', json_encode($values, JSON_THROW_ON_ERROR)) !== $preview['fingerprint']) {
            throw new RuntimeException(__('The language files or assignments changed. Review the selection again.'));
        }

        return $this->persist($key, $values, $actor);
    }

    private function persist(int $key, array $values, int $actor): array
    {
        if (! $values || $actor < 1) {
            return [];
        }
        $operation = (string) Str::uuid();

        return (new BaselineOperation($this->db))->run($operation, 'initial_translation_drafts', [$key, $values, $actor],
            function () use ($operation, $key, $values, $actor) {
                $writer = new BaselineDraftWriter($this->db);
                $revisions = [];
                foreach ($values as $locale => $row) {
                    $revisions[$locale] = $writer->save($operation, $key, $locale, $row['value'], null, $actor,
                        self::REASON, eventIndex: count($revisions), reasonLocale: 'en')['revision'];
                }

                return $revisions;
            });
    }

    private function verified(int $key, string $name, string $target, ?array $task = null): array
    {
        $required = array_unique(['en', $target]);
        $missing = array_diff($required, array_keys($this->editor->savedLanguageVariants($key, $required)));
        if (! $missing || ! TranslationKeySegments::configured()->allows($name)) {
            return [];
        }
        $names = $this->query(<<<'SQL'
            SELECT n.id,n.full_name,n.namespace,
                (SELECT jsonb_agg(l.id ORDER BY l.id) FROM translation_workbench_key_findings l
                 JOIN translation_workbench_findings f ON f.id=l.finding_id AND f.status='active'
                 WHERE l.key_id=n.key_id AND l.valid_to IS NULL) AS links
            FROM translation_workbench_key_names n WHERE n.key_id=? AND n.valid_to IS NULL
            SQL, [$key])->fetchAll(PDO::FETCH_ASSOC);
        if (count($names) !== 1 || ! $names[0]['links'] || $names[0]['namespace'] !== '' || $names[0]['full_name'] !== $name) {
            return [];
        }
        $task ??= $this->editor->workItem($key, $target);
        if (! $task || $task['open_publication'] || $task['open_source'] || in_array($task['step'], ['archived', 'complete'], true)) {
            return [];
        }
        $files = array_column($this->editor->initialTranslationFiles($name, $missing), null, 'locale');
        $values = [];
        foreach ($missing as $locale) {
            $file = $files[$locale] ?? null;
            if (($file['state'] ?? null) !== 'present' || trim($file['value']) === '') {
                return [];
            }
            $rows = $this->query(<<<'SQL'
                SELECT baseline_hash,path,value,key_id,state FROM published_value_evidence
                WHERE full_name=? AND locale=? AND NOT EXISTS (
                    SELECT 1 FROM translation_workbench_value_slots s
                    JOIN translation_workbench_value_revisions r ON r.slot_id=s.id
                    WHERE s.key_id=? AND s.locale=?
                )
                SQL, [$name, $locale, $key, $locale])->fetchAll(PDO::FETCH_ASSOC);
            if (count($rows) !== 1 || $rows[0]['state'] !== 'linked' || (int) $rows[0]['key_id'] !== $key
                || $rows[0]['path'] !== 'lang/'.$file['path'] || $rows[0]['value'] !== $file['value']) {
                return [];
            }
            $values[$locale] = $rows[0] + ['sha256' => $file['sha256'], 'assignment' => $names[0]];
        }

        return $values;
    }

    private function query(string $sql, array $params): \PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}
