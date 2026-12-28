{{-- packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/index.blade.php --}}

@php
    $dev = $dev ?? true;
    $coordinates = $coordinates ?? false;
@endphp

<section
    class="space-y-6"
    id="tw-graph-documentation"
    x-data="{ components: $persist(@js(\Gunreip\TranslationWorkbench\Support\TwGraph\Defaults::bool($components ?? false))).as('idea-to-paper-components') }"
    :data-ui-components="components ? 'on' : 'off'"
    x-on:tw-graph-documentation-navigate.window="$nextTick(() => document.getElementById($event.detail.target)?.scrollIntoView({ block: 'start' }))"
>
    <style>
        [data-ui-component-marker] {
            display: none;
        }

        [data-ui-components="on"] [data-ui-component-marker] {
            display: inline-flex !important;
        }
    </style>
    <x-ui.headers.page
        :title="__('Idea To Paper')"
        :description="__(
            'Hand-authored tw-graph authoring story for notes, drafts, review, revision, and publication without database-backed timeline data.',
        )"
    >
        <flux:tooltip>
            <div class="inline-flex">
                <flux:toggle
                    size="sm"
                    color="red"
                    x-model="components"
                    :label="__('translation-workbench.components.components')"
                >
                    <x-slot:icon>
                        <flux:icon.component class="size-4" />
                    </x-slot:icon>
                </flux:toggle>
            </div>
            <x-translation-workbench::ui.common.tooltip-content
                :heading="__('translation-workbench.components.components')"
                :text="__('Highlight shared UI components on this page. Graph components and individual Flux elements are excluded.')"
            />
        </flux:tooltip>
    </x-ui.headers.page>
    @isset($documentationTabs)
        <x-ui.loading.lazy-indicator
            :viewport="true"
            wrapper-class="z-100"
            :text="__('Loading example…')"
            wire:key="documentation-loading-overlay"
        />
    @endisset

    {{-- Authoring Story --}}
    <flux:callout
        color="red"
        icon="file-text"
    >
        <flux:callout.heading>
            {{ __('Authoring story: from thought draft to visible graph') }}
        </flux:callout.heading>
        <flux:callout.text>
            {{ __('The finished graph is kept as a hidden reference. The visible documentation rebuilds it in smaller steps, so each visual decision can be explained and adjusted in place.') }}
        </flux:callout.text>
    </flux:callout>

    {{-- Tab Group --}}
    <flux:tab.group class="min-w-0 max-w-full">
        <flux:tabs
            wire:model.live="tabs.main"
            scrollable
            scrollable:fade
            scrollable:scrollbar="hide"
        >
            <flux:tab name="idea-to-paper-inventory">
                {{ __('Inventory') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-overview">
                {{ __('ui.title.overview') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-props-and-connections">
                {{ __('Deep Reference') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-canvas">
                {{ __('Canvas') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-primitives">
                {{ __('Primitives') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-segments">
                {{ __('Segments') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-parts">
                {{ __('Parts') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-paths">
                {{ __('translation-workbench.tw-graph.paths') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-trunk">
                {{ __('translation-workbench.tw-graph.strang_trunk') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-merge">
                {{ __('translation-workbench.tw-graph.strang_merge') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-branch">
                {{ __('translation-workbench.tw-graph.strang_branch') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-rekey">
                {{ __('translation-workbench.tw-graph.strang_rekey') }}
            </flux:tab>
            <flux:tab name="idea-to-paper-flow">
                {{ __('translation-workbench.tw-graph.flow') }}
            </flux:tab>
        </flux:tabs>

        {{-- Inventory --}}
        <flux:tab.panel name="idea-to-paper-inventory">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-inventory')
                <div wire:key="documentation-inventory">
                    @include('translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.inventory.index')
                </div>
            @endif
        </flux:tab.panel>

        {{-- Overview --}}
        <flux:tab.panel name="idea-to-paper-overview">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-overview')
                <div wire:key="documentation-overview">
                    <livewire:translation-workbench.tw-graph.overview
                        :dev="$dev"
                        :coordinates="$coordinates"
                        :key="'documentation-overview-graph'"
                    />
                </div>
            @endif
        </flux:tab.panel>

        {{-- Props And Connections --}}
        <flux:tab.panel name="idea-to-paper-props-and-connections">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-props-and-connections')
                <div wire:key="documentation-props-and-connections">
                    @include('translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.props-and-connections.index')
                </div>
            @endif
        </flux:tab.panel>

        {{-- Canvas --}}
        <flux:tab.panel name="idea-to-paper-canvas">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-canvas')
                <div wire:key="documentation-idea-to-paper-canvas">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.canvas.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Primitives --}}
        <flux:tab.panel name="idea-to-paper-primitives">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-primitives')
                <div wire:key="documentation-idea-to-paper-primitives">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.primitives.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Segments --}}
        <flux:tab.panel name="idea-to-paper-segments">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-segments')
                <div wire:key="documentation-idea-to-paper-segments">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.segments.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Parts --}}
        <flux:tab.panel name="idea-to-paper-parts">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-parts')
                <div wire:key="documentation-idea-to-paper-parts">
                    <div class="mt-4">
                        @include('translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.parts.index')
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Paths --}}
        <flux:tab.panel name="idea-to-paper-paths">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-paths')
                <div wire:key="documentation-idea-to-paper-paths">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.paths.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Strang Trunk --}}
        <flux:tab.panel name="idea-to-paper-trunk">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-trunk')
                <div wire:key="documentation-idea-to-paper-trunk">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.strang.trunk.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Strang Merge --}}
        <flux:tab.panel name="idea-to-paper-merge">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-merge')
                <div wire:key="documentation-idea-to-paper-merge">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.strang.merge.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Strang Branch --}}
        <flux:tab.panel name="idea-to-paper-branch">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-branch')
                <div wire:key="documentation-idea-to-paper-branch">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.strang.branch.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Strang Rekey --}}
        <flux:tab.panel name="idea-to-paper-rekey">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-rekey')
                <div wire:key="documentation-idea-to-paper-rekey">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.strang.rekey.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>

        {{-- Flow --}}
        <flux:tab.panel name="idea-to-paper-flow">
            @if (!isset($documentationTabs) || $documentationTabs['main'] === 'idea-to-paper-flow')
                <div wire:key="documentation-idea-to-paper-flow">
                    <div class="mt-4">
                        @include(
                            'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.flow.index',
                            []
                        )
                    </div>
                </div>
            @endif
        </flux:tab.panel>
    </flux:tab.group>

    @if (($documentationTabs['main'] ?? null) !== 'idea-to-paper-overview')
        <flux:callout
            id="tw-graph-documentation-results"
            color="sky"
            icon="waypoints"
        >
            <flux:callout.heading>
                {{ __('translation-workbench.tw-graph.draft_and_current_result') }}
            </flux:callout.heading>
            <flux:callout.text>
                {{ __('translation-workbench.tw-graph.the_draft_tab_preserves_the_original_thought_sketch_the_result_tab_uses_a_separate_co') }}
            </flux:callout.text>

            {{-- Tab Group --}}
            <flux:tab.group class="mt-4 min-w-0 max-w-full">
                <flux:tabs
                    wire:model.live="tabs.results"
                    scrollable
                    scrollable:fade
                    scrollable:scrollbar="hide"
                >
                    {{-- Thought Draft --}}
                    <flux:tab name="idea-to-paper-draft">
                        {{ __('translation-workbench.tw-graph.thought_draft') }}
                    </flux:tab>

                    {{-- Current Result --}}
                    <flux:tab name="idea-to-paper-result">
                        {{ __('admin.translation_list.meta.current_result') }}
                    </flux:tab>

                    {{-- Flow Diagram --}}
                    <flux:tab name="idea-to-paper-flow-result">
                        {{ __('translation-workbench.tw-graph.flow_diagram') }}
                    </flux:tab>
                </flux:tabs>

                {{-- Thought Draft --}}
                <flux:tab.panel name="idea-to-paper-draft">
                    @if (!isset($documentationTabs) || $documentationTabs['results'] === 'idea-to-paper-draft')
                        <x-translation-workbench::ui.common.separator-deep-reference-links />

                        <x-translation-workbench::ui.tw-graph.documentation-links
                            example="00-graph-final"
                            gridCols="6"
                        />

                        <div wire:key="documentation-idea-to-paper-draft">
                            <x-translation-workbench::ui.tw-graph.preview-tools
                                :dev="$dev"
                                :coordinates="$coordinates"
                            >
                                <div
                                    class="mt-4 overflow-x-auto overflow-y-clip rounded-lg border border-zinc-200 bg-white/70 dark:border-zinc-700 dark:bg-zinc-900/40">
                                    @include(
                                        'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.00-graph-final',
                                        [
                                            'ideaToPaperGraphId' => 'tw-graph-sample-idea-to-paper-thought-draft',
                                            'ideaToPaperDev' => true,
                                            'ideaToPaperCoordinates' => true,
                                        ]
                                    )
                                </div>
                            </x-translation-workbench::ui.tw-graph.preview-tools>
                        </div>
                    @endif
                </flux:tab.panel>

                {{-- Current Result --}}
                <flux:tab.panel name="idea-to-paper-result">
                    @if (!isset($documentationTabs) || $documentationTabs['results'] === 'idea-to-paper-result')
                        <x-translation-workbench::ui.common.separator-deep-reference-links />

                        <x-translation-workbench::ui.tw-graph.documentation-links
                            example="_graph-current-result"
                            gridCols="6"
                        />

                        <div wire:key="documentation-idea-to-paper-result">
                            <x-translation-workbench::ui.tw-graph.preview-tools
                                :dev="$dev"
                                :coordinates="$coordinates"
                            >
                                <div
                                    class="mt-4 overflow-x-auto overflow-y-clip rounded-lg border border-zinc-200 bg-white/70 dark:border-zinc-700 dark:bg-zinc-900/40">
                                    @include(
                                        'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper._graph-current-result',
                                        [
                                            'ideaToPaperGraphId' =>
                                                'tw-graph-sample-idea-to-paper-current-result',
                                            'ideaToPaperDev' => true,
                                            'ideaToPaperCoordinates' => true,
                                        ]
                                    )
                                </div>
                            </x-translation-workbench::ui.tw-graph.preview-tools>
                        </div>
                    @endif
                </flux:tab.panel>

                {{-- Flow Diagram --}}
                <flux:tab.panel name="idea-to-paper-flow-result">
                    @if (!isset($documentationTabs) || $documentationTabs['results'] === 'idea-to-paper-flow-result')
                        <x-translation-workbench::ui.common.separator-deep-reference-links />

                        <x-translation-workbench::ui.tw-graph.documentation-links
                            example="_graph-flow-diagram"
                            gridCols="6"
                        />

                        <div wire:key="documentation-idea-to-paper-flow-result">
                            <x-translation-workbench::ui.tw-graph.preview-tools
                                :dev="$dev"
                                :coordinates="$coordinates"
                            >
                                <div
                                    class="mt-4 overflow-x-auto overflow-y-clip rounded-lg border border-zinc-200 bg-white/70 dark:border-zinc-700 dark:bg-zinc-900/40">
                                    @include(
                                        'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper._graph-flow-diagram',
                                        [
                                            'ideaToPaperGraphId' => 'tw-graph-sample-idea-to-paper-flow-diagram',
                                            'ideaToPaperDev' => true,
                                            'ideaToPaperCoordinates' => true,
                                        ]
                                    )
                                </div>
                            </x-translation-workbench::ui.tw-graph.preview-tools>
                        </div>
                    @endif
                </flux:tab.panel>
            </flux:tab.group>
        </flux:callout>
    @endif

    <flux:context>
        <flux:card class="border-2 border-dashed px-16">
            <flux:text>Right click</flux:text>
        </flux:card>

        <flux:menu>
            <flux:menu.item icon="plus">New post</flux:menu.item>

            <flux:menu.separator />

            <flux:menu.submenu heading="Sort by">
                <flux:menu.radio.group>
                    <flux:menu.radio checked>Name</flux:menu.radio>
                    <flux:menu.radio>Date</flux:menu.radio>
                    <flux:menu.radio>Popularity</flux:menu.radio>
                </flux:menu.radio.group>
            </flux:menu.submenu>

            <flux:menu.submenu heading="Filter">
                <flux:menu.checkbox checked>Draft</flux:menu.checkbox>
                <flux:menu.checkbox checked>Published</flux:menu.checkbox>
                <flux:menu.checkbox>Archived</flux:menu.checkbox>
            </flux:menu.submenu>

            <flux:menu.separator />

            <flux:menu.item
                variant="danger"
                icon="trash"
            >Delete</flux:menu.item>
        </flux:menu>
    </flux:context>

</section>
