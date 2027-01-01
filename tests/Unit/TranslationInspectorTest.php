<?php

use App\Livewire\TranslationInspector;
use App\Models\User;
use App\Settings\AppGeneralSettings;
use App\Support\TranslationInspectorBlade;
use Dom\HTMLDocument;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbench;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    (require database_path('migrations/2026_04_30_072803_create_activity_log_table.php'))->up();
    (require database_path('migrations/2022_12_14_083707_create_settings_table.php'))->up();
    foreach (glob(database_path('settings/*app_general_settings.php')) as $migration) {
        (require $migration)->up();
    }

    config(['app.env' => 'local']);
    $this->actingAs((new User)->forceFill(['id' => 7]));
    $this->access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $this->access->shouldReceive('authorize')->byDefault();
    app()->instance(TranslationWorkbenchEditorAccess::class, $this->access);
});

it('records only changes to the global inspector mode without its session identifier', function () {
    $settings = Livewire::test(TranslationInspector::class, ['placement' => 'settings']);
    $settings->call('setEnabled', true)->call('setEnabled', true);
    $identifier = app(AppGeneralSettings::class)->translationInspectorMode;
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);
    $settings->call('setEnabled', false);

    $events = DB::table('activity_log')->where('event', 'admin.settings.translation_inspector_mode.changed')->orderBy('id')->get();
    expect($events)->toHaveCount(2);
    foreach ($events as $index => $event) {
        $properties = json_decode($event->properties, true, flags: JSON_THROW_ON_ERROR);
        expect($event->causer_id)->toBe(7)
            ->and($properties['before']['enabled'])->toBe($index === 1)
            ->and($properties['after']['enabled'])->toBe($index === 0)
            ->and($event->properties)->not->toContain($identifier);
    }
});

it('keeps the personal inspector active across mounts and allows stopping from the layout', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])
        ->assertDontSee('Translation Inspector')->call('setEnabled', true)->assertForbidden();

    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])
        ->assertSee('Translation Inspector mode OFF')->call('setEnabled', true)
        ->assertDispatched('translation-inspector-changed');

    Livewire::test('translation-inspector', ['placement' => 'workbench'])
        ->assertViewHas('enabled', false)->call('setEnabled', true)->assertViewHas('enabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->assertViewHas('enabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'floating'])
        ->assertSee('Turn off Translation Inspector')
        ->assertSee('data-modal="translation-inspector"', false)
        ->assertSee('data-flux-modal-close', false)
        ->assertSee('Single key')->assertSee('Shared key')
        ->assertSee('data-inspector-finding', false)->assertDontSee('target="_blank"', false)
        ->call('setEnabled', false)->assertViewHas('visible', false);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])
        ->assertViewHas('visible', true)->assertViewHas('enabled', false);
});

it('invalidates earlier sessions across global deactivation and reactivation', function () {
    $settings = Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);
    $grant = session('translation-inspector.active');
    expect($grant)->toBeArray();

    $settings->call('setEnabled', false);
    expect(session()->has('translation-inspector.active'))->toBeFalse();
    $settings->call('setEnabled', true);
    session()->put('translation-inspector.active', $grant);
    Livewire::test(TranslationInspector::class, ['placement' => 'floating'])->assertViewHas('visible', false);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->assertViewHas('enabled', false);
});

it('restricts the global setting to local administrators', function (string $case) {
    match ($case) {
        'production' => config(['app.env' => 'production']),
        'guest' => auth()->forgetUser(),
        'denied' => $this->access->shouldReceive('authorize')->andThrow(AuthorizationException::class),
    };

    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])
        ->assertViewHas('visible', false)->call('setEnabled', true)->assertForbidden();
    expect(app(AppGeneralSettings::class)->translationInspectorMode)->toBe('');
})->with(['production', 'guest', 'denied']);

it('does not transfer activation to another user or allow activation from the floating control', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);
    $this->actingAs((new User)->forceFill(['id' => 8]));
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->assertViewHas('enabled', false);
    Livewire::test(TranslationInspector::class, ['placement' => 'floating'])
        ->assertViewHas('visible', false)->call('setEnabled', true)->assertForbidden();
});

it('identifies identical rendered labels by the original Blade key and escapes replacements', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);

    Lang::addLines(['demo.first' => 'Save', 'demo.second' => 'Save', 'demo.name' => 'Hi :name'], app()->getLocale());
    $template = <<<'BLADE'
<button>{{ __('demo.first') }}</button>
<flux:button>{{ trans("demo.second") }}</flux:button>
<p>{{ __('demo.name', ['name' => '<img>']) }}</p>
BLADE;
    $html = Blade::render(TranslationInspectorBlade::prepare($template));
    expect($html)->toContain('data-inspector-key="demo.first">Save</span>')
        ->toContain('data-inspector-key="demo.second">Save</span>')
        ->toContain('data-inspector-key="demo.name">Hi &lt;img&gt;</span>');
});

it('leaves attributes, raw text and dynamic expressions alone', function () {
    $template = <<<'BLADE'
<div title="{{ __('demo.title') }}">Save</div>
<script>let text = "<b>{{ __('demo.script') }}</b>";</script>
<textarea>{{ __('demo.body') }}</textarea>
<p>{{ __($key) }}</p>
<p>{{ __('demo.first', []) . __('demo.second', []) }}</p>
@verbatim<div>{{ __('demo.verbatim') }}</div>@endverbatim
BLADE;
    expect(TranslationInspectorBlade::prepare($template))->toBe($template);
});

it('keeps the normal escaped output with the inspector off', function () {
    $template = "<span>{{ __('demo.off') }}</span>";
    expect(Blade::render(TranslationInspectorBlade::prepare($template)))
        ->toBe('<span>demo.off</span>');
});

it('locates both buttons in the actual scan actions view', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);
    $file = 'packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/shared/scan-actions.blade.php';
    $blade = file_get_contents(base_path($file));
    $lastScan = str_contains($blade, "{{ __('translation-workbench.scan.open_last_scan')") ? 'translation-workbench.scan.open_last_scan' : 'Open last scan';
    $html = Blade::render(TranslationInspectorBlade::prepare($blade, base_path($file)), [
        'scanRequirement' => ['last_scan_id' => 1],
        'lastScanExpires' => null,
        'automaticWorkflowFollowUpRunning' => false,
    ]);
    foreach (["__('$lastScan')", "__('translation-workbench.buttons.run_new_scan')"] as $call) {
        $offset = strpos($blade, '{{ '.$call) + 3;
        $line = substr_count(substr($blade, 0, $offset), "\n") + 1;
        $column = $offset - strrpos(substr($blade, 0, $offset), "\n");
        expect($html)->toContain('data-inspector-source="'.$file.':'.$line.':'.$column.'"')
            ->toContain(base_path($file).':'.$line.':'.$column.'"');
    }
    expect(Blade::render(TranslationInspectorBlade::prepare("<span>{{ __('Open last scan') }}</span>")))
        ->toContain('data-inspector-key="">Open last scan</span>');
    expect($html)
        ->toContain('data-flux-tooltip')->not->toContain('x-bind:title');
});

it('distinguishes repeated keys by their exact position even after non-ASCII text', function () {
    $template = <<<'BLADE'
<p>{{ __('demo.repeat') }}</p>
Ä<b>{{ __('demo.repeat') }}</b>
BLADE;
    $compiled = TranslationInspectorBlade::prepare($template);
    expect($compiled)->toContain("__('demo.repeat'), NULL, 1, 7, 7,")
        ->toContain("__('demo.repeat'), NULL, 2, 8, 9,");
});

it('matches the shared candidates label to the exact active scanner occurrence and opens the editor', function (string $view) {
    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);
    $file = "packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/{$view}.blade.php";
    $blade = file_get_contents(base_path($file));
    $prepared = TranslationInspectorBlade::prepare($blade, base_path($file));
    if ($view === 'tabs/findings/actions') {
        $key = 'translation-workbench.candidates.automatic_workflow_shared_candidates';
        $html = Blade::render($prepared, [
            'status' => 'shared_candidates',
            'scanRequirement' => ['last_scan_id' => 1],
            'lastScanExpires' => null,
            'automaticWorkflowFollowUpRunning' => false,
        ]);
        expect(substr_count($html, 'wire:click="openLinkedCandidates"'))->toBe(1);
    } else {
        preg_match("~:label=\"__\('([^']+)'\)\"~", $blade, $label);
        $key = $label[1];
        preg_match('~<x-translation-workbench::ui.common.tooltip-label.*?/>~s', $prepared, $component);
        $html = Blade::render($component[0]);
    }
    $item = app(TranslationWorkbenchScanner::class)->scanSource($file, $blade)
        ->firstWhere('rawExpression', "__('$key')");
    $hash = hash('sha256', $item->rawExpression);
    expect($html)->toContain('data-inspector-source="'.$file.':'.$item->sourceLine.':'.$item->sourceColumn.'"')
        ->toContain('data-inspector-hash="'.$hash.'"')
        ->toContain('data-inspector-key="'.$key.'"');

    $db = new PDO('sqlite::memory:');
    $db->exec('CREATE TABLE translation_workbench_source_files (id INTEGER, path TEXT)');
    $db->exec('CREATE TABLE translation_workbench_findings (id INTEGER, source_file_id INTEGER, source_line INTEGER, source_column INTEGER, raw_expression TEXT, status TEXT)');
    $db->prepare('INSERT INTO translation_workbench_source_files VALUES (1, ?)')->execute([$file]);
    $db->exec('CREATE TABLE translation_workbench_key_findings (finding_id INTEGER, key_id INTEGER, valid_to TEXT)');
    $db->exec('CREATE TABLE translation_workbench_key_names (key_id INTEGER, namespace TEXT, full_name TEXT, valid_to TEXT)');
    $db->prepare("INSERT INTO translation_workbench_key_names VALUES (1742, '', ?, NULL)")->execute([$key]);
    $insert = $db->prepare('INSERT INTO translation_workbench_findings VALUES (?, 1, ?, ?, ?, ?)');
    foreach ([[11, 0, 'active'], [12, 1, 'active'], [13, 0, 'obsolete']] as [$id, $delta, $status]) {
        $insert->execute([$id, $item->sourceLine + $delta, $item->sourceColumn, $item->rawExpression, $status]);
    }
    $editor = Mockery::mock(GenerationEditor::class, [$db])->makePartial();
    $editor->shouldReceive('changeReasons', 'assignmentReasons', 'savedLanguageVariants')->andReturn([]);
    $editor->shouldReceive('inspectForEditor')->once()->with(11, 'de')->andReturn([
        'finding' => ['key_id' => 1742, 'full_name' => $key],
    ]);
    app()->instance(GenerationEditor::class, $editor);
    $this->mock(TranslationWorkbenchEditorLocales::class)->shouldReceive('resolve')->andReturn(['active' => 'de', 'sub' => []]);
    $inspector = new TranslationInspector;
    $inspector->placement = 'floating';
    $args = [$file, $item->sourceLine, $item->sourceColumn, $hash];
    expect($inspector->lookupFinding(...$args)['assignment'])->toBeNull();
    $db->exec("INSERT INTO translation_workbench_key_findings VALUES (11,1742,NULL),(12,1742,'past'),(13,1742,NULL)");
    expect($inspector->lookupFinding(...$args)['assignment'])->toBe(['id' => 1742, 'name' => $key, 'count' => 1]);
    $db->exec('INSERT INTO translation_workbench_key_findings VALUES (12,1742,NULL)');
    $result = $inspector->lookupFinding(...$args);
    expect($result['assignment']['count'])->toBe(2);
    expect($result['id'])->toBe(11);
    app()->instance('request', Request::create($result['url']));
    $workbench = new TranslationWorkbench;
    $workbench->mount();
    expect($workbench->editorOpen)->toBeTrue()->and($workbench->assignmentKey)->toBe($key);
    expect($workbench->selected)->toBe(11)->and($workbench->findingId)->toBe('11');
    expect(\Livewire\store($workbench)->get('js'))->toContain([
        'expression' => "window.history.replaceState(window.history.state, '', '?tab=findings' + window.location.hash)",
        'params' => [],
    ]);

    $this->travel(31)->minutes();
    expect(request()->hasValidSignature())->toBeFalse();
    expect(fn () => (new TranslationWorkbench)->mount())->toThrow(HttpException::class);
    app()->instance('request', Request::create(route('admin.translation-workbench', ['tab' => 'findings'])));
    $list = new TranslationWorkbench;
    $list->mount();
    expect($list->editorOpen)->toBeFalse();

    $fresh = $inspector->lookupFinding(...$args);
    app()->instance('request', Request::create($fresh['url']));
    expect(request()->hasValidSignature())->toBeTrue();
    expect($inspector->lookupFinding($file, $item->sourceLine + 1, $item->sourceColumn, $hash))->toHaveKey('message');
    expect($inspector->lookupFinding($file, $item->sourceLine, $item->sourceColumn, 'wrong'))->toHaveKey('message');
    $insert->execute([14, $item->sourceLine, $item->sourceColumn, $item->rawExpression, 'active']);
    expect($inspector->lookupFinding(...$args))->toHaveKey('message');
    expect(fn () => $workbench->mount())->toThrow(HttpException::class);
})->with(['modals/linked-candidates-accordion', 'tabs/findings/actions']);

it('blocks finding lookups while the inspector is off', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'floating'])
        ->call('lookupFinding', 'test.blade.php', 1, 1, 'hash')->assertForbidden();
});

it('marks supported component text without leaking markup into plain tooltip attributes', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);
    $template = <<<'BLADE'
<flux:callout :heading="__('demo.title')">
    <x-translation-workbench::ui.common.details.item :label="__('demo.label')" :tooltip="__('demo.hint')" />
    <flux:button :tooltip="__('demo.plain')">{{ __('demo.button') }}</flux:button>
</flux:callout>
BLADE;
    $html = Blade::render(TranslationInspectorBlade::prepare($template));
    expect($html)->toContain('data-inspector-key="demo.title"')
        ->toContain('data-inspector-key="demo.label"')
        ->toContain('data-inspector-key="demo.hint"')
        ->toContain('data-inspector-key="demo.button"')
        ->not->toContain('data-inspector-key="demo.plain"', '&lt;span data-inspector');
});

it('keeps finding editor copy tooltips out of the button text with inspection enabled', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);

    $path = base_path('packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/finding-editor.blade.php');
    $prepared = TranslationInspectorBlade::prepare(file_get_contents($path), $path);
    preg_match_all('~<flux:tooltip>(?:(?!</flux:tooltip>).)*?wire:click="(?:copySourceToTarget|copyTargetLanguageToAllSelectedSubLanguages)".*?</flux:tooltip>~s', $prepared, $matches);
    expect($matches[0])->toHaveCount(2);

    $html = Blade::render(implode("\n", $matches[0]), [
        'finding' => ['status' => 'active'],
        'selectedSubLanguages' => ['de-at'],
    ]);
    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $buttons = $document->querySelectorAll('ui-tooltip button[aria-label]');
    expect($buttons->length)->toBe(2);
    foreach ($buttons as $button) {
        expect(trim($button->textContent))->toBe('')
            ->and($button->getAttribute('aria-label'))->not->toBeEmpty()
            ->and($document->saveHtml($button))->not->toContain('data-inspector-key', '&lt;span');
    }
    expect($document->documentElement->textContent)->toContain('Copy the current source text', 'Copy the current main-language text');
});

it('renders one button per scan action and keeps disabled tooltips accessible', function (bool $disabled) {
    $html = view('translation-workbench::livewire.translation-workbench.shared.scan-actions', [
        'scanRequirement' => ['last_scan_id' => 1],
        'lastScanExpires' => $disabled ? null : now()->timestamp + 600,
        'automaticWorkflowFollowUpRunning' => $disabled,
    ])->render();

    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $tooltips = $document->querySelectorAll('ui-tooltip');
    expect($tooltips->length)->toBe(2);
    foreach (['openLastScan', 'openNewSourceScan'] as $index => $action) {
        $tooltip = $tooltips->item($index);
        $buttons = $tooltip->querySelectorAll('button');
        expect($buttons->length)->toBe(1);
        $button = $buttons->item(0);
        expect($button->getAttribute('wire:click'))->toBe($action)
            ->and(trim($button->textContent))->not->toBeEmpty()
            ->and($button->hasAttribute('disabled'))->toBe($disabled)
            ->and($button->hasAttribute('title'))->toBeFalse();

        $trigger = $tooltip->firstElementChild;
        if ($disabled || $action === 'openLastScan') {
            expect($trigger->getAttribute('role'))->toBe('group')
                ->and($trigger->getAttribute('aria-label'))->toBe(trim($button->textContent))
                ->and($trigger->getAttribute('tabindex'))->toBe($disabled ? '0' : null);
        } else {
            expect($trigger)->toBe($button);
        }
    }
    expect(str_contains($html, 'Wait for the automatic follow-up scan to finish before starting a new scan.'))->toBe($disabled);
})->with([true, false]);
