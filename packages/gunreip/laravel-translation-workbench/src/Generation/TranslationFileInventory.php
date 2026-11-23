<?php

namespace Gunreip\TranslationWorkbench\Generation;

use PDO;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Throwable;

final class TranslationFileInventory
{
    public function inspect(string $root, PDO $db): array
    {
        $files = [];
        if (!is_dir($root)) {
            return $files;
        }
        $sorts = $db->prepare("SELECT path, sha256, completed_at FROM (
            SELECT result->>'path' AS path, result->>'sha256' AS sha256, completed_at,
                ROW_NUMBER() OVER (PARTITION BY result->>'path' ORDER BY completed_at DESC, id DESC) AS sort_rank
            FROM translation_workbench_operations
            WHERE kind='language_file_sorted' AND result->>'directory'=?
        ) latest_sorts WHERE sort_rank=1");
        $sorts->execute([realpath($root)]);
        $lastSorts = array_column($sorts->fetchAll(PDO::FETCH_ASSOC), null, 'path');
        $counts = $db->query("SELECT name,status,count(DISTINCT id) AS total FROM (
            SELECT f.id,f.status,COALESCE(nullif(n.namespace,'') || '::','') || n.full_name AS name
            FROM translation_workbench_findings f
            JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
            WHERE f.status IN ('active','obsolete')
            UNION
            SELECT id,status,raw_source_code_literal FROM translation_workbench_findings WHERE status IN ('active','obsolete')
        ) occurrences GROUP BY name,status")->fetchAll(PDO::FETCH_ASSOC);
        $usage = [];
        foreach ($counts as $count) {
            $usage[$count['name']][$count['status']] = (int) $count['total'];
        }
        $allowed = config('translation-workbench.allowed_first_translation_key_segments', []);
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (!$file->isFile() || $file->isLink() || !in_array($file->getExtension(), ['php', 'json'], true)) {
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
            $keys = [];
            $error = null;
            $hash = null;
            try {
                $hash = hash_file('sha256', $file->getPathname());
                $entries = cache()->remember('tw-file-inventory:'.hash('sha256', $file->getPathname().$hash), 300, function () use ($file, $locale, $group, $hash) {
                    if ($group !== 'JSON') {
                        return (new BaselineValueReader)->phpFile($file->getPathname(), $locale, $group, $hash);
                    }
                    $values = json_decode(file_get_contents($file->getPathname()), true, flags: JSON_THROW_ON_ERROR);
                    if (!is_array($values)) {
                        throw new \RuntimeException('Expected a JSON translation object.');
                    }
                    $entries = [];
                    foreach ($values as $key => $value) {
                        if (!is_string($value)) {
                            throw new \RuntimeException('Expected string translation values.');
                        }
                        $entries[] = ['key' => (string) $key, 'value' => $value];
                    }
                    return $entries;
                });
                foreach ($entries as $entry) {
                    $key = ($namespace === '' ? '' : $namespace.'::').$entry['key'];
                    $keys[] = ['key' => $key, 'value' => $entry['value'], 'findings' => $usage[$key]['active'] ?? 0, 'archived_findings' => $usage[$key]['obsolete'] ?? 0];
                }
            } catch (Throwable $exception) {
                $error = $exception->getMessage();
            }
            $files[] = [
                'path' => $file->getPathname(), 'relative' => $relative, 'group' => $group,
                'namespace' => $namespace, 'locale' => $locale, 'status' => $status,
                'keys' => $keys, 'error' => $error,
                'sorted_at' => $hash && ($lastSorts[$relative]['sha256'] ?? null) === $hash && $error === null
                    ? $lastSorts[$relative]['completed_at'] : null,
                'used' => count(array_filter($keys, fn ($key) => $key['findings'] > 0)),
            ];
        }
        usort($files, fn ($a, $b) => [$a['namespace'], $a['group'], $a['locale']] <=> [$b['namespace'], $b['group'], $b['locale']]);
        return $files;
    }
}
