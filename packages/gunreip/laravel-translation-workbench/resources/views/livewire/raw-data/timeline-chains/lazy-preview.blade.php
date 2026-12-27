<div data-raw-data-chain-preview>
@if ($mainRow)
    @include('translation-workbench::livewire.tw-graph.data-driven.loading-overlay')
    @include('translation-workbench::livewire.raw-data.timeline-chains.graph-preview')
    <livewire:translation-workbench.tw-graph.data-driven.dataset-details
        :dataset-id="(int) $mainRow['id']"
        :key="'dataset-details-'.$mainRow['id']"
    />
@endif
</div>
