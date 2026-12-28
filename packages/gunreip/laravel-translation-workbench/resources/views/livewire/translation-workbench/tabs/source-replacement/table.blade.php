<div
    class="relative"
    @if ($sourceReplacementTasks->total() === 0 && empty($sourceReplacementTasks->awaitingScan)) data-source-list-empty @endif
    @if ($sourceReplacementTasks->allAssigned ?? false) data-source-all-assigned @endif
    @if ($sourceReplacementTasks->awaitingScan ?? 0) data-source-awaiting-scan @endif
    x-data="{
        get selectedIds() { return $wire.$parent.sourceReplacementGroup.finding_ids ?? [] },
        get followUpScanRunning() { return ['queued_apply', 'applying'].includes($wire.$parent.automaticWorkflowFollowUp.state) },
    }"
>
    <div class="flex flex-wrap items-center justify-between gap-2">
        <flux:callout.heading
            class="tabular-nums"
            icon="database-search"
        >
            {{ __('translation-workbench.tabs.findings') }}:
            <flux:callout.text>
                {{ number_format($sourceReplacementTasks->total()) }}
            </flux:callout.text>
        </flux:callout.heading>

        @if ($sourceReplacementTasks->awaitingScan ?? 0)
            <div class="ms-auto flex flex-wrap items-center justify-end gap-2">
                <flux:toggle
                    size="sm"
                    wire:model.live="includeAwaitingScan"
                    :label="__('Awaiting scan confirmation') . ' · ' . $sourceReplacementTasks->awaitingScan"
                >
                    <x-slot:icon>
                        <flux:icon.shrink class="group-data-checked:block text-(--color-accent-content) hidden size-5" />
                        <flux:icon.expand
                            class="group-data-checked:hidden size-5 text-zinc-500/85 dark:text-zinc-300/80" />
                    </x-slot:icon>
                </flux:toggle>
                <flux:button.group>
                    <flux:button
                        size="sm"
                        variant="outline"
                        color="red"
                        square
                        wire:click="$parent.openNewSourceScan"
                        :disabled="$testToken !== ''"
                        x-bind:disabled="followUpScanRunning || @js($testToken !== '')"
                    >
                        <flux:icon.arrow-path class="size-5" />
                    </flux:button>
                    <flux:button
                        size="sm"
                        variant="outline"
                        color="red"
                        wire:click="$parent.openNewSourceScan"
                        :disabled="$testToken !== ''"
                        x-bind:disabled="followUpScanRunning || @js($testToken !== '')"
                    >
                        {{ __('translation-workbench.buttons.run_new_scan') }}
                    </flux:button>
                </flux:button.group>
            </div>
        @endif
    </div>

    {{-- Table --}}
    <flux:table container:class="max-h-120 mt-3 overflow-auto app-table-scrollbar">
        {{-- Table Header Columns --}}
        <flux:table.columns
            class="app-table-header-rounded"
            sticky
        >
            {{-- Table Header Column Finding ID --}}
            <flux:table.column
                sortable
                :sorted="$sortColumn === 'finding'"
                :direction="$sortDirection"
                wire:click="sortBy('finding')"
            >
                <flux:tooltip>
                    <flux:callout.heading class="ml-2">
                        {{ __('translation-workbench.finding.finding_id') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.finding.finding_id')"
                        :text="__(
                            'Identifies the recorded occurrence in the source code. Each finding has its own ID.',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Key ID --}}
            <flux:table.column
                sortable
                :sorted="$sortColumn === 'key_id'"
                :direction="$sortDirection"
                wire:click="sortBy('key_id')"
            >
                <flux:tooltip>
                    <flux:callout.heading>
                        {{ __('translation-workbench.key.key_id') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.key.key_id')"
                        :text="__(
                            'translation-workbench.literal.database_id_of_the_assigned_translation_key_findings_that_share_a_key_have_the_same_key_id',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Translation key --}}
            <flux:table.column
                sortable
                :sorted="$sortColumn === 'key'"
                :direction="$sortDirection"
                wire:click="sortBy('key')"
            >
                <flux:tooltip>
                    <flux:callout.heading>
                        {{ __('translation-workbench.translation.translation_key') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.translation.translation_key')"
                        :text="__('The assigned key that the translation call should use at this occurrence.')"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column VS Code Link --}}
            <flux:table.column
                align="center"
                sortable
                :sorted="$sortColumn === 'source'"
                :direction="$sortDirection"
                wire:click="sortBy('source')"
            >
                <flux:tooltip>
                    <flux:callout.heading>
                        {{ __('translation-workbench.vsc.vsc') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.vsc.vsc')"
                        :text="__(
                            'Open the source file at the captured line and column in VS Code. Select this header to sort by source path and position.',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Captured source position --}}
            <flux:table.column>
                <flux:tooltip>
                    <flux:callout.heading>
                        {{ __('Captured source position') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('Captured source position')"
                        :text="__(
                            'File path, line and column recorded for the finding. Current check shows whether the position still matches.',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Captured expression --}}
            <flux:table.column
                sortable
                :sorted="$sortColumn === 'expression'"
                :direction="$sortDirection"
                wire:click="sortBy('expression')"
            >
                <flux:tooltip>
                    <flux:callout.heading>
                        {{ __('translation-workbench.expression.captured_expression') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.expression.captured_expression')"
                        :text="__('The translation call recorded when this source occurrence was captured.')"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Current check --}}
            <flux:table.column>
                <flux:tooltip>
                    <flux:callout.heading>
                        {{ __('Current check') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('Current check')"
                        :text="__(
                            'Compares the captured occurrence with the current file and checks replacement readiness. Run new scan indicates that the key is in the source and still needs scan confirmation.',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Select --}}
            <flux:table.column align="center">
                <flux:tooltip>
                    <flux:callout.heading>
                        <span class="sr-only">{{ __('Select') }}</span>
                        <flux:icon.square-mouse-pointer class="size-5" />
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('Select')"
                        :text="__(
                            'Select a finding to include the remaining occurrences for its key, even on other pages. Occurrences already using the key are excluded.',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Actions --}}
            <flux:table.column align="center">
                <flux:tooltip>
                    <flux:callout.heading>
                        {{ __('translation-workbench.action.actions') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.action.actions')"
                        :text="__(
                            'View the workflow status. Select the key group to compare a finding with the current source or preview its replacement.',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
        </flux:table.columns>
        {{-- Table Rows --}}
        <flux:table.rows>
            @forelse ($sourceReplacementTasks as $task)
                {{-- Table Row --}}
                <flux:table.row
                    :key="'source-replacement-'.$task['id']"
                    x-data="{ get selected() { return {{ $task['check_state'] === 'already_set' ? 'false' : 'true' }} && selectedIds.includes({{ (int) $task['id'] }}) } }"
                >
                    {{-- Table Row Column Finding ID --}}
                    <flux:table.cell class="tabular-nums">
                        <flux:callout.text class="ml-2">
                            #{{ $task['id'] }}
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Row Column Key ID --}}
                    <flux:table.cell class="tabular-nums">
                        <flux:callout.text>
                            #{{ $task['key_id'] }}
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Row Column Translation Key --}}
                    <flux:table.cell class="max-w-xs whitespace-normal">
                        <flux:callout.text>
                            <x-translation-workbench::ui.common.text-preview
                                :search="$search"
                                :case-sensitive="$caseSensitive"
                                :whole-word="$wholeWord"
                                :text="$task['full_name']"
                                :mono="true"
                                :length="60"
                                side="center"
                            />
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Row Column VS Code Link --}}
                    <flux:table.cell>
                        @php
                            $editorPath = str_replace(
                                '%2F',
                                '/',
                                rawurlencode(
                                    str_replace(
                                        '\\',
                                        '/',
                                        app(
                                            \Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment::class,
                                        )->root() .
                                            '/' .
                                            $task['path'],
                                    ),
                                ),
                            );
                            $editorUrl =
                                'vscode://vscode-remote/wsl+' .
                                rawurlencode((string) config('translation-workbench.editor.vscode_wsl_distro')) .
                                $editorPath .
                                ':' .
                                max(1, (int) $task['source_line']) .
                                ':' .
                                max(1, (int) $task['source_column']);
                        @endphp
                        <flux:tooltip>
                            <flux:button
                                type="button"
                                size="xs"
                                variant="ghost"
                                icon="external-link"
                                :href="$editorUrl"
                                :aria-label="__('translation-workbench.source.open_source_in_vs_code')"
                            />
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('translation-workbench.source.open_source_in_vs_code')"
                                :text="__(
                                    'Open the captured file, line and column. If the occurrence has moved, this scan position may be outdated.',
                                )"
                            >
                                <x-translation-workbench::ui.common.path-preview
                                    :search="$search"
                                    :case-sensitive="$caseSensitive"
                                    :whole-word="$wholeWord"
                                    :vsc="false"
                                    :path="$task['path']"
                                    :line="$task['source_line']"
                                    :column="$task['source_column']"
                                    :length="60"
                                    side="center"
                                    :tooltip="false"
                                />
                            </x-translation-workbench::ui.common.tooltip-content>
                        </flux:tooltip>
                    </flux:table.cell>
                    {{-- Table Row Column Captured Source Path --}}
                    <flux:table.cell class="max-w-xs whitespace-normal">
                        <flux:callout.text>
                            <x-translation-workbench::ui.common.path-preview
                                :search="$search"
                                :case-sensitive="$caseSensitive"
                                :whole-word="$wholeWord"
                                :vsc="false"
                                :path="$task['path']"
                                :line="$task['source_line']"
                                :column="$task['source_column']"
                                :length="60"
                                side="center"
                            />
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Row Column Captured Raw Expression --}}
                    <flux:table.cell class="max-w-xs whitespace-normal">
                        <flux:callout.text>
                            <x-translation-workbench::ui.common.text-preview
                                :text="$task['raw_expression']"
                                :mono="true"
                                :length="80"
                            />
                            <x-translation-workbench::ui.common.nested-call-badges
                                :parents="$task['nested_parents'] ?? []"
                                :members="$task['nested_members'] ?? []"
                            />
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Row Column Current Check --}}
                    <flux:table.cell>
                        @php
                            $nextStep = match ($task['check_detail']) {
                                \Gunreip\TranslationWorkbench\Generation\SourceReplacementPreview::REVISION_REQUIRED
                                    => __('Save source-language draft'),
                                \Gunreip\TranslationWorkbench\Generation\SourceReplacementPreview::REVIEW_REQUIRED
                                    => __('Approve source-language revision'),
                                \Gunreip\TranslationWorkbench\Generation\SourceReplacementPreview::PUBLICATION_REQUIRED
                                    => __('Publish source-language revision'),
                                default => null,
                            };
                        @endphp
                        <div class="flex flex-col items-start gap-1">
                            <flux:tooltip>
                                <flux:badge
                                    :color="$nextStep ? 'sky' : match($task['check_state']) {
                                        'ready' => 'green', 'already_set', 'scan_move', 'scan_surplus' => 'sky',
                                        default => 'amber'
                                    }"
                                    size="sm"
                                >
                                    {{ $nextStep ??
                                        match ($task['check_state']) {
                                            'ready' => __('Source occurrence matches'),
                                            'already_set' => __('Assigned key already in source'),
                                            'scan_move' => __('Move detected — save scan'),
                                            'scan_surplus' => __('translation-workbench.finding.surplus_finding_archive_when_saving_the_scan'),
                                            'scan_required' => __('Source position changed'),
                                            'possible_move' => __('Possible move'),
                                            'source_unavailable' => __('translation-workbench.source.source_unavailable'),
                                            'source_changed' => __('Changed during check'),
                                            'expression_missing' => __('Expression not found'),
                                            'ambiguous_matches' => __('translation-workbench.ambiguous.ambiguous_matches'),
                                            default => __('translation-workbench.attention.needs_attention'),
                                        } }}
                                </flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('Current source check')"
                                    :text="__($task['check_detail'])"
                                >
                                    <div class="space-y-2 tabular-nums">
                                        @if ($task['check_state'] === 'ready')
                                            <p>{{ __('This check confirms this source occurrence only. The replacement preview also checks other findings in the same file and whether the selected changes can be applied safely.') }}
                                            </p>
                                        @endif
                                        @if ($task['check_state'] === 'scan_required')
                                            <p>{{ __('The captured call no longer matches at the recorded position.') }}
                                            </p>
                                            @if (($task['raw_source_code_literal'] ?? null) === $task['full_name'])
                                                <p>{{ __('This finding was already captured with its assigned translation key.') }}
                                                </p>
                                            @endif
                                        @endif
                                        <p>{{ __('translation-workbench.position.captured_position') }}:
                                            {{ $task['source_line'] }}:{{ $task['source_column'] }}</p>
                                        @if (!empty($task['planned_position']))
                                            <p>{{ __('New position after saving the scan') }}:
                                                {{ $task['planned_position'] }}</p>
                                        @endif
                                        @foreach ($task['position_candidates'] ?? [] as $position)
                                            <p>{{ __('Text match — not yet assigned') }}:
                                                {{ $position['line'] }}:{{ $position['column'] }}</p>
                                        @endforeach
                                    </div>
                                </x-translation-workbench::ui.common.tooltip-content>
                            </flux:tooltip>
                            @if ($task['check_state'] === 'scan_required' || ($task['needs_scan'] ?? false))
                                <flux:badge
                                    size="sm"
                                    color="amber"
                                >{{ __('translation-workbench.buttons.run_new_scan') }}</flux:badge>
                            @endif
                        </div>
                    </flux:table.cell>
                    {{-- Table Body Row Column Select --}}
                    <flux:table.cell>
                        <div align="center">
                            @if ($task['check_state'] === 'already_set')
                                <flux:checkbox
                                    disabled
                                    :aria-label="__('Assigned key already in source')"
                                />
                            @else
                                <flux:checkbox
                                    x-effect="const checked = selected; $nextTick(() => { $el.checked = checked })"
                                    x-bind:disabled="selectedIds.length > 0"
                                    x-on:change="if (!selectedIds.length) {
                                        try { await $wire.$parent.selectSourceReplacementGroup({{ (int) $task['id'] }}) }
                                        finally { $el.checked = selected }
                                    }"
                                    :aria-label="__('Select remaining findings for key #:key', ['key' => $task['key_id']])"
                                />
                            @endif
                        </div>
                    </flux:table.cell>
                    {{-- Table Row Column Actions --}}
                    <flux:table.cell>
                        <div class="flex items-center gap-1">
                            <flux:tooltip>
                                <flux:button
                                    size="sm"
                                    variant="outline"
                                    color="amber"
                                    square
                                    wire:click="$parent.openWorkflowStatus({{ $task['id'] }})"
                                    wire:loading.attr="disabled"
                                    :aria-label="__('translation-workbench.workflow.workflow_status')"
                                >
                                    <flux:icon.queue-list size="6" />
                                </flux:button>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.workflow.workflow_status')"
                                    :text="__(
                                        'translation-workbench.literal.view_completed_and_outstanding_steps_for_finding_finding_and_its_assigned_translation_key',
                                        ['finding' => $task['id']],
                                    )"
                                />
                            </flux:tooltip>
                            <flux:tooltip>
                                <flux:button.group>
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        color="sky"
                                        square
                                        wire:click="$parent.openSourceComparison({{ $task['id'] }})"
                                        wire:loading.attr="disabled"
                                        x-bind:disabled="!selected"
                                    >
                                        <flux:icon.eye class="size-6" />
                                    </flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        color="sky"
                                        wire:click="$parent.openSourceComparison({{ $task['id'] }})"
                                        wire:loading.attr="disabled"
                                        x-bind:disabled="!selected"
                                    >
                                        {{ __('translation-workbench.source.compare_source') }}
                                    </flux:button>
                                </flux:button.group>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.source.compare_source')"
                                    :text="__(
                                        'Compare the captured occurrence with the current source. Select its key group first. No changes are saved.',
                                    )"
                                />
                            </flux:tooltip>
                            <flux:tooltip>
                                <flux:button.group>
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        color="teal"
                                        square
                                        wire:click="$parent.previewSelectedSource({{ $task['id'] }})"
                                        wire:loading.attr="disabled"
                                        x-bind:disabled="!selected ||
                                            {{ in_array($task['check_state'], ['ready', 'blocked', 'already_set'], true) ? 'false' : 'true' }}"
                                    >

                                        <flux:icon.code-xml class="size-6" />
                                    </flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        color="teal"
                                        wire:click="$parent.previewSelectedSource({{ $task['id'] }})"
                                        wire:loading.attr="disabled"
                                        x-bind:disabled="!selected ||
                                            {{ in_array($task['check_state'], ['ready', 'blocked', 'already_set'], true) ? 'false' : 'true' }}"
                                    >
                                        {{ __('translation-workbench.literal.source_replacement_preview') }}
                                    </flux:button>
                                </flux:button.group>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.literal.source_replacement_preview')"
                                    :text="__(
                                        'Select the key group and resolve changed or missing occurrences first. The preview checks this exact finding again and shows the current and proposed call. Opening it does not change any files.',
                                    )"
                                />
                            </flux:tooltip>
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                {{-- Table Row Empty State --}}
                <flux:table.row>
                    {{-- Table Row Column Empty State --}}
                    <flux:table.cell colspan="9">
                        <flux:callout.text>
                            {{ $sourceReplacementTasks->awaitingScan ?? 0 ? __('No open source replacements match the current filters.') : __('No matching active findings linked to published keys.') }}
                        </flux:callout.text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:pagination :paginator="$sourceReplacementTasks" />
</div>
