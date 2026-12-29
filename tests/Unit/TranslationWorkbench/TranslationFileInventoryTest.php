<?php

use Gunreip\TranslationWorkbench\Generation\TranslationFileInventory;
use Tests\TestCase;

uses(TestCase::class);

it('counts active and archived file usage separately without counting an assigned source occurrence twice', function () {
    $root = sys_get_temp_dir().'/tw-file-inventory-'.bin2hex(random_bytes(8));
    mkdir($root.'/en', 0777, true);
    file_put_contents($root.'/en/ui.php', "<?php return ['mixed' => 'Mixed', 'archived' => 'Archived', 'unused' => 'Unused'];");
    config(['cache.default' => 'array', 'translation-workbench.allowed_first_translation_key_segments' => ['ui']]);
    $db = new PDO('sqlite::memory:');
    $db->exec('CREATE TABLE translation_workbench_findings (id INTEGER, status TEXT, raw_source_code_literal TEXT);
        CREATE TABLE translation_workbench_key_findings (finding_id INTEGER, key_id INTEGER, valid_to TEXT);
        CREATE TABLE translation_workbench_key_names (key_id INTEGER, namespace TEXT, full_name TEXT, valid_to TEXT);
        CREATE TABLE translation_workbench_operations (id INTEGER, kind TEXT, result TEXT, completed_at TEXT);
        CREATE TABLE translation_workbench_publication_files (run_id TEXT, path TEXT, after_hash TEXT);
        CREATE TABLE translation_workbench_publication_outcomes (run_id TEXT, kind TEXT, occurred_at TEXT);
        CREATE TABLE translation_workbench_publication_runs (id TEXT, plan TEXT);');
    $db->exec("INSERT INTO translation_workbench_findings VALUES
        (1,'active','ui.mixed'), (2,'obsolete','ui.mixed'), (3,'obsolete','ui.archived'), (4,'obsolete','Old literal');
        INSERT INTO translation_workbench_key_names VALUES (10,'','ui.mixed',NULL),(11,'','ui.archived',NULL);
        INSERT INTO translation_workbench_key_findings VALUES (1,10,NULL),(2,10,NULL),(4,11,NULL);");
    try {
        $inventory = new TranslationFileInventory;
        $file = $inventory->inspect($root, $db)[0];
        expect($inventory->statusCounts($root, $db))->toBe(['allowed' => 1, 'warning' => 0, 'discrepancy' => 1]);
        $entries = array_column($file['keys'], null, 'key');
        expect($file['error'])->toBeNull()
            ->and($file['used'])->toBe(1)
            ->and($entries['ui.mixed']['findings'])->toBe(1)
            ->and($entries['ui.mixed']['archived_findings'])->toBe(1)
            ->and($entries['ui.archived']['findings'])->toBe(0)
            ->and($entries['ui.archived']['archived_findings'])->toBe(2)
            ->and($entries['ui.unused']['findings'])->toBe(0)
            ->and($entries['ui.unused']['archived_findings'])->toBe(0);

        $filePath = $root.'/en/ui.php';
        $receipt = $db->prepare('INSERT INTO translation_workbench_operations VALUES (?,?,?,?)');
        $record = ['directory' => realpath($root), 'path' => 'en/ui.php'];
        $receipt->execute([1, 'language_entries_removed', json_encode($record + ['after_sha256' => hash_file('sha256', $filePath)]), '2026-01-01']);
        expect($inventory->inspect($root, $db)[0]['synchronized'])->toBeFalse();

        file_put_contents($filePath, "<?php return ['mixed' => 'Mixed'];");
        expect($inventory->inspect($root, $db)[0]['synchronized'])->toBeFalse();
        expect($inventory->statusCounts($root, $db))->toBe(['allowed' => 1, 'warning' => 0, 'discrepancy' => 0]);
        $cleaned = hash_file('sha256', $filePath);
        $receipt->execute([2, 'language_entries_removed', json_encode($record + ['after_sha256' => $cleaned]), '2026-01-02']);
        expect($inventory->inspect($root, $db)[0]['synchronized'])->toBeTrue();

        file_put_contents($filePath, "<?php\n\nreturn ['mixed' => 'Mixed'];");
        $receipt->execute([3, 'language_file_sorted', json_encode($record + [
            'before_sha256' => $cleaned, 'sha256' => hash_file('sha256', $filePath),
        ]), '2026-01-03']);
        expect($inventory->inspect($root, $db)[0]['synchronized'])->toBeTrue();

        file_put_contents($filePath, "<?php return ['mixed' => 'Edited'];");
        $edited = hash_file('sha256', $filePath);
        $receipt->execute([4, 'language_file_sorted', json_encode($record + [
            'before_sha256' => $edited, 'sha256' => $edited,
        ]), '2026-01-04']);
        expect($inventory->inspect($root, $db)[0])->toMatchArray(['used' => 1, 'synchronized' => false]);

        file_put_contents($filePath, '<?php return ');
        expect($inventory->statusCounts($root, $db))->toBe(['allowed' => 0, 'warning' => 1, 'discrepancy' => 0]);
    } finally {
        unlink($root.'/en/ui.php');
        rmdir($root.'/en');
        rmdir($root);
    }
});

it('checks active literals and current namespaced assignments for each file', function () {
    $root = sys_get_temp_dir().'/tw-file-inventory-'.bin2hex(random_bytes(8));
    mkdir($root.'/vendor/shop/en', 0700, true);
    $path = $root.'/vendor/shop/en/ui.php';
    config(['cache.default' => 'array']);
    $db = new PDO('sqlite::memory:');
    $db->exec("CREATE TABLE translation_workbench_findings (id INTEGER, status TEXT, raw_source_code_literal TEXT);
        CREATE TABLE translation_workbench_key_findings (finding_id INTEGER, key_id INTEGER, valid_to TEXT);
        CREATE TABLE translation_workbench_key_names (key_id INTEGER, namespace TEXT, full_name TEXT, valid_to TEXT);
        INSERT INTO translation_workbench_findings VALUES
            (1,'active','shop::ui.literal'), (2,'active',NULL), (3,'obsolete','shop::ui.archived'), (4,'active','ui.other');
        INSERT INTO translation_workbench_key_names VALUES
            (10,'shop','ui.linked',NULL), (10,'shop','ui.renamed','2026-01-01'),
            (11,'shop','ui.expired',NULL), (12,'shop','ui.obsolete',NULL);
        INSERT INTO translation_workbench_key_findings VALUES
            (1,10,NULL), (2,10,NULL), (2,11,'2026-01-01'), (3,12,NULL);");

    try {
        $inventory = new TranslationFileInventory;
        file_put_contents($path, "<?php return ['literal' => 'Literal', 'linked' => 'Linked'];");
        expect($inventory->statusCounts($root, $db)['discrepancy'])->toBe(0);

        foreach (['renamed', 'expired', 'archived', 'obsolete', 'other'] as $key) {
            file_put_contents($path, "<?php return ['{$key}' => 'Missing'];");
            expect($inventory->statusCounts($root, $db)['discrepancy'])->toBe(1);
        }
    } finally {
        unlink($path);
        rmdir($root.'/vendor/shop/en');
        rmdir($root.'/vendor/shop');
        rmdir($root.'/vendor');
        rmdir($root);
    }
});
