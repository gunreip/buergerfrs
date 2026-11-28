<x-ui.loading.lazy-indicator
    :viewport="true"
    :wire-loading="false"
    wrapper-class="z-100"
    :text="__('Loading graph and calculating layout…')"
    :data-tw-graph-loading="($trackGraphLoading ?? true) ? '' : null"
    wire:ignore
/>
