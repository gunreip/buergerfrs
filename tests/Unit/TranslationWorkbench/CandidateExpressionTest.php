<?php

use Gunreip\TranslationWorkbench\Generation\CandidateExpression;
use Gunreip\TranslationWorkbench\Generation\CopiedSourceCapture;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Tests\TestCase;

uses(TestCase::class);

it('compares formatting independently from call arguments and string contents', function () {
    $signature = fn ($expression) => CandidateExpression::signature($expression, 'Shared candidate');
    $plain = $signature("__('Shared candidate')");
    expect($signature("__(\n 'Shared candidate',\n)"))->toBe($plain)
        ->and($signature("__('ui.shared.candidate')"))->toBe($plain)
        ->and($signature("trans('Shared candidate')"))->not->toBe($plain)
        ->and($signature("__('Shared candidate', ['x' => 'a b'])"))->not->toBe($signature("__('Shared candidate', ['x' => 'ab'])"));
});

it('captures a fixed source string independently of a named locale in Blade', function () {
    $path = 'resources/views/candidate.blade.php';
    $blade = <<<'BLADE'
{{ __('Shared candidate') }}
{{ __('Shared candidate', locale: 'en') }}
{{ __('Shared candidate', locale: 'de') }}
{{ __('Shared candidate', locale: $locale) }}
{{ __('Shared candidate', locale: $language) }}
BLADE;
    $signatures = [];
    $capture = new CopiedSourceCapture;
    foreach (app(TranslationWorkbenchScanner::class)->scanSource($path, $blade) as $item) {
        $row = $capture->capture($item, $blade, hash('sha256', $blade), []);
        expect($row['raw_literal'])->toBe('Shared candidate');
        $signatures[] = CandidateExpression::signature($row['raw_expression'], $row['raw_literal']);
    }
    expect(array_unique($signatures))->toHaveCount(5);
});
