<?php

namespace Gunreip\TranslationWorkbench\Generation;

use FilesystemIterator;
use Illuminate\Support\Arr;
use PDO;
use Throwable;

final class LanguageFileArchive
{
    public function __construct(private readonly PDO $db, private readonly string $root) {}

    public function records(): array
    {
        $query = $this->db->prepare("SELECT id, kind, completed_at, result
            FROM translation_workbench_operations
            WHERE kind IN ('language_entries_removed', 'language_file_removed') AND result->>'directory'=?
            ORDER BY completed_at DESC, id DESC");
        $query->execute([realpath($this->root) ?: $this->root]);
        $records = $linked = [];
        foreach ($query as $row) {
            $receipt = json_decode($row['result'], true, flags: JSON_THROW_ON_ERROR);
            $path = $receipt['path'] ?? '';
            $archive = $receipt['archive'] ?? '';
            preg_match('~^(?!vendor/)([A-Za-z][A-Za-z0-9]*(?:[-_][A-Za-z0-9]+)*)/([A-Za-z0-9_-]+)\.php$~D', $path, $parts);
            unset($row['result']);
            $records[$row['id']] = $row + [
                'path' => $path,
                'archive' => $archive,
                'locale' => $parts[1] ?? null,
                'group' => $parts[2] ?? null,
                'sha256' => $receipt['sha256'] ?? '',
                'actor' => $receipt['actor'] ?? null,
                'reason' => $receipt['reason'] ?? null,
                'entries' => $receipt['entries'] ?? [],
            ];
            $linked[$archive] = true;
        }

        $directory = $this->root.'/.removed';
        if (! is_link($this->root) && ! is_link($directory) && is_dir($directory) && is_readable($directory)) {
            $orphans = [];
            foreach (new FilesystemIterator($directory) as $file) {
                $archive = '.removed/'.$file->getFilename();
                if (! isset($linked[$archive]) && ! $file->isLink() && $file->isFile() && $file->getExtension() === 'bak') {
                    $orphans[$archive] = ['id' => null, 'archive' => $archive];
                }
            }
            ksort($orphans);
            $records += $orphans;
        }

        return $records;
    }

    public function status(array $record): string
    {
        if ($record['id'] === null) {
            return 'unlinked';
        }
        $path = $this->archivePath($record);
        if ($path === null || is_link($path)) {
            return 'unavailable';
        }
        if (! file_exists($path)) {
            return 'missing';
        }
        $hash = is_file($path) ? @hash_file('sha256', $path) : false;

        return $hash === false ? 'unavailable' : (hash_equals($record['sha256'], $hash) ? 'verified' : 'mismatch');
    }

    public function detail(array $record, string $mode): array
    {
        $path = $this->archivePath($record);
        $bytes = $path !== null && is_file($path) && ! is_link($path) ? @file_get_contents($path) : false;
        if ($bytes === false) {
            $status = $this->status($record);

            return ['state' => $status === 'verified' ? 'unavailable' : $status, 'rows' => [], 'snapshot' => null];
        }
        if (! hash_equals($record['sha256'], hash('sha256', $bytes))) {
            return ['state' => 'mismatch', 'rows' => [], 'snapshot' => null];
        }
        if ($mode === 'snapshot') {
            return ['state' => 'verified', 'rows' => [], 'snapshot' => $bytes];
        }
        if ($mode === 'removed') {
            return ['state' => 'verified', 'rows' => $record['entries'], 'snapshot' => null];
        }

        $comparison = $this->compare($record, $bytes);

        return $comparison + ['snapshot' => null];
    }

    private function compare(array $record, string $bytes): array
    {
        try {
            $reader = new BaselineValueReader;
            $before = Arr::dot($reader->treeFromBytes($bytes, allowOptionKeys: true), $record['group'].'.');
            $active = $this->root.'/'.$record['path'];
            if (! is_link(dirname($active)) && ! is_link($active) && ! file_exists($active)) {
                return ['state' => 'active_missing', 'rows' => []];
            }
            $active = (new SourceReplacementPreview)->path($this->root, $record['path']);
            $currentBytes = @file_get_contents($active);
            if ($currentBytes === false) {
                return ['state' => 'comparison_unavailable', 'rows' => []];
            }
            $current = Arr::dot($reader->treeFromBytes($currentBytes, allowOptionKeys: true), $record['group'].'.');
        } catch (Throwable) {
            return ['state' => 'comparison_unavailable', 'rows' => []];
        }
        $keys = array_keys($before + $current);
        sort($keys, SORT_NATURAL);
        $rows = [];
        foreach ($keys as $key) {
            $old = $before[$key] ?? null;
            $new = $current[$key] ?? null;
            if ($old !== $new && (is_string($old) || is_string($new))) {
                $rows[] = ['key' => $key, 'value' => is_string($old) ? $old : null, 'current' => is_string($new) ? $new : null];
            }
        }

        return ['state' => 'verified', 'rows' => $rows];
    }

    private function archivePath(array $record): ?string
    {
        if ($record['locale'] === null || is_link($this->root)) {
            return null;
        }
        $name = '.workbench-removed-'.$record['id'].'.bak';
        if (! in_array($record['archive'], ['.removed/'.$name, $record['locale'].'/'.$name], true)) {
            return null;
        }
        $path = $this->root.'/'.$record['archive'];

        return is_link(dirname($path)) ? null : $path;
    }
}
