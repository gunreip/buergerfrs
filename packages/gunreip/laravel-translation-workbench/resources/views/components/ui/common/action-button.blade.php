@props([
    'icon',
    'iconTrailing' => false,
    'iconColor' => null,
    'iconClass' => 'size-5 mx-2',
    'color' => 'zinc',
    'size' => 'sm',
    'variant' => 'outline',
    'disabled' => false,
    'disabledWhen' => null,
    'disabledTooltip' => true,
])

@php
    $separatorClass = match ($size) {
        'xs' => $iconTrailing ? 'ms-2 h-6' : 'me-2 h-6',
        'base' => $iconTrailing ? 'ms-4 h-9' : 'me-4 h-9',
        default => $iconTrailing ? 'ms-3 -my-1' : 'me-3 -my-1',
    };

    $wrapForTooltip = $disabledTooltip && ($disabled || $disabledWhen !== null);

    if ($disabledWhen !== null) {
        $attributes = $attributes->merge(['x-bind:disabled' => $disabledWhen]);
    }
@endphp

{{-- Disabled buttons ignore pointer events and keyboard focus. Keep the tooltip reachable. --}}
@if ($wrapForTooltip)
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
    {{ $attributes->style([$iconTrailing ? 'padding-inline-end: 0' : 'padding-inline-start: 0']) }}
>
    <span @class(['flex items-center', 'flex-row-reverse' => $iconTrailing])>
        <flux:icon :name="$icon" variant="outline" :color="$iconColor" :class="$iconClass" />
        <flux:separator
            class="{{ $separatorClass }} bg-current! opacity-25"
            vertical
        />
        {{ $slot }}
        @isset($trailing)
            <flux:separator
                class="mx-3 -my-1 bg-current! opacity-25"
                vertical
            />
            {{ $trailing }}
        @endisset
    </span>
</flux:button>
@if ($wrapForTooltip)
    </span>
@endif
