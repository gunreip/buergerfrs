<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use PDO;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Throwable;

final class TranslationFileInventory
{
    public function inspect(string $root, PDO $db): array
    {
        $files = [];
        if (! is_dir($root)) {
            return $files;
        }
        [$recordedHashes, $lastSorts] = $this->recordedFileStates(realpath($root), $db);
        $usage = $this->sourceUsage($db);
        foreach ($this->scan($root) as $file) {
            $keys = [];
            foreach ($file['entries'] as $entry) {
                $key = $this->fullKey($file['namespace'], $entry['key']);
                $keys[] = ['key' => $key, 'value' => $entry['value'], 'findings' => $usage[$key]['active'] ?? 0, 'archived_findings' => $usage[$key]['obsolete'] ?? 0];
            }
            $hash = $file['hash'];
            $lastSort = $lastSorts[$file['relative']] ?? null;
            $used = count(array_filter($keys, fn ($key) => $key['findings'] > 0));
            unset($file['entries'], $file['hash']);
            $files[] = $file + [
                'keys' => $keys,
                'sorted_at' => $hash && ($lastSort['sha256'] ?? null) === $hash && $file['error'] === null
                    ? $lastSort['completed_at'] : null,
                'used' => $used,
                'synchronized' => $file['status'] === 'allowed' && $file['error'] === null
                    && $used > 0 && $used === count($keys)
                    && $hash === ($recordedHashes[$file['relative']] ?? null),
            ];
        }
        usort($files, fn ($a, $b) => [$a['namespace'], $a['group'], $a['locale']] <=> [$b['namespace'], $b['group'], $b['locale']]);

        return $files;
    }

    /** UNION deduplicates names for counters and individual findings for details. */
    private function usageSql(bool $details): string
    {
        $identity = $details ? 'f.id,f.status,' : '';
        $status = $details ? "f.status IN ('active','obsolete')" : "f.status='active'";

        return "SELECT {$identity}COALESCE(nullif(n.namespace,'') || '::','') || n.full_name AS name
            FROM translation_workbench_findings f
            JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
            WHERE {$status}
            UNION
            SELECT {$identity}f.raw_source_code_literal FROM translation_workbench_findings f WHERE {$status}";
    }

    private function usageCountsSql(PDO $db): string
    {
        if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'pgsql') {
            $sql = $this->usageSql(details: true);

            return "SELECT name,status,count(DISTINCT id) AS total
                FROM ({$sql}) occurrences GROUP BY name,status";
        }

        // current_assignment and current_key_identity guarantee at most one current name per finding.
        return <<<'SQL'
            SELECT name, status, count(*) AS total
            FROM (
                SELECT status, unnest(CASE
                    WHEN assigned IS NULL OR assigned = literal THEN ARRAY[literal]
                    ELSE ARRAY[literal, assigned]
                END) AS name
                FROM (
                    SELECT f.status, f.raw_source_code_literal AS literal,
                        COALESCE(nullif(n.namespace,'') || '::','') || n.full_name AS assigned
                    FROM translation_workbench_findings f
                    LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
                    LEFT JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
                    WHERE f.status IN ('active','obsolete')
                ) findings
            ) occurrences
            GROUP BY name, status
            SQL;
    }

    private function sourceUsage(PDO $db): array
    {
        $counts = $db->query($this->usageCountsSql($db))->fetchAll(PDO::FETCH_ASSOC);
        $usage = [];
        foreach ($counts as $count) {
            // PHP would otherwise map a missing literal to the empty-string key.
            if ($count['name'] === null) {
                continue;
            }
            $usage[$count['name']][$count['status']] = (int) $count['total'];
        }

        return $usage;
    }

    private function fullKey(string $namespace, string $key): string
    {
        return $namespace === '' ? $key : $namespace.'::'.$key;
    }

    private function recordedFileStates(string $root, PDO $db): array
    {
        $hashes = $sorts = [];
        $projectRoot = rtrim(realpath(base_path()) ?: base_path(), '/').'/';
        if (str_starts_with($root.'/', $projectRoot)) {
            $prefix = substr($root.'/', strlen($projectRoot));
            $sources = $db->prepare('SELECT substr(path, ?) AS path, min(sha256) AS sha256
                FROM published_value_sources WHERE substr(path, 1, ?) = ? GROUP BY path HAVING count(DISTINCT sha256) = 1');
            $sources->execute([strlen($prefix) + 1, strlen($prefix), $prefix]);
            $hashes = $sources->fetchAll(PDO::FETCH_KEY_PAIR);
        }

        $verified = $join = '';
        $directory = "CAST(r.plan AS jsonb)->>'directory'";
        if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'pgsql' && WorkingGenerationSchema::hasPublicationContexts($db)) {
            $verified = 'WITH verified AS MATERIALIZED (SELECT id,plan_hash,directory '.PublishedWorklist::VERIFIED_CONTEXTS.') ';
            $join = 'LEFT JOIN verified v ON v.id=r.id AND v.plan_hash=r.plan_hash';
            // A verified directory may be null. Only a missing match requires parsing the plan.
            $directory = "CASE WHEN v.id IS NULL THEN $directory ELSE v.directory END";
        }

        $receipts = $db->prepare($verified."SELECT f.path, 'publication' AS kind, f.after_hash AS sha256,
                NULL AS before_sha256, o.occurred_at AS completed_at, f.run_id AS id
            FROM translation_workbench_publication_files f
            JOIN translation_workbench_publication_outcomes o USING (run_id)
            JOIN translation_workbench_publication_runs r ON r.id=f.run_id
            $join
            WHERE o.kind='completed' AND $directory=?
            UNION ALL
            SELECT result->>'path', kind,
                CASE kind WHEN 'language_file_sorted' THEN result->>'sha256' ELSE result->>'after_sha256' END,
                result->>'before_sha256', completed_at, id
            FROM translation_workbench_operations
            WHERE kind IN ('language_entries_removed', 'language_file_removed', 'language_file_sorted')
                AND result->>'directory'=?
            ORDER BY completed_at, id");
        $receipts->execute([$root, $root]);
        foreach ($receipts as $receipt) {
            $path = $receipt['path'];
            if ($receipt['kind'] === 'language_file_sorted') {
                $sorts[$path] = $receipt;
                if ($receipt['before_sha256'] === null || $receipt['before_sha256'] !== ($hashes[$path] ?? null)) {
                    continue;
                }
            }
            $hashes[$path] = $receipt['sha256'];
        }

        return [$hashes, $sorts];
    }

    /** Count the project inventory without loading file receipts, sorting or building table rows. */
    public function statusCounts(string $root, ?PDO $db = null): array
    {
        $allowed = $warning = $discrepancy = 0;
        $usage = $db === null ? null : array_fill_keys(
            $db->query($this->usageSql(details: false))->fetchAll(PDO::FETCH_COLUMN), true
        );
        foreach ($this->scan($root) as $file) {
            if ($file['status'] === 'allowed' && $file['error'] === null) {
                $allowed++;
            } else {
                $warning++;
            }
            if ($usage !== null && $file['error'] === null) {
                foreach ($file['entries'] as $entry) {
                    if (! isset($usage[$this->fullKey($file['namespace'], $entry['key'])])) {
                        $discrepancy++;
                        break;
                    }
                }
            }
        }

        return ['allowed' => $allowed, 'warning' => $warning, 'discrepancy' => $discrepancy];
    }

    private function scan(string $root): iterable
    {
        if (! is_dir($root)) {
            return;
        }

        $allowed = config('translation-workbench.allowed_first_translation_key_segments', []);
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (! $file->isFile() || $file->isLink() || ! in_array($file->getExtension(), ['php', 'json'], true)) {
                continue;
            }
            $relative = substr($file->getPathname(), strlen(rtrim($root, '/')) + 1);
            $parts = explode('/', $relative);
            $namespace = '';
            if ($parts[0] === 'vendor' && count($parts) === 4) {
                [, $namespace, $locale, $filename] = $parts;
            } elseif (count($parts) === 2 && $file->getExtension() === 'php') {
                [$locale, $filename] = $parts;
            } elseif (count($parts) === 1 && $file->getExtension() === 'json') {
                $locale = $file->getBasename('.json');
                $filename = $file->getFilename();
            } else {
                continue;
            }
            $group = $file->getExtension() === 'php' ? basename($filename, '.php') : 'JSON';
            $status = $namespace !== '' || $group === 'JSON' ? 'separate' : (in_array($group, $allowed, true) ? 'allowed' : 'migration');
            $entries = [];
            $error = null;
            $hash = null;
            try {
                $hash = hash_file('sha256', $file->getPathname());
                $entries = cache()->remember('tw-file-inventory:'.hash('sha256', $file->getPathname().$hash), 300, function () use ($file, $locale, $group, $hash) {
                    if ($group !== 'JSON') {
                        return (new BaselineValueReader)->phpFile($file->getPathname(), $locale, $group, $hash);
                    }
                    $values = json_decode(file_get_contents($file->getPathname()), true, flags: JSON_THROW_ON_ERROR);
                    if (! is_array($values)) {
                        throw new \RuntimeException('Expected a JSON translation object.');
                    }
                    $entries = [];
                    foreach ($values as $key => $value) {
                        if (! is_string($value)) {
                            throw new \RuntimeException('Expected string translation values.');
                        }
                        $entries[] = ['key' => (string) $key, 'value' => $value];
                    }

                    return $entries;
                });
            } catch (Throwable $exception) {
                $error = $exception->getMessage();
            }
            yield compact('relative', 'namespace', 'locale', 'group', 'status', 'entries', 'error', 'hash')
                + ['path' => $file->getPathname()];
        }
    }
}
