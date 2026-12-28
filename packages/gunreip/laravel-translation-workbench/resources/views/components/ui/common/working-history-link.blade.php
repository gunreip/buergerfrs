@props(['finding', 'locale'])

<flux:button
    size="sm"
    variant="outline"
    color="teal"
    square
    :href="route('admin.tw-graph.data-driven.datasets', ['workingFinding' => $finding, 'locale' => $locale])"
    target="_blank"
    rel="noopener"
    :tooltip="__('translation-workbench.view.view_in_tw_graph')"
    :aria-label="__('translation-workbench.view.view_in_tw_graph')"
>
    <flux:icon.history class="size-5" />
</flux:button>
