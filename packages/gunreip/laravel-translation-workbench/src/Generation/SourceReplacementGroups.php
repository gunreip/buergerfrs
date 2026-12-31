<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Cache\DatabaseStore;
use PDO;
use RuntimeException;

/** Read-only selection and revalidation of active findings for source replacement. */
final class SourceReplacementGroups
{
    use ReadsFindingRows;

    // Bump when the rules for verifying an assigned occurrence change.
    public const EVIDENCE_PREFIX = 'tw-verified-assigned-v2:';

    private const EVIDENCE_TTL_SECONDS = 86_400;

    private const DATABASE_CACHE_BATCH_SIZE = 64;

    public function __construct(private PDO $db, private ?string $sourceRoot = null, private ?string $languageRoot = null) {}

    public function select(int $finding): array
    {
        $row = $this->query('SELECT l.key_id,n.full_name'.self::FINDINGS.
            " WHERE f.id=? AND f.status='active' AND EXISTS (SELECT 1 FROM (".PublishedWorklist::CURRENT_PUBLICATIONS.
            ') published WHERE published.key_id=l.key_id)', [$finding])->fetch(PDO::FETCH_ASSOC);
        if (! $row) {
            throw new RuntimeException('This finding is no longer an active source replacement candidate. Refresh the list.');
        }
        $ids = $this->remainingIds((int) $row['key_id']);
        if (! in_array($finding, $ids, true)) {
            throw new RuntimeException('The assigned key is already in the source at this position.');
        }

        return ['key_id' => (int) $row['key_id'], 'full_name' => $row['full_name'], 'finding_ids' => $ids];
    }

    public function remainingIds(int $key): array
    {
        $rows = $this->query('SELECT f.id,f.status,s.path,f.source_line,f.source_column,f.raw_expression,
            f.raw_source_code_literal,l.key_id,l.id AS link_id,n.namespace,n.full_name'.self::FINDINGS.
            " WHERE f.status='active' AND l.key_id=? ORDER BY f.id", [$key])->fetchAll(PDO::FETCH_ASSOC);
        $applied = $this->verifiedAssignedOccurrences($rows, forReplacement: true);

        return array_values(array_diff(array_map('intval', array_column($rows, 'id')), array_column($applied, 'id')));
    }

    public function check(int $key, array $expectedIds): array
    {
        $sql = 'SELECT f.id,f.raw_expression,f.source_line,f.source_column,s.path,l.id AS link_id'.
            self::FINDINGS." WHERE f.status='active' AND l.key_id=? ORDER BY f.id";
        $rows = $this->query($sql, [$key])->fetchAll(PDO::FETCH_ASSOC);
        $ids = $this->remainingIds($key);
        $selected = array_fill_keys($ids, true);
        sort($expectedIds);
        if ($ids === [] || $ids !== $expectedIds) {
            throw new RuntimeException('The selected findings changed. Release the selection and select the key again.');
        }
        $results = (new SourceOccurrenceCheck)->inspectGroup(array_filter($rows, fn ($row) => isset($selected[$row['id']])), $this->sourceRoot ?? base_path());
        if ($this->query($sql, [$key])->fetchAll(PDO::FETCH_ASSOC) !== $rows) {
            throw new RuntimeException('The findings or assignments changed during inspection. Release the selection and check again.');
        }

        return ['checked_at' => now()->toIso8601String(), 'total' => count($results),
            'confirmed' => count(array_filter($results, fn ($row) => $row['state'] === 'position_confirmed')),
            'attention' => array_values(array_filter($results, fn ($row) => $row['state'] !== 'position_confirmed'))];
    }

    public function previewLink(int $finding, int $key, array $expectedIds): int
    {
        $group = $this->select($finding);
        sort($expectedIds);
        if ($group['key_id'] !== $key || $group['finding_ids'] !== $expectedIds) {
            throw new RuntimeException('The selected findings or key assignment changed. Release the selection and check again.');
        }
        $link = $this->query('SELECT id FROM translation_workbench_key_findings WHERE finding_id=? AND key_id=? AND valid_to IS NULL', [$finding, $key])->fetchColumn();
        if ($link === false) {
            throw new RuntimeException('The finding assignment changed. Reopen the preview.');
        }

        return (int) $link;
    }

    public function verifiedAssignedOccurrences(array $assigned, ?callable $onUnverified = null, bool $renew = false, bool $forReplacement = false): array
    {
        if ($assigned === [] || $onUnverified !== null || ! app()->bound('cache')) {
            return $this->inspectAssignedOccurrences($assigned, $onUnverified);
        }

        [$files, $store] = $this->groupEvidence($assigned);
        if ($files === null) {
            return $this->inspectAssignedOccurrences($assigned);
        }
        if ($files === []) {
            return [];
        }

        if ($store !== null) {
            // A write preflight must check the actual calls even if a group was prepared.
            $known = $forReplacement ? [] : $store->matches(array_keys($files));
            $preview = new SourceReplacementPreview;
            $verified = [];
            foreach ($files as $key => $file) {
                if (! isset($known[$key])) {
                    array_push($verified, ...$this->verifyFile($preview, $file));

                    continue;
                }
                foreach ($file['rows'] as $row) {
                    $verified[] = ['id' => $row['id'], 'path' => $row['path'], 'hash' => $file['hash']];
                }
            }

            return $verified;
        }

        $cache = cache();
        $keys = array_keys($files);
        // DatabaseStore searches the returned rows once per key. Bound the size of each search.
        $store = $cache->getStore();
        $batches = $store instanceof DatabaseStore
            ? array_chunk($keys, self::DATABASE_CACHE_BATCH_SIZE)
            : [$keys];
        $cached = [];
        foreach ($batches as $batch) {
            $cached += $cache->many($batch);
            if ($renew && $store instanceof DatabaseStore) {
                // Leave valid entries available to readers until verification succeeds.
                $prefix = $store->getPrefix();
                $due = $store->getConnection()->table(config('cache.stores.'.config('cache.default').'.table', 'cache'))
                    ->whereIn('key', array_map(static fn ($key) => $prefix.$key, $batch))
                    ->where('expiration', '<=', time() + 3600)
                    ->pluck('key');
                foreach ($due as $key) {
                    unset($cached[substr($key, strlen($prefix))]);
                }
            }
        }

        $preview = new SourceReplacementPreview;
        $verified = [];
        $new = [];
        foreach ($files as $key => $file) {
            if (is_array($cached[$key] ?? null)) {
                array_push($verified, ...$cached[$key]);

                continue;
            }

            $matches = $this->verifyFile($preview, $file);
            array_push($verified, ...$matches);
            // Only reuse evidence when every occurrence was verified against these exact bytes.
            if ($this->complete($file, $matches)) {
                $new[$key] = $matches;
            }
        }
        if ($new !== []) {
            $cache->putMany($new, self::EVIDENCE_TTL_SECONDS);
        }

        return $verified;
    }

    /** Build the same groups for scheduled preparation and interactive checks. */
    public function evidenceFiles(array $assigned, bool $requireReadable = false): ?array
    {
        return $this->groupEvidence($assigned, $requireReadable)[0];
    }

    /** @return array{?array, ?SourceEvidenceStore} */
    private function groupEvidence(array $assigned, bool $requireReadable = false): array
    {
        $root = $this->sourceRoot ?? base_path();
        $preview = new SourceReplacementPreview;
        $groups = [];
        foreach ($assigned as $row) {
            if ($row['raw_source_code_literal'] === $row['full_name'] && $row['namespace'] === '') {
                $groups[$row['path']][] = $row;
            }
        }

        if (! $groups) {
            return [[], null];
        }

        $target = $this->query('SELECT current_database(), current_schema(), generation, version FROM workbench_generation')->fetch(PDO::FETCH_NUM);
        if (! $target || in_array(null, $target, true) || in_array('', $target, true)) {
            return [null, null];
        }

        $files = [];
        foreach ($groups as $path => $rows) {
            try {
                $file = $preview->path($root, $path);
                $hash = @hash_file('sha256', $file);
            } catch (RuntimeException $error) {
                if ($requireReadable) {
                    throw $error;
                }

                continue;
            }
            if ($hash === false && $requireReadable) {
                throw new SourceLocationUnavailable('Cannot read the complete source evidence batch.');
            }
            if ($hash !== false) {
                $rows = array_column($rows, null, 'id');
                ksort($rows, SORT_NUMERIC);
                $key = self::EVIDENCE_PREFIX.hash('sha256', json_encode([$target, $file, $hash, $rows], JSON_THROW_ON_ERROR));
                $files[$key] = ['rows' => array_values($rows), 'hash' => $hash];
            }
        }

        $store = $target[3] >= 12 ? new SourceEvidenceStore($this->db, $target[2]) : null;

        return [$files, $store];
    }

    /** @return list<string> */
    public function verifiedFingerprints(array $files, array $known): array
    {
        $preview = new SourceReplacementPreview;
        $keys = [];
        foreach ($files as $key => $file) {
            if (isset($known[$key]) || $this->complete($file, $this->verifyFile($preview, $file))) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    private function verifyFile(SourceReplacementPreview $preview, array $file): array
    {
        return count($file['rows']) > 1
            ? $preview->verifiedFileOccurrences($this->sourceRoot ?? base_path(), $file['rows'][0]['path'], $file['hash'], $file['rows'])
            : $this->inspectAssignedOccurrences($file['rows']);
    }

    private function complete(array $file, array $matches): bool
    {
        return count($matches) === count($file['rows']) && array_unique(array_column($matches, 'hash')) === [$file['hash']];
    }

    private function inspectAssignedOccurrences(array $assigned, ?callable $onUnverified = null): array
    {
        $verified = [];
        $source = new SourceReplacementPreview;
        // Group by file to reuse the content-checked source parser.
        usort($assigned, static fn ($a, $b) => strcmp($a['path'], $b['path']));
        foreach ($assigned as $row) {
            if ($row['raw_source_code_literal'] !== $row['full_name'] || $row['namespace'] !== '') {
                continue;
            }
            try {
                $check = $source->inspect(['finding' => $row], 'en', $this->sourceRoot ?? base_path(), $this->languageRoot ?? lang_path());
                if ($check['already_set']) {
                    $verified[] = ['id' => $row['id'], 'path' => $row['path'], 'hash' => $check['source_sha256']];
                }
            } catch (RuntimeException $error) {
                if ($onUnverified !== null) {
                    $onUnverified($row, $error);
                }
                // An unavailable or changed source belongs in the replacement worklist.
            }
        }

        return $verified;
    }
}
