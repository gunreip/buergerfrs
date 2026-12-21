<flux:callout
    icon="exclamation-triangle"
    :color="$openSourceIssueTotal > 0 ? 'red' : 'sky'"
    :heading="__('translation-workbench.tabs.source_issues')"
    :text="$resolvedSourceIssues
        ?
        __('Saved source position decisions and issues resolved by a scan.') :
        ($showsManualSourceDecisions ?
            __('Open source issues and manual decisions saved since the last regular scan.') :
            __('Open finding positions from the latest saved scan and blocked source replacements.'))"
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
            'source_unavailable' => __('translation-workbench.source.source_unavailable'),
            'source_changed' => __('Source changed during check'),
            'duplicate' => __('Duplicate finding'),
        ];
        if ($showsManualSourceDecisions) {
            $observationLabels['manually_decided'] = __('Manually decided');
        }
        $resolutionLabels = [
            'source_movement_reconciled' => __('Moved manually'),
            'duplicate_source_capture_archived' => __('Archived as duplicate'),
            'source_removal_confirmed' => __('Archived as removed'),
            'complete_rescan' => __('Resolved by scan'),
        ];
        $archivable = array_fill_keys($archivableSourceIssueIds, true);
        $selected = array_intersect_key(array_fill_keys($selectedSourceIssues, true), $archivable);
    @endphp
    @include('translation-workbench::livewire.translation-workbench.tabs.source-issues.filters')
    @unless ($resolvedSourceIssues)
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
    @endunless
    {{-- Table --}}
    <flux:table container:class="max-h-120 overflow-auto app-table-scrollbar">
        {{-- Table Header Columns --}}
        <flux:table.columns class="app-table-header-rounded">
            {{-- Table Header Column Finding and captured position --}}
            <flux:table.column>
                <flux:tooltip>
                    <flux:callout.heading
                        class="ml-2"
                        tabindex="0"
                    >{{ __('Finding and captured position') }}</flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('Finding and captured position')"
                        :text="__('The saved finding ID, expression and source position used for comparison.')"
                    />
                </flux:tooltip>
            </flux:table.column>
            @if ($resolvedSourceIssues)
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading tabindex="0">{{ __('Resolution') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Resolution')"
                            :text="__(
                                'How the issue was resolved, either by a saved manual decision or by a scan.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading tabindex="0">{{ __('Resolved at') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Resolved at')"
                            :text="__('The date and time the Workbench recorded the decision or scan.')"
                        />
                    </flux:tooltip>
                </flux:table.column>
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading tabindex="0">{{ __('Related finding') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Related finding')"
                            :text="__(
                                'Open the successor finding after a move or the retained finding after duplicate archiving.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
            @else
                {{-- Table Header Column Blocked replacements --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading tabindex="0">{{ __('Blocked replacements') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Blocked replacements')"
                            :text="__(
                                'The findings and translation keys whose source replacements are waiting on this issue.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Column Cause --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading
                            class="ml-2"
                            tabindex="0"
                        >{{ __('Cause') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Cause')"
                            :text="__('Why the issue is open and whether a new scan or manual review is needed.')"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Column Source observations --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading tabindex="0">{{ __('Source observations') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Source observations')"
                            :text="__(
                                'What the current source check found, including possible moves and multiple matches.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Column Check --}}
                <flux:table.column align="center">
                    <flux:tooltip>
                        <span
                            class="inline-flex"
                            @if ($archivable === []) tabindex="0" @endif
                        >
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
                        </span>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Archive selection')"
                            :text="__(
                                'Select or clear eligible findings across all pages of the filtered results. Use Check selection to review them before archiving.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Column Actions --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading tabindex="0">{{ __('translation-workbench.action.actions') }}
                        </flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('translation-workbench.action.actions')"
                            :text="__(
                                'Compare the captured and current source or inspect a prepared replacement when available.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
            @endif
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
                    @if ($resolvedSourceIssues)
                        <flux:table.cell>
                            <flux:badge
                                size="sm"
                                color="green"
                            >
                                {{ $resolutionLabels[$issue['resolution']] }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell>
                            <time
                                datetime="{{ \Illuminate\Support\Carbon::parse($issue['resolved_at'])->toIso8601String() }}"
                            >
                                {{ \Illuminate\Support\Carbon::parse($issue['resolved_at'])->locale(app()->getLocale())->isoFormat('lll') }}
                            </time>
                        </flux:table.cell>
                        <flux:table.cell class="tabular-nums">
                            @if ($issue['successor'])
                                <flux:button
                                    size="sm"
                                    icon="eye"
                                    wire:click="open({{ (int) $issue['successor'] }})"
                                >
                                    #{{ $issue['successor'] }}
                                </flux:button>
                            @else
                                —
                            @endif
                        </flux:table.cell>
                    @elseif (isset($issue['resolution']))
                        <flux:table.cell>—</flux:table.cell>
                        <flux:table.cell>—</flux:table.cell>
                        <flux:table.cell class="w-36">
                            <flux:badge
                                size="sm"
                                color="green"
                                icon="check"
                            >
                                {{ $resolutionLabels[$issue['resolution']] }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell />
                        <flux:table.cell class="tabular-nums">
                            @if ($issue['successor'])
                                <flux:button
                                    size="sm"
                                    icon="eye"
                                    wire:click="open({{ (int) $issue['successor'] }})"
                                >
                                    #{{ $issue['successor'] }}
                                </flux:button>
                            @endif
                        </flux:table.cell>
                    @else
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
                                {{ match (true) {
                                    isset($issue['scan_move']) => __('Move detected · New scan required'),
                                    $issue['reason'] === 'covered' => __('Matching positions already covered'),
                                    $issue['reason'] === 'occupied_destination' => __('Matching position is occupied'),
                                    $issue['reason'] === 'source_usage' => __('Source usage needs review'),
                                    $issue['reason'] === 'ambiguous' || isset($issue['observations']['ambiguous']) => __('Manual review required'),
                                    $issue['reason'] === 'no_match' => __('Stored occurrence could not be matched'),
                                    default => $issue['blocker'] ?? __('Unresolved scan position'),
                                } }}
                            </flux:callout.text>
                            @if (isset($issue['scan_move']))
                                <span class="ml-2 tabular-nums">{{ $issue['scan_move'] }}</span>
                            @endif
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
                                                __(
                                                    'The call has the same parsed structure as the captured expression.',
                                                ),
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
                                    variant="outline"
                                    color="fuchsia"
                                    square
                                    wire:click="openSourceIssue({{ $issue['id'] }})"
                                >
                                    <flux:icon.scale class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    variant="outline"
                                    color="fuchsia"
                                    wire:click="openSourceIssue({{ $issue['id'] }})"
                                >
                                    {{ __('translation-workbench.source.compare_source') }}
                                </flux:button>
                            </flux:button.group>
                        </flux:table.cell>
                    @endif
                </flux:table.row>
            @empty
                {{-- Table Body Row Empty --}}
                <flux:table.row>
                    <flux:table.cell :colspan="$resolvedSourceIssues ? 4 : 6">
                        <flux:callout.text class="ml-2">
                            {{ $sourceIssueTotal ? __('No source issues match these filters.') : ($resolvedSourceIssues ? __('No resolved source issues.') : __('No open source issues.')) }}
                        </flux:callout.text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
    <flux:pagination :paginator="$sourceIssues" />
</flux:callout>
