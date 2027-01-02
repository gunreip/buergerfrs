<?php

use Gunreip\TranslationWorkbench\Generation\BaselineRevisionReviewer;
use Gunreip\TranslationWorkbench\Generation\CompleteRescanWriter;
use Gunreip\TranslationWorkbench\Generation\CopiedSourceCapture;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\RescanCandidateRules;
use Gunreip\TranslationWorkbench\Generation\ReviewUsageContinuity;
use Gunreip\TranslationWorkbench\Generation\ReviewWorklist;
use Gunreip\TranslationWorkbench\Generation\RevisionReviewContext;
use Gunreip\TranslationWorkbench\Generation\SourcePositionDecision;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementFilePlan;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementPreview;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementWriter;
use Gunreip\TranslationWorkbench\Generation\WorkInProgress;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Gunreip\TranslationWorkbench\Support\WorkingGenerationSchema;
use Illuminate\Config\Repository;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Str;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Symfony\Component\Process\Process;

$root = dirname(__DIR__, 3);
require $root.'/vendor/autoload.php';
new Application($root);
$bin = '/usr/lib/postgresql/18/bin';
$dir = sys_get_temp_dir().'/tw-source-write-'.bin2hex(random_bytes(8));
mkdir($dir, 0700);
mkdir($dir.'/socket', 0700);
$runProcess = static fn ($cmd) => (new Process($cmd))->mustRun();
$checks = 0;
$started = false;
$check = static function ($ok, string $message) use (&$checks) {
    if (! $ok) {
        throw new RuntimeException($message);
    } $checks++;
};
$reject = static function (callable $action, string $message) use ($check) {
    try {
        $action();
    } catch (RuntimeException $e) {
        $check(str_contains($e->getMessage(), $message), 'Unexpected rejection: '.$e->getMessage());

        return;
    }
    throw new RuntimeException('Expected rejection: '.$message);
};
try {
    $runProcess([$bin.'/initdb', '-D', $dir.'/data', '-U', 'tester', '--auth-local=trust', '--auth-host=reject', '--no-locale', '--encoding=UTF8']);
    file_put_contents($dir.'/data/postgresql.conf', "\nlisten_addresses=''\nunix_socket_directories='".$dir."/socket'\n");
    $runProcess([$bin.'/pg_ctl', '-D', $dir.'/data', '-l', $dir.'/log', '-w', 'start']);
    $started = true;
    $runProcess([$bin.'/createdb', '-h', $dir.'/socket', '-U', 'tester', 'editor']);
    $db = new class('pgsql:host='.$dir.'/socket;dbname=editor;user=tester', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]) extends PDO
    {
        public array $preparedStatements = [];

        public bool $measureStatements = false;

        public function prepare(string $query, array $options = []): PDOStatement|false
        {
            if ($this->measureStatements) {
                $this->preparedStatements[$query] = ($this->preparedStatements[$query] ?? 0) + 1;
            }

            return parent::prepare($query, $options);
        }
    };
    (new WorkingGenerationSchema)->install($db, 'editor', 'current_generation_v2', (string) Str::uuid());
    // Recreate the previous catalog versions and test each upgrade path.
    $schemaManager = new WorkingGenerationSchema;
    $baselineSql = file_get_contents($root.'/packages/gunreip/laravel-translation-workbench/database/generations/v1/baseline.sql');
    preg_match('/CREATE FUNCTION tw_capture_guard\(\).*?END \$\$;/s', $baselineSql, $guard);
    $check(isset($guard[0]), 'Original capture guard not found');
    $hashMethod = new ReflectionMethod(WorkingGenerationSchema::class, 'catalogHash');
    foreach (range(2, WorkingGenerationSchema::VERSION - 1) as $version) {
        $schema = 'upgrade_fixture_'.$version;
        $legacyGeneration = (string) Str::uuid();
        $fresh = $schemaManager->install($db, 'editor', $schema, $legacyGeneration);
        $db->exec("SET search_path TO $schema,pg_catalog");
        $db->exec('DROP INDEX workbench_active_id, workbench_active_literal');
        $manifest = "manifest-'v15/active-finding-indexes.sql'";
        if ($version < 14) {
            $db->exec('DROP TRIGGER record_publication_actor ON translation_workbench_publication_runs;
                DROP FUNCTION tw_record_publication_actor(), tw_publication_actor(uuid,text,text);
                DROP TABLE translation_workbench_publication_actors');
            $manifest .= "-'v14/publication-actors.sql'";
        }
        if ($version < 13) {
            $db->exec('DROP INDEX workbench_findings_source_file');
            $manifest .= "-'v13/finding-source-file-index.sql'";
        }
        if ($version < 12) {
            $db->exec('DROP TABLE translation_workbench_source_evidence, translation_workbench_evidence_state');
            $manifest .= "-'v12/source-evidence.sql'";
        }
        if ($version < 11) {
            $db->exec('DROP TRIGGER record_prepared_replacement ON translation_workbench_operations;
                DROP FUNCTION tw_record_prepared_replacement(), tw_prepared_replacement(uuid,jsonb);
                DROP TABLE translation_workbench_prepared_replacements');
            $manifest .= "-'v11/prepared-replacements.sql'";
        }
        if ($version < 10) {
            $db->exec('DROP INDEX workbench_complete_rescan_time');
            $manifest .= "-'v10/scan-completion-index.sql'";
        }
        if ($version < 9) {
            $db->exec('DROP TRIGGER record_publication_contexts ON translation_workbench_publication_runs;
                DROP FUNCTION tw_record_publication_contexts(), tw_publication_contexts(text,text);
                DROP TABLE translation_workbench_publication_contexts');
            $manifest .= "-'v9/publication-contexts.sql'";
        }
        if ($version < 8) {
            $db->exec('DROP INDEX workbench_latest_submission, workbench_active_key_links');
            $manifest .= "-'v8/workflow-counter-indexes.sql'";
        }
        if ($version < 7) {
            $db->exec('DROP INDEX workbench_publication_key_ids');
            $manifest .= "-'v7/publication-key-index.sql'";
        }
        if ($version < 6) {
            $db->exec('DROP TRIGGER record_scan_movements ON translation_workbench_operations;
                DROP TABLE translation_workbench_scan_movements;
                DROP FUNCTION tw_record_scan_movements(), tw_validate_scan_movements(), tw_backfill_scan_movements(), tw_movement_pairs(jsonb)');
            $manifest .= "-'v6/scan-movements.sql'";
        }
        if ($version < 5) {
            $db->exec('DROP TRIGGER record_finding_confirmations ON translation_workbench_operations;
                DROP FUNCTION tw_record_finding_confirmations();
                DROP TABLE translation_workbench_finding_confirmations');
            $manifest .= "-'v5/finding-confirmations.sql'";
        }
        if ($version < 4) {
            $db->exec('DROP INDEX workbench_finding_link_history, workbench_finding_scan_history');
            $manifest .= "-'v4/workflow-lookup-indexes.sql'";
        }
        if ($version === 2) {
            $db->exec(str_replace('CREATE FUNCTION', 'CREATE OR REPLACE FUNCTION', $guard[0]));
            $manifest .= "-'v3/suggested-key-initialization.sql'";
        }
        $db->exec('SET search_path TO pg_catalog');
        $hash = $hashMethod->invoke($schemaManager, $db, $schema);
        $db->exec("ALTER TABLE $schema.workbench_generation DISABLE TRIGGER immutable_generation");
        $stmt = $db->prepare("UPDATE $schema.workbench_generation SET version=?, manifest=$manifest, catalog_sha256=?");
        $stmt->execute([$version, $hash]);
        $db->exec("ALTER TABLE $schema.workbench_generation ENABLE TRIGGER immutable_generation");
        $check($schemaManager->verify($db, 'editor', $schema, $legacyGeneration)['version'] === $version, 'Old schema is no longer readable');
        $db->exec("SET search_path TO $schema,pg_catalog");
        $db->exec(<<<'SQL'
            INSERT INTO translation_workbench_source_files(path) VALUES ('upgrade.php');
            INSERT INTO translation_workbench_scan_runs VALUES
                ('00000000-0000-0000-0000-000000000001','completed','{}','2026-01-01'),
                ('00000000-0000-0000-0000-000000000002','completed','{}','2026-01-02'),
                ('00000000-0000-0000-0000-000000000003','completed',
                    '{"mode":"generation_rescan","inventory":{"hashes":{"upgrade.php":"latest-bytes"}}}','2026-01-03');
            INSERT INTO translation_workbench_findings
                (source_file_id,captured_scan_id,source_line,source_column,raw_expression,provenance,predecessor_id)
            VALUES
                (1,'00000000-0000-0000-0000-000000000001',1,1,'example','{}',NULL),
                (1,'00000000-0000-0000-0000-000000000002',2,1,'example','{}',1),
                (1,'00000000-0000-0000-0000-000000000003',3,1,'example','{}',2);
            INSERT INTO translation_workbench_scan_findings VALUES
                ('00000000-0000-0000-0000-000000000001',1),
                ('00000000-0000-0000-0000-000000000002',2),
                ('00000000-0000-0000-0000-000000000003',3);
            INSERT INTO translation_workbench_operations VALUES
                ('00000000-0000-0000-0000-000000000001','complete_rescan',repeat('a',64),
                    '{"moved":[{"predecessor":1,"successor":2},{"predecessor":1,"successor":2},{"predecessor":"2","successor":3},{"predecessor":3,"successor":"4"}]}','2026-01-01'),
                ('00000000-0000-0000-0000-000000000002','source_movement_reconciled',repeat('b',64),'{}','2026-01-02'),
                ('00000000-0000-0000-0000-000000000003','automatic_source_confirmation',repeat('c',64),'{}','2026-01-03');
            SQL);
        $check(WorkingGenerationSchema::hasScanMovements($db) === ($version >= 6), 'Unexpected movement support');
        if ($version < 5) {
            $legacyConfirmations = new ReflectionMethod(GenerationEditor::class, 'currentScanConfirmedFindingIds');
            $check($legacyConfirmations->invoke(new GenerationEditor($db), [
                ['id' => 3, 'path' => 'upgrade.php', 'hash' => 'latest-bytes'],
            ]) === [3], 'Older schemas must confirm findings from scan inventories without a confirmation table');
        }
        $check((new GenerationEditor($db))->workflowStates([1], false) === [],
            'Legacy findings must work without the movement table');
        $check(array_sum((new WorkInProgress($db))->tabCounts('de', null)) === 0, 'Legacy workflow counters must work without the movement table');
        $check(WorkingGenerationSchema::hasPublicationKeyIndex($db) === ($version >= 7), 'Unexpected publication index support');
        $db->exec(<<<'SQL'
            INSERT INTO translation_workbench_keys DEFAULT VALUES;
            INSERT INTO translation_workbench_key_names(key_id,full_name) VALUES (1,'ui.test');
            INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (1,1);
            INSERT INTO translation_workbench_operations VALUES
                ('00000000-0000-0000-0000-000000000011','publication',repeat('d',64),'{}','2026-01-01'),
                ('00000000-0000-0000-0000-000000000012','publication',repeat('e',64),'{}','2026-01-02'),
                ('00000000-0000-0000-0000-000000000013','publication',repeat('f',64),'{}','2026-01-03');
            INSERT INTO translation_workbench_publication_runs VALUES
                ('00000000-0000-0000-0000-000000000011','{"contexts":[{"context":{"key_id":1,"locale":"de"}}]}','a','complete',NULL),
                ('00000000-0000-0000-0000-000000000012','{"contexts":[{"context":{"key_id":1,"locale":"de"}}]}','b','interrupted',NULL),
                ('00000000-0000-0000-0000-000000000013','{"actor":77,"contexts":[{"context":{"key_id":1,"locale":"en"}},{"context":{"key_id":2,"locale":"de"}}]}','c','prepared',NULL);
            SQL);
        $insertPlan = "INSERT INTO translation_workbench_publication_runs
            SELECT gen_random_uuid(),plan,encode(sha256(convert_to(plan,'UTF8')),'hex'),'closed',NULL
            FROM translation_workbench_publication_runs WHERE state='prepared'";
        $insertPrepared = <<<'SQL'
            INSERT INTO translation_workbench_operations VALUES
                (gen_random_uuid(),'source_replacement_prepared',repeat('0',64),
                '{"actor":88,"preview":{"key_id":1},"finish":"00000000-0000-0000-0000-000000000099"}',now())
            SQL;
        $check(WorkingGenerationSchema::hasPreparedReplacements($db) === ($version >= 11), 'Unexpected prepared replacement support');
        if (in_array($version, [8, 10, 12, 13, 14], true)) {
            // The backfills and index builds must wait for pending writes.
            $writer = new PDO('pgsql:host='.$dir.'/socket;dbname=editor;user=tester');
            $writer->beginTransaction();
            $writer->exec("SET LOCAL search_path TO $schema,pg_catalog");
            $writer->exec(match ($version) {
                8, 13 => $insertPlan,
                10 => $insertPrepared,
                12, 14 => 'LOCK TABLE translation_workbench_findings IN ROW EXCLUSIVE MODE',
            });
            $db->exec("SET lock_timeout='200ms'");
            try {
                $schemaManager->upgrade($db, 'editor', $schema, $legacyGeneration);
                throw new RuntimeException('Upgrade skipped a pending write');
            } catch (PDOException $error) {
                $check($error->getCode() === '55P03', 'Expected a lock timeout during the concurrent upgrade');
            } finally {
                $db->exec('RESET lock_timeout');
            }
            $writer->commit();
            $check($schemaManager->verify($db, 'editor', $schema, $legacyGeneration)['version'] === $version,
                'An interrupted upgrade must leave the previous catalog intact');
        }
        if ($version !== 10) {
            $db->exec($insertPrepared);
        }
        if (! in_array($version, [8, 13], true)) {
            $db->exec($insertPlan);
        }
        $check(WorkingGenerationSchema::hasPublicationContexts($db) === ($version >= 9), 'Unexpected publication context support');
        $legacyEditor = new GenerationEditor($db, $dir, $dir.'/lang');
        $inspectPublication = static function (bool $indexed) use ($db, $legacyEditor, $check) {
            $db->preparedStatements = [];
            $db->measureStatements = true;
            $result = $legacyEditor->inspectForEditor(1, 'de');
            $db->measureStatements = false;
            $check(str_contains(implode("\n", array_keys($db->preparedStatements)), '$.contexts[*].context.key_id') === $indexed,
                'Only the indexed schema should prefilter publication keys');

            return $result;
        };
        $legacyPage = $legacyEditor->page('', '', 'open', 1, target: 'de');
        $before = $inspectPublication($version >= 7);
        $counts = (new WorkInProgress($db))->tabCounts('de', null);
        $check($before['publication'] === ['id' => '00000000-0000-0000-0000-000000000012', 'state' => 'interrupted'],
            'Latest publication must match key and locale in one context');
        $check($schemaManager->upgrade($db, 'editor', $schema, $legacyGeneration)['changed'], 'Schema upgrade did not run');
        $check($schemaManager->verify($db, 'editor', $schema, $legacyGeneration) === $fresh, 'Upgraded catalog must match a fresh installation');
        $check($db->query("SELECT count(*) FROM pg_index i
            JOIN pg_class c ON c.oid=i.indexrelid JOIN pg_am am ON am.oid=c.relam
            WHERE i.indrelid='translation_workbench_findings'::regclass
                AND NOT i.indisunique AND i.indisvalid AND i.indnatts=1
                AND pg_get_expr(i.indpred, i.indrelid)='(status = ''active''::text)'
                AND (c.relname, am.amname, pg_get_indexdef(i.indexrelid, 1, true)) IN (
                    ('workbench_active_id','btree','id'),
                    ('workbench_active_literal','hash','COALESCE(raw_literal, suggested_literal)')
                )")->fetchColumn() === 2, 'Expected both partial indexes for active findings');
        $check($db->query("SELECT NOT indisunique AND indisvalid AND indpred IS NULL AND indnatts=1
            AND pg_get_indexdef(indexrelid, 1, true)='source_file_id'
            FROM pg_index WHERE indexrelid='workbench_findings_source_file'::regclass
                AND indrelid='translation_workbench_findings'::regclass")->fetchColumn(),
            'File previews require an index covering active and retired findings');
        $check($db->query("SELECT NOT indisunique AND indisvalid AND indnkeyatts=1
            AND pg_get_indexdef(indexrelid, 1, true)='completed_at'
            AND pg_get_expr(indpred, indrelid)='(kind = ''complete_rescan''::text)'
            FROM pg_index WHERE indexrelid='workbench_complete_rescan_time'::regclass
                AND indrelid='translation_workbench_operations'::regclass")->fetchColumn(),
            'Expected a non-unique partial index on complete scan timestamps');
        $check((new WorkInProgress($db))->tabCounts('de', null) === $counts, 'Upgrade changed workflow counts');
        $check(WorkingGenerationSchema::hasPreparedReplacements($db)
            && $db->query("SELECT count(*) FROM translation_workbench_prepared_replacements
                WHERE actor='88' AND key_id='1' AND run=id::text AND finish='00000000-0000-0000-0000-000000000099'")->fetchColumn() === 1,
            'Upgrade must derive the prepared operation including the default run');
        if ($version === 10) {
            $work = new WorkInProgress($db);
            $personal = $work->tabCounts('de', 88);
            $check($personal['in-progress'] === 1, 'Prepared operation creates personal work');
            $db->beginTransaction();
            $db->exec($insertPrepared);
            $check($db->query('SELECT count(*) FROM translation_workbench_prepared_replacements')->fetchColumn() === 2,
                'New prepared operation must be projected immediately');
            $db->rollBack();
            $check($db->query('SELECT count(*) FROM translation_workbench_prepared_replacements')->fetchColumn() === 1,
                'Rollback must undo the projection');
            $db->beginTransaction();
            $db->exec("UPDATE translation_workbench_prepared_replacements SET actor='89'");
            $check($work->tabCounts('de', 88) === $personal, 'Corrupt projection must use the receipt');
            $db->exec('DELETE FROM translation_workbench_prepared_replacements');
            $check($work->tabCounts('de', 88) === $personal, 'Missing projection must use the receipt');
            $db->exec('ALTER TABLE translation_workbench_prepared_replacements RENAME TO unavailable');
            $check(! WorkingGenerationSchema::hasPreparedReplacements($db) && $work->tabCounts('de', 88) === $personal,
                'Missing table must use receipts');
            $db->rollBack();
        }
        $check(WorkingGenerationSchema::hasPublicationContexts($db)
            && $db->query('SELECT expected FROM translation_workbench_publication_contexts')->fetchAll(PDO::FETCH_COLUMN) === [2],
            'Only plans with matching hashes should be backfilled');
        $check(WorkingGenerationSchema::hasPublicationActors($db)
            && $db->query('SELECT actor FROM translation_workbench_publication_actors')->fetchAll(PDO::FETCH_COLUMN) === ['77'],
            'Backfill must include the committed writer and skip invalid hashes');
        if ($version === 13) {
            $work = new WorkInProgress($db);
            $db->beginTransaction();
            $db->exec(<<<'SQL'
                INSERT INTO translation_workbench_operations VALUES
                    ('00000000-0000-0000-0000-000000000014','publication_prepare',repeat('1',64),'{}',now());
                INSERT INTO translation_workbench_publication_runs
                    SELECT '00000000-0000-0000-0000-000000000014',plan,plan_hash,'prepared',NULL
                    FROM translation_workbench_publication_runs WHERE state='closed'
                SQL);
            $check($db->query('SELECT count(*) FROM translation_workbench_publication_actors')->fetchColumn() === 2,
                'New publication must immediately project the plan actor');
            $personal = $work->tabCounts('de', 77);
            $check($personal['in-progress'] > 0 && $work->tabCounts('de', 78)['in-progress'] === 0,
                'Only the plan actor should receive personal tasks');
            foreach ([
                "UPDATE translation_workbench_publication_actors SET actor='78'",
                'DELETE FROM translation_workbench_publication_actors',
                'ALTER TABLE translation_workbench_publication_actors RENAME TO unavailable',
            ] as $damage) {
                $db->exec($damage);
                $check($work->tabCounts('de', 77) === $personal && $work->tabCounts('de', 78)['in-progress'] === 0,
                    'Invalid or missing actor projection must use the original plan');
            }
            $db->rollBack();
            $check($db->query('SELECT count(*) FROM translation_workbench_publication_actors')->fetchColumn() === 1,
                'Rolling back a publication must undo its projection');
        }
        $upgradedPage = $legacyEditor->page('', '', 'open', 1, target: 'de');
        $check($legacyPage->items() === $upgradedPage->items() && $legacyPage->workflowStates === $upgradedPage->workflowStates,
            'Upgrading must preserve open findings and workflow states');
        $check(WorkingGenerationSchema::hasPublicationKeyIndex($db), 'Missing publication index after upgrade');
        $check($inspectPublication(true) === $before, 'Upgrade changed editor data');
        $check($legacyEditor->inspectForEditor(1, 'en')['publication']['state'] === 'prepared'
            && $legacyEditor->inspectForEditor(2, 'de')['publication'] === null, 'Unexpected locale or unassigned publication');
        $check(WorkingGenerationSchema::hasScanMovements($db)
            && $db->query('SELECT predecessor_id, successor_id FROM translation_workbench_scan_movements')->fetchAll(PDO::FETCH_NUM) === [[1, 2]]
            && $db->query('SELECT tw_backfill_scan_movements()')->fetchColumn() === 0, 'Backfill must deduplicate numeric pairs and ignore strings');
        foreach ([['001', 2, 1], ['001', 2, 3], ['002', 1, 2]] as [$suffix, $from, $to]) {
            $reject(fn () => $db->exec("INSERT INTO translation_workbench_scan_movements VALUES ('00000000-0000-0000-0000-000000000$suffix',$from,$to)"),
                'Movement missing from complete scan receipt');
        }
        foreach (['UPDATE translation_workbench_scan_movements SET successor_id=3', 'DELETE FROM translation_workbench_scan_movements', 'TRUNCATE translation_workbench_scan_movements'] as $sql) {
            $reject(fn () => $db->exec($sql), 'Immutable translation_workbench_scan_movements');
        }
        $db->beginTransaction();
        $db->exec(<<<'SQL'
            INSERT INTO translation_workbench_operations VALUES
                ('00000000-0000-0000-0000-000000000004','complete_rescan',repeat('d',64),
                    '{"moved":[{"predecessor":2,"successor":3}]}',now())
            SQL);
        $movementCount = static fn () => $db->query('SELECT count(*) FROM translation_workbench_scan_movements')->fetchColumn();
        $check($movementCount() === 2, 'The pair must be visible in the receipt transaction');
        $db->rollBack();
        $check($movementCount() === 1, 'Rolling back the receipt must also roll back its movement');
        $summary = $db->query('SELECT finding_id,confirmation_count,source_sha256 FROM translation_workbench_finding_confirmations ORDER BY finding_id')->fetchAll(PDO::FETCH_ASSOC);
        $check($summary === [
            ['finding_id' => 1, 'confirmation_count' => 1, 'source_sha256' => null],
            ['finding_id' => 3, 'confirmation_count' => 2, 'source_sha256' => 'latest-bytes'],
        ], 'Upgrade must count actual scans across predecessor chains and retain the latest observed hash');
        $check(! $schemaManager->upgrade($db, 'editor', $schema, $legacyGeneration)['changed'], 'Repeated upgrade changed schema');
        if (in_array($version, [12, 14], true)) {
            $db->exec($version === 12 ? 'DROP INDEX workbench_findings_source_file' : 'DROP INDEX workbench_active_literal');
            $reject(fn () => $schemaManager->verify($db, 'editor', $schema, $legacyGeneration),
                'Installed generation schema differs from its recorded structure');
        }
    }
    $evidenceProfile = require __DIR__.'/source-evidence.php';
    $db->exec('CREATE TABLE public.translation_workbench_findings(id int PRIMARY KEY); INSERT INTO public.translation_workbench_findings VALUES(777)');
    $db->exec('SET search_path TO current_generation_v2,pg_catalog');
    $q = static function ($sql, $params = []) use ($db) {
        $s = $db->prepare($sql);
        $s->execute($params);

        return $s;
    };
    $app = new Application($dir);
    $app->instance('config', new Repository(['translation-workbench' => ['allowed_first_translation_key_segments' => ['ui', 'admin']]]));
    $app->instance('translator', new Translator(new ArrayLoader, 'en'));
    $app->instance('files', new Filesystem);
    Facade::setFacadeApplication($app);
    $scanner = $app->make(TranslationWorkbenchScanner::class);
    mkdir($dir.'/lang/en', 0700, true);
    file_put_contents($dir.'/lang/en/ui.php', "<?php return ['button' => ['save' => 'Save']];");
    $planner = new SourceReplacementFilePlan;
    $bytes = "<?php\n__('Changed');\n__('Save');\n";
    $rows = [
        ['id' => 10, 'source_line' => 2, 'source_column' => 1, 'raw_expression' => "__('Old')"],
        ['id' => 11, 'source_line' => 3, 'source_column' => 1, 'raw_expression' => "__('Save')", 'key_id' => 9],
    ];
    $edits = [['finding' => 11, 'key' => 'ui.button.save', 'published_value' => 'Save', 'language_path' => 'en/ui.php',
        'language_sha256' => '', 'source_locale' => 'en', 'edit' => ['offset' => strpos($bytes, "'Save'"), 'length' => 6, 'replacement' => "'ui.button.save'"]]];
    $plan = $planner->build('example.php', $bytes, $rows, $edits, $scanner);
    $check(array_column($plan['transitions'], 'predecessor') === [11]
        && $plan['after'] === str_replace("'Save'", "'ui.button.save'", $bytes), 'An unrelated stale call before the edit must not block or enter the receipt');
    $reject(fn () => $planner->build('example.php', str_replace("('Save');", "('Save'); __('Old');", $bytes), $rows, $edits, $scanner), 'stale for finding #10');
    $rows[0]['source_line'] = 3;
    $reject(fn () => $planner->build('example.php', $bytes, $rows, $edits, $scanner), 'stale for finding #10');

    // A stale coordinate on an edited line must not block untouched ambiguous calls elsewhere.
    $movedBytes = "<?php\n__('Old');\n__('Save');\n__('Old');\n";
    $movedEdits = $edits;
    $movedEdits[0]['edit']['offset'] = strpos($movedBytes, "'Save'");
    $movedPlan = $planner->build('example.php', $movedBytes, $rows, $movedEdits, $scanner);
    $check(array_column($movedPlan['transitions'], 'predecessor') === [11], 'Unresolved neighbour was moved or linked by an unrelated replacement');
    $check(substr_count($movedPlan['after'], "__('Old')") === 2, 'Unrelated ambiguous occurrences were changed');
    // An actual candidate on the edited line still requires resolution.
    $sameLineBytes = str_replace("__('Save');", "__('Save'); __('Old');", $movedBytes);
    $reject(fn () => $planner->build('example.php', $sameLineBytes, $rows, $movedEdits, $scanner), 'stale for finding #10');
    // Multiline edits cannot use the independent-line exemption.
    $multilineEdits = $movedEdits;
    $multilineEdits[0]['edit']['replacement'] .= "\n";
    $reject(fn () => $planner->build('example.php', $movedBytes, $rows, $multilineEdits, $scanner), 'stale for finding #10');

    $dynamicParent = "__(['current' => __('Save')]['current'])";
    $dynamicBytes = "<?php\n".$dynamicParent.";\n";
    $dynamicRows = [
        ['id' => 10, 'source_line' => 2, 'source_column' => 1, 'raw_expression' => $dynamicParent, 'raw_source_code_literal' => null],
        ['id' => 11, 'source_line' => 2, 'source_column' => strpos($dynamicParent, "__('Save')") + 1,
            'raw_expression' => "__('Save')", 'raw_source_code_literal' => 'Save', 'key_id' => 9],
    ];
    $dynamicEdits = $edits;
    $dynamicEdits[0]['edit']['offset'] = strpos($dynamicBytes, "'Save'");
    $reject(fn () => $planner->build('example.php', $dynamicBytes, $dynamicRows, $dynamicEdits, $scanner), 'overlaps the edited argument: finding #10');

    $scan = (string) Str::uuid();
    $q("INSERT INTO translation_workbench_scan_runs VALUES(?,'completed','{}',now())", [$scan]);
    $editor = new GenerationEditor($db);
    $writer = new SourceReplacementWriter($db, $dir, $dir.'/lang', $scanner);
    $make = function ($name, $extra = '', $expression = "__('Save')") use ($dir, $q, $scan, $editor) {
        $bytes = "<?php\n".$expression.';'.$extra."\n";
        file_put_contents($dir.'/'.$name, $bytes);
        chmod($dir.'/'.$name, 0640);
        $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$name])->fetchColumn();
        $id = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance) VALUES(?,?,2,1,?,?,?,'immutable.suggested.key','{}') RETURNING id", [$file, $scan, $expression, 'Save', 'Save'])->fetchColumn();
        $key = $q("SELECT key_id FROM translation_workbench_key_names WHERE full_name='ui.button.save'")->fetchColumn();
        $link = $editor->assign($id, $key ?: 0, null, 7, 'Assign explicit key', $key ? null : 'ui.button.save');
        $context = $editor->inspect($id, 'en');
        if (! $context['revision']) {
            $editor->save($id, $link['key'], $link['link'], 'en', 'Save', null, 7, 'Source draft');
        }
        $context = $editor->inspect($id, 'en');
        $editor->review($context['revision']['id'], $context['review']['fingerprint'], true, 7, 'Review source');

        return [$id, $file, $bytes];
    };
    $preview = fn ($id) => (new SourceReplacementPreview)->inspect($editor->inspect($id, 'en'), 'en', $dir, $dir.'/lang');
    [$id, $file, $original] = $make('one.php');
    $check($editor->workflowQueueCounts() === [
        'translations' => $editor->translationTasks('', 1)->total(),
        'review' => $editor->reviewWorklist()->page('', 1)->total(),
        'publication' => $editor->reviewWorklist()->publicationPage('', 1)->total(),
    ], 'Statistics must use the current worklist totals');
    $exact = fn (string $search, bool $case = false) => $editor->page($search, (string) $id, 'active', 1,
        caseSensitive: $case, wholeLiteral: true)->total();
    $check($exact('Save') === 1 && $exact('save') === 1 && $exact('save', true) === 0, 'Whole literal case matching');
    $check($exact('Sav') === 0 && $exact('one.php') === 0 && $exact('ui.button.save') === 0, 'Whole literal must exclude partial, path and assignment matches');
    $raw = $editor->inspect($id, 'en')['finding'];
    $run = $writer->prepare($id, 'en', $preview($id)['fingerprint'], 7, 'Replace this source call');
    $check(file_get_contents($dir.'/one.php') === $original, 'Preparation wrote source');
    $check($writer->inspect($run)['state'] === 'pending', 'Prepared plan not durable');
    $check($editor->pendingSourceReplacementFiles() === 1, 'Statistics must count the prepared file');
    $reject(fn () => $writer->prepare($id, 'en', $preview($id)['fingerprint'], 7, 'Duplicate plan'), 'open source replacement');
    $reject(fn () => $writer->apply($run, 8), 'preparing user');
    $reject(fn () => $writer->apply($run, 7, function () {
        throw new RuntimeException('Interrupted after rename');
    }), 'Interrupted after rename');
    $check($writer->inspect($run)['file_state'] === 'written', 'Missing written state after failed transaction');
    $check($editor->inspect($id, 'en')['finding']['status'] === 'active', 'Failed transaction archived finding');
    $reject(fn () => $writer->close($run, 7, 'Cancel'), 'not in its original state');
    $resumedDb = new PDO('pgsql:host='.$dir.'/socket;dbname=editor;user=tester', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $resumedDb->exec('SET search_path TO current_generation_v2,pg_catalog');
    $resumedWriter = new SourceReplacementWriter($resumedDb, $dir, $dir.'/lang', $scanner);
    $result = $resumedWriter->apply($run, 7, function () {
        throw new RuntimeException('Rewrote completed file');
    });
    $successor = $result['successors'][0]['successor'];
    $check($writer->inspect($run)['state'] === 'complete', 'No complete receipt');
    $check($editor->pendingSourceReplacementFiles() === 0, 'Statistics must exclude the completed file');
    $check($editor->inspect($successor, 'en')['review']['approved'], 'Single replacement invalidated source approval');
    $old = $editor->inspect($id, 'en')['finding'];
    $new = $editor->inspect($successor, 'en')['finding'];
    $check($old['status'] === 'obsolete' && $old['raw_expression'] === $raw['raw_expression'], 'Original capture not preserved');
    $check($new['predecessor_id'] === $id && $new['key_id'] === $raw['key_id'], 'Wrong successor link');
    $check($new['assignment_reason'] === 'Assign explicit key', 'Replacement must show the original reason for the carried assignment');
    $check($new['suggested_key'] === $raw['suggested_key'] && $new['raw_literal'] === null, 'Immutable suggestion or raw literal corrupted');
    $check($new['raw_source_code_literal'] === 'ui.button.save' && $new['suggested_literal'] === 'Save', 'Successor capture not derived by scanner');
    $check(file_get_contents($dir.'/one.php') === str_replace("__('Save')", "__('ui.button.save')", $original), 'Source contents differ');
    clearstatcache(true, $dir.'/one.php');
    $check((fileperms($dir.'/one.php') & 0777) === 0640, 'Source mode changed');
    $count = $q('SELECT count(*) FROM translation_workbench_findings')->fetchColumn();
    $check($writer->apply($run, 7) == $result && $q('SELECT count(*) FROM translation_workbench_findings')->fetchColumn() === $count, 'Retry duplicated successor');
    $check($q("SELECT count(*) FROM translation_workbench_events WHERE event_type='source_rewrite_reconciled'")->fetchColumn() == 1, 'Duplicate history');
    [$next] = $make('two.php');
    $run2 = $writer->prepare($next, 'en', $preview($next)['fingerprint'], 7, 'Second source');
    $writer->close($run2, 7, 'Leave source unchanged');
    $check($writer->inspect($run2)['state'] === 'closed', 'Closure not recorded');
    $check($editor->pendingSourceReplacementFiles() === 0, 'Statistics must exclude the closed file');
    $reject(fn () => $writer->apply($run2, 7), 'Operation request changed');
    $run3 = $writer->prepare($next, 'en', $preview($next)['fingerprint'], 7, 'New plan');
    file_put_contents($dir.'/two.php', "<?php // external change\n");
    $reject(fn () => $writer->apply($run3, 7), 'changed outside');
    $check($editor->inspect($next, 'en')['finding']['status'] === 'active', 'External conflict changed database');
    [$third, $thirdFile] = $make('three.php', " __('Another');");
    $other = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance) VALUES(?,?,2,13,?,'Another','Another','original.other.key','{}') RETURNING id", [$thirdFile, $scan, "__('Another')"])->fetchColumn();
    $context = $editor->inspect($third, 'en');
    $editor->review($context['revision']['id'], $context['review']['fingerprint'], true, 7, 'Review source set');
    $run = $writer->prepare($third, 'en', $preview($third)['fingerprint'], 7, 'Shift another finding');
    $check(count($writer->inspect($run)['impacts']) === 2, 'Movement missing from confirmation');
    $result = $writer->apply($run, 7);
    $check(count($result['successors']) === 2, 'Same-line successor missing');
    $moved = $editor->inspect($result['successors'][1]['successor'], 'en')['finding'];
    $check($moved['key_id'] === null && $moved['suggested_key'] === 'original.other.key' && $moved['raw_literal'] === 'Another', 'Movement changed assignment or immutable evidence');
    $check((int) $moved['source_column'] === 23, 'Wrong same-line position');
    $check($writer->apply($run, 7) == $result, 'Batch retry duplicated movements');
    [$multi] = $make('multiline.php', '', "__(\n    'Save'\n)");
    $run = $writer->prepare($multi, 'en', $preview($multi)['fingerprint'], 7, 'Multiline call');
    $result = $writer->apply($run, 7);
    $check(file_get_contents($dir.'/multiline.php') === "<?php\n__(\n    'ui.button.save'\n);\n", 'Multiline formatting changed');
    $check(count($result['successors']) === 1, 'Multiline call not reconciled');
    [$fourth] = $make('four.php');
    $run4 = $writer->prepare($fourth, 'en', $preview($fourth)['fingerprint'], 7, 'Test approval drift');
    $context = $editor->inspect($fourth, 'en');
    $editor->review($context['revision']['id'], $context['review']['fingerprint'], false, 7, 'Withdraw approval');
    $reject(fn () => $writer->apply($run4, 7), 'Approval or published');
    $check($writer->inspect($run4)['file_state'] === 'original', 'Revoked approval still wrote source');
    $writer->close($run4, 7, 'Discard stale approval plan');
    $context = $editor->inspect($fourth, 'en');
    $editor->review($context['revision']['id'], $context['review']['fingerprint'], true, 7, 'Approve again');
    $run5 = $writer->prepare($fourth, 'en', $preview($fourth)['fingerprint'], 7, 'Test published file drift');
    $language = file_get_contents($dir.'/lang/en/ui.php');
    file_put_contents($dir.'/lang/en/ui.php', $language.' // Changed');
    $reject(fn () => $writer->apply($run5, 7), 'Approval or published');
    $writer->close($run5, 7, 'Discard changed language plan');
    file_put_contents($dir.'/lang/en/ui.php', $language);
    $run6 = $writer->prepare($fourth, 'en', $preview($fourth)['fingerprint'], 7, 'Test assignment drift');
    $context = $editor->inspect($fourth, 'en');
    $editor->assign($fourth, 0, $context['finding']['link_id'], 7, 'Separate purpose', 'ui.other.save');
    $reject(fn () => $writer->apply($run6, 7), 'findings or assignments changed');
    $check($writer->inspect($run6)['file_state'] === 'original', 'Assignment drift wrote source');
    // Independent assignments, unchanged positions, and atomic multi-finding recovery.
    [$batch, $batchFile] = $make('batch.php', " __('Other');\n__('Stable');");
    $other = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance) VALUES(?,?,2,13,?,'Other','Other','own.suggested.key','{}') RETURNING id", [$batchFile, $scan, "__('Other')"])->fetchColumn();
    $stable = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance) VALUES(?,?,3,1,?,'Stable','Stable','{}') RETURNING id", [$batchFile, $scan, "__('Stable')"])->fetchColumn();
    $own = $editor->assign($other, 0, null, 7, 'Independent purpose', 'ui.independent.other');
    $context = $editor->inspect($batch, 'en');
    $editor->review($context['revision']['id'], $context['review']['fingerprint'], true, 7, 'Approve batch');
    $run = $writer->prepare($batch, 'en', $preview($batch)['fingerprint'], 7, 'Batch movement');
    $reject(fn () => $writer->apply($run, 7, function () {
        throw new RuntimeException('Interrupted batch');
    }), 'Interrupted batch');
    $check($editor->inspect($other, 'en')['finding']['status'] === 'active', 'Interrupted batch partially retired findings');
    $result = $resumedWriter->apply($run, 7);
    $moved = $editor->inspect($result['successors'][1]['successor'], 'en')['finding'];
    $check((int) $moved['key_id'] === $own['key'] && $moved['suggested_key'] === 'own.suggested.key', 'Movement stole another key');
    $check($editor->inspect($stable, 'en')['finding']['status'] === 'active' && count($result['successors']) === 2, 'Unchanged occurrence lost identity');

    // A literal containing a real newline changes following line numbers as well as offsets.
    $literal = "Save\nnow";
    $expression = "__('Save\nnow')";
    $bytes = "<?php\n".$expression."; __('Other');\n__('Stable');\n";
    file_put_contents($dir.'/lines.php', $bytes);
    $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', ['lines.php'])->fetchColumn();
    $ids = [];
    foreach ($scanner->scanSource($dir.'/lines.php', $bytes) as $item) {
        $capture = (new CopiedSourceCapture)->capture($item, $bytes, hash('sha256', $bytes), []);
        $ids[] = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance) VALUES(?,?,?,?,?,?,?,'{}') RETURNING id", [$file, $scan, $capture['source_line'], $capture['source_column'], $capture['raw_expression'], $capture['raw_source_code_literal'], $capture['raw_literal']])->fetchColumn();
    }
    $assignment = $editor->assign($ids[0], 0, null, 7, 'Multiline literal', 'ui.multiline.save');
    $editor->save($ids[0], $assignment['key'], $assignment['link'], 'en', $literal, null, 7, 'Source revision');
    $context = $editor->inspect($ids[0], 'en');
    $editor->review($context['revision']['id'], $context['review']['fingerprint'], true, 7, 'Approve multiline literal');
    file_put_contents($dir.'/lang/en/ui.php', '<?php return '.var_export(['multiline' => ['save' => $literal]], true).';');
    $run = $writer->prepare($ids[0], 'en', $preview($ids[0])['fingerprint'], 7, 'Remove literal newline');
    $result = $writer->apply($run, 7);
    $check(count($result['successors']) === 3, 'Missing changed-line successors');
    foreach (array_slice($result['successors'], 1) as $pair) {
        $old = $editor->inspect($pair['predecessor'], 'en')['finding'];
        $new = $editor->inspect($pair['successor'], 'en')['finding'];
        $check((int) $new['source_line'] === (int) $old['source_line'] - 1 && $new['raw_literal'] === $old['raw_literal'], 'Line movement changed content or position');
    }
    // The batch receipt belongs to each predecessor and successor, even without a key.
    foreach ($result['successors'] as $pair) {
        foreach ([$pair['predecessor'], $pair['successor']] as $findingId) {
            $history = $editor->inspect($findingId, 'en')['history'];
            $receipts = array_values(array_filter($history, fn ($event) => $event['event_type'] === 'source_rewrite_reconciled'));
            $check(count($receipts) === 1 && $receipts[0]['successors'] == $result['successors'], 'Batch receipt missing from predecessor or successor history');
        }
    }
    $unrelatedHistory = $editor->inspect($stable, 'en')['history'];
    $check(count(array_filter($unrelatedHistory, fn ($event) => $event['event_type'] === 'source_rewrite_reconciled')) === 0, 'Unrelated finding received a batch receipt');

    // Actual complete scanner runs after publication/reconciliation must be idempotent.
    $rescan = new CompleteRescanWriter($db, $scanner);
    $languageEvidence = ['ui.multiline.save' => ['value' => $literal, 'provenance' => ['path' => 'en/ui.php', 'sha256' => hash_file('sha256', $dir.'/lang/en/ui.php')]]];
    $snapshot = fn () => $q("SELECT md5(string_agg(row_to_json(f)::text, ',' ORDER BY id)) FROM translation_workbench_findings f")->fetchColumn();
    $initializationRequest = $rescan->prepare(['lines.php'], $languageEvidence);
    $missing = $initializationRequest['plan']['suggestion_initializations'];
    $check(count($missing) > 0, 'Fixture must exercise missing SuggestedKeys');
    $reject(fn () => $q('UPDATE translation_workbench_findings SET suggested_key=? WHERE id=?', ['manual.invalid.key', $missing[0]['finding']]), 'Immutable');
    $reject(fn () => $rescan->apply((string) Str::uuid(), $initializationRequest), 'user ID');
    $initializationRun = (string) Str::uuid();
    $initialized = $rescan->apply($initializationRun, $initializationRequest, actor: 7);
    $check(count($initialized['suggested_keys_initialized']) === count($missing), 'Missing SuggestedKeys were not initialized');
    $storedSnapshot = json_decode($q('SELECT scope_snapshot FROM translation_workbench_scan_runs WHERE id=?', [$initializationRun])->fetchColumn(), true);
    $check($storedSnapshot['format_version'] === 2 && ! array_key_exists('usage_decisions', $storedSnapshot), 'Scan snapshot duplicated usage decisions');
    $check($storedSnapshot['inventory'] == $initializationRequest['plan']['inventory'], 'Compact scan snapshot lost source evidence');
    $check((int) $q("SELECT count(*) FROM translation_workbench_events WHERE operation_id=? AND event_type='suggested_key_initialized' AND actor_id=7", [$initializationRun])->fetchColumn() === count($missing), 'SuggestedKey initialization lacks audit');
    foreach ($missing as $entry) {
        $check($q('SELECT suggested_key FROM translation_workbench_findings WHERE id=?', [$entry['finding']])->fetchColumn() === $entry['suggested_key'], 'Initialized SuggestedKey differs from preview');
        $reject(fn () => $q('UPDATE translation_workbench_findings SET suggested_key=? WHERE id=?', ['changed.invalid.key', $entry['finding']]), 'Immutable');
    }
    $unchanged = $snapshot();
    $linksBefore = $q("SELECT md5(string_agg(row_to_json(l)::text, ',' ORDER BY id)) FROM translation_workbench_key_findings l")->fetchColumn();
    $eventsBefore = $q('SELECT count(*) FROM translation_workbench_events')->fetchColumn();
    for ($pass = 0; $pass < 2; $pass++) {
        $request = $rescan->prepare(['lines.php'], $languageEvidence);
        $scanResult = $rescan->apply((string) Str::uuid(), $request, actor: 7);
        $check($scanResult['confirmed'] === 3 && $scanResult['created'] === [] && $scanResult['moved'] === [] && $scanResult['removed'] === [] && $scanResult['review_files'] === [], 'Rescan did not simply confirm rewritten source');
        $check($snapshot() === $unchanged, 'Unchanged rescan mutated findings');
    }
    $check($q("SELECT md5(string_agg(row_to_json(l)::text, ',' ORDER BY id)) FROM translation_workbench_key_findings l")->fetchColumn() === $linksBefore, 'Unchanged rescan mutated key assignments');
    $check($q('SELECT count(*) FROM translation_workbench_events')->fetchColumn() === $eventsBefore, 'Unchanged rescan invented working events');
    $reviewedLinks = $q("SELECT l.id AS link,l.finding_id AS finding,l.key_id FROM translation_workbench_key_findings l JOIN translation_workbench_findings f ON f.id=l.finding_id JOIN translation_workbench_source_files s ON s.id=f.source_file_id WHERE l.valid_to IS NULL AND f.status='active' AND s.path='lines.php'")->fetchAll(PDO::FETCH_ASSOC);
    $sourceBeforeMove = file_get_contents($dir.'/lines.php');
    file_put_contents($dir.'/lines.php', "\n".$sourceBeforeMove);
    $request = $rescan->prepare(['lines.php'], $languageEvidence);
    $movementScan = (string) Str::uuid();
    $scanResult = $rescan->apply($movementScan, $request, actor: 7);
    $check(count($scanResult['moved']) === 3 && $scanResult['created'] === [] && $scanResult['removed'] === [], 'Source movement lost occurrence continuity');
    $movedIds = array_column($scanResult['moved'], 'successor');
    $states = $editor->workflowStates($movedIds, false);
    $db->beginTransaction();
    $db->exec('ALTER TABLE translation_workbench_scan_movements DISABLE TRIGGER immutable_scan_movements');
    $check($q('DELETE FROM translation_workbench_scan_movements WHERE scan_id=?', [$movementScan])->rowCount() === 3,
        'A completed rescan must index all three movements');
    $db->exec('ALTER TABLE translation_workbench_scan_movements ENABLE TRIGGER immutable_scan_movements');
    $check($states !== [] && $editor->workflowStates($movedIds, false) === $states, 'Missing pairs must fall back to receipt evidence');
    $check($db->query('SELECT tw_backfill_scan_movements()')->fetchColumn() === 3, 'Backfill must repair missing pairs');
    $db->exec('ALTER TABLE translation_workbench_scan_movements RENAME TO unavailable_movements');
    $check(! WorkingGenerationSchema::hasScanMovements($db) && $editor->workflowStates($movedIds, false) === $states,
        'A missing movement table must fall back to receipt evidence');
    $db->rollBack();
    foreach ($reviewedLinks as $link) {
        $successor = array_column($scanResult['moved'], 'successor', 'predecessor')[$link['finding']];
        $nextLink = $q('SELECT id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$successor])->fetchColumn();
        $expected = ['key_id' => $link['key_id'], 'usages' => [['link' => $link['link'], 'finding' => $link['finding']]]];
        $current = ['key_id' => $link['key_id'], 'usages' => [['link' => $nextLink, 'finding' => $successor]]];
        foreach ([ReviewUsageContinuity::INDEXED_RESOLVED, ReviewUsageContinuity::RESOLVED] as $resolve) {
            $links = $q("SELECT $resolve FROM (SELECT ?::bigint AS review_key, ?::jsonb AS review_usages) input",
                [$link['key_id'], json_encode($expected['usages'], JSON_THROW_ON_ERROR)])->fetchColumn();
            $check(json_decode($links, true, flags: JSON_THROW_ON_ERROR) == $current['usages'], 'Both paths must resolve the exact successor link');
        }
        $check(ReviewUsageContinuity::contextMatches($db, $expected, $current), 'Regular scan movement invalidated unchanged reviewed usage');
    }

    foreach ($scanResult['moved'] as $pair) {
        $old = $editor->inspect($pair['predecessor'], 'en')['finding'];
        $new = $editor->inspect($pair['successor'], 'en')['finding'];
        $check((int) $new['predecessor_id'] === $pair['predecessor'] && (int) $new['source_line'] === (int) $old['source_line'] + 1 && $new['suggested_key'] === $old['suggested_key'], 'Rescan movement lost provenance');
        $priorKey = $q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? ORDER BY id DESC LIMIT 1', [$pair['predecessor']])->fetchColumn();
        $check(($new['key_id'] === null ? null : (int) $new['key_id']) === ($priorKey === false ? null : (int) $priorKey) && $new['raw_expression'] === $old['raw_expression'], 'Rescan movement changed key or source content');
    }
    $unchanged = $snapshot();
    $scanResult = $rescan->apply((string) Str::uuid(), $rescan->prepare(['lines.php'], $languageEvidence), actor: 7);
    $check($scanResult['confirmed'] === 3 && $snapshot() === $unchanged, 'Follow-up rescan duplicated moved findings');

    // Scanner history comes from the existing operation receipt, not invented user events.
    foreach ($request['plan']['files']['lines.php']['moved'] as $movement) {
        $oldContext = $editor->inspect($movement['predecessor'], 'en');
        $newContext = $editor->inspect((int) $oldContext['successor'], 'en');
        foreach ([$oldContext, $newContext] as $context) {
            $scanHistory = array_values(array_filter($context['history'], fn ($event) => $event['event_type'] === 'scan_finding_moved'));
            $check(count($scanHistory) === 1 && $scanHistory[0]['actor_id'] === null && count($scanHistory[0]['successors']) === 1, 'Scanner movement receipt missing or duplicated');
        }
    }
    $scanBase = file_get_contents($dir.'/lines.php');
    file_put_contents($dir.'/lines.php', $scanBase."__('Fresh occurrence');\n");
    $createdResult = $rescan->apply((string) Str::uuid(), $rescan->prepare(['lines.php'], $languageEvidence), actor: 7);
    $fresh = $createdResult['created'][0];
    $history = $editor->recentHistory($fresh);
    $check(count(array_filter($history, fn ($event) => $event['event_type'] === 'scan_finding_created')) === 1, 'Created finding has no scan history');
    file_put_contents($dir.'/lines.php', $scanBase);
    $rescan->apply((string) Str::uuid(), $rescan->prepare(['lines.php'], $languageEvidence), actor: 7);
    $history = $editor->recentHistory($fresh);
    $check(count(array_filter($history, fn ($event) => $event['event_type'] === 'scan_finding_removed')) === 1, 'Archived finding has no scan history');
    $check(count(array_filter($editor->inspect($stable, 'en')['history'], fn ($event) => str_starts_with($event['event_type'], 'scan_finding_'))) === 0, 'Unrelated finding acquired scan history');

    $scanList = $editor->recentScans();
    $check(count($scanList) >= 6 && count($scanList) <= 20 && (int) $scanList[0]['removed'] === 1, 'Scan summary missing latest archival');
    $check($editor->recentScans(1) === [$scanList[0]], 'Statistics must use the latest saved scan');
    $createdPage = $editor->scanPage($createdResult['scan'], 'created', 999);
    $check($createdPage->total() === 1 && $createdPage->currentPage() === 1 && (int) $createdPage->items()[0]['id'] === $fresh, 'Created scan results do not navigate to the captured finding');
    $removedPage = $editor->scanPage($scanList[0]['id'], 'removed', 1);
    $check((int) $removedPage->items()[0]['id'] === $fresh && $removedPage->items()[0]['path'] === 'lines.php', 'Archived scan result lost its source');
    $reject(fn () => $editor->scanPage('not-a-uuid', 'created', 1), 'Invalid scan');
    $reject(fn () => $editor->scanPage($scanList[0]['id'], 'arbitrary', 1), 'Invalid scan');
    $reject(fn () => $editor->scanPage((string) Str::uuid(), 'created', 1), 'Scan not found');

    $movementScan = array_values(array_filter($scanList, fn ($entry) => (int) $entry['moved'] > 0))[0];
    $movedPage = $editor->scanPage($movementScan['id'], 'moved', 1);
    $check($movedPage->total() === 3 && $movedPage->items()[0]['predecessor'] !== null, 'Movement list lost predecessor navigation');
    file_put_contents($dir.'/review.php', "<?php __('ui.missing.label');");
    $reviewResult = $rescan->apply((string) Str::uuid(), $rescan->prepare(['review.php'], []), actor: 7);
    $reviewPage = $editor->scanPage($reviewResult['scan'], 'review_files', 1);
    $check($reviewPage->total() === 1 && $reviewPage->items()[0]['path'] === 'review.php' && $reviewPage->items()[0]['id'] === null, 'Review-file list fabricated a finding link');
    $check($editor->scanPage($reviewResult['scan'], 'review_files', 1, 'REVIEW.PHP')->total() === 1 && $editor->scanPage($reviewResult['scan'], 'review_files', 1, '%')->total() === 0, 'Review file search must match literal paths case insensitively');
    $reviewRow = $reviewPage->items()[0];
    $check($reviewRow['issues'][0]['reason'] === 'key_like_argument_without_lang_evidence' && $reviewRow['issues'][0]['line'] === 1 && $reviewRow['issues'][0]['column'] === 7 && $reviewRow['preserved_count'] === 0, 'Review reason or exact source position missing');
    $check(! array_key_exists('captures', $reviewRow), 'Review list leaked full source captures');

    $beforeReview = file_get_contents($dir.'/lines.php');
    file_put_contents($dir.'/lines.php', $beforeReview.'__($runtimeValue);');
    $preservedResult = $rescan->apply((string) Str::uuid(), $rescan->prepare(['lines.php'], $languageEvidence), actor: 7);
    $preservedPage = $editor->preservedFindingsPage($preservedResult['scan'], 'lines.php', 999);
    $check($preservedPage->total() === 0 && $preservedResult['confirmed'] === 3, 'Unrelated dynamic usage blocked exact confirmations');
    $confirmedPage = $editor->scanPage($preservedResult['scan'], 'confirmed', 1);
    $check($confirmedPage->total() === 3, 'Confirmed findings were not linked to the mixed-review scan');
    $reject(fn () => $editor->preservedFindingsPage($preservedResult['scan'], 'other.php', 1), 'not part of the selected scan review');
    $reject(fn () => $editor->preservedFindingsPage('invalid', 'lines.php', 1), 'Invalid scan');
    $emptyPreserved = $editor->preservedFindingsPage($reviewResult['scan'], 'review.php', 1);
    $check($emptyPreserved->total() === 0 && $emptyPreserved->items() === [], 'New review file acquired existing findings');
    file_put_contents($dir.'/lines.php', $beforeReview);

    $capturePage = $editor->scanCapturesPage($reviewResult['scan'], 'review.php', 999);
    $check($capturePage->total() === 1 && $capturePage->currentPage() === 1 && $capturePage->items()[0]['found_translation_key'] === 'ui.missing.label', 'Captured source is not linked to the selected scan');
    $check($capturePage->items()[0]['raw_literal'] === null && $capturePage->items()[0]['raw_expression'] === "__('ui.missing.label')", 'Capture confused a key with a source literal');
    $savedCapture = $capturePage->items();
    file_put_contents($dir.'/review.php', "<?php __('Changed later');");
    $check($editor->scanCapturesPage($reviewResult['scan'], 'review.php', 1)->items() === $savedCapture, 'Historical capture was replaced with current source');
    $reject(fn () => $editor->scanCapturesPage($reviewResult['scan'], 'other.php', 1), 'not part of the selected scan review');
    $reject(fn () => $editor->scanCapturesPage('invalid', 'review.php', 1), 'Invalid scan');

    // A fresh scan capture can be classified without relying on historical capture manifests.
    file_put_contents($dir.'/lines.php', $beforeReview.'__($runtimeValue);');
    $usageContext = $editor->scanUsage($preservedResult['scan'], 'lines.php', 3);
    $check($usageContext['capture']['raw_expression'] === '__($runtimeValue)' && $usageContext['decision'] === null, 'Fresh dynamic capture not available for classification');
    $stalePlan = $rescan->prepare(['lines.php'], $languageEvidence);
    $captureBeforeDecision = $editor->scanCapturesPage($preservedResult['scan'], 'lines.php', 1)->items()[3];
    $check($captureBeforeDecision['can_classify'] && $captureBeforeDecision['usage_decision'] === null, 'unclassified confirmed capture remains open');
    $check($editor->scanUsageReasons('database_value') === [], 'no reasons suggested before a saved decision');
    $decision = $editor->decideScanUsage($preservedResult['scan'], 'lines.php', 3, 'database_value', 'Value comes from the database', 7, 0);
    $captureWithDecision = $editor->scanCapturesPage($preservedResult['scan'], 'lines.php', 1)->items();
    $check($captureWithDecision[3]['usage_decision']['id'] === $decision['id'] && $captureWithDecision[0]['usage_decision'] === null && ! $captureWithDecision[0]['can_classify'], 'saved decision belongs only to its exact dynamic capture');
    $check($decision['actor_id'] === 7 && $editor->scanUsage($preservedResult['scan'], 'lines.php', 3)['decision']['id'] === $decision['id'], 'Decision not stored with its actor');
    $reject(fn () => $rescan->apply((string) Str::uuid(), $stalePlan, actor: 7), 'Stale rescan database state');
    $reject(fn () => $editor->decideScanUsage($preservedResult['scan'], 'lines.php', 3, 'translate', 'Concurrent choice', 8, 0), 'Another decision');
    $beforeApply = $snapshot();
    $classified = $rescan->apply((string) Str::uuid(), $rescan->prepare(['lines.php'], $languageEvidence), actor: 7);
    $check($classified['confirmed'] === 3 && $classified['review_files'] === [] && $classified['created'] === [] && $classified['removed'] === [] && $snapshot() === $beforeApply, 'DatabaseValue changed findings instead of excluding the dynamic usage');
    $check($classified['usage_decisions'][0]['event_id'] === $decision['id'], 'Scan receipt lost the applied decision');
    $linkedContext = $editor->consideredScanUsage($classified['scan'], $decision['id']);
    $check($linkedContext['run'] === $preservedResult['scan'] && $linkedContext['index'] === 3 && $linkedContext['decision']['id'] === $decision['id'], 'considered decision opens its original scan capture');
    $reject(fn () => $editor->consideredScanUsage($preservedResult['scan'], $decision['id']), 'not considered');
    $summary = array_values(array_filter($editor->recentScans(), fn ($row) => $row['id'] === $classified['scan']))[0];
    $check((int) $summary['usage_decisions'] === 1, 'scan summary counts considered decisions');
    $decisionPage = $editor->scanPage($classified['scan'], 'usage_decisions', 1);
    $check($editor->scanPage($classified['scan'], 'usage_decisions', 1, 'lines.php')->total() === 1 && $editor->scanPage($classified['scan'], 'usage_decisions', 1, 'not-present')->total() === 0, 'Usage decision search must filter source paths');
    $check($decisionPage->total() === 1 && $decisionPage->items()[0]['decision_event_id'] === $decision['id'] && $decisionPage->items()[0]['id'] === null, 'Scan UI lost usage decision evidence');
    $eventCount = $q('SELECT count(*) FROM translation_workbench_events')->fetchColumn();
    $rescan->apply((string) Str::uuid(), $rescan->prepare(['lines.php'], $languageEvidence), actor: 7);
    $check($q('SELECT count(*) FROM translation_workbench_events')->fetchColumn() === $eventCount, 'Repeated scan duplicated the usage decision');
    $dynamic = $usageContext['capture'];
    $sourceFile = $q("SELECT id FROM translation_workbench_source_files WHERE path='lines.php'")->fetchColumn();
    $conflicting = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,provenance) VALUES(?,?,?,?,?,'{}') RETURNING id", [$sourceFile, $scan, $dynamic['source_line'], $dynamic['source_column'], $dynamic['raw_expression']])->fetchColumn();
    $conflictPlan = $rescan->prepare(['lines.php'], $languageEvidence);
    $check($conflictPlan['plan']['files']['lines.php']['state'] === 'review' && $conflictPlan['plan']['files']['lines.php']['issues'][0]['reason'] === 'database_value_finding_conflict', 'DatabaseValue silently retired an existing finding');
    $reject(fn () => $editor->decideScanUsage($preservedResult['scan'], 'lines.php', 3, 'database_value', 'Cannot exclude an existing finding', 7, $decision['id']), 'active finding occupies');
    $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now(),retired_reason='End isolated conflict fixture' WHERE id=?", [$conflicting]);
    $translated = $editor->decideScanUsage($preservedResult['scan'], 'lines.php', 3, 'translate', 'This runtime usage still needs translation work', 7, $decision['id']);
    $check($editor->scanCapturesPage($preservedResult['scan'], 'lines.php', 1)->items()[3]['usage_decision']['id'] === $translated['id'], 'capture list shows the latest saved decision');
    $request = $rescan->prepare(['lines.php'], $languageEvidence);
    $check($request['plan']['files']['lines.php']['state'] === 'review' && $request['plan']['files']['lines.php']['issues'][0]['reason'] === 'translation_work_required', 'Translate was incorrectly treated as finished');
    $check($translated['previous_event_id'] === $decision['id'], 'Changed decision lost history');
    $check($editor->consideredScanUsage($classified['scan'], $decision['id'])['decision']['id'] === $translated['id'] && $editor->scanPage($classified['scan'], 'usage_decisions', 1)->items()[0]['decision_event_id'] === $decision['id'], 'original scan keeps its historical decision while review opens the latest one');
    file_put_contents($dir.'/lines.php', $beforeReview.'__($differentRuntimeValue);');
    $reject(fn () => $editor->decideScanUsage($preservedResult['scan'], 'lines.php', 3, 'database_value', 'Outdated source', 7, $translated['id']), 'Source changed');
    $check($editor->scanUsageReasons('database_value') === ['Value comes from the database'], 'saved reasons are distinct and rejected reasons are excluded');
    $check($editor->scanUsageReasons('translate') === ['This runtime usage still needs translation work'], 'reason suggestions stay scoped to classification');
    $changedPlan = $rescan->prepare(['lines.php'], $languageEvidence);
    $check($changedPlan['plan']['usage_decisions'] === [] && $changedPlan['plan']['files']['lines.php']['state'] === 'review', 'Decision leaked to a changed source expression');
    $reject(fn () => $editor->scanUsage($reviewResult['scan'], 'review.php', 0), 'confirmed dynamic');
    $reject(fn () => $editor->scanUsage($preservedResult['scan'], 'lines.php', 99), 'not found');
    file_put_contents($dir.'/lines.php', $beforeReview);

    // A nested rewrite recaptures each affected call separately.
    file_put_contents($dir.'/lang/en/ui.php', "<?php return ['button' => ['save' => 'Save']];");
    [$outer, $nestedFile, $nestedBytes] = $make('nested.php', '', "__('Save', ['nested' => __('Save')])");
    $nestedItems = $scanner->scanSource($dir.'/nested.php', $nestedBytes)->values();
    $check($nestedItems->count() === 2, 'Nested fixture must contain two scanner findings');
    $innerCapture = (new CopiedSourceCapture)->capture($nestedItems[1], $nestedBytes, hash('sha256', $nestedBytes), []);
    $inner = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance) VALUES(?,?,?,?,?,?,?,'{}') RETURNING id", [$nestedFile, $scan, $innerCapture['source_line'], $innerCapture['source_column'], $innerCapture['raw_expression'], 'Save', 'Save'])->fetchColumn();
    $context = $editor->inspect($outer, 'en');
    $editor->assign($inner, $context['finding']['key_id'], null, 7, 'Assign nested source');
    $context = $editor->inspect($inner, 'en');
    $editor->review($context['revision']['id'], $context['review']['fingerprint'], true, 7, 'Review nested source');
    $outerList = $editor->page('', (string) $outer, 'active', 1)->items()[0];
    $innerList = $editor->page('', (string) $inner, 'active', 1)->items()[0];
    $check($outerList['nested_members'] === [$inner] && $innerList['nested_parents'] === [$outer],
        'Findings must identify both sides of nesting even when only one row is visible');
    $run = $writer->prepare($inner, 'en', $preview($inner)['fingerprint'], 7, 'Replace the inner call');
    $check(file_get_contents($dir.'/nested.php') === $nestedBytes, 'Nested replacement preview wrote the file');
    $nestedResult = $writer->apply($run, 7);
    $nestedSuccessors = array_column($nestedResult['successors'], 'successor', 'predecessor');
    $outerAfter = $editor->inspect($nestedSuccessors[$outer], 'en')['finding'];
    $innerAfter = $editor->inspect($nestedSuccessors[$inner], 'en')['finding'];
    $check($outerAfter['raw_expression'] === "__('Save', ['nested' => __('ui.button.save')])"
        && $outerAfter['raw_literal'] === 'Save' && $outerAfter['key_id'] === $context['finding']['key_id']
        && $innerAfter['raw_expression'] === "__('ui.button.save')" && $innerAfter['key_id'] === $context['finding']['key_id'],
        'The enclosing and nested calls must preserve their separate captured arguments and assignments');
    $check($writer->apply($run, 7) == $nestedResult, 'A nested rewrite retry must retain its original successors');
    $nestedEvidence = ['ui.button.save' => ['value' => 'Save', 'provenance' => [
        'path' => 'en/ui.php', 'sha256' => hash_file('sha256', $dir.'/lang/en/ui.php'),
    ]]];
    for ($attempt = 0; $attempt < 2; $attempt++) {
        $nestedScan = $rescan->apply((string) Str::uuid(), $rescan->prepare(['nested.php'], $nestedEvidence), actor: 7);
        $check($nestedScan['confirmed'] === 2 && $nestedScan['created'] === [] && $nestedScan['moved'] === [] && $nestedScan['removed'] === [],
            'An unchanged scan must confirm both successors without introducing findings: '.json_encode($nestedScan));
    }
    $check($q('SELECT count(*) FROM public.translation_workbench_findings')->fetchColumn() == 1, 'Legacy data changed');

    // Suggested keys identify a lineage, not a shared translation key.
    $suggestionPath = $dir.'/suggestions.php';
    file_put_contents($suggestionPath, "<?php\n__('Ordinal fixture');\n__('Ordinal fixture');\n__('ui.suggestion.observed');\n");
    $suggestionEvidence = ['ui.suggestion.observed' => ['value' => 'Observed', 'provenance' => ['locale' => 'en', 'key' => 'ui.suggestion.observed', 'path' => 'missing-evidence.php', 'sha256' => str_repeat('a', 64)]]];
    $suggestionRequest = $rescan->prepare(['suggestions.php'], $suggestionEvidence);
    $suggestionResult = $rescan->apply((string) Str::uuid(), $suggestionRequest, actor: 7);
    $check(count($suggestionResult['created']) === 3, 'First scan must capture each independent occurrence');
    $suggestions = array_map(fn ($id) => $editor->inspect($id, 'en')['finding']['suggested_key'], $suggestionResult['created']);
    $check($suggestions[1] === $suggestions[0].'_2', 'Collision must append an ordinal');
    $check($suggestions[2] !== null && $suggestions[2] !== 'ui.suggestion.observed', 'Existing source key must receive a source-specific suggestion');
    $expectedGroups = array_column((new RescanCandidateRules)->sharedCandidates($db), 'findings');
    $check($suggestionResult['format_version'] === 2 && ! array_key_exists('shared_candidates', $suggestionResult)
        && $suggestionResult['shared_candidate_groups'] === $expectedGroups, 'Compact receipt lost candidate group membership');
    $ordinalGroup = array_slice($suggestionResult['created'], 0, 2);
    $check(in_array($ordinalGroup, $suggestionResult['shared_candidate_groups'], true), 'Repeated literal must preserve both finding references');
    $check($rescan->apply($suggestionResult['scan'], $suggestionRequest, actor: 7) == $suggestionResult, 'Replayed compact receipt differs from original result');
    $confirmedSuggestions = $rescan->apply((string) Str::uuid(), $rescan->prepare(['suggestions.php'], $suggestionEvidence), actor: 7);
    $check($confirmedSuggestions['created'] === [] && $confirmedSuggestions['confirmed'] === 3, 'Repeat scan must not recreate suggestions');
    file_put_contents($suggestionPath, "<?php\n");
    $rescan->apply((string) Str::uuid(), $rescan->prepare(['suggestions.php'], $suggestionEvidence), actor: 7);
    $archivedLiterals = $q('SELECT raw_literal FROM translation_workbench_findings WHERE id IN (?,?) ORDER BY id', $ordinalGroup)->fetchAll(PDO::FETCH_COLUMN);
    $historicalResult = json_decode($q('SELECT result FROM translation_workbench_operations WHERE id=?', [$suggestionResult['scan']])->fetchColumn(), true);
    $check($archivedLiterals === ['Ordinal fixture', 'Ordinal fixture'] && in_array($ordinalGroup, $historicalResult['shared_candidate_groups'], true), 'Archival lost historical shared candidate evidence');
    file_put_contents($suggestionPath, "<?php\n__('Ordinal fixture');\n");
    $reappeared = $rescan->apply((string) Str::uuid(), $rescan->prepare(['suggestions.php'], $suggestionEvidence), actor: 7);
    $check(count($reappeared['created']) === 1, 'Reappearing archived source is a new finding');
    $check($editor->inspect($reappeared['created'][0], 'en')['finding']['suggested_key'] === $suggestions[0].'_3', 'Archived suggestions must remain reserved');

    // Explicit UI position decisions use only this temporary database and source tree.
    $decisions = new SourcePositionDecision($db, $dir);
    [$moveId, , $moveBytes] = $make('decision-move.php');
    $moveKey = (int) $editor->inspect($moveId, 'en')['finding']['key_id'];
    file_put_contents($dir.'/decision-move.php', "\n".$moveBytes);
    $plan = $decisions->prepare($moveId, $moveKey);
    $check($plan['can_move'] && ! $plan['can_remove'], 'Movement decision eligibility');
    $reject(fn () => $decisions->apply((string) Str::uuid(), $moveId, $moveKey, $plan['fingerprint'], 'removed', 7, 'Wrong decision'), 'not supported');
    file_put_contents($dir.'/decision-move.php', "\n\n".$moveBytes);
    $reject(fn () => $decisions->apply((string) Str::uuid(), $moveId, $moveKey, $plan['fingerprint'], 'moved', 7, 'Confirmed movement'), 'changed');
    $check($q('SELECT status FROM translation_workbench_findings WHERE id=?', [$moveId])->fetchColumn() === 'active', 'Stale decision changed finding');
    $plan = $decisions->prepare($moveId, $moveKey);
    $op = (string) Str::uuid();
    $result = $decisions->apply($op, $moveId, $moveKey, $plan['fingerprint'], 'moved', 7, 'Confirmed movement');
    $successor = $editor->inspect($result['successors'][0]['successor'], 'en')['finding'];
    $check((int) $successor['source_line'] === 4 && $successor['suggested_key'] === 'immutable.suggested.key' && (int) $successor['key_id'] === $moveKey, 'Movement lost position or immutable key/assignment');
    $check($successor['assignment_reason'] === 'Assign explicit key', 'A position decision must show the reason attached to the carried key');
    $check($q('SELECT status FROM translation_workbench_findings WHERE id=?', [$moveId])->fetchColumn() === 'obsolete', 'Movement did not archive predecessor');
    $check($decisions->apply($op, $moveId, $moveKey, $plan['fingerprint'], 'moved', 7, 'Confirmed movement') == $result, 'Retry result differs');
    $check((int) $q('SELECT count(*) FROM translation_workbench_findings WHERE predecessor_id=?', [$moveId])->fetchColumn() === 1, 'Retry created duplicate successor');
    $check(file_get_contents($dir.'/decision-move.php') === "\n\n".$moveBytes, 'Decision rewrote source');

    [$changedId] = $make('decision-changed.php', expression: "__('Save', ['command' => \$command])");
    $changedCall = "__('Save', ['command' => \$command ?? ''])";
    file_put_contents($dir.'/decision-changed.php', "<?php\n\n".$changedCall.";\n");
    $issueEditor = new GenerationEditor($db, $dir);
    $issueRows = $issueEditor->describeSourceIssueRows([['id' => $changedId], ['id' => $successor['id']]]);
    $check(array_column($issueRows, 'observations') === [['changed' => 1, 'moved' => 1], []], 'Issue list must distinguish amended calls from confirmed positions');
    [$formatId, $formatFile] = $make('decision-reformatted.php');
    file_put_contents($dir.'/decision-reformatted.php', "<?php\n\n__(\n  'Save',\n);\n");
    $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,provenance)
        VALUES(?,?,3,1,?,'{}')", [$formatFile, $scan, "__(\n  'Save',\n)"]);
    $formatRow = $issueEditor->describeSourceIssueRows([['id' => $formatId]])[0];
    $check($formatRow['observations'] === ['reformatted' => 1, 'moved' => 1, 'occupied' => 1], 'Formatting, position and occupancy must remain separate observations');
    $plan = $decisions->prepare($changedId, $moveKey);
    $check($plan['evidence']['positions'] === [['line' => 3, 'column' => 1, 'expression' => $changedCall, 'change' => 'changed']], 'Missing amended call evidence');
    $result = $decisions->apply((string) Str::uuid(), $changedId, $moveKey, $plan['fingerprint'], 'moved', 7, 'Confirmed added fallback', '3:1');
    $updated = $editor->inspect($result['successors'][0]['successor'], 'en')['finding'];
    $check($updated['raw_expression'] === $changedCall && (int) $updated['key_id'] === $moveKey, 'Changed call or assignment lost');
    $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare(['decision-changed.php'], []), actor: 7);
    $check($repeat['created'] === [] && $repeat['confirmed'] === 1, 'Unchanged rescan did not confirm the successor');

    [$ambiguousId] = $make('decision-ambiguous.php');
    file_put_contents($dir.'/decision-ambiguous.php', "<?php\n\n__('Save');\n__('Save');\n");
    $plan = $decisions->prepare($ambiguousId, $moveKey);
    $check($plan['can_move'], 'Ambiguous movement must allow an explicit choice');
    $applyMatch = fn ($target) => $decisions->apply((string) Str::uuid(), $ambiguousId, $moveKey,
        $plan['fingerprint'], 'moved', 7, 'Checked the surrounding code', $target);
    $reject(fn () => $applyMatch(''), 'Select one matching');
    $reject(fn () => $applyMatch('5:1'), 'Select one matching');
    $occupant = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,provenance)
        SELECT source_file_id,captured_scan_id,3,1,'old expression','{}' FROM translation_workbench_findings WHERE id=? RETURNING id", [$ambiguousId])->fetchColumn();
    $occupied = $decisions->prepare($ambiguousId, $moveKey)['occupied'];
    $capturedAt = $q('SELECT created_at FROM translation_workbench_scan_runs WHERE id=?', [$scan])->fetchColumn();
    $check($occupied === ['3:1' => [['id' => $occupant, 'expression' => 'old expression', 'key_id' => null, 'captured_at' => $capturedAt]]], 'Preview must identify unassigned blocking finding');
    $reject(fn () => $applyMatch('3:1'), "occupied by finding #$occupant");
    $result = $applyMatch('4:1');
    $successor = $editor->inspect($result['successors'][0]['successor'], 'en')['finding'];
    $check((int) $successor['source_line'] === 4 && (int) $successor['key_id'] === $moveKey, 'Selected second occurrence was not retained');

    $check($editor->inspect($successor['id'], 'en')['review']['approved'], 'Explicitly confirmed move invalidated the shared revision approval');

    [$duplicateId, $duplicateFile, $duplicateBytes] = $make('decision-duplicate.php');
    file_put_contents($dir.'/decision-duplicate.php', "\n".$duplicateBytes);
    $existingId = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,provenance)
        VALUES(?,?,3,1,?,'{}') RETURNING id", [$duplicateFile, $scan, "__('Save')"])->fetchColumn();
    $check($decisions->prepare($duplicateId, $moveKey)['retained'] === null, 'Archival would lose an active assignment');
    $check($issueEditor->describeSourceIssueRows([['id' => $duplicateId]])[0]['retained'] === null, 'Key conflict must suppress the duplicate badge');
    $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$duplicateId]);
    $check($issueEditor->describeSourceIssueRows([['id' => $duplicateId]])[0]['retained'] === $existingId, 'Duplicate badge must reference the retained finding');
    $plan = $decisions->prepare($duplicateId, null);
    $check($plan['retained'] === $existingId, 'Occupied exact match should allow keeping the active capture');
    $op = (string) Str::uuid();
    $result = $decisions->apply($op, $duplicateId, null, $plan['fingerprint'], 'duplicate', 7, 'Verified both captures');
    $check($result['retained'] === $existingId && $result['archived'] === [$duplicateId], 'Duplicate archive receipt lost the finding references');
    $resolved = array_column($issueEditor->resolvedSourceIssues(), null, 'id');
    $check($resolved[$moveId]['resolution'] === 'source_movement_reconciled' && $resolved[$moveId]['key_id'] === $moveKey
        && $resolved[$duplicateId]['resolution'] === 'duplicate_source_capture_archived' && $resolved[$duplicateId]['successor'] === $existingId,
        'Completed issues must show saved movement and duplicate decisions with their related findings');
    $recentManual = array_column($issueEditor->resolvedSourceIssues(recentManualOnly: true), null, 'id');
    $check(isset($recentManual[$ambiguousId], $recentManual[$duplicateId]) && ! isset($recentManual[$moveId])
        && ! in_array('complete_rescan', array_column($recentManual, 'resolution'), true),
        'The mixed view must include recent manual decisions and exclude scan resolutions');
    $check($q("SELECT id FROM translation_workbench_findings WHERE source_file_id=? AND status='active'", [$duplicateFile])->fetchAll(PDO::FETCH_COLUMN) == [$existingId], 'Expected only the retained finding to stay active');

    $groupScope = ['decision-extra.blade.php'];
    $groupPath = $dir.'/'.$groupScope[0];
    $header = "<h2>\n    {{ __('Group comparison label') }}\n</h2>";
    $placeholder = "<x-input\n    :placeholder=\"__('Group comparison label')\"\n/>";
    $bothCalls = $header."\n".$placeholder;
    file_put_contents($groupPath, $bothCalls."\n{{ __('Group comparison label') }}");
    $groupStart = $rescan->apply((string) Str::uuid(), $rescan->prepare($groupScope), actor: 7);
    $check($issueEditor->resolvedSourceIssues(recentManualOnly: true) === []
        && isset(array_column($issueEditor->resolvedSourceIssues(), null, 'id')[$duplicateId]),
        'A newer regular scan must clear the recent decisions from the mixed view and keep them in history');
    [$firstId, $secondId, $extraId] = $q('SELECT id FROM translation_workbench_findings WHERE captured_scan_id=? ORDER BY source_line',
        [$groupStart['scan']])->fetchAll(PDO::FETCH_COLUMN);
    file_put_contents($groupPath, $header."\n\n".$placeholder);
    $groupCheck = $issueEditor->sourceReplacementComparison($extraId, null)['decision'];
    $group = $groupCheck['group'];
    $check(count($group['stored']) === 3 && count($group['current']) === 2 && ! $groupCheck['can_remove']
        && $group['current']['2:8']['confirmed'] === [$firstId] && $group['current']['6:19']['confirmed'] === []
        && $group['current']['6:19']['lines'][1] === [
            'number' => 6, 'focus' => true, 'before' => '    :placeholder="',
            'match' => "__('Group comparison label')", 'after' => '"',
        ], 'Group comparison must show active findings, confirmed calls and the highlighted free target');
    $reject(fn () => $decisions->apply((string) Str::uuid(), $extraId, null, $groupCheck['fingerprint'], 'removed', 7, 'An occurrence is still unassigned'), 'not supported');

    file_put_contents($groupPath, $bothCalls);
    $groupCheck = $issueEditor->sourceReplacementComparison($extraId, null)['decision'];
    $check($groupCheck['can_remove'] && $groupCheck['retained'] === null
        && $groupCheck['group']['current']['5:19']['confirmed'] === [$secondId], 'Covered calls must allow explicit removal without guessing a duplicate owner');
    $issue = $issueEditor->describeSourceIssueRows([['id' => $extraId, 'reason' => 'ambiguous']])[0];
    $check($issue['reason'] === 'covered' && $issue['observations'] === ['covered' => 2], 'Covered positions must not be shown as possible moves');
    $ready = $rescan->prepare($groupScope)['plan']['files'][$groupScope[0]];
    $check($ready['state'] === 'ready' && $ready['removed'] === [$extraId]
        && $ready['position_preview'][$extraId]['state'] === 'surplus', 'A fully matched file must preview its automatic surplus archival');
    $survivorLink = $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?) RETURNING id', [$firstId, $moveKey])->fetchColumn();
    $surplusLink = $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?) RETURNING id', [$extraId, $moveKey])->fetchColumn();

    file_put_contents($groupPath, $bothCalls."\n\n{{ __(\$dynamic) }}");
    $request = $rescan->prepare($groupScope);
    $review = $request['plan']['files'][$groupScope[0]];
    $check($review['state'] === 'review' && $review['removed'] === [$extraId] && ! in_array($extraId, $review['preserved'], true)
        && $review['position_preview'][$extraId]['state'] === 'surplus', 'Independent source issues must not block proven surplus archival');
    $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
    $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($groupScope), actor: 7);
    $check($result['removed'] === [$extraId] && ! $result['created'] && ! $result['moved'] && $repeat['confirmed'] === 2
        && ! $repeat['created'] && ! $repeat['moved'] && ! $repeat['removed'],
        'Removal must keep both active calls and the following scan must only confirm them');
    $survivorUsage = ['finding' => $firstId, 'link' => $survivorLink];
    $check(ReviewUsageContinuity::contextMatches($db,
        ['key_id' => $moveKey, 'usages' => [$survivorUsage, ['finding' => $extraId, 'link' => $surplusLink]]],
        ['key_id' => $moveKey, 'usages' => [$survivorUsage]]), 'Receipted surplus archival must preserve approval for surviving usages');

    $scope = ['removed-blade-label.blade.php'];
    $path = $dir.'/'.$scope[0];
    $call = "__('Per page')";
    $select = '<x-select :aria-label="'.$call.'" />';
    $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES (?) RETURNING id', $scope)->fetchColumn();
    // Legacy captures had the Blade role but no attribute metadata or source window.
    $legacyIds = [];
    foreach ([[1, 4, 'blade_echo'], [2, strpos($select, $call) + 1, 'blade_bound_attribute']] as [$line, $column, $context]) {
        $legacyIds[] = $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance)
            VALUES (?,?,?,?,?,'Per page','Per page',?::jsonb) RETURNING id",
            [$file, $scan, $line, $column, $call, json_encode(['source_context' => ['context' => $context]], JSON_THROW_ON_ERROR)])->fetchColumn();
    }
    [$echoId, $attributeId] = $legacyIds;
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?), (?,?)',
        [$echoId, $moveKey, $attributeId, $moveKey]);

    file_put_contents($path, "\n\n".$select."\n{{ __(\$dynamic) }}");
    $request = $rescan->prepare($scope);
    $planned = $request['plan']['files'][$scope[0]];
    $check($planned['state'] === 'review' && $planned['created'] === [] && $planned['removed'] === [$echoId]
        && $planned['position_preview'][$echoId]['state'] === 'surplus'
        && array_column($planned['moved'], 'predecessor') === [$attributeId]
        && $planned['moved'][0]['evidence']['method'] === 'blade_context',
        'A moved bound attribute must keep its assignment and free the removed echo despite independent source issues');
    $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
    $successor = $q("SELECT f.predecessor_id,l.key_id FROM translation_workbench_findings f
        JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
        WHERE f.captured_scan_id=? AND f.status='active'", [$result['scan']])->fetchAll(PDO::FETCH_ASSOC);
    $check($result['removed'] === [$echoId] && $result['created'] === []
        && $successor === [['predecessor_id' => $attributeId, 'key_id' => $moveKey]],
        'The removed label must be archived while the moved attribute retains its key');
    $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope), actor: 7);
    $check($repeat['confirmed'] === 1 && ! $repeat['created'] && ! $repeat['moved'] && ! $repeat['removed'],
        'An unchanged repeat must only confirm the surviving occurrence');

    $scope = ['reformatted-duplicate.blade.php'];
    $path = $dir.'/'.$scope[0];
    $literal = 'Key #:key · :count findings';
    $original = "__('$literal', ['key' => \$key, 'count' => count(\$items)])";
    $formatted = "__('$literal',\n    ['key' => \$key, 'count' => count(\$items)]\n)";
    $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES (?) RETURNING id', $scope)->fetchColumn();
    $ids = [];
    foreach ([1 => $original, 2 => $formatted] as $line => $expression) {
        $ids[] = $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance)
            VALUES (?,?,?,22,?,?,?,'{\"source_context\":{\"context\":\"blade_bound_attribute\"}}') RETURNING id",
            [$file, $scan, $line, $expression, $literal, $literal])->fetchColumn();
    }
    [$duplicate, $retained] = $ids;
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$duplicate, $moveKey]);
    file_put_contents($path, "@php\n/** Annotation in the old capture's position */\n@endphp\n<x-example :heading=\"$formatted\" />\n{{ __(\$dynamic) }}");
    $planned = $rescan->prepare($scope)['plan']['files'][$scope[0]];
    $check($planned['removed'] === [] && in_array($duplicate, $planned['preserved'], true),
        'Automatic deduplication must not drop a key assignment that the survivor lacks');

    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$retained, $moveKey]);
    $request = $rescan->prepare($scope);
    $planned = $request['plan']['files'][$scope[0]];
    $check($planned['removed'] === [$duplicate] && $planned['created'] === []
        && $planned['position_preview'][$duplicate]['state'] === 'surplus'
        && array_column($planned['moved'], 'predecessor') === [$retained],
        'Whitespace-only duplicates must be archived even when the surviving call moved and the file has unrelated issues');
    $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
    $check($result['removed'] === [$duplicate] && (int) $q("SELECT count(*) FROM translation_workbench_findings f
        JOIN translation_workbench_key_findings l ON l.finding_id=f.id AND l.valid_to IS NULL
        WHERE f.source_file_id=? AND f.status='active' AND f.predecessor_id=? AND l.key_id=?", [$file, $retained, $moveKey])->fetchColumn() === 1,
        'Archiving the old capture must close only its active assignment and carry the shared key to the live occurrence');
    $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope), actor: 7);
    $check($repeat['confirmed'] === 1 && ! $repeat['created'] && ! $repeat['moved'] && ! $repeat['removed'],
        'A second unchanged scan must not recreate a formatting duplicate');

    $scope = ['reformatted-echo-to-attribute.blade.php'];
    $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES (?) RETURNING id', $scope)->fetchColumn();
    $attribute = '<x-example :heading="'.$formatted.'" />';
    $ids = [];
    foreach ([[1, 4, $original, 'blade_echo'], [2, strpos($attribute, $formatted) + 1, $formatted, 'blade_bound_attribute']] as [$line, $column, $expression, $context]) {
        $ids[] = $q('INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,provenance)
            VALUES (?,?,?,?,?,?,?,?::jsonb) RETURNING id',
            [$file, $scan, $line, $column, $expression, $literal, $literal,
                json_encode(['source_context' => ['context' => $context]], JSON_THROW_ON_ERROR)])->fetchColumn();
    }
    [$duplicate, $retained] = $ids;
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?), (?,?)', [$duplicate, $moveKey, $retained, $moveKey]);
    file_put_contents($dir.'/'.$scope[0], "\n".$attribute."\n{{ __(\$dynamic) }}");
    $request = $rescan->prepare($scope);
    $planned = $request['plan']['files'][$scope[0]];
    $check($planned['removed'] === [$duplicate] && $planned['confirmed'] === [$retained] && ! $planned['moved'] && ! $planned['created'],
        'An old Blade echo can be retired when its fully equivalent reformatted call is already confirmed as a bound attribute');
    $rescan->apply((string) Str::uuid(), $request, actor: 7);
    $check($q('SELECT finding_id FROM translation_workbench_key_findings WHERE finding_id IN (?,?) AND valid_to IS NULL', $ids)->fetchAll(PDO::FETCH_COLUMN) === [$retained],
        'Only the confirmed attribute keeps the active assignment after archival');
    $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope), actor: 7);
    $check($repeat['confirmed'] === 1 && ! $repeat['created'] && ! $repeat['moved'] && ! $repeat['removed'],
        'A second unchanged scan must keep the confirmed attribute as the sole finding');

    $scope = ['moved-assigned-key-attribute.blade.php'];
    $path = $dir.'/'.$scope[0];
    $keyName = $q('SELECT full_name FROM translation_workbench_key_names WHERE key_id=? AND valid_to IS NULL', [$moveKey])->fetchColumn();
    $expression = "__('$keyName')";
    $before = '<x-notice :text="'.$expression.'" />';
    $after = '<x-notice :labels="[\'show\' => '.$expression.']" />';
    $languageEvidence = [$keyName => ['value' => 'Save', 'provenance' => []]];
    $file = $q('INSERT INTO translation_workbench_source_files(path) VALUES (?) RETURNING id', $scope)->fetchColumn();
    $id = $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,provenance)
        VALUES (?,?,1,?,?,?,'{\"source_context\":{\"context\":\"blade_bound_attribute\",\"blade_attribute\":{\"name\":\":text\",\"model\":null}}}') RETURNING id",
        [$file, $scan, strpos($before, $expression) + 1, $expression, $keyName])->fetchColumn();
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$id, $moveKey]);

    file_put_contents($path, "\n".$after."\n".$after);
    $plan = $rescan->prepare($scope, $languageEvidence)['plan']['files'][$scope[0]];
    $check(! $plan['moved'] && ! $plan['created'] && $plan['preserved'] === [$id],
        'Two current occurrences must remain ambiguous even if both use the assigned key');
    file_put_contents($path, "\n".$after);
    $request = $rescan->prepare($scope, $languageEvidence);
    $plan = $request['plan']['files'][$scope[0]];
    $check(! $plan['created'] && array_column($plan['moved'], 'predecessor') === [$id]
        && $plan['moved'][0]['evidence']['method'] === 'keyed_blade_attribute_change',
        'A unique unchanged call using its assigned key can move into another Blade attribute');
    $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
    $check($q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$result['moved'][0]['successor']])->fetchColumn() === $moveKey,
        'The moved call keeps its key assignment');
    $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
    $check($repeat['confirmed'] === 1 && ! $repeat['created'] && ! $repeat['moved'] && ! $repeat['removed'],
        'The unchanged repeat confirms the moved call without creating another finding');

    foreach (['php', 'blade.php'] as $extension) {
        $scope = ['shifted-block.'.$extension];
        $path = $dir.'/'.$scope[0];
        $php = $extension === 'php';
        $heading = "__('Link unavailable')";
        $block = $php
            ? "        toast(\n            heading: $heading,\n            text: $expression,\n        );"
            : "<div>\n    {{ $heading }}\n    {{ $expression }}\n</div>";
        $makeFile = static function (int $offset, string $first, string $second) use ($php) {
            $start = $php ? "<?php\nclass Links {\n" : '';
            $wrap = static fn ($name, $body) => $php ? "    function $name() {\n$body\n    }" : $body;

            return $start.str_repeat("\n", $offset).$wrap('confirm', $first).str_repeat("\n", 55)
                .$wrap('unlink', $second).($php ? "\n}" : '')."\n";
        };
        // Capture the literal before its neighbouring text becomes a translation call.
        $original = str_replace($expression, "'plain text'", $block);
        file_put_contents($path, $makeFile(0, $original, $original));
        $initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
        $check(count($initial['created']) === 2, "Capture both $extension headings");
        file_put_contents($path, $makeFile(0, $block, $block));
        $ids = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7)['created'];
        $check(count($ids) === 2, "Capture both $extension texts");
        foreach ($ids as $id) {
            $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id)
                SELECT ?,? WHERE NOT EXISTS (SELECT 1 FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL)',
                [$id, $moveKey, $id]);
        }

        foreach ([
            'different shifts' => $makeFile(12, $block, "\n".$block),
            'extra block' => $makeFile(12, $block, $block."\n".$block),
        ] as $reason => $source) {
            file_put_contents($path, $source);
            $plan = $rescan->prepare($scope, $languageEvidence)['plan']['files'][$scope[0]];
            $check(! $plan['moved'] && count($plan['preserved']) === 4, "Review $extension blocks with $reason");
        }

        $offset = $php ? 12 : 1200;
        file_put_contents($path, $makeFile($offset, $block, $block));
        $request = $rescan->prepare($scope, $languageEvidence);
        $plan = $request['plan']['files'][$scope[0]];
        $check(count($plan['moved']) === 4 && ! $plan['created'] && ! $plan['removed'], "Move both $extension blocks");
        foreach ($plan['moved'] as $move) {
            $evidence = $move['evidence'];
            $check($evidence['method'] === 'source_block_shift' && $evidence['line_offset'] === $offset
                && (int) $evidence['to'] - (int) $evidence['from'] === $offset, "Verify $extension block shift");
        }
        $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
        $check($q('SELECT count(*) FROM translation_workbench_key_findings WHERE finding_id IN (?,?,?,?) AND key_id=? AND valid_to IS NULL',
            [...array_column($result['moved'], 'successor'), $moveKey])->fetchColumn() === 2, "Preserve $extension key assignments");
        $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
        $check($repeat['confirmed'] === 4 && ! $repeat['moved'] && ! $repeat['created'] && ! $repeat['removed'],
            "Repeat scan confirms both $extension blocks");
    }

    // Two occurrences of one assigned key, one reformatted return and one intact match arm.
    foreach (['php', 'blade.php'] as $extension) {
        $scope = ['partial-window.'.$extension];
        $path = $dir.'/'.$scope[0];
        $php = $extension === 'php';
        $prefix = $php ? '<?php' : '';
        $fixture = static function (int $start, string $call, int $end, string $block) use ($prefix) {
            $lines = array_fill(1, $end + 2, '');
            $lines[1] = $prefix;
            foreach ([$start => $call, $end => $block] as $line => $code) {
                foreach (explode("\n", $code) as $text) {
                    $lines[$line++] = $text;
                }
            }

            return implode("\n", $lines)."\n";
        };
        $first = $php ? "        if (\$this->workflowReasonField === '') return $expression;" : "{{ $expression }}";
        $changed = $php ? "        if (\$this->workflowReasonField === '') {\n            return $expression;\n        }" : "        {{ $expression }}";
        $tail = $php ? "        return match (true) {\n            default => $expression,\n        };"
            : "<section>\n    {{ $expression }}\n</section>";
        $before = $fixture(43, $first, 52, $tail);
        file_put_contents($path, $before);
        $ids = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7)['created'];
        $check(count($ids) === 2, "Capture both $extension occurrences");
        foreach ($ids as $id) {
            $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id)
                SELECT ?,? WHERE NOT EXISTS (SELECT 1 FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL)',
                [$id, $moveKey, $id]);
        }
        $after = $fixture($php ? 48 : 49, $changed, 59, $tail);
        foreach ([
            'added occurrence' => $after.$tail."\n",
            'reversed order' => $fixture(65, $changed, 59, $tail),
            'no intact window' => $fixture(49, $changed, 59, '    '.$tail),
        ] as $reason => $source) {
            file_put_contents($path, $source);
            $plan = $rescan->prepare($scope, $languageEvidence)['plan']['files'][$scope[0]];
            $check(! $plan['moved'] && $plan['preserved'] === $ids, "$extension with $reason must stay under review");
        }

        file_put_contents($path, $after);
        $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$ids[0]]);
        $plan = $rescan->prepare($scope, $languageEvidence)['plan']['files'][$scope[0]];
        $check(! $plan['moved'] && $plan['preserved'] === $ids, "Do not infer an unassigned $extension occurrence");
        $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$ids[0], $moveKey]);
        $request = $rescan->prepare($scope, $languageEvidence);
        $plan = $request['plan']['files'][$scope[0]];
        $check(array_column(array_column($plan['moved'], 'evidence'), 'to') === ($php ? ['49:20', '60:24'] : ['49:12', '60:8'])
            && ! $plan['created'] && ! $plan['removed'], "Resolve the reformatted $extension call using the intact occurrence");
        $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
        $check($q('SELECT count(*) FROM translation_workbench_key_findings WHERE finding_id IN (?,?) AND key_id=? AND valid_to IS NULL',
            [...array_column($result['moved'], 'successor'), $moveKey])->fetchColumn() === 2, "Keep both $extension assignments");
        $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
        $check($repeat['confirmed'] === 2 && ! $repeat['moved'] && ! $repeat['created'] && ! $repeat['removed'],
            "Repeat scan confirms both $extension successors");
    }

    foreach ([
        'echo' => ['{{ '.$expression.' }}', '   {{ '.$expression.' }}'],
        'attribute' => ['<x-notice :text="'.$expression.'" />', ' <x-notice :heading="'.$expression.'" />'],
    ] as $role => [$firstCall, $secondCall]) {
        $scope = ['shifted-keyed-'.$role.'.blade.php'];
        $path = $dir.'/'.$scope[0];
        file_put_contents($path, "<!-- Before first -->\n".$firstCall."\n<!-- Before second -->\n".$secondCall."\n");
        $initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
        $ids = $initial['created'];
        $check(count($ids) === 2, 'The fixture must capture both calls to the same key');
        foreach ($ids as $id) {
            $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id)
                SELECT ?,? WHERE NOT EXISTS (SELECT 1 FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL)',
                [$id, $moveKey, $id]);
        }

        $prefix = str_repeat("<!-- Inserted line -->\n", 500);
        $afterFirst = $prefix."<!-- Updated first -->\n".$firstCall."\n<!-- Updated second -->\n";
        foreach ([
            'different line offsets' => $afterFirst."\n".$secondCall,
            'lost distinct columns' => $afterFirst.$firstCall,
            'added occurrence' => $afterFirst.$secondCall."\n".$firstCall,
        ] as $reason => $after) {
            file_put_contents($path, $after."\n");
            $plan = $rescan->prepare($scope, $languageEvidence)['plan']['files'][$scope[0]];
            $check($plan['moved'] === [] && $plan['preserved'] === $ids, "$role with $reason must stay under review");
        }

        file_put_contents($path, $afterFirst.$secondCall."\n");
        $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$ids[1]]);
        $plan = $rescan->prepare($scope, $languageEvidence)['plan']['files'][$scope[0]];
        $check($plan['moved'] === [] && $plan['preserved'] === $ids, "$role with a missing assignment must stay under review");
        $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$ids[1], $moveKey]);

        $request = $rescan->prepare($scope, $languageEvidence);
        $plan = $request['plan']['files'][$scope[0]];
        $check(array_column($plan['moved'], 'predecessor') === $ids
            && array_column(array_column($plan['moved'], 'evidence'), 'method') === array_fill(0, 2, 'keyed_blade_block_shift')
            && array_column(array_column($plan['moved'], 'evidence'), 'line_offset') === [500, 500]
            && ! $plan['created'] && ! $plan['removed'], "$role calls with the same assigned key must move together");
        $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
        $successors = array_column($result['moved'], 'successor');
        $check($q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id IN (?,?) AND valid_to IS NULL ORDER BY finding_id',
            $successors)->fetchAll(PDO::FETCH_COLUMN) === [$moveKey, $moveKey], 'The moves must carry both key assignments');
        $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
        $check($repeat['confirmed'] === 2 && ! $repeat['created'] && ! $repeat['moved'], 'The unchanged repeat must confirm the new positions');
    }

    $scope = ['moved-reformatted-tooltip.blade.php'];
    $path = $dir.'/'.$scope[0];
    $before = "<x-example\n    :text=\"__(\n        '$keyName',\n    )\"\n/>";
    $after = "<x-example\n        :text=\"__(\n            '$keyName'\n        )\"\n    />";
    file_put_contents($path, $before);
    $initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
    [$id] = $initial['created'];
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$id, $moveKey]);

    file_put_contents($path, "\n".$after."\n".$after);
    $plan = $rescan->prepare($scope, $languageEvidence)['plan']['files'][$scope[0]];
    $check(! $plan['moved'] && ! $plan['created'] && $plan['preserved'] === [$id],
        'Equivalent reformatted calls must stay open when the destination is ambiguous');

    file_put_contents($path, "\n".$after);
    $request = $rescan->prepare($scope, $languageEvidence);
    $plan = $request['plan']['files'][$scope[0]];
    $check(! $plan['created'] && ! $plan['removed'] && array_column($plan['moved'], 'predecessor') === [$id]
        && $plan['moved'][0]['evidence'] === ['method' => 'reformatted_move', 'from' => '2:12', 'to' => '3:16'],
        'A moved tooltip with only indentation and a trailing comma changed must be reconciled in one scan');
    $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
    $check($q('SELECT key_id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL',
        [$result['moved'][0]['successor']])->fetchColumn() === $moveKey, 'The reformatted successor must retain its key assignment');
    $repeat = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope, $languageEvidence), actor: 7);
    $check($repeat['confirmed'] === 1 && ! $repeat['moved'] && ! $repeat['created'] && ! $repeat['removed'],
        'A second scan must only confirm the reformatted successor');

    $scope = ['reordered-blade-labels.blade.php'];
    $path = $dir.'/'.$scope[0];
    $label = "__('Repeated label')";
    $first = "'first' => ".$label;
    $second = "'other' => ".$label;
    $labels = fn ($left, $right) => '<x-example :labels="['."\n    ".$left.",\n    ".$right.",\n".']" />';
    file_put_contents($path, $labels($first, $second));
    $initial = $rescan->apply((string) Str::uuid(), $rescan->prepare($scope), actor: 7);
    [$firstId, $secondId] = $q('SELECT id FROM translation_workbench_findings WHERE captured_scan_id=? ORDER BY source_line',
        [$initial['scan']])->fetchAll(PDO::FETCH_COLUMN);
    $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?), (?,?)',
        [$firstId, $moveKey, $secondId, $moveKey]);

    file_put_contents($path, "\n\n".$labels($first, $first));
    $plan = $rescan->prepare($scope)['plan']['files'][$scope[0]];
    $check($plan['moved'] === [] && $plan['removed'] === [] && $plan['preserved'] === [$firstId, $secondId],
        'Duplicate array keys cannot prove continuity for two identical translation calls');

    file_put_contents($path, $labels($second, $first));
    $request = $rescan->prepare($scope);
    $plan = $request['plan']['files'][$scope[0]];
    $check($plan['confirmed'] === [] && $plan['removed'] === [] && $plan['created'] === []
        && $plan['position_preview'][$firstId]['to'] === '3:16' && $plan['position_preview'][$secondId]['to'] === '2:16',
        'Swapped array entries must follow their keys even if exact calls still occupy both recorded coordinates');
    $result = $rescan->apply((string) Str::uuid(), $request, actor: 7);
    $check(count($result['moved']) === 2 && $q('SELECT count(*) FROM translation_workbench_key_findings l
        JOIN translation_workbench_findings f ON f.id=l.finding_id WHERE l.valid_to IS NULL AND l.key_id=? AND f.captured_scan_id=?',
        [$moveKey, $result['scan']])->fetchColumn() === 2,
        'Saving moves matched by array key must carry both assignments to their successors');

    [$removedId] = $make('decision-removed.php');
    unlink($dir.'/decision-removed.php');
    $plan = $decisions->prepare($removedId, $moveKey);
    $check($plan['can_remove'] && ! $plan['can_move'], 'Missing file decision eligibility');
    file_put_contents($dir.'/decision-removed.php', '<?php // returned');
    $reject(fn () => $decisions->apply((string) Str::uuid(), $removedId, $moveKey, $plan['fingerprint'], 'removed', 7, 'Confirmed removal'), 'changed');
    unlink($dir.'/decision-removed.php');
    $plan = $decisions->prepare($removedId, $moveKey);
    $decisions->apply((string) Str::uuid(), $removedId, $moveKey, $plan['fingerprint'], 'removed', 7, 'Confirmed removal');
    $moveReasons = $editor->workflowReasons('source_position_moved');
    $check(in_array('Checked the surrounding code', $moveReasons, true)
        && ! in_array('Confirmed removal', $moveReasons, true)
        && ! in_array('Verified both captures', $moveReasons, true)
        && $editor->workflowReasons('source_position_removed') === ['Confirmed removal']
        && $editor->workflowReasons('source_position_duplicate') === ['Verified both captures'],
        'Source position reason history must stay scoped to the recorded decision');
    $check($q('SELECT status FROM translation_workbench_findings WHERE id=?', [$removedId])->fetchColumn() === 'obsolete', 'Removal did not archive finding');
    $check((int) $q('SELECT count(*) FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$removedId])->fetchColumn() === 0, 'Removal left current link');
    $check((int) $q('SELECT count(*) FROM translation_workbench_keys WHERE id=?', [$moveKey])->fetchColumn() === 1, 'Removal deleted shared key');
    $check((int) $q("SELECT count(*) FROM translation_workbench_events WHERE event_type='source_removal_confirmed' AND details->>'finding'=?", [(string) $removedId])->fetchColumn() === 1, 'Removal history missing');

    [$commentId, , $commentBytes] = $make('decision-comment.php');
    file_put_contents($dir.'/decision-comment.php', "<?php // __('Save');\n");
    $plan = $decisions->prepare($commentId, $moveKey);
    $reject(fn () => $decisions->apply((string) Str::uuid(), $commentId, $moveKey, $plan['fingerprint'], 'moved', 7, 'Do not accept a comment'), 'active translation call');
    $check($q('SELECT status FROM translation_workbench_findings WHERE id=?', [$commentId])->fetchColumn() === 'active', 'Comment decision changed finding');

    // Batch: compose same-line calls once, preserve other keys, and resume per-file receipts.
    file_put_contents($dir.'/lang/en/ui.php', "<?php return ['button'=>['save'=>'Save'], 'bulk'=>['save'=>'Save']];");
    $batchKey = null;
    $batchIds = [];
    $batchOriginals = [];
    foreach (['bulk-a.php' => "<?php\n__('Save'); __('Save'); __('Save');\n", 'bulk-b.php' => "<?php\n__('Save');\n", 'bulk-noop.php' => "<?php\n__('ui.bulk.save');\n"] as $name => $bytes) {
        file_put_contents($dir.'/'.$name, $bytes);
        $batchOriginals[$name] = $bytes;
        $source = $q('INSERT INTO translation_workbench_source_files(path) VALUES(?) RETURNING id', [$name])->fetchColumn();
        foreach ($scanner->scanSource($name, $bytes) as $index => $item) {
            $capture = (new CopiedSourceCapture)->capture($item, $bytes, hash('sha256', $bytes), []);
            $fid = (int) $q("INSERT INTO translation_workbench_findings(source_file_id,captured_scan_id,source_line,source_column,raw_expression,raw_source_code_literal,raw_literal,suggested_key,provenance) VALUES(?,?,?,?,?,?,?,?,'{}') RETURNING id", [$source, $scan, $capture['source_line'], $capture['source_column'], $capture['raw_expression'], $capture['raw_source_code_literal'], $capture['raw_literal'], $name.'.'.$index])->fetchColumn();
            if ($name === 'bulk-a.php' && $index === 2) {
                $editor->assign($fid, $moveKey, null, 7, 'Independent key');
                $independent = $fid;

                continue;
            }
            $link = $editor->assign($fid, $batchKey ?? 0, null, 7, 'Batch fixture', $batchKey === null ? 'ui.bulk.save' : null);
            $batchKey = $link['key'];
            $batchIds[] = $fid;
        }
    }
    $ctx = $editor->inspect($batchIds[0], 'en');
    $editor->save($batchIds[0], $batchKey, $ctx['finding']['link_id'], 'en', 'Save', null, 7, 'Batch English draft');
    $ctx = $editor->inspect($batchIds[0], 'en');
    $editor->review($ctx['revision']['id'], $ctx['review']['fingerprint'], true, 7, 'Review batch');
    $noopId = array_pop($batchIds);
    $check($editor->remainingSourceGroupIds($batchKey) === $batchIds, 'Already assigned occurrences must be excluded from the selection');
    $db->measureStatements = true;
    $db->preparedStatements = [];
    $batchPreview = $writer->previewBatch($batchKey, $batchIds);
    $db->measureStatements = false;
    $historyQueries = array_filter(array_keys($db->preparedStatements), static fn (string $sql) => str_contains($sql, 'SELECT id,result,completed_at FROM translation_workbench_operations')
        || str_contains($sql, 'SELECT id,event_type,actor_id,reason,occurred_at,details FROM translation_workbench_events')
        || str_contains($sql, 'SELECT p.id,p.state FROM translation_workbench_publication_runs'));
    $check($historyQueries === [], 'Batch preview loaded finding history or publication details');
    $check($batchPreview['ready'] && count($batchPreview['items']) === 3, 'Batch preview lost selected findings');
    $check(count(array_filter($batchPreview['items'], fn ($item) => $item['already_set'])) === 0, 'No-op was selectable');
    $reject(fn () => $writer->previewBatch($batchKey, [$batchIds[0]]), 'key group changed');
    file_put_contents($dir.'/bulk-b.php', "\n".$batchOriginals['bulk-b.php']);
    $reject(fn () => $writer->prepareBatch($batchKey, $batchIds, $batchPreview['fingerprint'], 7, 'Batch reason'), 'changed or is blocked');
    file_put_contents($dir.'/bulk-b.php', $batchOriginals['bulk-b.php']);
    $batchRun = $writer->prepareBatch($batchKey, $batchIds, $batchPreview['fingerprint'], 7, 'Batch reason');
    $check(count($writer->inspect($batchRun)['files']) === 2, 'Must prepare one operation per changed file');
    $check(file_get_contents($dir.'/bulk-a.php') === $batchOriginals['bulk-a.php'], 'Batch preparation wrote source');
    $check($writer->pendingBatchForKey($batchKey) === $batchRun, 'Reopening the group must resume its prepared batch');
    $blockedBatch = $writer->previewBatch($batchKey, $batchIds);
    $check(! $blockedBatch['ready'] && $blockedBatch['blocked'] === 3, 'Open per-file plans not blocking whole group');
    $reject(fn () => $writer->apply($batchRun, 8), 'preparing user');
    $reject(fn () => $writer->apply($batchRun, 7, function ($stage) {
        if ($stage === 'after_file') {
            throw new RuntimeException('Stop between files');
        }
    }), 'Stop between files');
    $check($writer->pendingBatchForKey($batchKey) === $batchRun, 'Partially completed batch must remain resumable');
    $partial = $writer->inspect($batchRun);
    $check($partial['files'][0]['state'] === 'complete' && $partial['files'][1]['state'] === 'pending', 'Partial completion not visible');
    $check(file_get_contents($dir.'/bulk-a.php') === "<?php\n__('ui.bulk.save'); __('ui.bulk.save'); __('Save');\n", 'Combined same-line edits incorrect');
    $independentSuccessor = $q('SELECT id FROM translation_workbench_findings WHERE predecessor_id=?', [$independent])->fetchColumn();
    $check((int) $editor->inspect($independentSuccessor, 'en')['finding']['key_id'] === $moveKey, 'Shifted independent finding lost its own key');
    $reject(fn () => $writer->acknowledgeBatch($batchRun, 7), 'must be completed');
    $resumed = $writer->apply($batchRun, 7);
    $check($writer->pendingBatchForKey($batchKey) === null, 'Completed batch must no longer be offered for resume');
    $check($writer->inspect($batchRun)['state'] === 'complete', 'Batch did not complete on resume');
    $check(file_get_contents($dir.'/bulk-b.php') === "<?php\n__('ui.bulk.save');\n", 'Second file not replaced');
    $check($writer->apply($batchRun, 7) == $resumed, 'Completed batch retry changed receipts');
    $reject(fn () => $writer->acknowledgeBatch($batchRun, 8), 'preparing user');
    $writer->acknowledgeBatch($batchRun, 7);
    $writer->acknowledgeBatch($batchRun, 7);
    $ack = $db->prepare("SELECT actor_id FROM translation_workbench_events WHERE operation_id=? AND event_type='source_replacement_batch_acknowledged'");
    $ack->execute([$batchRun]);
    $check(array_map('intval', $ack->fetchAll(PDO::FETCH_COLUMN)) === [7], 'Record the batch acknowledgement only once');
    $check($q('SELECT status FROM translation_workbench_findings WHERE id=?', [$noopId])->fetchColumn() === 'active', 'Unchanged call must remain active');

    // A receipted successor must preserve approval in both PHP and SQL worklists.
    $revisionId = (int) $ctx['revision']['id'];
    $reviewer = new BaselineRevisionReviewer($db);
    $approvedInList = static fn () => (bool) $q('SELECT 1 FROM ('.ReviewWorklist::APPROVED.') a WHERE revision=?', [$revisionId])->fetchColumn();
    $check($reviewer->approvalIsCurrent($revisionId), 'Source replacement invalidated unchanged revision approval');
    $check($approvedInList(), 'SQL worklist disagrees about successor approval');
    $check($q('SELECT count(*) FROM translation_workbench_reviews WHERE revision_id=?', [$revisionId])->fetchColumn() == 1, 'Approval preservation must not write a new review');
    $successorId = $resumed['successors'][0]['successor'];
    $assertInvalid = static function (callable $change, string $message) use ($db, $check, $reviewer, $revisionId, $approvedInList) {
        $db->beginTransaction();
        try {
            $change();
            $check(! $reviewer->approvalIsCurrent($revisionId), $message.' (PHP)');
            $check(! $approvedInList(), $message.' (SQL)');
        } finally {
            $db->rollBack();
        }
    };
    $assertInvalid(function () use ($db, $q, $successorId) {
        // Simulate missing receipt evidence in the isolated fixture only.
        $db->exec('ALTER TABLE translation_workbench_operations DISABLE TRIGGER USER');
        $q("UPDATE translation_workbench_operations SET kind='unverified' WHERE kind='source_replacement_applied' AND result->'successors' @> ?::jsonb", [json_encode([['successor' => $successorId]])]);
        $db->exec('ALTER TABLE translation_workbench_operations ENABLE TRIGGER USER');
    }, 'Unreceipted successor accepted');
    $assertInvalid(function () use ($q, $successorId, $batchKey) {
        $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$successorId]);
        $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$successorId, $batchKey]);
    }, 'A later reassignment was accepted as the original successor link');
    $assertInvalid(function () use ($q, $successorId, $moveKey) {
        $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$successorId]);
        $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$successorId, $moveKey]);
    }, 'Different key assignment accepted');
    $assertInvalid(fn () => $q("UPDATE translation_workbench_findings SET status='obsolete',retired_at=now() WHERE id=?", [$successorId]), 'Missing active usage accepted');
    $assertInvalid(function () use ($q, $independentSuccessor, $batchKey) {
        $q('UPDATE translation_workbench_key_findings SET valid_to=now() WHERE finding_id=? AND valid_to IS NULL', [$independentSuccessor]);
        $q('INSERT INTO translation_workbench_key_findings(finding_id,key_id) VALUES (?,?)', [$independentSuccessor, $batchKey]);
    }, 'Additional usage accepted without review');
    $assertInvalid(function () use ($editor, $revisionId, $db) {
        $snapshot = RevisionReviewContext::snapshot($db, $revisionId);
        $editor->review($revisionId, $snapshot['fingerprint'], false, 7, 'Withdraw approval');
    }, 'Revoked review accepted');
    $assertInvalid(function () use ($editor, $successorId, $batchKey, $revisionId, $q) {
        $link = (int) $q('SELECT id FROM translation_workbench_key_findings WHERE finding_id=? AND valid_to IS NULL', [$successorId])->fetchColumn();
        $editor->save($successorId, $batchKey, $link, 'en', 'Changed source text', $revisionId, 7, 'New revision');
    }, 'Changed translation revision accepted');
    $assertInvalid(function () use ($q, $batchKey) {
        $q('UPDATE translation_workbench_key_names SET valid_to=now() WHERE key_id=? AND valid_to IS NULL', [$batchKey]);
        $q("INSERT INTO translation_workbench_key_names(key_id,namespace,full_name) VALUES (?,'','ui.bulk.changed')", [$batchKey]);
    }, 'Changed key identity accepted');

    require __DIR__.'/scan-write-batching.php';
    require __DIR__.'/cross-file-relocations.php';
    $groupProfile = require __DIR__.'/source-replacement-groups.php';
    require __DIR__.'/missing-immutable.php';
    // Older confirmation evidence must remain reachable beyond the first scan batch.
    $auditFinding = (int) $q('SELECT min(id) FROM translation_workbench_findings')->fetchColumn();
    $auditPath = 'scan-confirmation-regression.php';
    $auditHash = hash('sha256', 'older verified bytes');
    $oldScan = (string) Str::uuid();
    $q("INSERT INTO translation_workbench_scan_runs VALUES (?,'completed',?::jsonb,now()-interval '1 day')", [$oldScan,
        json_encode(['mode' => 'generation_rescan', 'inventory' => ['hashes' => [$auditPath => $auditHash]]])]);
    $q('INSERT INTO translation_workbench_scan_findings VALUES (?,?)', [$oldScan, $auditFinding]);
    for ($i = 0; $i < 18; $i++) {
        $newScan = (string) Str::uuid();
        $q("INSERT INTO translation_workbench_scan_runs VALUES (?,'completed',?::jsonb,now()+interval '1 day')", [$newScan,
            json_encode(['mode' => 'generation_rescan', 'inventory' => ['hashes' => [$auditPath => hash('sha256', 'other bytes')]]])]);
        $q('INSERT INTO translation_workbench_scan_findings VALUES (?,?)', [$newScan, $auditFinding]);
    }
    $confirmations = new ReflectionMethod(GenerationEditor::class, 'scanConfirmedFindingIds');
    $candidate = ['id' => $auditFinding, 'path' => $auditPath, 'hash' => $auditHash];
    $check(array_map('intval', $confirmations->invoke($editor, [$candidate])) === [$auditFinding], 'Older valid scan confirmation was skipped');
    $peer = (int) $q('SELECT max(id) FROM translation_workbench_findings')->fetchColumn();
    $peerCandidate = ['id' => $peer] + $candidate;
    for ($i = 0; $i < 8; $i++) {
        $recent = (string) Str::uuid();
        $q("INSERT INTO translation_workbench_scan_runs VALUES (?,'completed',?::jsonb,now()+interval '2 days')", [$recent,
            json_encode(['mode' => 'generation_rescan', 'inventory' => ['hashes' => [$auditPath => $auditHash]]])]);
        $q('INSERT INTO translation_workbench_scan_findings VALUES (?,?)', [$recent, $peer]);
    }
    $check($confirmations->invoke($editor, [$candidate]) === [$auditFinding], 'Unrelated recent runs must not hide an older confirmation');
    $check($confirmations->invoke($editor, [$peerCandidate, $candidate]) === [$peer, $auditFinding],
        'Combine recent and historical confirmations without duplicating findings');
    $inScans = new ReflectionMethod(GenerationEditor::class, 'confirmedIdsInScans');
    $otherHash = hash('sha256', 'other bytes');
    $batch = [$newScan, $recent];
    $check($inScans->invoke($editor, [$candidate, ['hash' => $otherHash] + $peerCandidate], $batch) === [],
        'Each finding must match the hash in its own scan even when both scans contain the same path');
    $check($inScans->invoke($editor, [['path' => 'missing/'.$auditPath] + $peerCandidate, ['hash' => $otherHash] + $candidate], $batch) === [$auditFinding],
        'A matching hash under another path must not confirm a finding');
    $q('INSERT INTO translation_workbench_finding_confirmations VALUES (?,1,?,now(),?)
        ON CONFLICT (finding_id) DO UPDATE SET source_sha256=excluded.source_sha256', [$auditFinding, $newScan, hash('sha256', 'other bytes')]);
    $compact = new ReflectionMethod(GenerationEditor::class, 'currentScanConfirmedFindingIds');
    $check($compact->invoke($editor, [$candidate]) === [$auditFinding], 'Reverted files must fall back from compact evidence to older scans');
    $unlinked = ['id' => 0] + $candidate;
    $check($confirmations->invoke($editor, [$peerCandidate, $unlinked]) === [$peer], 'A matching file hash alone cannot confirm a finding');
    $candidate['hash'] = hash('sha256', 'unscanned bytes');
    $check($confirmations->invoke($editor, [$candidate]) === [], 'Changed file was confirmed by a different hash');
    $check($compact->invoke($editor, [$candidate]) === [], 'Neither current nor historical evidence may confirm unscanned bytes');

    // The latest 50 entries span both scan receipts and manual events.
    $scanIds = $q("WITH receipts AS (
        INSERT INTO translation_workbench_operations (id,kind,request_fingerprint,result,completed_at)
        SELECT gen_random_uuid(),'complete_rescan',repeat('a',64),?::jsonb,now()+interval '1 day'+n*interval '1 minute'
        FROM generate_series(1,51) n RETURNING id,completed_at
    ) SELECT id FROM receipts ORDER BY completed_at DESC", [json_encode(['created' => [$fresh]], JSON_THROW_ON_ERROR)])
        ->fetchAll(PDO::FETCH_COLUMN);
    $eventId = $q("INSERT INTO translation_workbench_events(operation_id,event_type,actor_id,reason,details,occurred_at)
        VALUES(?,'source_movement_reconciled',7,'Check combined history',?::jsonb,now()+interval '2 days') RETURNING id",
        [$scanIds[0], json_encode(['finding' => $fresh], JSON_THROW_ON_ERROR)])->fetchColumn();
    $full = $editor->inspect($fresh, 'en');
    $history = $full['history'];
    $check($editor->inspectForEditor($fresh, 'en') === array_replace($full, ['history' => null]),
        'Opening the editor must defer only the history');
    $check($editor->recentHistory($fresh) === $history, 'Deferred and full history must match');
    $check(array_column($history, 'id') === [$eventId, ...array_slice($scanIds, 0, 49)],
        'Finding history must keep the latest 50 entries across both sources in descending order');
    echo json_encode(['checks' => $checks, 'state' => 'passed', 'production_connected' => false, 'group_profile' => $groupProfile, 'evidence_profile' => $evidenceProfile, 'scan_write_profile' => $scanWriteProfile]).PHP_EOL;
} finally {
    if ($started) {
        $runProcess([$bin.'/pg_ctl', '-D', $dir.'/data', '-m', 'immediate', '-w', 'stop']);
    }
}
