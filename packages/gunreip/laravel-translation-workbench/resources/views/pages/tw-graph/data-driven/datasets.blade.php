{{-- packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/data-driven/datasets.blade.php --}}

<x-layouts::app :title="__('translation-workbench.datasets.tw_graph_data_driven_datasets')">
    @if (request()->has('workingFinding'))
        <livewire:translation-workbench.tw-graph.data-driven.working-finding-history
            :finding="request()->query('workingFinding')"
            :locale="request()->query('locale')"
        />
    @else
        <livewire:translation-workbench.tw-graph.data-driven.datasets />
    @endif
</x-layouts::app>
