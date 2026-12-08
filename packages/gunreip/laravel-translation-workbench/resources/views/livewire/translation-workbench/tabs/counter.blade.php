@if (isset($pageCount))
    <flux:badge
        wire:key="source-issue-page-count"
        class="ml-0.5"
        size="sm"
        :color="$pageCount > 0 ? 'red' : null"
        rounded
        inset
    >
        <x-ui.number :value="$pageCount" />
    </flux:badge>
@else
    @php
        $highlightColor = match ($counter) {
            'source-issues' => 'red',
            'translation-files' => 'amber',
            default => null,
        };
        $highlightCounter = $counter === 'translation-files' ? 'translation-files-warning' : $counter;
    @endphp
    @foreach ($highlightColor ? [null, $highlightColor] : [null] as $color)
        <flux:badge
            wire:key="tab-count-{{ $counter }}-{{ $color ?? 'default' }}"
            class="ml-0.5"
            size="sm"
            :$color
            rounded
            inset
            :data-highlight="$highlightColor ? ($color ?? 'default') : null"
            :data-highlight-counter="$highlightCounter"
            x-show="!$el.dataset.highlight || (tabCount($el.dataset.highlightCounter) > 0) === ($el.dataset.highlight !== 'default')"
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
