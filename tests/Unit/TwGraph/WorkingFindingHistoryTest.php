<?php

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Livewire\TwGraphWorkingFindingHistory;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

it('opens and pages a read-only graph for the selected working finding and locale', function () {
    app()->setLocale('en');
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->twice();
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);

    $editor = Mockery::mock(GenerationEditor::class);
    app()->instance(GenerationEditor::class, $editor);
    foreach ([1 => 'First <script>alert(1)</script>', 2 => 'Older draft'] as $page => $value) {
        $paginator = new LengthAwarePaginator([[
            'scope' => 'translation', 'event_type' => 'value_changed', 'event_id' => '7',
            'occurred_at' => '2026-12-08 10:00:00+00', 'revision_id' => 11, 'value' => $value, 'reason' => null,
        ]], 21, 20, $page, ['pageName' => 'workingHistoryPage']);
        $editor->shouldReceive('workingFindingHistory')->once()->with(38329, 'de', $page)->andReturn([
            'finding' => ['id' => 38329, 'key_id' => 1868, 'name' => 'ui.button.save',
                'path' => 'example.blade.php', 'source_line' => 5, 'source_column' => 2, 'active_usages' => 2,
                'status' => $page === 1 ? 'active' : 'obsolete'],
            'sourceLiteral' => "Save the <document>\non this page",
            'targetLiteral' => $page === 1 ? 'Dokument speichern' : null,
            'events' => $paginator,
            'baselines' => [],
        ]);
    }

    Livewire::test(TwGraphWorkingFindingHistory::class, ['finding' => '38329', 'locale' => 'de'])
        ->assertSee('Selected finding #38329')
        ->assertSeeInOrder(['Finding ID:', '#38329', 'Translation key ID:', '#1868', 'Translation Key:', 'ui.button.save'])
        ->assertSeeInOrder(['Source literal:', 'Save the <document>', 'Target literal:', 'Dokument speichern'])
        ->assertSeeInOrder(['Source literal:', 'data-country="GB"', 'alt="en"', 'Save the &lt;document&gt;',
            'Target literal:', 'data-country="DE"', 'alt="de"', 'Dokument speichern'], false)
        ->assertSeeHtml("<span class=\"whitespace-pre-wrap\">Save the &lt;document&gt;\non this page</span>")
        ->assertSeeHtml('<span class="whitespace-pre-wrap">Dokument speichern</span>')
        ->assertSeeHtml('aria-label="Open source in VS Code at 5:2"')
        ->assertSee('Target language de')
        ->assertSee('This key is shared by 2 active findings')
        ->assertSee('Translation draft saved')
        ->assertSeeHtml('working-history.event-1')
        ->assertSee('First <script>alert(1)</script>')->assertDontSeeHtml('<script>alert(1)</script>')
        ->call('setPage', 2, 'workingHistoryPage')->assertSee('Older draft')
        ->assertSee('Missing translation')->assertDontSeeHtml('aria-label="Open source in VS Code at 5:2"');
});
