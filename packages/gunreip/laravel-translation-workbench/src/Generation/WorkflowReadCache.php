<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Closure;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\LockTimeoutException;
use PDO;

/** Short-lived display data only. Source writes must verify their own evidence. */
final class WorkflowReadCache
{
    private string $scope;

    public function __construct(PDO $db, string $root, string $languageRoot, string $testToken)
    {
        $version = $db->query('SELECT current_database(), current_schema(),
            (SELECT max(id) FROM translation_workbench_events) AS event,
            (SELECT id FROM translation_workbench_operations ORDER BY completed_at DESC,id DESC LIMIT 1) AS operation
        ')->fetch(PDO::FETCH_ASSOC);
        $generation = hash('sha256', json_encode([$version, $root, $languageRoot, $testToken], JSON_THROW_ON_ERROR));

        // Cache only the path inventory. An editor can change bytes without a scan or event.
        $paths = cache()->remember('tw-assigned-paths:'.$generation, 300, static fn () => $db->query(
            "SELECT DISTINCT s.path FROM translation_workbench_source_files s
                JOIN translation_workbench_findings f ON f.source_file_id=s.id AND f.status='active'
                JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
                ORDER BY s.path"
        )->fetchAll(PDO::FETCH_COLUMN));
        $preview = new SourceReplacementPreview;
        $hashes = [];
        foreach ($paths as $path) {
            try {
                $hashes[$path] = @hash_file('sha256', $preview->path($root, $path));
            } catch (SourceLocationUnavailable) {
                $hashes[$path] = false;
            }
        }
        $this->scope = hash('sha256', $generation.json_encode($hashes, JSON_THROW_ON_ERROR));
    }

    public function remember(string $name, array $filters, Closure $compute): array
    {
        $key = 'tw-'.$name.':'.hash('sha256', $this->scope.json_encode($filters, JSON_THROW_ON_ERROR));
        $cache = cache();
        $value = $cache->get($key);
        if ($value !== null) {
            return $value;
        }

        $store = $cache->getStore();
        if (! $store instanceof LockProvider) {
            return $cache->remember($key, 30, $compute);
        }

        $lock = $store->lock($key.':build', 60);
        try {
            $lock->block(15);
        } catch (LockTimeoutException) {
            // A slow or interrupted builder must not prevent the page from loading.
            return $cache->get($key) ?? $compute();
        }

        try {
            // Another request may have populated the cache while we waited.
            return $cache->remember($key, 30, $compute);
        } finally {
            $lock->release();
        }
    }
}
