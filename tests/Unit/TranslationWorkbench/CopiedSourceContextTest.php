<?php

use Gunreip\TranslationWorkbench\Support\CopiedSourceContext;
use PhpParser\Parser;
use PhpParser\ParserFactory;

it('parses only requested Blade regions once per source version', function () {
    $source = <<<'BLADE'
{{-- __('Ignored') --}}
{{ __('Unused') }}
@lang('Label')
<x-input :options="['key' => __('Option')]" wire:model="form.option" />
{{ __('First') . __('Second') }}
BLADE;
    $context = new CopiedSourceContext;
    $parser = Mockery::mock(Parser::class);
    $real = (new ParserFactory)->createForHostVersion();
    $parsed = [];
    $parser->shouldReceive('parse')->andReturnUsing(function (string $php) use ($real, &$parsed) {
        $parsed[] = $php;

        return $real->parse($php);
    });
    (new ReflectionProperty($context, 'parser'))->setValue($context, $parser);
    $lookup = static fn (string $needle) => $context->check('example.blade.php', $source, strpos($source, $needle));

    expect($lookup("__('Ignored')")['state'])->toBe('excluded_comment')
        ->and($parsed)->toBeEmpty()
        ->and($lookup("__('Second')")['state'])->toBe('confirmed_call')
        ->and($lookup("__('First')")['state'])->toBe('confirmed_call')
        ->and($parsed)->toHaveCount(1)
        ->and($lookup("__('Option')")['blade_attribute'])->toBe([
            'name' => ':options', 'model' => 'form.option', 'component' => '<x-input', 'array_key' => 'key',
        ])
        ->and($lookup('@lang')['call'])->toBe('blade_directive_lang')
        ->and($lookup("__('Second')")['state'])->toBe('confirmed_call')
        ->and($parsed)->toHaveCount(3);

    $changed = str_replace("__('First')", "tr('First')", $source);
    expect($context->check('example.blade.php', $changed, strpos($changed, "tr('First')"))['call'])->toBe('tr')
        ->and($parsed)->toHaveCount(4);
});

it('keeps malformed and valid directives independent of lookup order', function () {
    $source = "@lang('Broken' + ) @js(__('Valid'))";
    foreach ([['@lang', '@js'], ['@js', '@lang']] as $order) {
        $context = new CopiedSourceContext;
        foreach (array_merge($order, $order) as $needle) {
            $result = $context->check('example.blade.php', $source, strpos($source, $needle));
            expect($result)->toBe($needle === '@lang'
                ? ['state' => 'unresolved', 'context' => 'blade_directive_lang_parse_failed']
                : ['state' => 'confirmed_call', 'context' => 'blade_directive_js', 'call' => 'blade_directive_js']);
        }
    }
});
