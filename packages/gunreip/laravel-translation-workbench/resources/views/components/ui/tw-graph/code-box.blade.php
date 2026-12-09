{{-- Inline-size containment keeps long code from widening ancestor flex/grid items. Escape slot content at the call site. --}}
@props([
    'maxHeight' => '48rem',
    'source' => null,
])

<div
    role="region"
    tabindex="0"
    {{ $attributes->class(['relative w-full min-w-0 max-w-full overflow-auto rounded-lg border border-zinc-200 bg-zinc-950 p-4 text-xs leading-5 text-zinc-100 dark:border-zinc-700'])->style(['max-height: ' . $maxHeight, 'contain: inline-size'])->merge(['aria-label' => __('Code example')]) }}
>
    <x-translation-workbench::ui.common.component-marker name="translation-workbench::ui.tw-graph.code-box" />
    <pre><code>{!! \Gunreip\TranslationWorkbench\Support\TwGraph\Documentation\CodeHighlight::render($source === null ? (string) $slot : e($source)) !!}</code></pre>
</div>
