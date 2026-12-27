{{-- Both buttons perform the same action. Keep the group as the direct Flux tooltip trigger. --}}
@props(['icon', 'color', 'disabled' => false, 'disabledWhen' => null])

@php
    $label = html_entity_decode(trim(strip_tags((string) $slot)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if ($disabledWhen !== null) {
        $attributes = $attributes->merge([
            'x-bind:disabled' => $disabledWhen,
            'x-bind:tabindex' => "($disabledWhen) ? 0 : null",
        ]);
    }
@endphp

<flux:button.group
    role="group"
    :aria-label="$label"
    :tabindex="$disabled ? 0 : null"
    {{ $attributes->except(['wire:click', 'x-bind:disabled']) }}
>
    <flux:button
        size="sm"
        variant="outline"
        :color="$color"
        square
        :aria-label="$label"
        :disabled="$disabled"
        {{ $attributes->only(['wire:click', 'x-bind:disabled']) }}
    >
        <flux:icon :name="$icon" class="size-5" />
    </flux:button>
    <flux:button
        size="sm"
        variant="outline"
        :color="$color"
        :disabled="$disabled"
        {{ $attributes->only(['wire:click', 'x-bind:disabled']) }}
    >{{ $slot }}</flux:button>
</flux:button.group>
