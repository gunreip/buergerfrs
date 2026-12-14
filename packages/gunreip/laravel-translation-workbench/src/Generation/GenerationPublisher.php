<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchOption;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;
use Throwable;

/** Journaled file publication; the application supplies the verified database and language root. */
class GenerationPublisher
{
    public readonly string $directory;

    public function __construct(private PDO $db, string $directory)
    {
        if (is_link($directory) || ! is_dir($directory) || ! ($resolved = realpath($directory))) {
            throw new RuntimeException('A real language directory is required');
        }
        $this->directory = $resolved;
    }

    public function prepare(string $run, array $revisions, int $actor, string $reason, ?array $expectedReviews = null, ?string $reasonLocale = null): array
    {
        $this->actor($actor, $reason);
        if ($reasonLocale !== null && ! preg_match('/^[a-z]{2,3}(?:[-_][a-zA-Z0-9]{2,8})*$/D', $reasonLocale)) {
            throw new RuntimeException('Invalid reason language.');
        }
        if ($revisions === [] || count(array_unique($revisions)) !== count($revisions)) {
            throw new RuntimeException('Unique nonempty revision selection required');
        }

        return $this->locked($run, function () use ($run, $revisions, $actor, $reason, $expectedReviews, $reasonLocale) {
            return (new BaselineOperation($this->db))->run($run, 'publication_prepare', [$revisions, $actor, $reason, $expectedReviews, $reasonLocale], function () use ($run, $revisions, $actor, $reason, $expectedReviews, $reasonLocale) {
                $contexts = $this->contexts($revisions);
                if ($expectedReviews !== null && array_column($contexts, 'fingerprint') !== $expectedReviews) {
                    throw new RuntimeException('Review changed. Reopen the revision before preparing publication.');
                }
                $files = [];
                $targets = [];
                $existingValues = [];
                foreach ($contexts as $context) {
                    $c = $context['context'];
                    [$path, $nested] = $this->destination($c);
                    $target = $path.'/'.$nested;
                    if (isset($targets[$target])) {
                        throw new RuntimeException('Multiple revisions target the same file entry');
                    }
                    $targets[$target] = true;
                    if (! isset($files[$path])) {
                        $before = $this->bytes($path);
                        $files[$path] = ['before' => $before === null ? null : hash('sha256', $before),
                            'original' => $before, 'tree' => $before === null ? [] : (new BaselineValueReader)->treeFromBytes($before, allowOptionKeys: true)];
                    }
                    $existing = $files[$path]['tree'];
                    foreach (explode('.', $nested) as $segment) {
                        $existing = is_array($existing) && array_key_exists($segment, $existing) ? $existing[$segment] : null;
                    }
                    if (is_string($existing) && $existing === $c['value']) {
                        $existingValues[] = ['path' => $path, 'key_id' => $c['key_id'], 'key' => $c['full_name'],
                            'locale' => $c['locale'], 'revision' => $c['revision_id'], 'value' => $existing,
                            'origin' => 'preexisting_file', 'origin_note' => 'Original origin is not established by this confirmation.'];
                    }
                    $this->put($files[$path]['tree'], explode('.', $nested), $c['value']);
                }
                ksort($files);
                foreach ($files as &$file) {
                    $bytes = (new TranslationFileEditor)->render($file['original'], $file['tree']);
                    if ($file['original'] !== null && (new BaselineValueReader)->treeFromBytes($file['original'], allowOptionKeys: true) === $file['tree']) {
                        $bytes = $file['original'];
                    }
                    $file = ['original' => $file['original'], 'before' => $file['before'], 'after' => hash('sha256', $bytes), 'bytes' => $bytes];
                }
                unset($file);
                $directory = $this->directory;
                $plan = json_encode(compact('directory', 'run', 'revisions', 'actor', 'reason', 'reasonLocale', 'contexts', 'files', 'existingValues'), JSON_THROW_ON_ERROR);
                $hash = hash('sha256', $plan);
                $this->q("INSERT INTO translation_workbench_publication_runs VALUES (?, ?, ?, 'prepared', NULL)", [$run, $plan, $hash]);
                foreach ($files as $path => $file) {
                    $this->q('SELECT pg_advisory_xact_lock(hashtextextended(?,0))', ['publication-file:'.$this->directory.'/'.$path]);
                    if ($reserved = $this->q('SELECT run_id FROM translation_workbench_file_reservations WHERE path=?', [$path])->fetchColumn()) {
                        throw new PublicationFileReserved($reserved, $path);
                    }
                    if ($this->hash($path) !== $file['before']) {
                        throw new RuntimeException('External file change: '.$path);
                    }
                    $this->q('INSERT INTO translation_workbench_publication_files VALUES (?,?,?,?)', [$run, $path, $file['before'], $file['after']]);
                    $this->q('INSERT INTO translation_workbench_file_reservations VALUES (?,?)', [$path, $run]);
                }

                return ['run' => $run, 'fingerprint' => $hash];
            });
        });
    }

    public function sortLanguageFile(string $path, int $actor): array
    {
        $this->actor($actor, 'Sort language file');
        if (! preg_match('~^(?!vendor/)[A-Za-z][A-Za-z0-9]*(?:[-_][A-Za-z0-9]+)*/([A-Za-z0-9_-]+)\.php$~D', $path, $parts)
            || ! in_array($parts[1], config('translation-workbench.allowed_first_translation_key_segments', []), true)) {
            throw new RuntimeException('Only allowed PHP language files can be sorted.');
        }

        return (new BaselineOperation($this->db))->run((string) Str::uuid(), 'language_file_sorted', [$this->directory, $path, $actor],
            function () use ($path, $actor) {
                $this->q('SELECT pg_advisory_xact_lock(hashtextextended(?,0))', ['publication-file:'.$this->directory.'/'.$path]);
                if ($reserved = $this->q('SELECT run_id FROM translation_workbench_file_reservations WHERE path=?', [$path])->fetchColumn()) {
                    throw new PublicationFileReserved($reserved, $path);
                }
                $before = $this->bytes($path);
                if ($before === null) {
                    throw new RuntimeException('The language file no longer exists.');
                }
                $after = (new TranslationFileEditor)->sort($before);
                $changed = $after !== $before;
                $beforeHash = hash('sha256', $before);
                if ($changed) {
                    $this->write($path, $after, $beforeHash);
                }

                return ['directory' => $this->directory, 'path' => $path, 'actor' => $actor,
                    'before_sha256' => $beforeHash, 'sha256' => hash('sha256', $after), 'changed' => $changed];
            });
    }

    public function reviewLanguageFileRemoval(string $path): array
    {
        return $this->languageFileRemovalEvidence($path, $this->path($path));
    }

    public function reviewLanguageEntryRemoval(string $path, array $keys): array
    {
        return $this->languageEntryRemovalEvidence($path, $keys, $this->bytes($path));
    }

    public function removeLanguageEntries(string $operation, string $path, array $keys, string $hash, string $scan, int $actor, string $reason, string $reasonLocale): array
    {
        $this->actor($actor, $reason);
        if (! Str::isUuid($operation) || mb_strlen($reason) > 2000 || ! preg_match('/^[a-z]{2,3}(?:[-_][a-zA-Z0-9]{2,8})*$/D', $reasonLocale)) {
            throw new RuntimeException(__('translation-workbench.reason.the_removal_request_or_its_reason_is_invalid'));
        }
        $target = $this->path($path);
        $archivePath = '.removed/.workbench-removed-'.$operation.'.bak';
        $archive = $this->directory.'/'.$archivePath;
        $original = $afterHash = null;
        $written = false;
        $payload = [$this->directory, $path, $keys, $hash, $scan, $actor, $reason, $reasonLocale];

        try {
            return (new BaselineOperation($this->db))->run($operation, 'language_entries_removed', $payload,
                function () use ($path, $target, $keys, $hash, $scan, $actor, $reason, $reasonLocale, $archivePath, $archive, &$original, &$afterHash, &$written) {
                    $this->q('SELECT pg_advisory_xact_lock(hashtextextended(?,0))', ['publication-file:'.$target]);
                    $this->db->exec('LOCK TABLE translation_workbench_findings, translation_workbench_key_findings,
                        translation_workbench_scan_runs, translation_workbench_key_names IN SHARE MODE');
                    if ($reserved = $this->q('SELECT run_id FROM translation_workbench_file_reservations WHERE path=?', [$path])->fetchColumn()) {
                        throw new PublicationFileReserved($reserved, $path);
                    }
                    clearstatcache();
                    $directory = dirname($archive);
                    if (is_link($directory) || is_link($archive) || (file_exists($archive) && ! is_file($archive))) {
                        throw new RuntimeException(__('translation-workbench.file.the_language_file_backup_location_is_unavailable'));
                    }
                    $current = $this->bytes($path);
                    $original = is_file($archive) ? file_get_contents($archive) : $current;
                    if (! is_string($original) || $current === null || hash('sha256', $original) !== $hash) {
                        throw new RuntimeException(__('translation-workbench.file.the_file_source_usage_or_scan_changed_review_the_removal_again'));
                    }
                    $review = $this->languageEntryRemovalEvidence($path, $keys, $original);
                    if (! $review['ready'] || $review['scan'] !== $scan) {
                        throw new RuntimeException($review['blocker'] ?? __('translation-workbench.file.the_file_source_usage_or_scan_changed_review_the_removal_again'));
                    }
                    $afterHash = hash('sha256', $review['bytes']);
                    if ($current === $original) {
                        $this->backupLanguageEntries($target, $archive, $original);
                        $this->write($path, $review['bytes'], $hash);
                        $written = true;
                    } elseif ($current !== $review['bytes']) {
                        throw new RuntimeException(__('translation-workbench.file.the_file_source_usage_or_scan_changed_review_the_removal_again'));
                    }

                    return ['directory' => $this->directory, 'path' => $path, 'archive' => $archivePath,
                        'sha256' => $hash, 'after_sha256' => $afterHash, 'scan' => $scan, 'actor' => $actor, 'reason' => $reason,
                        'reason_locale' => $reasonLocale, 'entries' => $review['entries']];
                });
        } catch (Throwable $error) {
            if ($written) {
                try {
                    $this->write($path, $original, $afterHash);
                } catch (Throwable $restoreError) {
                    report($restoreError);
                }
            }
            throw $error;
        }
    }

    private function backupLanguageEntries(string $target, string $archive, string $original): void
    {
        if (is_file($archive)) {
            return;
        }
        $directory = dirname($archive);
        if ((! is_dir($directory) && ! @mkdir($directory, 0777) && ! is_dir($directory)) || is_link($directory)) {
            throw new RuntimeException(__('translation-workbench.file.the_language_file_backup_location_is_unavailable'));
        }
        $temp = ReplacementFileAccess::temporary($archive, '.backup-');
        try {
            if (@file_put_contents($temp, $original) !== strlen($original)) {
                throw new RuntimeException(__('translation-workbench.language.the_language_file_backup_could_not_be_written'));
            }
            ReplacementFileAccess::permissions($temp, $target);
            if (! @link($temp, $archive)) {
                throw new RuntimeException(__('translation-workbench.language.the_language_file_backup_could_not_be_written'));
            }
        } finally {
            unlink($temp);
        }
    }

    private function languageEntryRemovalEvidence(string $path, array $keys, ?string $original): array
    {
        if (! preg_match('~^(?!vendor/)([A-Za-z][A-Za-z0-9]*(?:[-_][A-Za-z0-9]+)*)/([A-Za-z0-9_-]+)\.php$~D', $path, $parts)
            || $original === null) {
            throw new RuntimeException(__('Only readable project PHP language files can be reviewed for entry removal.'));
        }
        if ($keys === [] || ! array_is_list($keys) || array_filter($keys, 'is_string') !== $keys
            || count(array_unique($keys)) !== count($keys)) {
            throw new RuntimeException(__('Select the translation keys to remove.'));
        }
        $plan = (new TranslationFileEditor)->removeEntries($original, $parts[2], $keys);
        $active = $this->hasActiveLanguageKeyUsage($parts[2], $keys);
        $freshness = app(ScanResultFreshness::class)->inspect();

        return $plan + ['locale' => $parts[1], 'sha256' => hash('sha256', $original), 'scan' => $freshness['run'] ?? null,
            'completed_at' => $freshness['completed_at'] ?? null, 'ready' => ! $active && $freshness['reusable'],
            'blocker' => $active ? __('A selected translation key or its parent group still has active source usage.')
                : ($freshness['reusable'] ? null : $freshness['reason'])];
    }

    public function removeLanguageFile(string $operation, string $path, string $hash, string $scan, int $actor, string $reason, ?string $reasonLocale = null): array
    {
        $this->actor($actor, $reason);
        if (! Str::isUuid($operation) || mb_strlen($reason) > 2000) {
            throw new RuntimeException(__('translation-workbench.reason.the_removal_request_or_its_reason_is_invalid'));
        }
        if ($reasonLocale !== null && ! preg_match('/^[a-z]{2,3}(?:[-_][a-zA-Z0-9]{2,8})*$/D', $reasonLocale)) {
            throw new RuntimeException(__('translation-workbench.language.choose_a_valid_input_language'));
        }
        $payload = [$this->directory, $path, $hash, $scan, $actor, $reason];
        if ($reasonLocale !== null) {
            $payload[] = $reasonLocale;
        }
        $target = $this->path($path);
        $archiveDirectory = $this->directory.'/.removed';
        $archiveName = '.workbench-removed-'.$operation.'.bak';
        $archive = $archiveDirectory.'/'.$archiveName;
        $moved = false;
        try {
            return (new BaselineOperation($this->db))->run($operation, 'language_file_removed',
                $payload,
                function () use ($path, $hash, $scan, $actor, $reason, $reasonLocale, $target, $archiveDirectory, $archiveName, &$archive, &$moved) {
                    $this->q('SELECT pg_advisory_xact_lock(hashtextextended(?,0))', ['publication-file:'.$target]);
                    $this->db->exec('LOCK TABLE translation_workbench_findings, translation_workbench_key_findings,
                        translation_workbench_scan_runs, translation_workbench_key_names IN SHARE MODE');
                    if ($reserved = $this->q('SELECT run_id FROM translation_workbench_file_reservations WHERE path=?', [$path])->fetchColumn()) {
                        throw new PublicationFileReserved($reserved, $path);
                    }
                    clearstatcache();
                    if (is_link($archiveDirectory) || (file_exists($archiveDirectory) && ! is_dir($archiveDirectory))) {
                        throw new RuntimeException(__('translation-workbench.language.the_language_file_could_not_be_moved_to_its_backup_location'));
                    }
                    // A retry can finish an interrupted request after its atomic move.
                    if (! file_exists($target) && ! file_exists($archive) && ! is_link($archive)) {
                        $legacyArchive = dirname($target).'/'.$archiveName;
                        if (is_file($legacyArchive) && ! is_link($legacyArchive)) {
                            $archive = $legacyArchive;
                        }
                    }
                    $archived = ! file_exists($target) && is_file($archive) && ! is_link($archive);
                    $review = $this->languageFileRemovalEvidence($path, $archived ? $archive : $target);
                    if (! $review['ready'] || $review['scan'] !== $scan || $review['sha256'] !== $hash) {
                        throw new RuntimeException(__('translation-workbench.file.the_file_source_usage_or_scan_changed_review_the_removal_again'));
                    }
                    if (! $archived) {
                        if ((! is_dir($archiveDirectory) && ! @mkdir($archiveDirectory, 0777) && ! is_dir($archiveDirectory))
                            || is_link($archiveDirectory) || file_exists($archive) || is_link($archive)
                            || $this->hash($path) !== $hash || ! @rename($target, $archive)) {
                            throw new RuntimeException(__('translation-workbench.language.the_language_file_could_not_be_moved_to_its_backup_location'));
                        }
                        $moved = true;
                        if (function_exists('opcache_invalidate')) {
                            opcache_invalidate($target, true);
                        }
                    }

                    return ['directory' => $this->directory, 'path' => $path, 'archive' => substr($archive, strlen($this->directory) + 1),
                        'sha256' => $hash, 'scan' => $scan, 'actor' => $actor, 'reason' => $reason,
                        'reason_locale' => $reasonLocale, 'key_count' => count($review['keys'])];
                });
        } catch (Throwable $error) {
            if ($moved) {
                if (@link($archive, $target)) {
                    @unlink($archive);
                } else {
                    report(new RuntimeException('Language file removal backup could not be restored: '.$archive, previous: $error));
                }
            }
            throw $error;
        }
    }

    private function languageFileRemovalEvidence(string $path, string $source): array
    {
        if (! preg_match('~^(?!vendor/)([A-Za-z][A-Za-z0-9]*(?:[-_][A-Za-z0-9]+)*)/([A-Za-z0-9_-]+)\.php$~D', $path, $parts)
            || in_array($parts[2], config('translation-workbench.allowed_first_translation_key_segments', []), true)
            || ! is_file($source) || is_link($source) || ($hash = hash_file('sha256', $source)) === false) {
            throw new RuntimeException(__('Only readable legacy PHP language files can be reviewed for removal.'));
        }
        [, $locale, $group] = $parts;
        $keys = array_column((new BaselineValueReader)->phpFile($source, $locale, $group, $hash), 'key');
        $active = $this->hasActiveLanguageKeyUsage($group, $keys);
        $freshness = app(ScanResultFreshness::class)->inspect();

        return ['sha256' => $hash, 'keys' => $keys, 'scan' => $freshness['run'] ?? null,
            'completed_at' => $freshness['completed_at'] ?? null, 'ready' => ! $active && $freshness['reusable'],
            'blocker' => $active ? __('The file still has active source usage.') : ($freshness['reusable'] ? null : $freshness['reason'])];
    }

    private function hasActiveLanguageKeyUsage(string $group, array $keys): bool
    {
        $lookup = [$group => true];
        foreach ($keys as $key) {
            while (! isset($lookup[$key])) {
                $lookup[$key] = true;
                $key = substr($key, 0, strrpos($key, '.'));
            }
        }

        return (bool) $this->q("WITH relevant_keys AS (SELECT jsonb_array_elements_text(?::jsonb) AS name)
            SELECT EXISTS (
            SELECT 1 FROM translation_workbench_findings f
            LEFT JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
            LEFT JOIN translation_workbench_key_names n ON n.key_id=l.key_id AND n.valid_to IS NULL
            WHERE f.status='active' AND (
                f.raw_source_code_literal IN (SELECT name FROM relevant_keys)
                OR (n.namespace='' AND n.full_name IN (SELECT name FROM relevant_keys))
            )
        )", [json_encode(array_keys($lookup), JSON_THROW_ON_ERROR)])->fetchColumn();
    }

    public function publish(string $run, string $expected, ?callable $fault = null): array
    {
        return $this->locked($run, function () use ($run, $expected, $fault) {
            $plan = $this->plan($run, $expected);
            if ($outcome = $this->outcome($run)) {
                if ($outcome['kind'] !== 'completed') {
                    throw new RuntimeException('Publication closed');
                }

                return $outcome; // Historical success never authorizes rewriting later files.
            }
            $this->q("UPDATE translation_workbench_publication_runs SET state='writing',error=NULL WHERE id=?", [$run]);
            $this->db->beginTransaction();
            try {
                $contexts = $this->contexts($plan['revisions']);
                if ($contexts !== $plan['contexts']) {
                    throw new RuntimeException('Publication approval context changed');
                }
                foreach ($plan['files'] as $path => $file) {
                    if ($this->q('SELECT run_id FROM translation_workbench_file_reservations WHERE path=?', [$path])->fetchColumn() !== $run) {
                        throw new RuntimeException('Missing reservation');
                    }
                    $this->expectedFile($path, $file);
                }
                foreach ($plan['files'] as $path => $file) {
                    if ($this->expectedFile($path, $file) !== $file['after']) {
                        $this->write($path, $file['bytes']);
                        if ($fault) {
                            $fault('after_write', $path);
                        }
                    }
                }
                $snapshot = $this->snapshot($plan);
                foreach ($snapshot as $path => $file) {
                    if ($file['current'] !== $plan['files'][$path]['after']) {
                        throw new RuntimeException('Final hash differs');
                    }
                }
                $this->finish($run, 'completed', $snapshot, $plan['actor'], $plan['reason'], $plan['reasonLocale'] ?? null);
                $this->db->commit();
            } catch (Throwable $error) {
                $this->db->rollBack();
                $this->q("UPDATE translation_workbench_publication_runs SET state='interrupted',error=? WHERE id=?", [$error->getMessage(), $run]);
                throw $error;
            }
            if ($fault) {
                $fault('after_receipt', null);
            }

            return $this->outcome($run);
        });
    }

    public function closurePreview(string $run): array
    {
        return $this->locked($run, function () use ($run) {
            if ($this->outcome($run)) {
                throw new RuntimeException('Already completed or closed');
            }
            $plan = $this->plan($run);
            $snapshot = $this->snapshot($plan);

            return ['snapshot' => $snapshot, 'fingerprint' => hash('sha256', json_encode([$plan, $snapshot], JSON_THROW_ON_ERROR))];
        });
    }

    public function close(string $run, string $expected, int $actor, string $reason): array
    {
        $this->actor($actor, $reason);

        return $this->locked($run, function () use ($run, $expected, $actor, $reason) {
            if ($outcome = $this->outcome($run)) {
                $saved = json_decode($outcome['snapshot'], true, flags: JSON_THROW_ON_ERROR);
                if ($outcome['kind'] !== 'closed_without_writing' || ($saved['fingerprint'] ?? '') !== $expected
                    || $outcome['actor'] !== $actor || $outcome['reason'] !== $reason) {
                    throw new RuntimeException('Different terminal decision');
                }

                return $outcome;
            }
            $plan = $this->plan($run);
            $snapshot = $this->snapshot($plan);
            if (! hash_equals($expected, hash('sha256', json_encode([$plan, $snapshot], JSON_THROW_ON_ERROR)))) {
                throw new RuntimeException('Closure preview changed');
            }
            $this->db->beginTransaction();
            try {
                $this->finish($run, 'closed_without_writing', ['fingerprint' => $expected, 'files' => $snapshot], $actor, $reason);
                $this->db->commit();
            } catch (Throwable $error) {
                $this->db->rollBack();
                throw $error;
            }

            return $this->outcome($run);
        });
    }

    /** Reopen a durable plan after navigation or a failed request, without changing it. */
    public function inspect(string $run): array
    {
        return $this->locked($run, function () use ($run) {
            $plan = $this->plan($run);
            $row = $this->q('SELECT state,error,plan_hash FROM translation_workbench_publication_runs WHERE id=?', [$run])->fetch(PDO::FETCH_ASSOC);
            $changes = [];
            $blocker = null;
            $segments = TranslationKeySegments::configured();
            foreach ($plan['contexts'] as $context) {
                $c = $context['context'];
                $blocker ??= $segments->publicationIssue($c['full_name']);
                [$path, $nested] = $this->fileEntry($c);
                $original = $plan['files'][$path]['original'] ?? null;
                $before = $original === null ? null : (new BaselineValueReader)->treeFromBytes($original, true);
                foreach (explode('.', $nested) as $part) {
                    $before = is_array($before) && array_key_exists($part, $before) ? $before[$part] : null;
                }
                $changes[] = ['path' => $path, 'key_id' => $c['key_id'], 'key' => $c['full_name'], 'locale' => $c['locale'], 'revision' => $c['revision_id'], 'before' => $before, 'after' => $c['value']];
            }

            return ['run' => $run, 'fingerprint' => $row['plan_hash'], 'state' => $row['state'], 'error' => $row['error'],
                'actor' => $plan['actor'], 'reason' => $plan['reason'], 'blocker' => $blocker, 'changes' => $changes, 'files' => $this->snapshot($plan)];
        });
    }

    public function recent(): array
    {
        return $this->q("SELECT id,state,error,plan::jsonb->>'actor' AS actor,plan::jsonb->>'reason' AS reason
            FROM translation_workbench_publication_runs
            WHERE state IN ('prepared','writing','interrupted') OR id IN (
                SELECT r.id FROM translation_workbench_publication_runs r JOIN translation_workbench_operations o ON o.id=r.id
                WHERE r.state IN ('complete','closed') ORDER BY o.completed_at DESC LIMIT 20)
            ORDER BY (state IN ('prepared','writing','interrupted')) DESC,
            (SELECT completed_at FROM translation_workbench_operations WHERE id=translation_workbench_publication_runs.id) DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    private function contexts(array $revisions): array
    {
        // Fail fast rather than deadlocking against a writer holding a key row.
        // Protect the identity inventory and active links for this short file transaction.
        $this->q('LOCK TABLE translation_workbench_key_names, translation_workbench_value_slots, translation_workbench_key_findings, translation_workbench_findings IN SHARE MODE NOWAIT');
        $keys = [];
        foreach ($revisions as $revision) {
            $keys[] = RevisionReviewContext::snapshot($this->db, $revision)['context']['key_id'];
        }
        $keys = array_unique($keys);
        sort($keys, SORT_NUMERIC);
        foreach ($keys as $key) {
            $this->q('SELECT id FROM translation_workbench_keys WHERE id=? FOR UPDATE', [$key]);
        }
        $contexts = [];
        foreach ($revisions as $revision) {
            if (! (new BaselineRevisionReviewer($this->db))->approvalIsCurrent($revision)) {
                throw new RuntimeException('Revision not currently approved');
            }
            $contexts[] = RevisionReviewContext::snapshot($this->db, $revision);
        }

        $this->assertDestinations($contexts);

        return $contexts;
    }

    /** Namespace hints require an explicit loader-root mapping; never infer them from a file group. */
    private function destination(array $context): array
    {
        if ($context['namespace'] !== '') {
            throw new RuntimeException($this->publicationRevisionLabel($context).' '.__('Namespace “:namespace” requires an explicit loader-root mapping.', ['namespace' => $context['namespace']]));
        }
        if ($issue = TranslationKeySegments::configured()->publicationIssue($context['full_name'])) {
            throw new InvalidPublicationKey($issue['heading'],
                $this->publicationRevisionLabel($context).' '.$issue['hint'].' '.__('Update the key assignment in Edit finding.'),
                (int) $context['key_id']);
        }

        return $this->fileEntry($context);
    }

    private function publicationRevisionLabel(array $context): string
    {
        return __('Revision #:revision (:locale) · :key', [
            'revision' => $context['revision_id'], 'locale' => $context['locale'], 'key' => $context['full_name'],
        ]);
    }

    private function fileEntry(array $context): array
    {
        if (! preg_match('/^[A-Za-z][A-Za-z0-9]*(?:[-_][A-Za-z0-9]+)*$/D', $context['locale'])) {
            throw new RuntimeException($this->publicationRevisionLabel($context).' '.__('This locale cannot be used as a language directory name.'));
        }
        $name = $context['kind'] === 'option'
            ? TranslationWorkbenchOption::key($context['full_name'], $context['option_identity'])
            : $context['full_name'];
        [$group, $nested] = explode('.', $name, 2);

        // Language file directories use the application's lowercase, hyphenated convention.
        // Keep the captured/reviewed locale spelling in the database unchanged.
        return [strtolower(str_replace('_', '-', $context['locale'])).'/'.$group.'.php', $nested];
    }

    private function assertDestinations(array $contexts): void
    {
        $inventory = $this->q('SELECT s.current_revision_id AS revision_id, s.locale, s.kind, s.option_identity,
            n.namespace, n.full_name FROM translation_workbench_value_slots s
            JOIN translation_workbench_key_names n ON n.key_id=s.key_id AND n.valid_to IS NULL
            WHERE s.current_revision_id IS NOT NULL')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($contexts as $context) {
            $selected = $context['context'];
            [$path, $nested] = $this->destination($selected);
            $localeIdentity = strtolower(str_replace('_', '-', $selected['locale']));
            // Existing directories also count, even if no database slot uses them yet.
            foreach (glob($this->directory.'/*', GLOB_ONLYDIR) ?: [] as $folder) {
                $locale = basename($folder);
                if ($locale !== $localeIdentity && strtolower(str_replace('_', '-', $locale)) === $localeIdentity) {
                    throw new RuntimeException('Ambiguous locale directory: '.$selected['locale'].' / '.$locale);
                }
            }
            foreach ($inventory as $other) {
                if ($other['namespace'] !== $selected['namespace']) {
                    continue;
                }
                if ($other['locale'] !== $selected['locale'] && strtolower(str_replace('_', '-', $other['locale'])) === $localeIdentity) {
                    throw new RuntimeException('Ambiguous locale spelling: '.$selected['locale'].' / '.$other['locale']);
                }
                if ($other['locale'] !== $selected['locale'] || (int) $other['revision_id'] === (int) $selected['revision_id']) {
                    continue;
                }
                if (explode('.', $other['full_name'], 2)[0] !== explode('.', $selected['full_name'], 2)[0]) {
                    continue;
                }
                [$otherPath, $otherNested] = $this->destination($other);
                if ($path === $otherPath && ($nested === $otherNested || str_starts_with($nested, $otherNested.'.') || str_starts_with($otherNested, $nested.'.'))) {
                    throw new RuntimeException('Publication target conflict with revision #'.$other['revision_id']);
                }
            }
        }
    }

    private function finish(string $run, string $kind, array $snapshot, int $actor, string $reason, ?string $reasonLocale = null): void
    {
        $json = json_encode($snapshot, JSON_THROW_ON_ERROR);
        $this->q('INSERT INTO translation_workbench_publication_outcomes(run_id,kind,snapshot,actor,reason) VALUES (?,?,?,?,?)', [$run, $kind, $json, $actor, $reason]);
        // Preparation is event-free; terminal work has one unique index within that run operation.
        $this->q('INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details) VALUES (?,?,?,?,?)', [$run, $kind === 'completed' ? 'revisions_published' : 'publication_closed_without_writing', $actor, $reason, json_encode($snapshot + ['reason_locale' => $reasonLocale, 'existing_values_confirmed' => $kind === 'completed' ? ($this->plan($run)['existingValues'] ?? []) : []], JSON_THROW_ON_ERROR)]);
        $this->q('DELETE FROM translation_workbench_file_reservations WHERE run_id=?', [$run]);
        $this->q('UPDATE translation_workbench_publication_runs SET state=?,error=NULL WHERE id=?', [$kind === 'completed' ? 'complete' : 'closed', $run]);
    }

    private function plan(string $run, ?string $expected = null): array
    {
        $row = $this->q('SELECT * FROM translation_workbench_publication_runs WHERE id=?', [$run])->fetch(PDO::FETCH_ASSOC);
        if (! $row || ! hash_equals($row['plan_hash'], hash('sha256', $row['plan'])) || ($expected !== null && $expected !== $row['plan_hash'])) {
            throw new RuntimeException('Publication plan mismatch');
        }

        $plan = json_decode($row['plan'], true, flags: JSON_THROW_ON_ERROR);
        if (($plan['directory'] ?? null) !== $this->directory) {
            throw new RuntimeException('Publication language root changed');
        }

        return $plan;
    }

    private function outcome(string $run): array|false
    {
        return $this->q('SELECT * FROM translation_workbench_publication_outcomes WHERE run_id=?', [$run])->fetch(PDO::FETCH_ASSOC);
    }

    private function snapshot(array $plan): array
    {
        $result = [];
        foreach ($plan['files'] as $path => $file) {
            $result[$path] = ['before' => $file['before'], 'after' => $file['after'], 'current' => $this->hash($path)];
        }

        return $result;
    }

    private function expectedFile(string $path, array $file): ?string
    {
        $hash = $this->hash($path);
        if ($hash !== $file['before'] && $hash !== $file['after']) {
            throw new RuntimeException('External file change: '.$path);
        }

        return $hash;
    }

    private function path(string $path): string
    {
        if (! preg_match('~^[A-Za-z0-9_-]+/[A-Za-z0-9_-]+\.php$~D', $path)
            || is_link($this->directory) || is_link(dirname($this->directory.'/'.$path)) || is_link($this->directory.'/'.$path)) {
            throw new RuntimeException('Unsafe publication path');
        }

        return $this->directory.'/'.$path;
    }

    private function bytes(string $path): ?string
    {
        $target = $this->path($path);
        if (! file_exists($target)) {
            return null;
        }
        $bytes = file_get_contents($target);
        if ($bytes === false) {
            throw new RuntimeException('Cannot read file');
        }

        return $bytes;
    }

    private function hash(string $path): ?string
    {
        $bytes = $this->bytes($path);

        return $bytes === null ? null : hash('sha256', $bytes);
    }

    private function write(string $path, string $bytes, ?string $beforeHash = null): void
    {
        $target = $this->path($path);
        if (! is_dir(dirname($target))) {
            if (! @mkdir(dirname($target), 0777) && ! is_dir(dirname($target))) {
                throw new RuntimeException('Cannot create language directory. Check permissions: '.dirname($target));
            }
        }
        $temp = ReplacementFileAccess::temporary($target, '.publish-');
        try {
            if (@file_put_contents($temp, $bytes) !== strlen($bytes)) {
                throw new RuntimeException('Cannot write the temporary language file. Check permissions and available disk space: '.$target);
            }
            ReplacementFileAccess::permissions($temp, $target);
            if ($beforeHash !== null && $this->hash($path) !== $beforeHash) {
                throw new RuntimeException('External file change: '.$path);
            }
            if (! @rename($temp, $target)) {
                throw new RuntimeException('Cannot replace the language file. Check directory permissions, file locks and filesystem restrictions: '.$target);
            }
            if (function_exists('opcache_invalidate')) {
                opcache_invalidate($target, true);
            }
        } finally {
            if (is_file($temp)) {
                unlink($temp);
            }
        }
    }

    private function put(array &$tree, array $parts, string $value): void
    {
        $part = array_shift($parts);
        if ($parts === []) {
            if (isset($tree[$part]) && is_array($tree[$part])) {
                throw new RuntimeException('Container collision');
            }
            $tree[$part] = $value;

            return;
        }
        if (isset($tree[$part]) && ! is_array($tree[$part])) {
            throw new RuntimeException('Scalar collision');
        }
        $tree[$part] ??= [];
        $this->put($tree[$part], $parts, $value);
    }

    private function actor(int $actor, string $reason): void
    {
        if ($actor < 1 || trim($reason) === '') {
            throw new RuntimeException('Actor and reason required');
        }
    }

    private function q(string $sql, array $params = []): \PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }

    private function locked(string $run, callable $action): mixed
    {
        if (! preg_match('/^[a-f0-9-]{36}$/D', $run)) {
            throw new RuntimeException('Invalid run UUID');
        }
        $this->q('SELECT pg_advisory_lock(hashtextextended(?, 0))', ['publication:'.$run]);
        try {
            return $action();
        } finally {
            $this->q('SELECT pg_advisory_unlock(hashtextextended(?, 0))', ['publication:'.$run]);
        }
    }
}
