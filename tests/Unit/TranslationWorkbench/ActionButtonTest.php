<?php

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
