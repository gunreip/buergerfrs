<div class="space-y-3">
    @foreach (['source' => 'en', 'target' => $locale] as $field => $language)
        <flux:callout.text class="flex items-start gap-3">
            <span class="flex w-48 shrink-0 items-center gap-2 font-medium">
                @if ($flags[$language] ?? null)
                    <flux:tooltip :content="$language">
                        <span class="inline-flex" tabindex="0" role="img" aria-label="{{ $language }}">
                            <flux:flag :country="$flags[$language]" size="xs" circle aria-hidden="true" />
                        </span>
                    </flux:tooltip>
                @else
                    <span>{{ $language }}</span>
                @endif
                {{ $field === 'source' ? __('ui.source.source-language') : __('ui.target.target-language') }}
            </span>
            <span class="min-w-0 break-words whitespace-pre-wrap">{{ $details[$field] === '' ? __('translation-workbench.translation.empty_translation') : ($details[$field] ?? __('No translation available')) }}</span>
        </flux:callout.text>
    @endforeach
    @foreach (['linked' => $details['linked'], 'additional' => $additional] as $section => $rows)
        @php
            $selectable = $section === 'additional';
        @endphp
        <flux:table container:class="overflow-auto app-table-scrollbar">
            <flux:table.columns class="app-table-header-rounded [&>tr>th]:bg-transparent">
                <flux:table.column>
                    <flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-label
                            :label="__('translation-workbench.finding.finding_id')"
                            :text="__('Unique ID of this occurrence in the source code.')"
                        />
                    </flux:callout.heading>
                </flux:table.column>
                <flux:table.column>
                    <flux:callout.heading class="flex-wrap">
                        <x-translation-workbench::ui.common.tooltip-label
                            :label="__('Captured source expression')"
                            :text="__('Translation call recorded for this finding during the scan.')"
                        />
                        <flux:badge size="sm" :color="$selectable ? 'cyan' : 'green'" :icon="$selectable ? 'plus' : 'link'">
                            {{ $selectable ? __('Additional findings') : __('Linked findings') }} · {{ count($rows) }}
                        </flux:badge>
                    </flux:callout.heading>
                </flux:table.column>
                <flux:table.column>
                    <flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-label
                            :label="__('translation-workbench.literal.source_file')"
                            :text="__('File name followed by the line and column of the finding. Hover over the name to see the full path.')"
                        />
                    </flux:callout.heading>
                </flux:table.column>
                <flux:table.column align="center">
                    <flux:callout.heading class="justify-center">
                        <x-translation-workbench::ui.common.tooltip-label
                            :label="__('translation-workbench.vsc.vsc')"
                            :text="__('Open the source file at the recorded position in Visual Studio Code.')"
                        />
                    </flux:callout.heading>
                </flux:table.column>
                @if ($selectable)
                    <flux:table.column align="center">
                        <x-translation-workbench::ui.common.candidate-selection
                            :ids="$additional->pluck('id')->all()"
                            :label="__('Select all additional findings')"
                        />
                    </flux:table.column>
                @endif
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($rows as $row)
                    <flux:table.row>
                        <flux:table.cell>
                            <flux:callout.text>#{{ $row['id'] }}</flux:callout.text>
                        </flux:table.cell>
                        <flux:table.cell class="whitespace-normal break-all font-mono">
                            <flux:callout.text>{{ $row['raw_expression'] }}</flux:callout.text>
                        </flux:table.cell>
                        <flux:table.cell class="whitespace-normal break-all font-mono">
                            <flux:callout.text title="{{ $row['path'] }}">
                                {{ basename($row['path']) }}:{{ $row['source_line'] }}:{{ $row['source_column'] }}
                            </flux:callout.text>
                        </flux:table.cell>
                        <flux:table.cell align="center">
                            <x-translation-workbench::ui.common.vsc-link
                                :path="$row['path']"
                                :line="$row['source_line']"
                                :column="$row['source_column']"
                            />
                        </flux:table.cell>
                        @if ($selectable)
                            <flux:table.cell align="center">
                                <flux:checkbox
                                    value="{{ $row['id'] }}"
                                    x-model="$wire.linkedCandidateIds"
                                    :aria-label="__('translation-workbench.finding.select_finding_id', ['id' => $row['id']])"
                                />
                            </flux:table.cell>
                        @endif
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endforeach
</div>
