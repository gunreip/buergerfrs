<flux:callout
    icon="exclamation-triangle"
    :color="$sourceIssueTotal > 0 ? 'red' : 'sky'"
    :heading="__('translation-workbench.tabs.source_issues')"
    text="{{ __('Open finding positions from the latest saved scan and blocked source replacements.') }}"
>
    @php
        $observationLabels = [
            'reformatted' => __('translation-workbench.call.reformatted_call'),
            'changed' => __('translation-workbench.call.changed_call'),
            'moved' => __('Possible move'),
            'ambiguous' => __('Multiple candidates'),
            'occupied' => __('Position occupied'),
            'covered' => __('Matching positions already covered'),
            'expression_missing' => __('No matching call'),
            'source_unavailable' => __('Source unavailable'),
            'source_changed' => __('Source changed during check'),
            'duplicate' => __('Duplicate finding'),
        ];
        $archivable = array_fill_keys($archivableSourceIssueIds, true);
        $selected = array_intersect_key(array_fill_keys($selectedSourceIssues, true), $archivable);
    @endphp
    @include('translation-workbench::livewire.translation-workbench.tabs.source-issues.filters')
    <div class="mb-2 flex justify-end">
        <flux:button.group>
            <flux:button
                size="sm"
                square
                wire:click="prepareSourceIssueArchive"
                :disabled="$selected === []"
            >
                <flux:icon.play class="size-5" />
            </flux:button>
            <flux:button
                size="sm"
                wire:click="prepareSourceIssueArchive"
                :disabled="$selected === []"
            >
                {{ __('translation-workbench.selection.check_selection') }}
                @if ($selected)
                    · {{ count($selected) }}
                @endif
            </flux:button>
        </flux:button.group>
    </div>
    {{-- Table --}}
    <flux:table container:class="max-h-120 overflow-auto app-table-scrollbar">
        {{-- Table Header Columns --}}
        <flux:table.columns class="app-table-header-rounded">
            {{-- Table Header Column Finding and captured position --}}
            <flux:table.column>
                <flux:callout.heading class="ml-2">
                    {{ __('Finding and captured position') }}
                </flux:callout.heading>
            </flux:table.column>
            {{-- Table Header Column Blocked replacements --}}
            <flux:table.column>
                <flux:callout.heading>
                    {{ __('Blocked replacements') }}
                </flux:callout.heading>
            </flux:table.column>
            {{-- Table Header Column Cause --}}
            <flux:table.column>
                <flux:callout.heading class="ml-2">
                    {{ __('Cause') }}
                </flux:callout.heading>
            </flux:table.column>
            {{-- Table Header Column Source observations --}}
            <flux:table.column>
                <flux:callout.heading>
                    {{ __('Source observations') }}
                </flux:callout.heading>
            </flux:table.column>
            {{-- Table Header Column Check --}}
            <flux:table.column align="center">
                <flux:checkbox.all
                    wire:key="source-issues-check-all-{{ md5(implode(',', $archivableSourceIssueIds)) }}"
                    wire:change="toggleAllSourceIssues"
                    :data-eligible-findings="json_encode($archivableSourceIssueIds, JSON_THROW_ON_ERROR)"
                    x-data
                    x-effect="
                        const eligible = JSON.parse($el.dataset.eligibleFindings);
                        const selected = eligible.filter(id => $wire.selectedSourceIssues.includes(id)).length;
                        $el.checked = eligible.length > 0 && selected === eligible.length;
                        $el.indeterminate = selected > 0 && selected < eligible.length;
                    "
                    :disabled="$archivable === []"
                    :aria-label="__('Select all eligible findings across the filtered results')"
                />
            </flux:table.column>
            {{-- Table Header Column Actions --}}
            <flux:table.column>
                <flux:callout.heading class="mr-3">
                    {{ __('translation-workbench.action.actions') }}
                </flux:callout.heading>
            </flux:table.column>
        </flux:table.columns>
        {{-- Table Body Rows --}}
        <flux:table.rows>
            @forelse ($sourceIssues as $issue)
                {{-- Table Body Row --}}
                <flux:table.row :key="$issue['id']">
                    {{-- Table Body Row Column Finding and captured position --}}
                    <flux:table.cell class="max-w-sm whitespace-normal">
                        <x-translation-workbench::ui.common.details
                            class="ml-2"
                            label-width="6rem"
                            row-gap="0.125rem"
                        >
                            <x-translation-workbench::ui.common.details.item
                                class="tabular-nums"
                                :label="__('translation-workbench.finding.finding_id')"
                                :item="'#' . $issue['id']"
                            />
                            <x-translation-workbench::ui.common.details.item :label="__('Expression')">
                                <x-translation-workbench::ui.common.text-preview
                                    :text="$issue['raw_expression']"
                                    :length="56"
                                    :mono="true"
                                    :heading="__('Captured source expression')"
                                />
                            </x-translation-workbench::ui.common.details.item>
                            <x-translation-workbench::ui.common.details.item :label="__('Captured in')">
                                <x-translation-workbench::ui.common.path-preview
                                    :path="$issue['path']"
                                    :line="$issue['source_line']"
                                    :column="$issue['source_column']"
                                />
                            </x-translation-workbench::ui.common.details.item>
                        </x-translation-workbench::ui.common.details>
                    </flux:table.cell>
                    {{-- Table Body Row Column Blocked replacements --}}
                    <flux:table.cell class="max-w-xs whitespace-normal">
                        @forelse ($issue['affected'] ?? [] as $finding => $key)
                            <x-translation-workbench::ui.common.details
                                class="mt-2 first:mt-0"
                                label-width="6rem"
                                row-gap="0.125rem"
                            >
                                <x-translation-workbench::ui.common.details.item
                                    class="tabular-nums"
                                    :label="__('translation-workbench.finding.finding_id')"
                                    :item="'#' . $finding"
                                />
                                <x-translation-workbench::ui.common.details.item
                                    class="tabular-nums"
                                    :label="__('translation-workbench.key.key_id')"
                                    :item="'#' . $key"
                                />
                            </x-translation-workbench::ui.common.details>
                        @empty
                            —
                        @endforelse
                    </flux:table.cell>
                    {{-- Table Body Row Column Cause --}}
                    <flux:table.cell class="max-w-sm whitespace-normal">
                        <flux:callout.text class="ml-2">
                            {{ match ($issue['reason']) {
                                'ambiguous' => __('Several matching occurrences'),
                                'covered' => __('Matching positions already covered'),
                                'no_match' => __('Stored occurrence could not be matched'),
                                'occupied_destination' => __('Matching position is occupied'),
                                'source_usage' => __('Source usage needs review'),
                                default => $issue['blocker'] ?? __('Unresolved scan position'),
                            } }}
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Body Row Column Source observations --}}
                    <flux:table.cell class="w-36">
                        <div class="flex max-w-xs flex-wrap gap-1">
                            @if (!empty($issue['retained']))
                                @include(
                                    'translation-workbench::livewire.translation-workbench.shared.duplicate-finding-badge',
                                    ['retained' => $issue['retained'], 'findingId' => $issue['id']]
                                )
                            @endif
                            @foreach ($issue['observations'] as $kind => $count)
                                @php
                                    [$label, $color, $detail] = match ($kind) {
                                        'reformatted' => [
                                            $observationLabels['reformatted'],
                                            'sky',
                                            __('The call has the same parsed structure as the captured expression.'),
                                        ],
                                        'changed' => [
                                            $observationLabels['changed'],
                                            'amber',
                                            __(
                                                'The function and first argument match, but the call structure differs.',
                                            ),
                                        ],
                                        'moved' => [
                                            $observationLabels['moved'],
                                            'sky',
                                            __('A candidate occurs at a different line or column.'),
                                        ],
                                        'ambiguous' => [
                                            $observationLabels['ambiguous'],
                                            'amber',
                                            __('Compare the candidates to identify the original occurrence.'),
                                        ],
                                        'occupied' => [
                                            $observationLabels['occupied'],
                                            'red',
                                            __(
                                                'Another active finding is recorded at a candidate position. Compare source shows its finding ID.',
                                            ),
                                        ],
                                        'covered' => [
                                            $observationLabels['covered'],
                                            'sky',
                                            __(
                                                'Each matching position already has an active finding for this expression.',
                                            ),
                                        ],
                                        'expression_missing' => [
                                            $observationLabels['expression_missing'],
                                            'amber',
                                            __('No candidate was found in the current file.'),
                                        ],
                                        'source_unavailable' => [
                                            $observationLabels['source_unavailable'],
                                            'red',
                                            __('The source file could not be read.'),
                                        ],
                                        'source_changed' => [
                                            $observationLabels['source_changed'],
                                            'amber',
                                            __('The file changed while its positions were being checked.'),
                                        ],
                                    };
                                @endphp
                                <flux:tooltip>
                                    <flux:badge
                                        tabindex="0"
                                        size="sm"
                                        :color="$color"
                                    >
                                        {{ $label }}@if ($count > 1)
                                            · {{ $count }}
                                        @endif
                                    </flux:badge>
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="$label"
                                        :text="$detail"
                                    />
                                </flux:tooltip>
                            @endforeach
                        </div>
                    </flux:table.cell>
                    {{-- Table Body Row Check --}}
                    <flux:table.cell align="center">
                        @if (isset($archivable[$issue['id']]))
                            <flux:checkbox
                                wire:change="toggleSourceIssue({{ $issue['id'] }})"
                                :data-finding-id="(string) $issue['id']"
                                x-data
                                x-effect="$el.checked = $wire.selectedSourceIssues.includes($el.dataset.findingId)"
                                :aria-label="__('Select finding #:id for archiving', ['id' => $issue['id']])"
                            />
                        @endif
                    </flux:table.cell>
                    {{-- Table Body Row Column Actions --}}
                    <flux:table.cell>
                        @if (isset($issue['pending_run']))
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    wire:click="openSourceRun('{{ $issue['pending_run'] }}')"
                                >
                                    <flux:icon.package-open class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    wire:click="openSourceRun('{{ $issue['pending_run'] }}')"
                                >
                                    {{ __('Open prepared operation') }}
                                </flux:button>
                            </flux:button.group>
                        @endif
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                square
                                wire:click="openSourceIssue({{ $issue['id'] }})"
                            >
                                <flux:icon.scale class="size-5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                wire:click="openSourceIssue({{ $issue['id'] }})"
                            >
                                {{ __('Compare source') }}
                            </flux:button>
                        </flux:button.group>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6">
                        {{ $sourceIssueTotal ? __('No source issues match these filters.') : __('No open source issues.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
    <flux:pagination :paginator="$sourceIssues" />
</flux:callout>
