<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

uses(TestCase::class);

it('renders one labelled action with a vertical separator and forwards button attributes', function () {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.common.action-button
            icon="package-open"
            color="sky"
            wire:click="open(11, true)"
            class="edit-trigger"
            disabled-when="expired"
        >Edit finding</x-translation-workbench::ui.common.action-button>
        BLADE);

    expect(substr_count($html, '<button'))->toBe(1)
        ->and(substr_count($html, 'wire:click="open(11, true)"'))->toBe(1)
        ->and($html)->toContain('edit-trigger', 'x-bind:disabled="expired"', 'x-bind:tabindex="(expired) ? 0 : null"', 'data-flux-icon', 'data-orientation="vertical"', 'Edit finding');
});

it('supports a disabled action without an Alpine condition', function () {
    $html = Blade::render('<x-translation-workbench::ui.common.action-button icon="history" disabled>History</x-translation-workbench::ui.common.action-button>');

    expect($html)->toMatch('/<button\b[^>]*\sdisabled(?:=|\s|>)/')
        ->toContain('role="group"', 'aria-label="History"', 'tabindex="0"')
        ->not->toContain('x-bind:disabled');
});

it('renders a single translation editor action per active finding', function (string $tab) {
    $task = [
        'key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'finding_id' => 11,
        'findings_count' => 1, 'locales' => [], 'locale' => 'de', 'run' => 'run-1', 'revision' => 5,
        'current_name' => 'ui.button.save', 'current_namespace' => '', 'current_revision_id' => 5,
        'value' => 'Speichern', 'occurred_at' => now(),
    ];
    $rows = [$task];
    if ($tab === 'published') {
        $rows[] = ['finding_id' => null, 'run' => 'run-2', 'key_id' => 9] + $task;
    }

    $prefix = $tab === 'published' ? 'published' : 'translation';
    $html = view("translation-workbench::livewire.translation-workbench.tabs.{$tab}.table", [
        $prefix.'Tasks' => new LengthAwarePaginator($rows, count($rows), 25),
        $prefix.'Sort' => 'key', $prefix.'Direction' => 'asc', $prefix.'Search' => '',
        'textSearchOptions' => [], 'translationFlagCountries' => ['de' => 'DE'],
    ])->render();

    expect(substr_count($html, 'wire:click="open(11)"'))->toBe(1)
        ->and($html)->not->toContain('wire:click="open()"');

    if ($tab === 'published') {
        expect($html)->toContain(__('No active finding'))
            ->and(substr_count($html, 'wire:click="openPublication(\'run-1\')"'))->toBe(1)
            ->and(substr_count($html, 'wire:click="openPublication(\'run-2\')"'))->toBe(1);
    }
})->with(['published', 'translations']);
