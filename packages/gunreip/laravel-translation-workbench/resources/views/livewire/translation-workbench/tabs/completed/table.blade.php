<div class="relative mt-3">
    {{-- <flux:callout.heading>
        {{ __('Findings') }} · {{ $sourceReplacementTasks->total() }}
    </flux:callout.heading> --}}
    {{-- Table Completed --}}
    <flux:table container:class="max-h-120 overflow-auto app-table-scrollbar">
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
                    <flux:callout.heading class="ml-2">{{ __('translation-workbench.finding.finding_id') }}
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
                    <flux:callout.heading>{{ __('translation-workbench.key.key_id') }}</flux:callout.heading>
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
                    <flux:callout.heading>{{ __('translation-workbench.translation.translation_key') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.translation.translation_key')"
                        :text="__('The published key confirmed at this source occurrence by a scan.')"
                    />
                </flux:tooltip>
            </flux:table.column>
            <flux:table.column>
                <flux:callout.heading>{{ __('Published translation text') }}</flux:callout.heading>
            </flux:table.column>
            {{-- Table Header Column Source --}}
            <flux:table.column
                sortable
                :sorted="$sortColumn === 'source'"
                :direction="$sortDirection"
                wire:click="sortBy('source')"
            >
                <flux:tooltip>
                    <flux:callout.heading>{{ __('translation-workbench.source.source') }}</flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.source.source')"
                        :text="__('Path, line and column of the confirmed occurrence in the source file.')"
                    />
                </flux:tooltip>
            </flux:table.column>
            {{-- Table Header Column Actions --}}
            <flux:table.column align="center">
                <flux:tooltip>
                    <flux:callout.heading>{{ __('translation-workbench.action.actions') }}
                    </flux:callout.heading>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.action.actions')"
                        :text="__('View the workflow status or edit this completed finding.')"
                    />
                </flux:tooltip>
            </flux:table.column>
        </flux:table.columns>
        {{-- Table Body Rows --}}
        <flux:table.rows>
            @forelse ($sourceReplacementTasks as $task)
                {{-- Table Body Row --}}
                <flux:table.row :key="'completed-'.$task['id']">
                    {{-- Table Body Row Column Finding ID --}}
                    <flux:table.cell>
                        <flux:callout.text class="ml-2 tabular-nums">
                            #{{ $task['id'] }}
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Body Row Column Key ID --}}
                    <flux:table.cell>
                        <flux:callout.text class="tabular-nums">
                            #{{ $task['key_id'] }}
                        </flux:callout.text>
                    </flux:table.cell>
                    {{-- Table Body Row Column Translation key --}}
                    <flux:table.cell>
                        <x-translation-workbench::ui.common.text-preview
                            :text="$task['full_name']"
                            :search="$search"
                            :case-sensitive="$caseSensitive"
                            :whole-word="$wholeWord"
                            :mono="true"
                        />
                    </flux:table.cell>
                    <flux:table.cell class="min-w-48 max-w-md whitespace-normal">
                        <div class="space-y-1">
                            @forelse ($task['published_translations'] as $translation)
                                <div class="flex items-start gap-2">
                                    <flux:flag
                                        circle
                                        size="xs"
                                        :country="$translationFlagCountries[$translation['locale']] ?? null"
                                        :alt="$translation['locale']"
                                        :title="$translation['locale']"
                                    />
                                    <x-translation-workbench::ui.common.text-preview
                                        :text="$translation['value'] === '' ? __('Empty string') : $translation['value']"
                                        :search="$translationSearch"
                                        :case-sensitive="$translationCaseSensitive"
                                        :whole-word="$translationWholeWord"
                                        :lang="$translation['locale']"
                                    />
                                </div>
                            @empty
                                <flux:callout.text>—</flux:callout.text>
                            @endforelse
                        </div>
                    </flux:table.cell>
                    {{-- Table Body Row Column Source --}}
                    <flux:table.cell>
                        <x-translation-workbench::ui.common.path-preview
                            :path="$task['path']"
                            :line="$task['source_line']"
                            :column="$task['source_column']"
                            :search="$search"
                            :case-sensitive="$caseSensitive"
                            :whole-word="$wholeWord"
                        />
                    </flux:table.cell>
                    {{-- Table Body Row Column Actions --}}
                    <flux:table.cell align="center">
                        <div class="flex items-center justify-center gap-2">
                            <flux:button
                                size="sm"
                                variant="outline"
                                color="amber"
                                square
                                :tooltip="__('translation-workbench.workflow.workflow_status')"
                                :aria-label="__('translation-workbench.workflow.workflow_status')"
                                wire:click="$parent.openWorkflowStatus({{ $task['id'] }})"
                            >
                                <flux:icon.queue-list class="size-6" />
                            </flux:button>
                            @if ($testToken === '')
                                <x-translation-workbench::ui.common.working-history-link
                                    :finding="$task['id']"
                                    :locale="$targetLocale"
                                />
                            @endif
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    variant="outline"
                                    color="sky"
                                    square
                                    wire:click="$parent.open({{ $task['id'] }})"
                                >
                                    <flux:icon.package-open class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    variant="outline"
                                    color="sky"
                                    wire:click="$parent.open({{ $task['id'] }})"
                                >
                                    {{ __('translation-workbench.finding.edit_finding') }}
                                </flux:button>
                            </flux:button.group>
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                {{-- Table Body Row Empty --}}
                <flux:table.row>
                    {{-- Table Body Row Column Empty --}}
                    <flux:table.cell colspan="6">
                        <flux:callout.text>
                            {{ __('No matching completed findings.') }}
                        </flux:callout.text>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:pagination :paginator="$sourceReplacementTasks" />
</div>
