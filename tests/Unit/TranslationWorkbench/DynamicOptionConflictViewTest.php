<?php

use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbenchEntries;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class);

it('shows source conflict provenance safely in the existing Flux editor', function (bool $conflicting) {
    view()->share('errors', new ViewErrorBag);
    $row = ['field_key' => 'v_test', 'value_key' => 'test', 'source' => 'Reviewed source', 'target' => 'Reviewed target', 'native_label' => null, 'status' => 'active'];
    if ($conflicting) {
        $row['source_conflicts'] = [
            ['source_id' => 11, 'reference' => 'Provider A', 'value' => '<script>alert(1)</script>'],
            ['source_id' => 12, 'reference' => 'Provider B', 'value' => 'Different value'],
        ];
    }
    $html = Blade::render('@include("translation-workbench::livewire.entries.modal-edit-dynamic-multi")', [
        'dynamicMultiEditFinding' => (object) ['id' => 1, 'review_status' => 'reviewed', 'translation_key' => 'ui.test', 'dynamic_scope' => 'test'],
        'dynamicMultiRows' => [$row], 'editLocales' => ['source' => 'en', 'active' => 'de'],
        'dynamicMultiSourceValues' => [], 'dynamicMultiTargetValues' => [], 'dynamicMultiSourceEqualsTargetOverrides' => [],
        'dynamicMultiEditableTargetFields' => [], 'dynamicMultiEditableSourceFields' => [],
    ]);
    if ($conflicting) {
        expect($html)->toContain('Conflicting option sources', 'Provider A', 'Provider B', 'Source 11', 'Source 12', '&lt;script&gt;alert(1)&lt;/script&gt;')
            ->not->toContain('<script>alert(1)</script>');
    } else {
        expect($html)->not->toContain('Conflicting option sources');
    }
})->with([false, true]);

it('routes stale source assignments to a persistent error toast for the confirmation dialog', function () {
    $html = Blade::render('@include("translation-workbench::livewire.entries.modal-dynamic-source-link-confirm")', ['dynamicSourceLinkPreview' => null]);
    expect($html)->toContain('data-workbench-notice-form="entries-dynamic-source-link"');

    $editor = new TranslationWorkbenchEntries;
    $editor->setId('source-link');
    $exception = ValidationException::withMessages([
        'dynamicSourceLinkRelatedSourceId' => 'The source assignment has changed.',
    ]);
    $editor->exceptionNotifiesWorkbenchFormErrors($exception, static function () {});
    $toast = collect(\Livewire\store($editor)->get('dispatched'))->sole()->serialize();
    expect($toast['name'])->toBe('toast-show')
        ->and($toast['params']['dataset']['noticeScope'])->toBe('workbench-form:source-link:entries-dynamic-source-link')
        ->and($toast['params']['dataset']['variant'])->toBe('danger')
        ->and($toast['params']['duration'])->toBe(0)
        ->and($toast['params']['slots']['text'])->toBe('The source assignment has changed.');
});
