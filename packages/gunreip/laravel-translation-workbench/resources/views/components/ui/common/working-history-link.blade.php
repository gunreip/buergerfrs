@props(['finding', 'locale'])

<flux:button
    size="sm"
    variant="outline"
    square
    :href="route('admin.tw-graph.data-driven.datasets', ['workingFinding' => $finding, 'locale' => $locale])"
    target="_blank"
    rel="noopener"
    :tooltip="__('View in TW-Graph')"
    :aria-label="__('View in TW-Graph')"
>
    <flux:icon.history class="size-5" />
</flux:button>
