<?php

use App\Livewire\TranslationInspector;
use App\Models\User;
use App\Settings\AppGeneralSettings;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Illuminate\Auth\Access\AuthorizationException;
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
