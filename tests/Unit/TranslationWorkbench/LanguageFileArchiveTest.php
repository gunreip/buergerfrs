<?php

use Dom\HTMLDocument;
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
    $users->shouldReceive('find')->with(7)->andReturn(['name' => 'Archive Editor', 'avatar_url' => '/storage/avatars/editor.jpg']);
    app()->instance(WorkbenchUserSummary::class, $users);

    $before = "<?php\n\n// Archived values\nreturn ['obsolete' => '<old>', 'changed' => '0', 'kept' => 'Unchanged'];\n";
    $active = "<?php return ['changed' => '', 'kept' => 'Unchanged', 'added' => 'New'];";
    $save = $db->prepare('INSERT INTO translation_workbench_operations VALUES (?,?,?,?)');
    $id = (string) Str::uuid();
    try {
        file_put_contents($root.'/de/ui.php', $active);
        file_put_contents($root.'/.removed/orphan.bak', 'Unlinked archive');
        $operations = ['verified' => $id, 'missing' => (string) Str::uuid(), 'mismatch' => (string) Str::uuid()];
        foreach ($operations as $state => $operation) {
            $archive = '.removed/.workbench-removed-'.$operation.'.bak';
            $save->execute([$operation, 'language_entries_removed', '2026-12-09 07:15:00+00', json_encode([
                'directory' => realpath($root), 'path' => 'de/ui.php', 'archive' => $archive, 'sha256' => hash('sha256', $before),
                'actor' => 7, 'reason' => 'Review completed', 'entries' => [['key' => 'ui.obsolete', 'value' => '<old>']],
            ], JSON_THROW_ON_ERROR)]);
            if ($state !== 'missing') {
                file_put_contents($root.'/'.$archive, $state === 'verified' ? $before : 'Modified bytes');
            }
        }

        $panel = Livewire::test(LanguageFileArchive::class)
            ->assertSee('The archive lists removed language files and translation keys.')
            ->assertSeeHtml('wire:click="sortBy(\'path\')"')
            ->assertSee('The locale of the original language file.')
            ->assertSee('Archive Editor')
            ->assertSeeHtml('data-country="DE"')
            ->assertSeeHtml('src="/storage/avatars/editor.jpg"')
            ->assertSee('Review completed')
            ->assertSee('Checksum verified')
            ->assertSee('Archive file missing')
            ->assertSee('Archive checksum mismatch')
            ->assertSee('No Workbench record')
            ->assertDontSee('<old>');
        $dom = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('button[wire\\:click^="openDetails("]');
        $actions = collect($buttons)->map(fn ($button) => $button->getAttribute('wire:click'))->all();
        expect($actions)->toEqualCanonicalizing(array_map(fn ($operation) => "openDetails('$operation', 'removed')", array_values($operations)));

        $editorOption = $dom->querySelector('ui-option[value="7"] img');
        expect($editorOption?->getAttribute('src'))->toBe('/storage/avatars/editor.jpg');

        $assertModes = function (string $active) use ($panel) {
            $dom = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);
            $buttons = $dom->querySelectorAll('button[wire\\:click^="$set(\'detailMode\'"]');
            expect($buttons->length)->toBe(3);
            foreach (['removed', 'snapshot', 'comparison'] as $index => $mode) {
                $button = $buttons->item($index);
                expect($button->getAttribute('wire:click'))->toBe("\$set('detailMode', '$mode')")
                    ->and($button->getAttribute('aria-pressed'))->toBe($mode === $active ? 'true' : 'false');
            }
        };

        $panel
            ->call('openDetails', '../orphan.bak', 'snapshot')->assertSet('detailsOpen', false)
            ->call('openDetails', $id, 'removed')->assertSee('ui.obsolete')->assertSee('<old>')->assertDontSee('Unchanged');
        $assertModes('removed');

        $panel->set('detailMode', 'snapshot');
        $assertModes('snapshot');

        $dom = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);
        $codeBox = $dom->querySelector('[role="region"][aria-label="Complete archived file"]');
        $code = $codeBox?->querySelector('pre code');
        $lineNumbers = [];
        foreach ($codeBox?->querySelectorAll('[aria-hidden="true"] [data-line-number]') ?? [] as $lineNumber) {
            $lineNumbers[] = $lineNumber->getAttribute('data-line-number');
        }

        expect($code?->textContent)->toBe($before)
            ->and($code?->querySelector('span.tw-graph-code-source-comment')?->textContent)->toBe('// Archived values')
            ->and($code?->querySelector('old'))->toBeNull()
            ->and($lineNumbers)->toBe(['1', '2', '3', '4']);

        $panel->set('detailMode', 'comparison')->assertSee('ui.changed')->assertSee('ui.added')
            ->assertSee('Intentionally empty translation')->assertDontSee('Unchanged');

        $assertModes('comparison');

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

it('sorts the entire archive before pagination and keeps records without metadata last', function () {
    $root = sys_get_temp_dir().'/tw-archive-sort-'.Str::uuid();
    File::ensureDirectoryExists($root.'/.removed');
    $db = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('CREATE TABLE translation_workbench_operations (id TEXT, kind TEXT, completed_at TEXT, result TEXT)');
    app()->instance(GenerationEditor::class, new GenerationEditor($db, $root, $root));
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize');
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $users = Mockery::mock(WorkbenchUserSummary::class);
    $users->shouldReceive('find')->with(7)->andReturn(['name' => 'Zed']);
    $users->shouldReceive('find')->with(8)->andReturn(['name' => 'Anna']);
    app()->instance(WorkbenchUserSummary::class, $users);

    try {
        file_put_contents($root.'/.removed/orphan.bak', 'Unlinked archive');
        $save = $db->prepare('INSERT INTO translation_workbench_operations VALUES (?,?,?,?)');
        for ($day = 1; $day <= 27; $day++) {
            $id = (string) Str::uuid();
            $locale = match ($day) {
                1 => 'de',
                27 => 'en-gb',
                default => 'en',
            };
            $save->execute([$id, 'language_file_removed', sprintf('2026-12-%02d 07:15:00+00', $day), json_encode([
                'directory' => realpath($root),
                'path' => $locale.'/group'.$day.'.php',
                'archive' => '.removed/.workbench-removed-'.$id.'.bak',
                'actor' => $day === 1 ? 8 : 7,
                'reason' => $day === 1 ? 'Retired after audit' : 'Routine cleanup',
            ], JSON_THROW_ON_ERROR)]);
        }

        $panel = Livewire::test(LanguageFileArchive::class);
        $dom = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('button[wire\\:click^="openDetails("]');
        expect($buttons->length)->toBe(25)
            ->and($buttons->item(0)->getAttribute('wire:click'))->toBe("openDetails('$id', 'snapshot')");

        $panel
            ->assertViewHas('rows', fn ($rows) => $rows->getCollection()->first()['path'] === 'en-gb/group27.php')
            ->call('setPage', 2, 'languageArchivePage')
            ->call('sortBy', 'actor')->assertSet('paginators.languageArchivePage', 1)
            ->assertViewHas('rows', fn ($rows) => $rows->getCollection()->first()['actorName'] === 'Anna')
            ->call('sortBy', 'actor')
            ->assertSet('sortDirection', 'desc')
            ->assertViewHas('rows', fn ($rows) => $rows->getCollection()->first()['actorName'] === 'Zed')
            ->call('setPage', 2, 'languageArchivePage')
            ->assertViewHas('rows', fn ($rows) => collect($rows->items())->last()['id'] === null)
            ->call('sortBy', 'path')
            ->assertViewHas('rows', fn ($rows) => $rows->getCollection()->pluck('path')->slice(2, 3)->values()->all()
                === ['en-gb/group27.php', 'en/group2.php', 'en/group3.php'])
            ->call('sortBy', 'locale')
            ->assertViewHas('rows', fn ($rows) => $rows->getCollection()->first()['locale'] === 'de')
            ->call('sortBy', 'completed_at')->call('sortBy', 'completed_at')
            ->assertViewHas('rows', fn ($rows) => $rows->getCollection()->first()['path'] === 'de/group1.php')
            ->call('sortBy', 'unknown')->assertSet('sortColumn', 'completed_at')
            ->assertSeeHtml('wire:model.live.debounce.300ms="search"')
            ->assertSeeHtml('wire:model.live="perPage"')
            ->call('setPage', 2, 'languageArchivePage')
            ->set('search', '  RETIRED  ')->assertSet('paginators.languageArchivePage', 1)
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 1 && $rows->getCollection()->first()['path'] === 'de/group1.php')
            ->assertSeeHtml('<mark class="highlight">Retired</mark>')
            ->set('search', 'anna')->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->set('search', 'group27.php')->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->set('search', 'de')->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->set('search', 'missing archive term')->assertSee('No archive records match your search.')
            ->set('search', '')->assertViewHas('rows', fn ($rows) => $rows->total() === 28)
            ->call('setPage', 2, 'languageArchivePage')
            ->set('perPage', '10')->assertSet('paginators.languageArchivePage', 1)
            ->assertViewHas('rows', fn ($rows) => $rows->count() === 10 && $rows->lastPage() === 3)
            ->set('perPage', 0)->assertSet('perPage', 25)
            ->assertSeeHtml('wire:model.live="filterLanguage"')
            ->assertDontSeeHtml('wire:model.live="filterLocale"')
            ->assertViewHas('languageOptions', ['de', 'en'])
            ->assertSeeHtml('wire:model.live="filterActor"')
            ->call('setPage', 2, 'languageArchivePage')
            ->set('filterLanguage', 'en')->assertSet('paginators.languageArchivePage', 1)
            ->assertSeeHtml('wire:model.live="filterLocale"')
            ->assertViewHas('localeOptions', fn ($locales) => $locales === ['en', 'en-gb'])
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 26)
            ->set('filterLocale', 'en-gb')->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->set('filterLocale', 'en')->assertSet('paginators.languageArchivePage', 1)
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 25)
            ->set('filterActor', '8')->assertSee('No archive records match your filters.')
            ->assertViewHas('editorOptions', fn ($editors) => array_column($editors, 'name') === ['Anna', 'Zed'])
            ->set('filterLanguage', 'de')->assertSet('filterLocale', '')
            ->assertViewHas('localeOptions', fn ($locales) => $locales === ['de'])
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->set('search', 'routine')->assertViewHas('rows', fn ($rows) => $rows->total() === 0)
            ->set('search', 'audit')->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->set('filterLanguage', '')->set('filterActor', '')->set('search', '')
            ->call('setPage', 2, 'languageArchivePage')
            ->set('filterActor', '7')->assertSet('paginators.languageArchivePage', 1)
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 26);
    } finally {
        File::deleteDirectory($root);
    }
});
