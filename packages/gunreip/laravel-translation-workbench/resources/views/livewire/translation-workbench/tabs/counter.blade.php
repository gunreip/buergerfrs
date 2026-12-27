@if (isset($pageCount))
    <flux:badge
        wire:key="{{ $counter }}-page-count"
        class="ml-0.5"
        size="sm"
        :color="$pageCount > 0 ? ($pageCountColor ?? 'red') : null"
        rounded
        inset
    >
        <x-ui.number :value="$pageCount" />
    </flux:badge>
@else
    @php
        $highlightColors = match ($counter) {
            'source-issues' => ['red'],
            'translation-files' => ['amber', 'red'],
            default => [],
        };
    @endphp
    @foreach ([null, ...$highlightColors] as $color)
        <flux:badge
            wire:key="tab-count-{{ $counter }}-{{ $color ?? 'default' }}"
            class="ml-0.5"
            size="sm"
            :$color
            rounded
            inset
            :data-highlight="$highlightColors ? ($color ?? 'default') : null"
            :data-highlight-counter="$highlightColors ? $counter : null"
            x-show="!$el.dataset.highlight || tabCountColor($el.dataset.highlightCounter) === $el.dataset.highlight"
            :style="$color ? 'display: none' : null"
        >
            <span
                data-counter="{{ $counter }}"
                x-show="!tabCountsReady($el.dataset.counter)"
                role="status"
            >
                <flux:icon.loading class="size-4" aria-hidden="true" />
                <span class="sr-only">{{ __('Loading tab count') }}</span>
            </span>
            <x-ui.number
                wire:ignore
                empty=""
                :data-counter="$counter"
                x-show="tabCountsReady($el.dataset.counter)"
                x-text="formatTabCount($el.dataset.counter)"
                style="display: none"
            />
        </flux:badge>
    @endforeach
@endif
