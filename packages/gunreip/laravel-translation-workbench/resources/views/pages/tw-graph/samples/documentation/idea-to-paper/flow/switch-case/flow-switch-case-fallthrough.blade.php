<x-translation-workbench::ui.common.heading-counter-group group="flow-switch-case-fallthrough">
    <section class="mt-4 grid min-w-0 gap-4 lg:grid-cols-2">
        <flux:callout
            class="min-w-0"
            color="indigo"
            icon="file-text"
        >
            <flux:callout.heading>{{ __('CASE fallthrough') }}</flux:callout.heading>
            <flux:callout.text>
                {{ __('One SWITCH expression selects a CASE. Draft prepares the article and falls through to Display article. Published enters Display article directly. Its break leaves the SWITCH. Other values use DEFAULT. Unlike grouped CASEs, fall-through executes two distinct actions in sequence.') }}
            </flux:callout.text>

            <x-translation-workbench::ui.common.separator-deep-reference-links />

            <x-translation-workbench::ui.tw-graph.documentation-links
                example="flow.switch-case.flow-switch-case-fallthrough"
            />

            @php
                $docExampleSource = \Gunreip\TranslationWorkbench\Support\TwGraph\Documentation\ExampleSource::fromView(
                    'translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.flow.switch-case.flow-switch-case-fallthrough',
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
                            example="flow-switch-case-fallthrough-example-1"
                            variant="accordion"
                            :prefix-text="__('Complete example')"
                        >{{ __('side="left"') }}</x-translation-workbench::ui.common.heading-counter>
                    </flux:callout>
                    <flux:accordion.content>
                        <x-translation-workbench::ui.tw-graph.code-box
                            class="mt-3">{{ $docExampleSource->example('flow-switch-case-fallthrough-example-1') }}</x-translation-workbench::ui.tw-graph.code-box>
                    </flux:accordion.content>
                </flux:accordion.item>
                <flux:accordion.item>
                    <flux:callout
                        icon="code"
                        color="indigo"
                    >
                        <x-translation-workbench::ui.common.heading-counter
                            example="flow-switch-case-fallthrough-example-2"
                            variant="accordion"
                            :prefix-text="__('Complete example')"
                        >{{ __('side="right"') }}</x-translation-workbench::ui.common.heading-counter>
                    </flux:callout>
                    <flux:accordion.content>
                        <x-translation-workbench::ui.tw-graph.code-box
                            class="mt-3">{{ $docExampleSource->example('flow-switch-case-fallthrough-example-2') }}</x-translation-workbench::ui.tw-graph.code-box>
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
                                    <code>cases[].actionLabel.bridgeOutLength<br>case-default.bridgeOutLength</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>calculated bridge length</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Explicit outgoing bridge length after the action. Fall-through does not shorten it automatically. Here 2rem keeps the outgoing bridge visible and separates this action exit from the break rail. For a normal break route, the incoming bridge compensates the outgoing override to keep the shared output aligned.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].fallThroughJoinLength</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>arc-radius</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('Offset into the next action’s incoming bridge for the joining Dot. Here 2.75rem; bridge-length is explicitly 4.75rem to leave 2rem before the text.') }}
                                </flux:table.cell>
                            </flux:table.row>
                            <flux:table.row>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>cases[].fallThrough</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    <code>false</code>
                                </flux:table.cell>
                                <flux:table.cell class="wrap-break-word whitespace-normal align-top">
                                    {{ __('true continues into the next action without testing its CASE. The default exit annotation becomes fall-through. Cannot be combined with actionLabel.return = false. All connecting arcs use arc-radius. The next stemLength must provide room for three arcs; bridge-length must explicitly provide room for the joining arc and its Dot.') }}
                                </flux:table.cell>
                            </flux:table.row>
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
                                    {{ __('Action used when no case matches. Set :case-default="false" to omit DEFAULT and render a plain bypass without an action. Existing examples retain their configured DEFAULT.') }}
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
                        </flux:table.rows>
                    </flux:table>
                </div>
            </flux:callout>
            {{-- Language Code Examples --}}
            <x-translation-workbench::ui.tw-graph.language-examples
                source-view="translation-workbench::pages.tw-graph.samples.documentation.idea-to-paper.flow.switch-case.flow-switch-case-fallthrough"
                example="switch-fallthrough"
            >
                <flux:callout.text class="mt-2 text-sm">
                    {{ __('Draft prepares the article and then displays it; published only displays it. C# requires goto case for this transfer. C++17 marks intentional fall-through with [[fallthrough]]; PHP, JavaScript, C and Java omit break.') }}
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
                {{ __('cases[].fallThrough = true connects the action output to the next action entry, after its CASE selection point. It does not test the next CASE again. The example explicitly sets arc-radius=2.75rem, bridge-length=4.75rem, actionLabel.bridgeOutLength=2rem, fallThroughJoinLength=2.75rem and the following stemLength=14rem. These values can be edited independently; fallThrough does not override them. A normal break skips all remaining actions.') }}
            </flux:callout.text>

            <x-translation-workbench::ui.tw-graph.preview-tools
                :dev="$dev ?? true"
                :coordinates="$coordinates ?? false"
            >
                <div class="mt-4 grid min-w-0 gap-4 xl:grid-cols-1">
                    <x-translation-workbench::ui.common.heading-counter
                        example="flow-switch-case-fallthrough-example-1"
                        size="sm"
                    >
                        {{ __('side="left"') }}
                    </x-translation-workbench::ui.common.heading-counter>
                    <div
                        class="overflow-x-auto rounded-lg border border-zinc-200 bg-white/70 dark:border-zinc-700 dark:bg-zinc-900/40">
                        {{-- flow-switch-case-fallthrough-example-1:start --}}
                        <x-translation-workbench::ui.tw-graph
                            graph-id="idea-to-paper-flow-switch-case-fallthrough"
                            :dev="true"
                            :coordinates="true"
                            color="cyan"
                            min-width="60rem"
                            min-height="58rem"
                            horizontal-padding="6rem"
                        >
                            <x-translation-workbench::ui.tw-graph.strang.flow-start
                                id="literature.switch.1.fallthrough.start"
                                :start-label="['text' => ['Article request'], 'width' => 'default']"
                            />
                            {{-- CASE draft falls through; CASE published executes only Display article. --}}
                            <x-translation-workbench::ui.tw-graph.strang.flow-switch-case
                                id="literature.switch.1.fallthrough.status"
                                attach-to="literature.switch.1.fallthrough.start.anchorNode-end"
                                side="left"
                                stem-length="5rem"
                                color="cyan"
                                arc-radius="2.75rem"
                                bridge-length="4.75rem"
                                :case-expression="[
                                    'text' => ['SWITCH ($status)'],
                                    'width' => 'default',
                                    'stemLength' => '3rem',
                                ]"
                                :cases="[
                                    [
                                        'key' => 'draft',
                                        'fallThrough' => true,
                                        'fallThroughJoinLength' => '2.75rem',
                                        'label' => ['text' => ['CASE draft'], 'width' => 'default', 'align' => 'left'],
                                        'actionLabel' => [
                                            'text' => ['Prepare article'],
                                            'width' => 'default',
                                            'color' => 'amber',
                                            'bridgeOutLength' => '2rem',
                                        ],
                                    ],
                                    [
                                        'key' => 'published',
                                        'stemLength' => '14rem',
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
                                    'exitLabel' => ['text' => ['END SWITCH'], 'width' => 'default', 'align' => 'right'],
                                ]"
                            />
                            <x-translation-workbench::ui.tw-graph.strang.flow-step
                                id="literature.switch.1.fallthrough.continue"
                                attach-to="literature.switch.1.fallthrough.status.anchorNode-end"
                                color="fuchsia"
                                :step-label="['text' => ['Continue process'], 'width' => 'default']"
                            />
                        </x-translation-workbench::ui.tw-graph>
                        {{-- flow-switch-case-fallthrough-example-1:end --}}
                    </div>

                    <x-translation-workbench::ui.common.heading-counter
                        example="flow-switch-case-fallthrough-example-2"
                        size="sm"
                    >
                        {{ __('side="right"') }}
                    </x-translation-workbench::ui.common.heading-counter>
                    <div
                        class="overflow-x-auto rounded-lg border border-zinc-200 bg-white/70 dark:border-zinc-700 dark:bg-zinc-900/40">
                        {{-- flow-switch-case-fallthrough-example-2:start --}}
                        <x-translation-workbench::ui.tw-graph
                            graph-id="idea-to-paper-flow-switch-case-fallthrough-right"
                            :dev="true"
                            :coordinates="true"
                            color="cyan"
                            min-width="60rem"
                            min-height="58rem"
                            horizontal-padding="6rem"
                        >
                            <x-translation-workbench::ui.tw-graph.strang.flow-start
                                id="literature.switch.1.fallthrough-right.start"
                                :start-label="['text' => ['Article request'], 'width' => 'default']"
                            />
                            {{-- CASE draft falls through; CASE published executes only Display article. --}}
                            <x-translation-workbench::ui.tw-graph.strang.flow-switch-case
                                id="literature.switch.1.fallthrough-right.status"
                                attach-to="literature.switch.1.fallthrough-right.start.anchorNode-end"
                                side="right"
                                stem-length="5rem"
                                color="cyan"
                                arc-radius="2.75rem"
                                bridge-length="4.75rem"
                                :case-expression="[
                                    'text' => ['SWITCH ($status)'],
                                    'width' => 'default',
                                    'stemLength' => '3rem',
                                ]"
                                :cases="[
                                    [
                                        'key' => 'draft',
                                        'fallThrough' => true,
                                        'fallThroughJoinLength' => '2.75rem',
                                        'label' => ['text' => ['CASE draft'], 'width' => 'default', 'align' => 'right'],
                                        'actionLabel' => [
                                            'text' => ['Prepare article'],
                                            'width' => 'default',
                                            'color' => 'amber',
                                            'bridgeOutLength' => '2rem',
                                        ],
                                    ],
                                    [
                                        'key' => 'published',
                                        'stemLength' => '14rem',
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
                                    'exitLabel' => ['text' => ['END SWITCH'], 'width' => 'default', 'align' => 'left'],
                                ]"
                            />
                            <x-translation-workbench::ui.tw-graph.strang.flow-step
                                id="literature.switch.1.fallthrough-right.continue"
                                attach-to="literature.switch.1.fallthrough-right.status.anchorNode-end"
                                color="fuchsia"
                                :step-label="['text' => ['Continue process'], 'width' => 'default']"
                            />
                        </x-translation-workbench::ui.tw-graph>
                        {{-- flow-switch-case-fallthrough-example-2:end --}}
                    </div>
                </div>
            </x-translation-workbench::ui.tw-graph.preview-tools>
            {{-- Path/To/File --}}
            <x-translation-workbench::ui.common.tw-graph-path-file
                path="packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-fallthrough.blade.php"
                segments="3"
            />
        </flux:callout>
    </section>
</x-translation-workbench::ui.common.heading-counter-group>
