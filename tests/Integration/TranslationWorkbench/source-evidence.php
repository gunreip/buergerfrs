<?php

use Gunreip\TranslationWorkbench\Generation\SourceEvidenceStore;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementGroups;
use Illuminate\Support\Str;

// Only run inside source-replacement.php against its upgraded PostgreSQL fixture.
return (static function () use ($dir, $check) {
    $connect = static function () use ($dir) {
        $pdo = new PDO('pgsql:host='.$dir.'/socket;dbname=editor;user=tester');
        $pdo->exec('SET search_path TO upgrade_fixture_11,pg_catalog');

        return $pdo;
    };
    $writer = $connect();
    $reader = $connect();
    $generation = $writer->query('SELECT generation FROM workbench_generation')->fetchColumn();
    $store = new SourceEvidenceStore($writer, $generation);
    $view = new SourceEvidenceStore($reader, $generation);
    $scan = '00000000-0000-0000-0000-000000000001';
    $keys = array_map(fn ($i) => SourceReplacementGroups::EVIDENCE_PREFIX.hash('sha256', (string) $i), range(1, 1254));
    [$first, $second] = array_chunk($keys, 627);
    $visible = static fn ($expected) => $view->matches($keys) == array_fill_keys($expected, true);
    $check($visible([]), 'An upgrade must start without evidence');
    $check((new SourceEvidenceStore($writer, (string) Str::uuid()))->reserve($scan) === null, 'Wrong generation');
    $reader->beginTransaction();
    $reader->exec('LOCK TABLE translation_workbench_scan_runs IN SHARE ROW EXCLUSIVE MODE');
    $check($store->reserve($scan) === null && ! $writer->inTransaction(), 'A running scan must prevent reservation');
    $reader->rollBack();
    $ticket = $store->reserve($scan);
    $check($ticket === 1 && $store->reserve($scan) === null, 'Scan replay must not supersede a job');
    $check($store->publish($scan, $ticket, $first) && $visible($first), 'First publication');
    $check(! $store->publish($scan, $ticket, []), 'A repeated job must not clear the active set');
    $slow = $store->reserve($scan, $ticket);
    $next = $store->reserve($scan, $slow);
    $check($next === 3 && $store->reserve($scan, $slow) === null && ! $store->publish($scan, $slow, []), 'Stale renewal');
    $reader->beginTransaction();
    $reader->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $check($visible($first) && $store->publish($scan, $next, $second) && $visible($first), 'Reader snapshot during replacement');
    $reader->commit();
    $reader->exec('BEGIN READ ONLY');
    $check($visible($second), 'Read-only transactions must be able to reuse evidence');
    $reader->exec('COMMIT');
    $check($visible($second) && $reader->query('SELECT count(*) FROM translation_workbench_source_evidence')->fetchColumn() === 627,
        'Only the latest batch may remain');
    $retry = $store->reserve($scan, $next);
    try {
        $store->publish($scan, $retry, [$first[0], $first[0]]);
        throw new RuntimeException('Duplicate fingerprints accepted');
    } catch (PDOException $error) {
        $check($error->getCode() === '23505' && $visible($second), 'Failed replacement must restore the old set');
    }
    $reader->beginTransaction();
    $reader->exec('SELECT * FROM translation_workbench_evidence_state FOR UPDATE');
    $check(! $store->publish($scan, $retry, $first) && $visible($second), 'Contended state must defer publication');
    $reader->rollBack();
    $check($store->publish($scan, $retry, $first), 'Retry after rollback');
    $pending = $store->reserve($scan, $retry);
    $latest = (string) Str::uuid();
    $reader->prepare("INSERT INTO translation_workbench_scan_runs VALUES (?,'completed','{}',now())")->execute([$latest]);
    $reader->prepare("INSERT INTO translation_workbench_operations VALUES (?,'complete_rescan',repeat('f',64),'{}',now())")->execute([$latest]);
    $check(! $store->publish($scan, $pending, []) && $store->reserve($scan) === null && $visible($first), 'Scan superseded before dispatch');
    $current = $store->reserve($latest);
    $check($current === $pending + 1 && $visible($first), 'Keep active batch during preparation');
    $reader->beginTransaction();
    $reader->exec('ALTER TABLE translation_workbench_source_evidence RENAME TO unavailable');
    $check($visible([]) && $reader->query('SELECT 1')->fetchColumn() === 1, 'Missing optional table must preserve transaction');
    $reader->rollBack();
    $writer->beginTransaction();
    $writer->exec('LOCK TABLE translation_workbench_source_evidence IN ACCESS EXCLUSIVE MODE');
    $reader->beginTransaction();
    $reader->exec("SET LOCAL statement_timeout='2s'");
    $check($visible([]) && $reader->query('SELECT 1')->fetchColumn() === 1, 'Reader lock timeout must preserve transaction');
    $reader->commit();
    $check($visible([]) && ! $reader->inTransaction(), 'Contended standalone lookup must release the transaction');
    $writer->rollBack();
    $check($visible($first) && $store->publish($latest, $current, []) && $visible([]), 'Successful empty replacement');
    $times = [];
    for ($i = 0; $i < 12; $i++) {
        $current = $store->reserve($latest, $current);
        $batch = $i % 2 ? $first : $second;
        $start = hrtime(true);
        $published = $store->publish($latest, $current, $batch);
        $times[] = (hrtime(true) - $start) / 1e6;
        $check($published && $visible($batch), 'Repeated batch replacement');
    }
    sort($times);

    return ['median_publish_ms' => round(($times[5] + $times[6]) / 2, 2), 'max_publish_ms' => round(max($times), 2)];
})();
