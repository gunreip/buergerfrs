<?php

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Livewire\LanguageFileArchive;
use Gunreip\TranslationWorkbench\Support\WorkbenchUserSummary;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

it('opens verified receipts read only and reports missing, changed and unlinked archive files', function () {
    app()->setLocale('en');
    $root = sys_get_temp_dir().'/tw-archive-'.Str::uuid();
    File::ensureDirectoryExists($root.'/.removed');
    File::ensureDirectoryExists($root.'/de');
    $db = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('CREATE TABLE translation_workbench_operations (id TEXT, kind TEXT, completed_at TEXT, result TEXT)');
    $editor = new GenerationEditor($db, $root, $root);
    app()->instance(GenerationEditor::class, $editor);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->atLeast()->once();
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $users = Mockery::mock(WorkbenchUserSummary::class);
    $users->shouldReceive('find')->with(7)->andReturn(['name' => 'Archive Editor']);
    app()->instance(WorkbenchUserSummary::class, $users);

    $before = "<?php return ['obsolete' => '<old>', 'changed' => '0', 'kept' => 'Unchanged'];";
    $active = "<?php return ['changed' => '', 'kept' => 'Unchanged', 'added' => 'New'];";
    $save = $db->prepare('INSERT INTO translation_workbench_operations VALUES (?,?,?,?)');
    $id = (string) Str::uuid();
    try {
        file_put_contents($root.'/de/ui.php', $active);
        file_put_contents($root.'/.removed/orphan.bak', 'Unlinked archive');
        foreach (['verified' => $id, 'missing' => (string) Str::uuid(), 'mismatch' => (string) Str::uuid()] as $state => $operation) {
            $archive = '.removed/.workbench-removed-'.$operation.'.bak';
            $save->execute([$operation, 'language_entries_removed', '2026-12-09 07:15:00+00', json_encode([
                'directory' => realpath($root), 'path' => 'de/ui.php', 'archive' => $archive, 'sha256' => hash('sha256', $before),
                'actor' => 7, 'reason' => 'Review completed', 'entries' => [['key' => 'ui.obsolete', 'value' => '<old>']],
            ], JSON_THROW_ON_ERROR)]);
            if ($state !== 'missing') {
                file_put_contents($root.'/'.$archive, $state === 'verified' ? $before : 'Modified bytes');
            }
        }

        Livewire::test(LanguageFileArchive::class)
            ->assertSee('Archive Editor')
            ->assertSee('Review completed')
            ->assertSee('Checksum verified')
            ->assertSee('Archive file missing')
            ->assertSee('Archive checksum mismatch')
            ->assertSee('No Workbench record')
            ->assertDontSee('<old>')
            ->call('openDetails', '../orphan.bak', 'snapshot')->assertSet('detailsOpen', false)
            ->call('openDetails', $id, 'removed')->assertSee('ui.obsolete')->assertSee('<old>')->assertDontSee('Unchanged')
            ->set('detailMode', 'snapshot')->assertSee($before)
            ->set('detailMode', 'comparison')->assertSee('ui.changed')->assertSee('ui.added')
            ->assertSee('Intentionally empty translation')->assertDontSee('Unchanged');

        $archive = $editor->languageFileArchive();
        $record = $archive->records()[$id];
        expect($archive->detail($record, 'comparison')['rows'])->toBe([
            ['key' => 'ui.added', 'value' => null, 'current' => 'New'],
            ['key' => 'ui.changed', 'value' => '0', 'current' => ''],
            ['key' => 'ui.obsolete', 'value' => '<old>', 'current' => null],
        ]);
        expect($archive->status(array_replace($record, ['archive' => '../ui.php'])))->toBe('unavailable')
            ->and(file_get_contents($root.'/de/ui.php'))->toBe($active)
            ->and(file_get_contents($root.'/'.$record['archive']))->toBe($before);
    } finally {
        File::deleteDirectory($root);
    }
});
