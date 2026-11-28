{{-- resources/views/components/ui/loading/lazy-indicator.blade.php --}}

{{-- Component-Calls
<x-ui.loading.lazy-indicator
    :target="$loadingTargets"
    text="{{ __('Loading data...') }}"
/>

<x-ui.loading.lazy-indicator
    target="findingsActiveTab, gotoPage"
    icon-class="size-5"
    text-class="text-sm"
/>
--}}

@props([
    'target' => null,
    'text' => __('ui.loading.lazy_indicator.loading'),
    'iconClass' => 'size-6',
    'textClass' => 'text-base font-medium',
    'colorClass' => 'text-sky-700 dark:text-sky-300',
    'boxClass' => 'min-h-24 w-full',
    'wrapperClass' => null,
    'contentClass' => null,
    'overlay' => false,
    'viewport' => false,
    'delay' => true,
    'wireLoading' => true,
])

@php
    $targetAttribute = filled($target) ? (string) $target : null;
    $tracksWireLoading = $wireLoading && !$attributes->has('x-show');
@endphp

<div
    {{ $attributes->merge(['role' => 'status', 'aria-atomic' => 'true'])->class([
        'hidden' => $tracksWireLoading,
        'fixed inset-0 z-50' => $viewport,
        'absolute inset-0 z-40 rounded-lg' => $overlay && !$viewport,
        'bg-white/60 backdrop-blur-sm dark:bg-zinc-950/60' => $overlay || $viewport,
        $wrapperClass => filled($wrapperClass),
    ]) }}
    @if ($tracksWireLoading) @if ($delay)
            wire:loading.delay.class.remove="hidden"
            wire:loading.delay.class="block"
        @else
            wire:loading.class.remove="hidden" @endif
    @endif @if ($targetAttribute !== null) wire:target="{{ $targetAttribute }}" @endif>
    <div @class([
        'flex items-center justify-center px-4 py-3',
        'absolute inset-0' => $overlay || $viewport,
        $boxClass => !$overlay && !$viewport,
    ])>
        <div
            data-lazy-indicator-card
            @class([
                'inline-flex max-w-full items-center gap-3 rounded-xl border border-zinc-200 bg-white px-5 py-4 shadow-lg dark:border-zinc-700 dark:bg-zinc-800',
                $colorClass,
                $contentClass => filled($contentClass),
            ])
        >
            <flux:icon.loading class="{{ $iconClass }} shrink-0" />
            <flux:text
                class="wrap-break-word {{ $textClass }} min-w-0"
                inline
            >
                @if ($slot->hasActualContent())
                    {{ $slot }}
                @else
                    {{ $text }}
                @endif
            </flux:text>
        </div>
    </div>
</div>
