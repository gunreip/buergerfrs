<section class="relative min-w-0" data-tw-graph-overview>
    <x-ui.loading.lazy-indicator
        :overlay="true"
        wrapper-class="z-100"
        target="$refresh"
        :text="__('translation-workbench.tw.graph.loading_overview')"
    />
    @include('translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.overview.index')
</section>
