@props(['label', 'text'])

<flux:tooltip>
    <span tabindex="0">{{ $slot->isNotEmpty() ? $slot : $label }}</span>
    <x-translation-workbench::ui.common.tooltip-content :heading="$label" :text="$text" />
</flux:tooltip>
