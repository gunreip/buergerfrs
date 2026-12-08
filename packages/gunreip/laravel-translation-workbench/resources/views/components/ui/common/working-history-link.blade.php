@props(['finding', 'locale'])

<flux:button
    size="sm"
    variant="outline"
    square
    :href="route('admin.tw-graph.data-driven.datasets', ['workingFinding' => $finding, 'locale' => $locale])"
    :tooltip="__('tw-graph-working-history.open')"
    :aria-label="__('tw-graph-working-history.open')"
>
    <flux:icon.history class="size-5" />
</flux:button>
