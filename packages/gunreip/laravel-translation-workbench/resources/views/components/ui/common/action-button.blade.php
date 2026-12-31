@props([
    'icon',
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

<flux:button
    :size="$size"
    :variant="$variant"
    :color="$color"
    :disabled="$disabled"
    {{ $attributes->style(['padding-inline-start: 0']) }}
>
    <span class="flex items-center">
        <flux:icon :name="$icon" class="size-5 mx-2" />
        <flux:separator
            class="mr-3 -my-1 bg-current! opacity-25"
            vertical
        />
        {{ $slot }}
    </span>
</flux:button>
