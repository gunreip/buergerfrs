@php
    $workSteps = [
        'translations' => [__('translation-workbench.edits.edit_translations'), 'language'],
        'review' => [__('Review translations'), 'eye-dashed'],
        'publication' => [__('Publish translations'), 'book-open'],
        'source' => [__('Check source replacement'), 'replace-all'],
        'scan' => [__('Confirm source by scan'), 'radar'],
        'complete' => [__('Completed according to saved records'), 'check-check'],
        'archived' => [__('No active linked findings'), 'package'],
        'resume_publication' => [__('Resume publication'), 'book-open'],
        'resume_source' => [__('Resume source replacement'), 'replace-all'],
    ];
@endphp

{{-- Table --}}
<flux:table container:class="max-h-120 overflow-auto app-table-scrollbar">
    {{-- Table Header Row --}}
    <flux:table.columns
        class="app-table-header-rounded"
        sticky
    >
        {{-- Table Header Column Key ID --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading class="ml-2">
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
        {{-- Table Header Column Translation Key --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.translation.translation_key') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.translation.translation_key')"
                    :text="__('Full name of the key being edited, including its namespace when present.')"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Findings --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.tabs.findings') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.tabs.findings')"
                    :text="__(
                        'Shows how many active findings share this key and which finding opens when you resume work.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Languages --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.languages.languages') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.languages.languages')"
                    :text="__(
                        'Flags identify the languages recorded for this key. Select a flag to see its locale.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Next Step --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.step.next_step') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.step.next_step')"
                    :text="__(
                        'Shows where to continue for this key. An unfinished publication or source replacement can be resumed here.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Column Last Manual Edit --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.edit.last_manual_edit') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.edit.last_manual_edit')"
                    :text="__('When the recorded workflow action took place and which user performed it.')"
                />
            </flux:tooltip>
        </flux:table.column>
        @if ($showAutomaticWorkflow ?? false)
            <flux:table.column align="center">
                <flux:tooltip>
                    <div class="flex items-center justify-center gap-2">
                        <flux:callout.heading>
                            <flux:icon.pencil-sparkles class="size-5" />
                            <flux:checkbox.all
                                class="hover:cursor-pointer"
                                :disabled="$automaticWorkflowEligible->isEmpty()"
                                :aria-label="__('translation-workbench.literal.select_or_clear_all_eligible_entries_on_this_page_for_the_automatic_workflow')"
                            />
                        </flux:callout.heading>
                    </div>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.workflow.automatic_workflow')"
                        :text="__(
                            'translation-workbench.literal.select_or_clear_all_eligible_entries_on_this_page_for_the_automatic_workflow',
                        )"
                    />
                </flux:tooltip>
            </flux:table.column>
        @endif
        {{-- Table Header Column Actions --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>
                    {{ __('translation-workbench.action.actions') }}
                </flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('translation-workbench.action.actions')"
                    :text="__('View the workflow status or resume work at the indicated step.')"
                />
            </flux:tooltip>
        </flux:table.column>
    </flux:table.columns>
    {{-- Table Body Rows --}}
    <flux:table.rows>
        @forelse ($workRows as $work)
            {{-- Table Body Row --}}
            <flux:table.row :key="'work-'.$work['key_id']">
                {{-- Table Body Column Key ID --}}
                <flux:table.cell>
                    <flux:callout.text class="ml-2">
                        #{{ $work['key_id'] }}
                    </flux:callout.text>
                </flux:table.cell>
                {{-- Table Body Column Translation Key --}}
                <flux:table.cell>
                    <x-translation-workbench::ui.common.text-preview
                        :search="$tab === 'in-progress' ? $workSearch : ''"
                        :case-sensitive="$textSearchOptions['workSearch']['case'] ?? false"
                        :whole-word="$textSearchOptions['workSearch']['word'] ?? false"
                        :text="($work['namespace'] !== '' ? $work['namespace'].'::' : '').$work['full_name']"
                        :heading="__('translation-workbench.translation.translation_key')"
                        :length="55"
                        :mono="true"
                    />
                </flux:table.cell>
                {{-- Table Body Column Finding --}}
                <flux:table.cell>
                    <div class="flex flex-col items-start gap-1">
                        <flux:callout.text>
                            {{ __(':count active', ['count' => $work['finding_count']]) }}
                        </flux:callout.text>
                        @if ($work['finding_count'] > 1)
                            <flux:badge
                                color="sky"
                                size="sm"
                                icon="search-check"
                            >{{ __('translation-workbench.key.shared_key') }}</flux:badge>
                        @endif
                        @if ($work['finding_id'])
                            @if (($linkWorkFindings ?? false) && $work['finding_count'] > 0)
                                <flux:badge
                                    class="cursor-pointer"
                                    type="button"
                                    as="button"
                                    size="sm"
                                    color="sky"
                                    icon="eye"
                                    wire:click="openFindingInList({{ (int) $work['finding_id'] }})"
                                >
                                    {{ __('View finding #:id', ['id' => $work['finding_id']]) }}
                                </flux:badge>
                            @else
                                <flux:callout.text class="text-xs">
                                    @if ($work['finding_count'] > 0)
                                        {{ __('Continue with finding #:id', ['id' => $work['finding_id']]) }}
                                    @else
                                        {{ __('Last linked finding #:id', ['id' => $work['finding_id']]) }}
                                    @endif
                                </flux:callout.text>
                            @endif
                        @endif
                    </div>
                </flux:table.cell>
                {{-- Table Body Column Language --}}
                <flux:table.cell>
                    <div class="flex flex-wrap items-center gap-1">
                        @foreach (array_filter(array_map('trim', explode(',', $work['locales'] ?? ''))) as $workLocale)
                            <flux:tooltip toggleable>
                                <flux:button
                                    type="button"
                                    square
                                    variant="ghost"
                                    size="xs"
                                    :aria-label="$workLocale"
                                >
                                    <flux:flag
                                        size="xs"
                                        circle
                                        :country="$translationFlagCountries[$workLocale] ?? null"
                                    />
                                </flux:button>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('admin.translation_list.meta.language')"
                                    :text="$workLocale"
                                />
                            </flux:tooltip>
                        @endforeach
                    </div>
                </flux:table.cell>
                {{-- Table Body Column NextStep --}}
                <flux:table.cell>
                    @php
                        [$stepLabel, $stepIcon] = match (true) {
                            !empty($work['open_publication']) => $workSteps['resume_publication'],
                            !empty($work['open_source']) => $workSteps['resume_source'],
                            default => $workSteps[$work['step']],
                        };
                    @endphp
                    <flux:badge
                        :color="$work['step'] === 'complete' ? 'green' : ($work['step'] === 'archived' ? 'zinc' : 'amber')"
                        size="sm"
                        :icon="$stepIcon"
                    >
                        {{ $stepLabel }}
                    </flux:badge>
                    @if ($work['source_pending'] > 0)
                        <flux:callout.text class="mt-1 text-xs">
                            {{ __('Source replacement pending: :count findings', ['count' => $work['source_pending']]) }}
                        </flux:callout.text>
                    @endif
                    @if (($work['scan_pending'] ?? 0) > 0)
                        <flux:callout.text class="mt-1 text-xs">
                            {{ __('Scan confirmation pending: :count', ['count' => $work['scan_pending']]) }}
                        </flux:callout.text>
                    @endif
                </flux:table.cell>
                {{-- Table Body ColumnLast Manual Edit --}}
                <flux:table.cell>
                    <div class="flex flex-col gap-1">
                        <x-ui.date-time.date-time :value="$work['occurred_at']" />
                        <flux:callout.text>
                            {{ $workActors[$work['actor_id']]['name'] ?? '' ?: __('User #:id', ['id' => $work['actor_id']]) }}
                        </flux:callout.text>
                    </div>
                </flux:table.cell>
                @if ($showAutomaticWorkflow ?? false)
                    <flux:table.cell align="center">
                        <flux:checkbox
                            :value="(string) $work['key_id']"
                            :aria-label="__('Include key #:key in the automatic workflow', ['key' => $work['key_id']])"
                            :disabled="!$automaticWorkflowEligible->has($work['key_id'])"
                        />
                    </flux:table.cell>
                @endif
                {{-- Table Body Column Actions --}}
                <flux:table.cell>
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:tooltip>
                            <flux:button
                                size="sm"
                                variant="outline"
                                square
                                wire:click="openWorkflowStatus({{ (int) $work['finding_id'] }})"
                                wire:loading.attr="disabled"
                                :disabled="!$work['finding_id']"
                                :aria-label="__('translation-workbench.workflow.workflow_status')"
                            >
                                <flux:icon.queue-list size="5" />
                            </flux:button>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('translation-workbench.workflow.workflow_status')"
                                :text="__(
                                    'View completed and outstanding steps for this finding and its assigned translation key.',
                                )"
                            />
                        </flux:tooltip>
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                variant="outline"
                                color="green"
                                square
                                wire:click="resumeWork({{ $work['key_id'] }})"
                                wire:loading.attr="disabled"
                                wire:target="resumeWork"
                                :disabled="!$work['finding_id']"
                            >
                                <flux:icon.arrow-right class="size-5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                variant="outline"
                                color="green"
                                wire:click="resumeWork({{ $work['key_id'] }})"
                                wire:loading.attr="disabled"
                                wire:target="resumeWork"
                                :disabled="!$work['finding_id']"
                            >
                                {{ empty($work['open_publication']) && empty($work['open_source']) && in_array($work['step'], ['complete', 'archived'], true) ? __('translation-workbench.workflow.workflow_status') : __('Continue working') }}
                            </flux:button>
                        </flux:button.group>
                    </div>
                </flux:table.cell>
            </flux:table.row>
        @empty
            {{-- Table Body Row Empty --}}
            <flux:table.row>
                {{-- Table Body Column Empty --}}
                <flux:table.cell :colspan="($showAutomaticWorkflow ?? false) ? 8: 7">
                    <flux:callout.text class="ml-2">
                        {{ __('No manually edited work items match this selection.') }}
                    </flux:callout.text>
                </flux:table.cell>
            </flux:table.row>
        @endforelse
    </flux:table.rows>
</flux:table>
