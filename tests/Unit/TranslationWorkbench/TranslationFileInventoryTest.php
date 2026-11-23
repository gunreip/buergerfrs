<?php

use Gunreip\TranslationWorkbench\Generation\TranslationFileInventory;
use Tests\TestCase;

uses(TestCase::class);

it('counts active and archived file usage separately without counting an assigned source occurrence twice', function () {
    $root = sys_get_temp_dir().'/tw-file-inventory-'.bin2hex(random_bytes(8));
    mkdir($root.'/en', 0777, true);
    file_put_contents($root.'/en/ui.php', "<?php return ['mixed' => 'Mixed', 'archived' => 'Archived', 'unused' => 'Unused'];");
    config(['cache.default' => 'array']);
    $db = new PDO('sqlite::memory:');
    $db->exec('CREATE TABLE translation_workbench_findings (id INTEGER, status TEXT, raw_source_code_literal TEXT);
        CREATE TABLE translation_workbench_key_findings (finding_id INTEGER, key_id INTEGER, valid_to TEXT);
        CREATE TABLE translation_workbench_key_names (key_id INTEGER, namespace TEXT, full_name TEXT, valid_to TEXT);
        CREATE TABLE translation_workbench_operations (id INTEGER, kind TEXT, result TEXT, completed_at TEXT);');
    $db->exec("INSERT INTO translation_workbench_findings VALUES
        (1,'active','ui.mixed'), (2,'obsolete','ui.mixed'), (3,'obsolete','ui.archived'), (4,'obsolete','Old literal');
        INSERT INTO translation_workbench_key_names VALUES (10,'','ui.mixed',NULL),(11,'','ui.archived',NULL);
        INSERT INTO translation_workbench_key_findings VALUES (1,10,NULL),(2,10,NULL),(4,11,NULL);");
    try {
        $file = (new TranslationFileInventory)->inspect($root, $db)[0];
        $entries = array_column($file['keys'], null, 'key');
        expect($file['error'])->toBeNull()
            ->and($file['used'])->toBe(1)
            ->and($entries['ui.mixed']['findings'])->toBe(1)
            ->and($entries['ui.mixed']['archived_findings'])->toBe(1)
            ->and($entries['ui.archived']['findings'])->toBe(0)
            ->and($entries['ui.archived']['archived_findings'])->toBe(2)
            ->and($entries['ui.unused']['findings'])->toBe(0)
            ->and($entries['ui.unused']['archived_findings'])->toBe(0);
    } finally {
        unlink($root.'/en/ui.php');
        rmdir($root.'/en');
        rmdir($root);
    }
});
