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

it('keeps gaps between bound attributes open and ignores nested Blade markers in strings', function () {
    $source = <<<'BLADE'
<flux:input :first="__('First')" label="{{ __('Gap') }}" :last="__('Last') . '@verbatim'" />
{{ __('After') }}
BLADE;
    $context = new CopiedSourceContext;
    $lookup = static fn (string $needle) => $context->check('input.blade.php', $source, strpos($source, $needle));

    expect($lookup("__('After')")['state'])->toBe('confirmed_call')
        ->and($lookup("__('Gap')"))->toMatchArray(['state' => 'confirmed_call', 'context' => 'blade_echo'])
        ->and($lookup("__('Last')")['blade_attribute']['name'])->toBe(':last')
        ->and($lookup("__('First')")['blade_attribute']['name'])->toBe(':first')
        ->and($lookup('@verbatim')['state'])->toBe('excluded_string');
});

it('recognizes adjacent regions after excluded markers across file and content changes', function () {
    $context = new CopiedSourceContext;
    $source = <<<'BLADE'
{{-- @verbatim {{ __('Hidden') }} --}}{{ __('Visible') }}
BLADE;
    foreach (['first.blade.php', 'second.blade.php', 'first.blade.php'] as $path) {
        expect($context->check($path, $source, strpos($source, "__('Hidden')"))['state'])->toBe('excluded_comment')
            ->and($context->check($path, $source, strpos($source, "__('Visible')"))['state'])->toBe('confirmed_call')
            ->and($context->check($path, "@lang('Changed')", 0)['state'])->toBe('confirmed_call');
    }
});

it('finds the active PHP block end before adjacent Blade regions', function (string $body) {
    $source = "Ä @php\n".$body."\n__('Inside'); @endphp{{ __('Outside') }}@php __('Next'); @endphp";
    $context = new CopiedSourceContext;
    $lookup = static fn (string $label) => $context->check('example.blade.php', $source, strpos($source, "__('$label')"));

    expect($lookup('Inside'))->toMatchArray(['state' => 'confirmed_call', 'context' => 'blade_php_block'])
        ->and($lookup('Outside'))->toMatchArray(['state' => 'confirmed_call', 'context' => 'blade_echo'])
        ->and($lookup('Next'))->toMatchArray(['state' => 'confirmed_call', 'context' => 'blade_php_block']);
})->with([
    'direct end' => '',
    'escaped quote' => "'it\\'s @endphp';",
    'nested call' => 'echo trim(strtoupper("@endphp"));',
    'multiple comments' => "/* @endphp */ // @endphp\n# @endphp",
    'heredoc' => "<<<TXT\n@endphp\nTXT;",
    'nowdoc' => "<<<'TXT'\n@endphp\nTXT;",
]);

it('leaves PHP calls unconfirmed without a real block end', function (string $tail) {
    $source = "@php __('Incomplete');".$tail;

    expect((new CopiedSourceContext)->check('example.blade.php', $source, strpos($source, '__')))
        ->toBe(['state' => 'unresolved', 'context' => 'outside_supported_code_region']);
})->with(['', ' // @endphp', " '@endphp';", ' /* @endphp */']);
