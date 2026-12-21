<flux:modal
    class="max-w-9/10 w-full"
    name="workbench-shared-findings"
    data-workbench-notice-form="shared-findings"
    wire:model="sharedOpen"
>
    <x-translation-workbench::ui.common.modal-loading
        :delay="false"
        :labels="[
            'sortSharedFindings' => __('Sorting matching findings …'),
            ...array_fill_keys(
                ['sharedPerPage', 'gotoPage', 'nextPage', 'previousPage', 'setPage'],
                __('Loading matching findings …'),
            ),
            ...array_fill_keys(['toggleAllSharedSelection', 'sharedSelection'], __('Updating finding selection …')),
            'reviewSharedAssignment' => __('Preparing shared key assignment preview …'),
            'assignSharedReferenceKey' => __('Loading finding …'),
            'sharedReason' => __('Updating assignment reason …'),
            'openAssignmentReason' => __('Loading assignment reasons …'),
        ]"
    />
    @if ($sharedOpen && $sharedRows)
        <div class="relative space-y-4">
            <flux:heading
                size="xl"
                icon="group"
            >
                {{ __('Shared / UI candidate') }} · #{{ $sharedFinding }}
            </flux:heading>
            @php
                $candidateCount = (int) ($sharedReference['candidates'] ?? 0);
                $sharedCount = (int) ($sharedReference['shared'] ?? 0);
                $countsMatch = $candidateCount === $sharedCount;
                $canAddSharedFindings = !empty($sharedReference['key_id']) && $sharedRows->total() > $sharedCount;
            @endphp
            <flux:text>
                {{ __('Active findings with the same source text and call arguments or the same assigned key, including the current finding. Select which findings should use the target key. Unselected findings keep their existing assignments.') }}
            </flux:text>
            <flux:callout
                color="sky"
                icon="scroll-text"
            >
                <flux:callout.heading>
                    {{ __('Captured literal') }}
                </flux:callout.heading>
                <flux:callout>
                    <flux:callout.text class="wrap-break-word whitespace-normal">
                        {!! nl2br(e(trim($sharedReference['literal'] ?? __('No captured literal available.')))) !!}
                    </flux:callout.text>
                </flux:callout>
            </flux:callout>

            @if (($sharedReference['status'] ?? null) === 'active' && !empty($sharedReference['key_id']))
                <flux:callout
                    color="green"
                    icon="key"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <flux:callout.heading class="ga-2 flex flex-wrap items-center">
                            {{ __('Shared target key') }}
                            <flux:icon.dot />{{ __('Translation key:') }}
                            <flux:callout.text>
                                #{{ $sharedReference['key_id'] }}
                            </flux:callout.text>
                        </flux:callout.heading>
                        <div>
                            <flux:tooltip>
                                <flux:badge
                                    inset="top bottom"
                                    :color="$countsMatch ? 'green' : 'amber'"
                                    icon="share-2"
                                >
                                    {{ __('Shared candidates') }} · {{ $candidateCount }}
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="__('Shared candidates')"
                                        :text="__(
                                            'Number of active findings that are candidates for this shared key, across all pages.',
                                        )"
                                    />
                                </flux:badge>
                            </flux:tooltip>
                            <flux:tooltip>
                                <flux:badge
                                    tabindex="0"
                                    inset="top bottom"
                                    :color="$countsMatch ? 'green' : 'red'"
                                    icon="language"
                                >
                                    {{ __('Shared translations') }} · {{ $sharedCount }}
                                </flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('Shared translations')"
                                    :text="__(
                                        'Number of active findings already using this target key, across all pages. This counts key assignments, not translated languages. Checked, disabled rows are already assigned; the current finding is always listed first.',
                                    )"
                                />
                            </flux:tooltip>
                        </div>
                    </div>
                    <flux:callout>
                        <flux:callout.text class="break-all">
                            {{ !empty($sharedReference['namespace']) ? $sharedReference['namespace'] . '::' : '' }}{{ $sharedReference['full_name'] ?? '' }}
                        </flux:callout.text>
                    </flux:callout>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                        <flux:callout.text>
                            {{ __('This is the saved key assignment of the current finding. Save a different key assignment in the editor first if needed.') }}
                        </flux:callout.text>
                    </div>
                </flux:callout>
            @else
                <flux:callout
                    color="amber"
                    :text="__('Assign a key to the active reference finding first.')"
                >
                    @if (($sharedReference['status'] ?? null) === 'active')
                        <x-slot name="actions">
                            <flux:button
                                size="sm"
                                icon="key"
                                wire:click="assignSharedReferenceKey"
                            >{{ __('translation-workbench.translation.assign_a_translation_key') }}</flux:button>
                        </x-slot>
                    @endif
                </flux:callout>
            @endif

            <flux:callout color="amber">
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <flux:callout.heading icon="share-2">
                        {{ __('Shared / UI candidates') }}
                    </flux:callout.heading>
                    <div class="ms-auto flex flex-wrap items-center gap-4">
                        <flux:input.group>
                            <x-translation-workbench::ui.common.per-page-prefix />
                            <flux:select
                                class="w-32"
                                size="sm"
                                variant="listbox"
                                options:class="min-w-48"
                                wire:model.live="sharedPerPage"
                                :aria-label="__('translation-workbench.page.per_page')"
                            >
                                @foreach ([10, 25, 50, 100] as $pageSize)
                                    <flux:select.option
                                        :value="$pageSize"
                                        icon="list"
                                    >{{ $pageSize }}</flux:select.option>
                                @endforeach
                            </flux:select>
                        </flux:input.group>
                    </div>
                </div>
                {{-- Table of shared findings: --}}
                <flux:checkbox.group>
                    <flux:table container:class="max-h-96 overflow-x-auto app-table-scrollbar">
                        {{-- Table Header --}}
                        <flux:table.columns
                            class="app-table-header-rounded"
                            sticky
                        >
                            {{-- Table HeaderColumn Finding --}}
                            <flux:table.column
                                sortable
                                :sorted="$sharedSort === 'finding'"
                                :direction="$sharedDirection"
                                wire:click="sortSharedFindings('finding')"
                            >
                                <flux:callout.text class="ml-2">
                                    {{ __('translation-workbench.finding.finding') }}
                                </flux:callout.text>
                            </flux:table.column>
                            {{-- Table Header Column Literal --}}
                            <flux:table.column
                                sortable
                                :sorted="$sharedSort === 'literal'"
                                :direction="$sharedDirection"
                                wire:click="sortSharedFindings('literal')"
                            >
                                <flux:callout.text>
                                    {{ __('translation-workbench.literal.literal') }}
                                </flux:callout.text>
                            </flux:table.column>
                            {{-- Table Header Column Source --}}
                            <flux:table.column
                                sortable
                                :sorted="$sharedSort === 'source'"
                                :direction="$sharedDirection"
                                wire:click="sortSharedFindings('source')"
                            >
                                <flux:callout.text>
                                    {{ __('translation-workbench.source.source') }}
                                </flux:callout.text>
                            </flux:table.column>
                            {{-- Table Header Column Suggested Key --}}
                            <flux:table.column
                                sortable
                                :sorted="$sharedSort === 'suggested_key'"
                                :direction="$sharedDirection"
                                wire:click="sortSharedFindings('suggested_key')"
                            >
                                <flux:callout.text>
                                    {{ __('translation-workbench.key.suggested_key') }}
                                </flux:callout.text>
                            </flux:table.column>
                            {{-- Table Header Column Select --}}
                            <flux:table.column align="center">
                                <flux:checkbox.all
                                    :disabled="$selectableSharedIds === []"
                                    :aria-label="__('Select or clear all eligible findings on this page')"
                                    :tooltip="__('Select or clear all eligible findings on this page. Selections on other pages are kept.')"
                                />
                                <flux:label>
                                    <flux:callout.heading class="mx-1">
                                        {{ __('translation-workbench.blade-var-only.count_parentheses', ['count' => count($selectableSharedIds)]) }}
                                    </flux:callout.heading>
                                </flux:label>
                                @if ($sharedRows->hasPages())
                                    @php
                                        $allPagesChecked =
                                            $allSharedCount > 0 && $allSharedSelected === $allSharedCount;
                                        $allPagesMixed = $allSharedSelected > 0 && !$allPagesChecked;
                                    @endphp
                                    <flux:checkbox.group class="inline-flex items-center align-middle">
                                        <flux:checkbox
                                            wire:key="shared-all-pages-{{ $sharedFinding }}-{{ $allSharedSelected }}-{{ $allSharedCount }}"
                                            wire:change="toggleAllSharedSelection"
                                            :checked="$allPagesChecked"
                                            :disabled="$allSharedCount === 0"
                                            :aria-label="__('All pages (:count)', ['count' => $allSharedCount])"
                                            :data-mixed="$allPagesMixed ? 'true' : 'false'"
                                            x-init="if ($el.dataset.mixed === 'true') {
                                                $el.indeterminate = true;
                                                $el.setAttribute('aria-checked', 'mixed')
                                            }"
                                        />
                                        <flux:label>
                                            <flux:callout.heading class="ml-1">
                                                {{ __('translation-workbench.blade-var-only.count_parentheses', ['count' => $allSharedCount]) }}
                                            </flux:callout.heading>
                                        </flux:label>
                                    </flux:checkbox.group>
                                @endif

                            </flux:table.column>
                            {{-- Table Header Column Translation Key / Assignment --}}
                            <flux:table.column
                                sortable
                                :sorted="$sharedSort === 'translation_key'"
                                :direction="$sharedDirection"
                                wire:click="sortSharedFindings('translation_key')"
                            >
                                <flux:callout.text>
                                    {{ __('Translation key / Assignment') }}
                                </flux:callout.text>
                            </flux:table.column>
                        </flux:table.columns>
                        {{-- Table Body Rows --}}
                        <flux:table.rows>
                            @forelse ($sharedRows as $match)
                                {{-- Table Body Row --}}
                                <flux:table.row :key="'shared-finding-'.$match['id']">
                                    {{-- Table Body Column Finding --}}
                                    <flux:table.cell>
                                        <flux:callout.text class="ml-2">
                                            #{{ $match['id'] }}
                                        </flux:callout.text>
                                    </flux:table.cell>
                                    {{-- Table Body Column Literal --}}
                                    <flux:table.cell class="wrap-break-word max-w-sm whitespace-normal">
                                        <flux:callout.text>
                                            {{ $match['literal'] ?? '—' }}
                                        </flux:callout.text>
                                    </flux:table.cell>
                                    {{-- Table Body Column Source --}}
                                    <flux:table.cell class="max-w-md whitespace-normal break-all">
                                        <x-translation-workbench::ui.common.path-preview
                                            :heading="__('translation-workbench.source.source')"
                                            :path="$match['path']"
                                            :line="$match['source_line']"
                                            :column="$match['source_column']"
                                            :length="60"
                                            side="center"
                                        />
                                    </flux:table.cell>
                                    {{-- Table Body Column Suggested Key --}}
                                    <flux:table.cell class="max-w-sm whitespace-normal break-all">
                                        <x-translation-workbench::ui.common.text-preview
                                            :mono="true"
                                            :heading="__('translation-workbench.key.suggested_key')"
                                            :text="$match['suggested_key'] ?? '—'"
                                            :length="60"
                                            side="center"
                                        />
                                    </flux:table.cell>
                                    {{-- Table Body Column Select --}}
                                    <flux:table.cell>
                                        <div class="flex items-center justify-center gap-2">
                                            @if (!empty($sharedReference['key_id']) && $match['key_id'] == $sharedReference['key_id'])
                                                <flux:checkbox
                                                    checked
                                                    disabled
                                                    :value="(string) $match['id']"
                                                    :aria-label="__('Finding #:id already uses this key', ['id' => $match['id']])"
                                                />
                                            @else
                                                <flux:checkbox
                                                    wire:model.live="sharedSelection"
                                                    :value="(string) $match['id']"
                                                    :disabled="!in_array((string) $match['id'], $selectableSharedIds, true)"
                                                    :aria-label="__('translation-workbench.finding.select_finding_id', ['id' =>
                                                        $match['id']
                                                    ])"
                                                />
                                            @endif
                                        </div>
                                    </flux:table.cell>
                                    {{-- Table Body Column Translation Key / Assignment --}}
                                    <flux:table.cell class="max-w-sm whitespace-normal break-all">
                                        @if ($match['key_id'])
                                            <flux:callout.text>
                                                #{{ $match['key_id'] }} · {{ $match['full_name'] }}
                                            </flux:callout.text>
                                            <div class="mt-1">
                                                @if ((int) $match['id'] === $sharedFinding)
                                                    <flux:badge
                                                        size="sm"
                                                        color="sky"
                                                        icon="search-check"
                                                    >{{ __('Current finding') }}</flux:badge>
                                                @endif
                                                @if ($match['key_id'] == ($sharedReference['key_id'] ?? null))
                                                    <flux:badge
                                                        class="mb-1"
                                                        color="green"
                                                        size="sm"
                                                        icon="key"
                                                    >
                                                        {{ __('Same assigned key') }}
                                                    </flux:badge>
                                                    <flux:tooltip>
                                                        <flux:badge
                                                            tabindex="0"
                                                            color="green"
                                                            size="sm"
                                                            icon="circle-dashed-check"
                                                        >
                                                            {{ __('Assignment reason') }}
                                                        </flux:badge>
                                                        <x-translation-workbench::ui.common.tooltip-content
                                                            :heading="__('Saved assignment reason')"
                                                            :text="$match['assignment_reason'] ??
                                                                __(
                                                                    'No explicit reason is recorded for this assignment.',
                                                                )"
                                                        />
                                                    </flux:tooltip>
                                                @else
                                                    <flux:badge
                                                        size="sm"
                                                        color="fuchsia"
                                                        icon="message-square-diff"
                                                    >
                                                        {{ __('Different assigned key') }}
                                                    </flux:badge>
                                                @endif
                                            </div>
                                        @else
                                            <flux:badge
                                                color="amber"
                                                size="sm"
                                                icon="circle-alert"
                                            >{{ __('translation-workbench.assigned.not_assigned') }}</flux:badge>
                                        @endif
                                    </flux:table.cell>
                                </flux:table.row>
                            @empty
                                {{-- Table Body Empty State --}}
                                <flux:table.row>
                                    {{-- Table Body Column Empty State --}}
                                    <flux:table.cell colspan="6">
                                        {{ __('No matching active findings.') }}
                                    </flux:table.cell>
                                </flux:table.row>
                            @endforelse
                        </flux:table.rows>
                    </flux:table>
                </flux:checkbox.group>

                <flux:callout.heading class="flex items-center justify-end">
                    {{ __('Matching findings:') }} <flux:callout.text>
                        {{ __('translation-workbench.blade-var-only.count', ['count' => $sharedRows->total()]) }}
                    </flux:callout.text>
                    @if (($sharedReference['status'] ?? null) === 'active' && !empty($sharedReference['key_id']))
                        <flux:icon.dot />{{ __('Already assigned:') }} <flux:callout.text>
                            {{ __(':count (#:id)', ['count' => $sharedCount, 'id' => $sharedFinding]) }}
                        </flux:callout.text>
                    @elseif (($sharedReference['status'] ?? null) === 'active')
                        <flux:icon.dot />{{ __('Current finding #:id', ['id' => $sharedFinding]) }}
                    @endif
                    <flux:icon.dot />{{ __('Selected for assignment:') }} <flux:callout.text>
                        {{ __('translation-workbench.blade-var-only.count', ['count' => count($sharedSelection)]) }}
                    </flux:callout.text>
                </flux:callout.heading>
            </flux:callout>

            <flux:pagination :paginator="$sharedRows" />

            @if (($sharedReference['status'] ?? null) === 'active' && !empty($sharedReference['key_id']))
                <flux:callout
                    color="green"
                    {{-- heading="{{ __('Shared / UI candidates assignment reason') }}" --}}
                    icon="pencil-line"
                >
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <flux:callout.heading>
                                {{ __('Shared / UI candidates assignment reason') }}
                            </flux:callout.heading>
                        </div>
                        @unless ($canAddSharedFindings)
                            <flux:tooltip>
                                <flux:badge
                                    tabindex="0"
                                    color="green"
                                    size="sm"
                                    icon="equal-approximately"
                                >
                                    {{ __('translation-workbench.assigned.already_assigned') }}
                                </flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.assigned.already_assigned')"
                                    :text="__(
                                        'All listed findings already use this key. No new assignment reason is needed. Saved reasons can be inspected beside each assigned finding.',
                                    )"
                                />
                            </flux:tooltip>
                        @endunless
                    </div>
                    <div class="grid items-end gap-3 md:grid-cols-[minmax(0,1fr)_auto]">
                        <flux:field class="min-w-0">
                            <flux:label class="shrink-0">
                                <flux:callout.heading>
                                    {{ __('Reason for assignment') }}
                                </flux:callout.heading>
                            </flux:label>
                            <flux:select
                                variant="listbox"
                                searchable
                                clearable
                                wire:model.live="sharedReason"
                                :invalid="$errors->has('sharedReason')"
                                :disabled="!$canAddSharedFindings || $sharedSelection === []"
                                x-data="{ reasonSearch: '' }"
                            >
                                <x-slot name="search">
                                    <flux:select.search x-model="reasonSearch" />
                                </x-slot>
                                <flux:select.option.create x-on:click="$wire.openAssignmentReason(reasonSearch, true)">
                                    {{ __('translation-workbench.create.create_a_translation_key_reason') }}
                                </flux:select.option.create>
                                @foreach (array_unique([...$assignmentReasonOptions, $sharedReason]) as $reasonOption)
                                    @continue($reasonOption === '')
                                    <flux:select.option :value="$reasonOption">{{ $reasonOption }}
                                    </flux:select.option>
                                @endforeach
                            </flux:select>
                        </flux:field>
                        <flux:button.group class="justify-self-end">
                            <flux:button
                                icon="check"
                                variant="filled"
                                color="green"
                                wire:click="reviewSharedAssignment"
                                :disabled="$sharedSelection === [] || mb_strlen(trim(
                                        $sharedReason)) <
                                    3 || mb_strlen(trim($sharedReason)) > 2000"
                                wire:loading.attr="disabled"
                                wire:target="sharedReason, sharedSelection, reviewSharedAssignment"
                            />
                            <flux:button
                                variant="filled"
                                color="green"
                                wire:click="reviewSharedAssignment"
                                :disabled="$sharedSelection === [] || mb_strlen(trim(
                                        $sharedReason)) <
                                    3 || mb_strlen(trim($sharedReason)) > 2000"
                                wire:loading.attr="disabled"
                                wire:target="sharedReason, sharedSelection, reviewSharedAssignment"
                            >
                                {{ __('Assign selected findings to this translation key') }}
                            </flux:button>
                        </flux:button.group>
                    </div>
                    <flux:callout.text>
                        {{ __('This is the reason for the assignment.') }}
                    </flux:callout.text>
                </flux:callout>
            @endif
        </div>
    @endif
</flux:modal>
