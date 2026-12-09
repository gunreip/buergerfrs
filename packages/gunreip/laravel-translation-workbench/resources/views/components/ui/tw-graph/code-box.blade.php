{{-- Inline-size containment keeps long code from widening ancestor flex/grid items. Escape slot content at the call site. --}}
@props([
    'maxHeight' => '48rem',
    'source' => null,
    'lineNumbers' => false,
])

@php
    $code = $source === null ? (string) $slot : e($source);

    if ($lineNumbers) {
        $lineCount = preg_match_all('/\r\n|\r|\n/', $code);
        $lineCount += str_ends_with($code, "\n") || str_ends_with($code, "\r") ? 0 : 1;
    }
@endphp

<div
    role="region"
    tabindex="0"
    {{ $attributes->class(['relative w-full min-w-0 max-w-full overflow-auto rounded-lg border border-zinc-200 bg-zinc-950 p-4 text-xs leading-5 text-zinc-100 dark:border-zinc-700', 'flex items-start gap-4' => $lineNumbers])->style(['max-height: ' . $maxHeight, 'contain: inline-size'])->merge(['aria-label' => __('Code example')]) }}
>
    <x-translation-workbench::ui.common.component-marker name="translation-workbench::ui.tw-graph.code-box" />
    @if ($lineNumbers)
        {{-- Generated content keeps line numbers out of copied code. --}}
        <div aria-hidden="true" class="sticky start-0 shrink-0 select-none border-e border-zinc-700 bg-zinc-950 pe-3 text-right font-mono tabular-nums text-zinc-400">
            @for ($line = 1; $line <= $lineCount; $line++)
                <span data-line-number="{{ $line }}" class="block before:content-[attr(data-line-number)]"></span>
            @endfor
        </div>
    @endif
    <pre><code>{!! \Gunreip\TranslationWorkbench\Support\TwGraph\Documentation\CodeHighlight::render($code) !!}</code></pre>
</div>
