<?php

use App\Livewire\TranslationInspector;
use App\Models\User;
use App\Settings\AppGeneralSettings;
use App\Support\TranslationInspectorBlade;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Lang;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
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
        ->assertSee('Turn off Translation Inspector')->call('setEnabled', false)->assertViewHas('visible', false);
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

it('locates both a literal and a key in the actual scan actions view', function () {
    Livewire::test(TranslationInspector::class, ['placement' => 'settings'])->call('setEnabled', true);
    Livewire::test(TranslationInspector::class, ['placement' => 'workbench'])->call('setEnabled', true);
    $file = 'packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/shared/scan-actions.blade.php';
    $blade = file_get_contents(base_path($file));
    $html = Blade::render(TranslationInspectorBlade::prepare($blade, base_path($file)), [
        'scanRequirement' => ['last_scan_id' => 1],
        'lastScanExpires' => null,
        'automaticWorkflowFollowUpRunning' => false,
    ]);
    foreach (["__('Open last scan')", "__('translation-workbench.buttons.run_new_scan')"] as $call) {
        $offset = strpos($blade, '{{ '.$call) + 3;
        $line = substr_count(substr($blade, 0, $offset), "\n") + 1;
        $column = $offset - strrpos(substr($blade, 0, $offset), "\n");
        expect($html)->toContain('data-inspector-source="'.$file.':'.$line.':'.$column.'"')
            ->toContain(base_path($file).':'.$line.':'.$column.'"');
    }
    expect($html)->toContain('data-inspector-key="">Open last scan</span>')
        ->toContain('data-flux-tooltip')->not->toContain('x-bind:title');
});

it('distinguishes repeated keys by their exact position even after non-ASCII text', function () {
    $template = <<<'BLADE'
<p>{{ __('demo.repeat') }}</p>
Ä<b>{{ __('demo.repeat') }}</b>
BLADE;
    $compiled = TranslationInspectorBlade::prepare($template);
    expect($compiled)->toContain("__('demo.repeat'), NULL, 1, 7)")
        ->toContain("__('demo.repeat'), NULL, 2, 8)");
});
