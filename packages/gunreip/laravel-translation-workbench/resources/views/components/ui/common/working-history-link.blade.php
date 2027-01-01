@props(['finding', 'locale'])

<flux:tooltip>
    <flux:button
        size="sm"
        variant="outline"
        color="teal"
        square
        :href="route('admin.tw-graph.data-driven.datasets', ['workingFinding' => $finding, 'locale' => $locale])"
        target="_blank"
        rel="noopener"
        :aria-label="__('translation-workbench.view.view_in_tw_graph')"
    >
        <flux:icon.history class="size-5" />
    </flux:button>
    <x-translation-workbench::ui.common.tooltip-content
        :heading="__('translation-workbench.view.view_in_tw_graph')"
        :text="__('Open the history of this finding in TW-Graph in a new tab.')"
    />
</flux:tooltip>
