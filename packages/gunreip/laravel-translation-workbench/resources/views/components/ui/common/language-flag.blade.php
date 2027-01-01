@props(['locale', 'country' => null, 'size' => 'xs'])

<flux:tooltip :delay="0" {{ $attributes }}>
    <span
        class="inline-flex cursor-help items-center rounded-full focus-visible:outline-2 focus-visible:outline-offset-2"
        role="img"
        tabindex="0"
        aria-label="{{ __('admin.translation_list.meta.language') }} · {{ $locale }}"
    >
        <flux:flag circle :country="$country" :size="$size" />
    </span>
    @if ($slot->isEmpty())
        <x-translation-workbench::ui.common.tooltip-content
            :heading="__('admin.translation_list.meta.language')"
            :text="$locale"
        />
    @else
        {{ $slot }}
    @endif
</flux:tooltip>
