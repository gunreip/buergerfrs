<x-translation-workbench::ui.common.heading-counter-group group="flow-switch-case-two-nested-3">
    <section class="mt-4 grid min-w-0 gap-4 lg:grid-cols-2">
        <flux:callout
            class="min-w-0"
            color="indigo"
            icon="file-text"
        >
            <flux:callout.heading>{{ __('2 nested CASEs in SWITCH (3)') }}</flux:callout.heading>
            <flux:callout.text>
                {{ __('Mixed sides: outer left / inner right and outer right / inner left. Grouped CASE entries open an independent format SWITCH. Its wider action lanes cross the outer published selection stem. Explicit line-jumps on the three inner action bridges and the return bridge mark crossings without connections.') }}
            </flux:callout.text>

            <x-translation-workbench::ui.common.separator-deep-reference-links />

            <x-translation-workbench::ui.tw-graph.documentation-links
                example="flow.switch-case.flow-switch-case-two-nested-3"
            />

            @php
                $docExampleSource = \Gunreip\TranslationWorkbench\Support\TwGraph\Documentation\ExampleSource::fromView(
                    'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.flow.switch-case.flow-switch-case-two-nested-3',
                );
            @endphp

            <x-translation-workbench::ui.common.separator-code-example-tw-graph />
            <flux:accordion
                transition
                exclusive
            >
                <flux:accordion.item expanded>
                    <flux:callout
                        icon="code"
                        color="indigo"
                    >
                        <x-translation-workbench::ui.common.heading-counter
                            example="flow-switch-case-two-nested-3-example-1"
                            variant="accordion"
                            :prefix-text="__('Complete example')"
                        >{{ __('Outer side="left" · Inner side="right"') }}</x-translation-workbench::ui.common.heading-counter>
                    </flux:callout>
                    <flux:accordion.content>
                        <x-translation-workbench::ui.tw-graph.code-box
                            class="mt-3">{{ $docExampleSource->example('flow-switch-case-two-nested-3-example-1') }}</x-translation-workbench::ui.tw-graph.code-box>
                    </flux:accordion.content>
                </flux:accordion.item>
                <flux:accordion.item>
                    <flux:callout
                        icon="code"
                        color="indigo"
                    >
                        <x-translation-workbench::ui.common.heading-counter
                            example="flow-switch-case-two-nested-3-example-2"
                            variant="accordion"
                            :prefix-text="__('Complete example')"
                        >{{ __('Outer side="right" · Inner side="left"') }}</x-translation-workbench::ui.common.heading-counter>
                    </flux:callout>
                    <flux:accordion.content>
                        <x-translation-workbench::ui.tw-graph.code-box
                            class="mt-3">{{ $docExampleSource->example('flow-switch-case-two-nested-3-example-2') }}</x-translation-workbench::ui.tw-graph.code-box>
                    </flux:accordion.content>
                </flux:accordion.item>
            </flux:accordion>
            <x-translation-workbench::ui.common.separator-props-used-tw-graph />
            <flux:callout color="indigo">
                <flux:callout.heading icon="variable">{{ __('Props and connections') }}</flux:callout.heading>
                <div class="mt-3 min-w-0 overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                    <flux:table container:class="max-h-80 app-table-scrollbar">
                        <flux:table.columns
                            class="dark:[&>tr>th]:bg-zinc-900 app-table-header-rounded"
                            sticky
                        >
                            <flux:table.column>{{ __('Prop / anchor') }}</flux:table.column>
                            <flux:table.column>{{ __('Default') }}</flux:table.column>
                            <flux:table.column>{{ __('Purpose') }}</flux:table.column>
                        </flux:table.columns>
                        <flux:table.rows>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>id</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>graph-id.switch</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Root ID for all generated switch elements.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>attach-to</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>null</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Attach the expression step to a preceding component output.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>side</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>left</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('left or right: direction of the case actions.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>direction</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>bottom-top</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('bottom-top or top-bottom: flow direction.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>case-expression</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>SWITCH expression; halfLong</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('A single expression step, before case selection.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>[]; at least one required</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Ordered cases with unique key, label and actionLabel. The key default is reserved.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].entries</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>[]</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Optional CASE entries with unique key, label and color. Each entry has its own lane; all entries merge before the group’s single actionLabel. Entry color defaults to the action color. The group’s stemLength positions the first input; entryStemLength sets all subsequent spacings.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].actionLabel.return</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>true</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('false leaves the case action output open for a nested block. Connect that block back explicitly; no direct return stem is drawn.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>.case.&lt;key&gt;.anchorNode-return</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>next route output</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Join the outer output rail here after the nested block. The next CASE stemLength reserves the vertical space.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].entryStemLength</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>max(3rem, twice arc-radius)</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Uniform spacing between the group’s inputs; explicit values must be at least 3rem. Does not change the first entry position. Odd input counts have a straight middle lane; even counts place the output between the middle inputs.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].label.align<br>cases[].entries[].label.align</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>center</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Text alignment: left, center or right. Supply label as an array with text and align. Other label options, including width and connectorLength, are preserved. A plain string remains valid.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>case-default</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>Default action; halfLong</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Action used when no case matches.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].exitLabel</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>BREAK; half</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Exit annotation after the case action (once per group). Supports text, align, width, color and connector options. Alignment defaults to center. Use false to hide the annotation; routing stays unchanged.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>case-default.label</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>DEFAULT; halfLong</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Entry annotation for the fallback; independent of its action text. Supports text, align, width, color and connector options. Alignment defaults to center. Use false to hide the annotation; routing stays unchanged.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>case-default.exitLabel</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>END SWITCH; half</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Annotation at the common output. Supports text, align, width, color and connector options. Alignment defaults to center. Use false to hide the annotation; routing stays unchanged.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>stem-length</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>10rem</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Default length of each entry stem, including the first case and DEFAULT.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>arc-radius</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>2.75rem</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('translation-workbench.literal.radius_of_the_two_arcs_in_each_case_route') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>bridge-length</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>2rem</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Minimum bridge length; shorter action labels are compensated so outputs align.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>color</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>inherited / zinc</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Expression, selection and shared return color.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].actionLabel.color<br>case-default.color</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>component color</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Explicit color for each action route.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>.anchorNode-end</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>common output</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('All case exits merge here before the independent continuation.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>case-expression.stemLength</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>stem-length</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Entry stem to the first case. This example explicitly uses 3rem.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].stemLength</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>stem-length</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Overrides the entry stem of that case. On the first case it takes precedence over case-expression.stemLength.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>case-default.stemLength</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>stem-length</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Overrides the entry stem of DEFAULT. These overrides do not change the stems inside the expression step.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].actionLabel.bridgeOutLength<br>case-default.bridgeOutLength</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>null</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('16rem here: keeps the crossing in the outgoing bridge, beyond the action text.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].actionLabel.lineJumps<br>case-default.lineJumps<br>parts.sideways
                                        :line-jumps</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>[]</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Explicit crossings: over identifies the crossed line, radius sets the jump size and side=top places it above the bridge. Missing or invalid crossings produce DEV mismatch diagnostics.') }}
                                </flux:table.cell>
                            </flux:table.row>
                        </flux:table.rows>
                    </flux:table>
                </div>
            </flux:callout>
            {{-- Language Code Examples --}}
            <x-translation-workbench::ui.tw-graph.language-examples
                source-view="translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.flow.switch-case.flow-switch-case-two-nested-3"
                example="switch-grouped-nested"
            >
                <flux:callout.text class="mt-2 text-sm">
                    {{ __('Draft, review and revision share Prepare editing and one inner switch on format. The inner break exits only the inner switch; the following outer break exits the outer switch.') }}
                </flux:callout.text>
                <flux:callout.text class="mt-2 text-sm">
                    {{ __('Action functions are supplied by the application. These are syntax excerpts; enclosing functions, classes and imports are omitted. C and C++ use enums instead of string cases. Left and right layouts represent the same logic unless different entry counts are shown.') }}
                </flux:callout.text>
            </x-translation-workbench::ui.tw-graph.language-examples>
        </flux:callout>
        {{-- Preview --}}
        <flux:callout
            class="min-w-0"
            color="emerald"
        >
            <flux:callout.heading icon="eye">{{ __('ui.labels.preview') }}</flux:callout.heading>
            <flux:callout.text class="mb-3">
                {{ __('Outer bridge-length=4rem and inner bridge-length=12rem create the crossings. Each inner action uses bridgeOutLength=16rem so the crossing lies on the outgoing bridge, outside its text. Four explicit lineJumps target outer.case.published.entry. CASE published reserves 32rem for the inner SWITCH and return. All values are editable in the example source.') }}
            </flux:callout.text>

            <x-translation-workbench::ui.tw-graph.preview-tools
                :dev="$dev ?? true"
                :coordinates="$coordinates ?? false"
            >
                <div class="mt-4 grid min-w-0 gap-4 xl:grid-cols-1">
                    <x-translation-workbench::ui.common.heading-counter
                        example="flow-switch-case-two-nested-3-example-1"
                        size="sm"
                    >
                        {{ __('Outer side="left" · Inner side="right"') }}
                    </x-translation-workbench::ui.common.heading-counter>
                    <div
                        class="overflow-x-auto rounded-lg border border-zinc-200 bg-white/70 dark:border-zinc-700 dark:bg-zinc-900/40">
                        {{-- flow-switch-case-two-nested-3-example-1:start --}}
                        <x-translation-workbench::ui.tw-graph
                            graph-id="idea-to-paper-flow-switch-case-two-nested-3"
                            :dev="true"
                            :coordinates="true"
                            color="cyan"
                            min-width="86rem"
                            min-height="80rem"
                            horizontal-padding="6rem"
                        >
                            <x-translation-workbench::ui.tw-graph.strang.flow-start
                                id="literature.switch.1.two-nested-3.start"
                                :start-label="['text' => ['Article request'], 'width' => 'default']"
                            />

                            {{-- Outer SWITCH: three CASE entries fuse before the shared action and inner SWITCH. --}}
                            <x-translation-workbench::ui.tw-graph.strang.flow-switch-case
                                id="literature.switch.1.two-nested-3.outer"
                                attach-to="literature.switch.1.two-nested-3.start.anchorNode-end"
                                side="left"
                                bridge-length="4rem"
                                stem-length="3rem"
                                color="cyan"
                                :case-expression="[
                                    'text' => ['SWITCH ($status)'],
                                    'width' => 'default',
                                    'stemLength' => '3rem',
                                ]"
                                :cases="[
                                    [
                                        'key' => 'editable',
                                        'entryStemLength' => '4rem',
                                        'entries' => [
                                            [
                                                'key' => 'draft',
                                                'label' => [
                                                    'text' => ['CASE draft'],
                                                    'width' => 'default',
                                                    'align' => 'left',
                                                ],
                                                'color' => 'amber',
                                            ],
                                            [
                                                'key' => 'review',
                                                'label' => [
                                                    'text' => ['CASE review'],
                                                    'width' => 'default',
                                                    'align' => 'left',
                                                ],
                                                'color' => 'orange',
                                            ],
                                            [
                                                'key' => 'revision',
                                                'label' => [
                                                    'text' => ['CASE revision'],
                                                    'width' => 'default',
                                                    'align' => 'left',
                                                ],
                                                'color' => 'violet',
                                            ],
                                        ],
                                        'actionLabel' => [
                                            'text' => ['Prepare editing'],
                                            'width' => 'default',
                                            'color' => 'amber',
                                            'return' => false,
                                        ],
                                        'exitLabel' => [
                                            'text' => ['Nested SWITCH'],
                                            'width' => 'default',
                                            'align' => 'right',
                                        ],
                                    ],
                                    [
                                        'key' => 'published',
                                        'stemLength' => '32rem',
                                        'label' => [
                                            'text' => ['CASE published'],
                                            'width' => 'default',
                                            'align' => 'left',
                                        ],
                                        'actionLabel' => [
                                            'text' => ['Display article'],
                                            'width' => 'default',
                                            'color' => 'green',
                                        ],
                                        'exitLabel' => ['text' => ['BREAK'], 'align' => 'right'],
                                    ],
                                ]"
                                :case-default="[
                                    'text' => ['Show status hint'],
                                    'width' => 'default',
                                    'color' => 'zinc',
                                    'label' => ['text' => ['DEFAULT'], 'width' => 'default', 'align' => 'left'],
                                    'exitLabel' => [
                                        'text' => ['END outer SWITCH'],
                                        'width' => 'default',
                                        'align' => 'right',
                                    ],
                                ]"
                            />

                            {{-- Inner SWITCH: choose an editor from the article format. --}}
                            <x-translation-workbench::ui.tw-graph.strang.flow-switch-case
                                id="literature.switch.1.two-nested-3.inner"
                                attach-to="literature.switch.1.two-nested-3.outer.case.editable.anchorNode-end"
                                side="right"
                                bridge-length="12rem"
                                stem-length="2rem"
                                color="amber"
                                :case-expression="[
                                    'text' => ['SWITCH ($format)'],
                                    'width' => 'default',
                                    'stemLength' => '3rem',
                                ]"
                                :cases="[
                                    [
                                        'key' => 'text',
                                        'label' => ['text' => ['CASE text'], 'width' => 'half', 'align' => 'right'],
                                        'actionLabel' => [
                                            'text' => ['Open text editor'],
                                            'bridgeOutLength' => '16rem',
                                            'lineJumps' => [
                                                [
                                                    'over' =>
                                                        'literature.switch.1.two-nested-3.outer.case.published.entry',
                                                    'radius' => '0.65rem',
                                                    'side' => 'top',
                                                ],
                                            ],
                                            'width' => 'default',
                                            'color' => 'violet',
                                        ],
                                    ],
                                    [
                                        'key' => 'image',
                                        'label' => ['text' => ['CASE image'], 'width' => 'half', 'align' => 'right'],
                                        'actionLabel' => [
                                            'text' => ['Open image editor'],
                                            'bridgeOutLength' => '16rem',
                                            'lineJumps' => [
                                                [
                                                    'over' =>
                                                        'literature.switch.1.two-nested-3.outer.case.published.entry',
                                                    'radius' => '0.65rem',
                                                    'side' => 'top',
                                                ],
                                            ],
                                            'width' => 'default',
                                            'color' => 'sky',
                                        ],
                                    ],
                                ]"
                                :case-default="[
                                    'text' => ['Open plain editor'],
                                    'bridgeOutLength' => '16rem',
                                    'lineJumps' => [
                                        [
                                            'over' => 'literature.switch.1.two-nested-3.outer.case.published.entry',
                                            'radius' => '0.65rem',
                                            'side' => 'top',
                                        ],
                                    ],
                                    'width' => 'default',
                                    'color' => 'orange',
                                    'label' => ['text' => ['DEFAULT'], 'width' => 'half', 'align' => 'right'],
                                    'exitLabel' => [
                                        'text' => ['END inner SWITCH'],
                                        'width' => 'default',
                                        'align' => 'left',
                                    ],
                                ]"
                            />

                            {{-- Return above the inner SWITCH to the outer CASE output rail. --}}
                            @php
                                $nestedGraphId = 'idea-to-paper-flow-switch-case-two-nested-3';
                                $innerEnd = \Gunreip\TranslationWorkbench\Support\TwGraph\AnchorRegistry::get(
                                    $nestedGraphId,
                                    'literature.switch.1.two-nested-3.inner.anchorNode-end',
                                );
                                $outerReturn = \Gunreip\TranslationWorkbench\Support\TwGraph\AnchorRegistry::get(
                                    $nestedGraphId,
                                    'literature.switch.1.two-nested-3.outer.case.editable.anchorNode-return',
                                );
                                $returnBridge =
                                    'calc(' . $innerEnd['x'] . ' - ' . $outerReturn['x'] . ' - (2 * 2.75rem))';
                            @endphp
                            <x-translation-workbench::ui.tw-graph.parts.sideways
                                id="literature.switch.1.two-nested-3.inner-return"
                                :anchor-start="$innerEnd"
                                side="left"
                                arc-radius="2.75rem"
                                :bridge-length="$returnBridge"
                                :line-jumps="[
                                    [
                                        'over' => 'literature.switch.1.two-nested-3.outer.case.published.entry',
                                        'radius' => '0.65rem',
                                        'side' => 'top',
                                    ],
                                ]"
                                color="amber"
                                :joint-arrow-end="true"
                                dev-counter-end="R"
                            />
                            @php
                                $returnEnd = \Gunreip\TranslationWorkbench\Support\TwGraph\AnchorRegistry::get(
                                    $nestedGraphId,
                                    'literature.switch.1.two-nested-3.inner-return.anchorNode-end',
                                );
                            @endphp
                            <x-translation-workbench::ui.tw-graph.parts.start
                                id="literature.switch.1.two-nested-3.inner-return.stem"
                                :anchor-start="$returnEnd"
                                return-to="literature.switch.1.two-nested-3.outer.case.editable.anchorNode-return"
                                :length="'calc(' . $outerReturn['y'] . ' - ' . $returnEnd['y'] . ')'"
                                :gradient="false"
                                :node-end="false"
                                :dev-counter-end="false"
                                color="amber"
                            />
                            <x-translation-workbench::ui.tw-graph.strang.flow-step
                                id="literature.switch.1.two-nested-3.continue"
                                attach-to="literature.switch.1.two-nested-3.outer.anchorNode-end"
                                color="fuchsia"
                                :step-label="['text' => ['Continue process'], 'width' => 'default']"
                            />
                        </x-translation-workbench::ui.tw-graph>
                        {{-- flow-switch-case-two-nested-3-example-1:end --}}
                    </div>

                    <x-translation-workbench::ui.common.heading-counter
                        example="flow-switch-case-two-nested-3-example-2"
                        size="sm"
                    >
                        {{ __('Outer side="right" · Inner side="left"') }}
                    </x-translation-workbench::ui.common.heading-counter>
                    <div
                        class="overflow-x-auto rounded-lg border border-zinc-200 bg-white/70 dark:border-zinc-700 dark:bg-zinc-900/40">
                        {{-- flow-switch-case-two-nested-3-example-2:start --}}
                        <x-translation-workbench::ui.tw-graph
                            graph-id="idea-to-paper-flow-switch-case-two-nested-3-right"
                            :dev="true"
                            :coordinates="true"
                            color="cyan"
                            min-width="86rem"
                            min-height="80rem"
                            horizontal-padding="6rem"
                        >
                            <x-translation-workbench::ui.tw-graph.strang.flow-start
                                id="literature.switch.1.two-nested-3-right.start"
                                :start-label="['text' => ['Article request'], 'width' => 'default']"
                            />

                            {{-- Outer SWITCH: three CASE entries fuse before the shared action and inner SWITCH. --}}
                            <x-translation-workbench::ui.tw-graph.strang.flow-switch-case
                                id="literature.switch.1.two-nested-3-right.outer"
                                attach-to="literature.switch.1.two-nested-3-right.start.anchorNode-end"
                                side="right"
                                bridge-length="4rem"
                                stem-length="3rem"
                                color="cyan"
                                :case-expression="[
                                    'text' => ['SWITCH ($status)'],
                                    'width' => 'default',
                                    'stemLength' => '3rem',
                                ]"
                                :cases="[
                                    [
                                        'key' => 'editable',
                                        'entryStemLength' => '4rem',
                                        'entries' => [
                                            [
                                                'key' => 'draft',
                                                'label' => [
                                                    'text' => ['CASE draft'],
                                                    'width' => 'default',
                                                    'align' => 'right',
                                                ],
                                                'color' => 'amber',
                                            ],
                                            [
                                                'key' => 'review',
                                                'label' => [
                                                    'text' => ['CASE review'],
                                                    'width' => 'default',
                                                    'align' => 'right',
                                                ],
                                                'color' => 'orange',
                                            ],
                                            [
                                                'key' => 'revision',
                                                'label' => [
                                                    'text' => ['CASE revision'],
                                                    'width' => 'default',
                                                    'align' => 'right',
                                                ],
                                                'color' => 'violet',
                                            ],
                                        ],
                                        'actionLabel' => [
                                            'text' => ['Prepare editing'],
                                            'width' => 'default',
                                            'color' => 'amber',
                                            'return' => false,
                                        ],
                                        'exitLabel' => [
                                            'text' => ['Nested SWITCH'],
                                            'width' => 'default',
                                            'align' => 'left',
                                        ],
                                    ],
                                    [
                                        'key' => 'published',
                                        'stemLength' => '32rem',
                                        'label' => [
                                            'text' => ['CASE published'],
                                            'width' => 'default',
                                            'align' => 'right',
                                        ],
                                        'actionLabel' => [
                                            'text' => ['Display article'],
                                            'width' => 'default',
                                            'color' => 'green',
                                        ],
                                        'exitLabel' => ['text' => ['BREAK'], 'align' => 'left'],
                                    ],
                                ]"
                                :case-default="[
                                    'text' => ['Show status hint'],
                                    'width' => 'default',
                                    'color' => 'zinc',
                                    'label' => ['text' => ['DEFAULT'], 'width' => 'default', 'align' => 'right'],
                                    'exitLabel' => [
                                        'text' => ['END outer SWITCH'],
                                        'width' => 'default',
                                        'align' => 'left',
                                    ],
                                ]"
                            />

                            {{-- Inner SWITCH: choose an editor from the article format. --}}
                            <x-translation-workbench::ui.tw-graph.strang.flow-switch-case
                                id="literature.switch.1.two-nested-3-right.inner"
                                attach-to="literature.switch.1.two-nested-3-right.outer.case.editable.anchorNode-end"
                                side="left"
                                bridge-length="12rem"
                                stem-length="2rem"
                                color="amber"
                                :case-expression="[
                                    'text' => ['SWITCH ($format)'],
                                    'width' => 'default',
                                    'stemLength' => '3rem',
                                ]"
                                :cases="[
                                    [
                                        'key' => 'text',
                                        'label' => ['text' => ['CASE text'], 'width' => 'half', 'align' => 'left'],
                                        'actionLabel' => [
                                            'text' => ['Open text editor'],
                                            'bridgeOutLength' => '16rem',
                                            'lineJumps' => [
                                                [
                                                    'over' =>
                                                        'literature.switch.1.two-nested-3-right.outer.case.published.entry',
                                                    'radius' => '0.65rem',
                                                    'side' => 'top',
                                                ],
                                            ],
                                            'width' => 'default',
                                            'color' => 'violet',
                                        ],
                                    ],
                                    [
                                        'key' => 'image',
                                        'label' => ['text' => ['CASE image'], 'width' => 'half', 'align' => 'left'],
                                        'actionLabel' => [
                                            'text' => ['Open image editor'],
                                            'bridgeOutLength' => '16rem',
                                            'lineJumps' => [
                                                [
                                                    'over' =>
                                                        'literature.switch.1.two-nested-3-right.outer.case.published.entry',
                                                    'radius' => '0.65rem',
                                                    'side' => 'top',
                                                ],
                                            ],
                                            'width' => 'default',
                                            'color' => 'sky',
                                        ],
                                    ],
                                ]"
                                :case-default="[
                                    'text' => ['Open plain editor'],
                                    'bridgeOutLength' => '16rem',
                                    'lineJumps' => [
                                        [
                                            'over' =>
                                                'literature.switch.1.two-nested-3-right.outer.case.published.entry',
                                            'radius' => '0.65rem',
                                            'side' => 'top',
                                        ],
                                    ],
                                    'width' => 'default',
                                    'color' => 'orange',
                                    'label' => ['text' => ['DEFAULT'], 'width' => 'half', 'align' => 'left'],
                                    'exitLabel' => [
                                        'text' => ['END inner SWITCH'],
                                        'width' => 'default',
                                        'align' => 'right',
                                    ],
                                ]"
                            />

                            {{-- Return above the inner SWITCH to the outer CASE output rail. --}}
                            @php
                                $nestedGraphId = 'idea-to-paper-flow-switch-case-two-nested-3-right';
                                $innerEnd = \Gunreip\TranslationWorkbench\Support\TwGraph\AnchorRegistry::get(
                                    $nestedGraphId,
                                    'literature.switch.1.two-nested-3-right.inner.anchorNode-end',
                                );
                                $outerReturn = \Gunreip\TranslationWorkbench\Support\TwGraph\AnchorRegistry::get(
                                    $nestedGraphId,
                                    'literature.switch.1.two-nested-3-right.outer.case.editable.anchorNode-return',
                                );
                                $returnBridge =
                                    'calc(' . $outerReturn['x'] . ' - ' . $innerEnd['x'] . ' - (2 * 2.75rem))';
                            @endphp
                            <x-translation-workbench::ui.tw-graph.parts.sideways
                                id="literature.switch.1.two-nested-3-right.inner-return"
                                :anchor-start="$innerEnd"
                                side="right"
                                arc-radius="2.75rem"
                                :bridge-length="$returnBridge"
                                :line-jumps="[
                                    [
                                        'over' => 'literature.switch.1.two-nested-3-right.outer.case.published.entry',
                                        'radius' => '0.65rem',
                                        'side' => 'top',
                                    ],
                                ]"
                                color="amber"
                                :joint-arrow-end="true"
                                dev-counter-end="R"
                            />
                            @php
                                $returnEnd = \Gunreip\TranslationWorkbench\Support\TwGraph\AnchorRegistry::get(
                                    $nestedGraphId,
                                    'literature.switch.1.two-nested-3-right.inner-return.anchorNode-end',
                                );
                            @endphp
                            <x-translation-workbench::ui.tw-graph.parts.start
                                id="literature.switch.1.two-nested-3-right.inner-return.stem"
                                :anchor-start="$returnEnd"
                                return-to="literature.switch.1.two-nested-3-right.outer.case.editable.anchorNode-return"
                                :length="'calc(' . $outerReturn['y'] . ' - ' . $returnEnd['y'] . ')'"
                                :gradient="false"
                                :node-end="false"
                                :dev-counter-end="false"
                                color="amber"
                            />
                            <x-translation-workbench::ui.tw-graph.strang.flow-step
                                id="literature.switch.1.two-nested-3-right.continue"
                                attach-to="literature.switch.1.two-nested-3-right.outer.anchorNode-end"
                                color="fuchsia"
                                :step-label="['text' => ['Continue process'], 'width' => 'default']"
                            />
                        </x-translation-workbench::ui.tw-graph>
                        {{-- flow-switch-case-two-nested-3-example-2:end --}}
                    </div>
                </div>
            </x-translation-workbench::ui.tw-graph.preview-tools>
            {{-- Path/To/File --}}
            <x-translation-workbench::ui.common.tw-graph-path-file
                path="packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-two-nested-3.blade.php"
                segments="3"
            />
        </flux:callout>
    </section>
</x-translation-workbench::ui.common.heading-counter-group>
