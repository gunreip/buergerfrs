@if ($showKeys)
    <x-translation-workbench::ui.common.details.item
        class="tabular-nums"
        :label="__('translation-workbench.key.key_id')"
        :item="$keyId === null ? '—' : '#' . $keyId"
    />
@endif
<x-translation-workbench::ui.common.details.item
    class="flex flex-wrap items-baseline gap-x-2"
    :label="$captureLabel ?? __('Position captured by scan at')"
>
    @if ($capturedAt)
        <x-ui.date-time.date-time :value="$capturedAt" />
        <x-ui.date-time.ago :value="$capturedAt" />
    @else
        <flux:callout.text>—</flux:callout.text>
    @endif
</x-translation-workbench::ui.common.details.item>
@if ($showContexts)
    <x-translation-workbench::ui.common.details.item
        :label="__('Source context')"
        :item="$contextLabels[$sourceContext] ?? '—'"
    />
@endif
@if ($showAttributes)
    <x-translation-workbench::ui.common.details.item :label="__('Attribute name')">
        <flux:callout.text>
            @if ($attributeName)
                <code>{{ $attributeName }}</code>
                @if ($fieldBinding)
                    · <code>wire:model="{{ $fieldBinding }}"</code>
                @endif
            @else
                —
            @endif
        </flux:callout.text>
    </x-translation-workbench::ui.common.details.item>
@endif
