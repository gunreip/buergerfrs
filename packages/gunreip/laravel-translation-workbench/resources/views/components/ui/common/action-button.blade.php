@props([
    'icon',
    'iconClass' => 'size-5 mx-2',
    'color' => 'zinc',
    'size' => 'sm',
    'variant' => 'outline',
    'disabled' => false,
    'disabledWhen' => null,
])

@php
    if ($disabledWhen !== null) {
        $attributes = $attributes->merge(['x-bind:disabled' => $disabledWhen]);
    }
@endphp

{{-- Disabled buttons ignore pointer events and keyboard focus. Keep the tooltip reachable. --}}
@if ($disabled || $disabledWhen !== null)
    <span
        class="inline-flex"
        role="group"
        aria-label="{{ html_entity_decode(trim(strip_tags((string) $slot)), ENT_QUOTES | ENT_HTML5, 'UTF-8') }}"
        @if ($disabled) tabindex="0" @endif
        @if ($disabledWhen !== null) x-bind:tabindex="({{ $disabledWhen }}) ? 0 : null" @endif
    >
@endif
<flux:button
    :size="$size"
    :variant="$variant"
    :color="$color"
    :disabled="$disabled"
    {{ $attributes->style(['padding-inline-start: 0']) }}
>
    <span class="flex items-center">
        <flux:icon :name="$icon" variant="outline" :class="$iconClass" />
        <flux:separator
            class="{{ $size === 'xs' ? 'mr-2 h-6' : 'mr-3 -my-1' }} bg-current! opacity-25"
            vertical
        />
        {{ $slot }}
    </span>
</flux:button>
@if ($disabled || $disabledWhen !== null)
    </span>
@endif
