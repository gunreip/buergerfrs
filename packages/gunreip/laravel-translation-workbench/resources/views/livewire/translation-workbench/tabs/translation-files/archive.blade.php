<div>
    @php
        $statusLabel = fn(string $state) => match ($state) {
            'verified' => __('translation-workbench.checksum.checksum_verified'),
            'missing' => __('translation-workbench.file.archive_file_missing'),
            'mismatch' => __('translation-workbench.checksum.archive_checksum_mismatch'),
            'unlinked' => __('translation-workbench.workbench.no_workbench_record'),
            'active_missing' => __('translation-workbench.file.the_original_file_is_currently_absent'),
            'comparison_unavailable' => __(
                'translation-workbench.file.the_current_file_and_archive_could_not_be_compared',
            ),
            default => __('translation-workbench.archive.archive_file_unavailable'),
        };
    @endphp

    <flux:callout
        color="sky"
        icon="archive-box"
        :heading="__('translation-workbench.language.language_file_archive')"
        :text="__('translation-workbench.literal.the_archive_lists_removed_language_files_and_translation_keys_open_a_verified_backup')"
    >
        <x-translation-workbench::ui.common.filter-bar>
            <x-slot name="findingId">
                <flux:field class="min-w-0">
                    <x-translation-workbench::ui.common.filter-label
                        :heading="__('translation-workbench.language.main_language')"
                        :text="__(
                            'translation-workbench.literal.choose_a_main_language_to_show_records_for_that_language_and_its_variants',
                        )"
                    />
                    <flux:input.group>
                        <flux:input.group.prefix>
                            <flux:icon.search />
                        </flux:input.group.prefix>
                        <flux:select
                            variant="listbox"
                            searchable
                            clearable
                            wire:model.live="filterLanguage"
                            :aria-label="__('translation-workbench.language.main_language')"
                            :placeholder="__('translation-workbench.languages.all_languages')"
                        >
                            <flux:select.option value="">{{ __('translation-workbench.languages.all_languages') }}
                            </flux:select.option>
                            @foreach ($languageOptions as $locale)
                                <flux:select.option :value="$locale">
                                    <span class="inline-flex items-center gap-2">
                                        <flux:flag
                                            aria-hidden="true"
                                            :country="$flagCountries[$locale] ?? null"
                                            size="xs"
                                            circle
                                        />
                                        {{ $locale }}
                                    </span>
                                </flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:input.group>
                </flux:field>
            </x-slot>

            @if ($filterLanguage !== '')
                <x-slot name="keyId">
                    <flux:field
                        class="min-w-0"
                        wire:key="archive-locales-{{ $filterLanguage }}"
                    >
                        <x-translation-workbench::ui.common.filter-label
                            :heading="__('translation-workbench.language.language_variant')"
                            :text="__('Choose the exact locale within the selected main language.')"
                        />
                        <flux:input.group>
                            <flux:input.group.prefix>
                                <flux:icon.search />
                            </flux:input.group.prefix>
                            <flux:select
                                variant="listbox"
                                searchable
                                clearable
                                wire:model.live="filterLocale"
                                :aria-label="__('translation-workbench.language.language_variant')"
                                :placeholder="__('All variants')"
                            >
                                <flux:select.option value="">{{ __('All variants') }}</flux:select.option>
                                @foreach ($localeOptions as $locale)
                                    <flux:select.option :value="$locale">
                                        <span class="inline-flex items-center gap-2">
                                            <flux:flag
                                                aria-hidden="true"
                                                :country="$flagCountries[$locale] ?? null"
                                                size="xs"
                                                circle
                                            />
                                            {{ $locale }}
                                        </span>
                                    </flux:select.option>
                                @endforeach
                            </flux:select>
                        </flux:input.group>
                    </flux:field>
                </x-slot>
            @endif

            <x-slot name="search">
                <flux:field class="min-w-0">
                    <x-translation-workbench::ui.common.filter-label
                        :heading="__('Search archive')"
                        :text="__('Search by file path, language, editor, or removal reason.')"
                    />
                    <flux:input.group>
                        <flux:input.group.prefix>
                            <flux:icon.search />
                        </flux:input.group.prefix>
                        <flux:input
                            clearable
                            copyable
                            wire:model.live.debounce.300ms="search"
                            :aria-label="__('Search archive')"
                            :placeholder="__('File path, language, editor, or reason')"
                        />
                    </flux:input.group>
                </flux:field>
            </x-slot>

            <x-slot name="context">
                <flux:field class="min-w-0">
                    <x-translation-workbench::ui.common.filter-label
                        :heading="__('Edited by')"
                        :text="__('Filter by the account that confirmed the removal.')"
                    />
                    <flux:input.group>
                        <flux:input.group.prefix>
                            <flux:icon.user class="size-5" />
                        </flux:input.group.prefix>
                        <flux:select
                            variant="listbox"
                            searchable
                            clearable
                            options:class="min-w-84"
                            wire:model.live="filterActor"
                            :aria-label="__('Edited by')"
                            :placeholder="__('All users')"
                        >
                            <flux:select.option value="">{{ __('All users') }}</flux:select.option>
                            @foreach ($editorOptions as $id => $editor)
                                <flux:select.option
                                    :value="(string) $id"
                                    :label="$editor['name']"
                                    avatar="{{ $editor['avatarUrl'] }}"
                                />
                            @endforeach
                        </flux:select>
                    </flux:input.group>
                </flux:field>
            </x-slot>

            <x-slot name="perPage">
                <div class="flex min-w-0 items-end justify-end">
                    <flux:input.group>
                        <x-translation-workbench::ui.common.per-page-prefix />
                        <flux:select
                            class="w-32"
                            variant="listbox"
                            options:class="min-w-48"
                            wire:model.live="perPage"
                            :aria-label="__('translation-workbench.page.per_page')"
                        >
                            @foreach ($perPageOptions as $pageSize)
                                <flux:select.option
                                    :value="$pageSize"
                                    icon="list"
                                >{{ $pageSize }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:input.group>
                </div>
            </x-slot>
        </x-translation-workbench::ui.common.filter-bar>

        {{-- Table --}}
        <flux:table
            container:class="overflow-auto max-h-120 app-table-scrollbar"
            :paginate="$rows"
        >
            {{-- Table Header Rows --}}
            <flux:table.columns
                class="app-table-header-rounded"
                sticky
            >
                {{-- Table Header Row Column Original File --}}
                <flux:table.column
                    sortable
                    :sorted="$sortColumn === 'path'"
                    :direction="$sortDirection"
                    wire:click="sortBy('path')"
                >
                    <flux:tooltip>
                        <flux:callout.heading class="ml-2">{{ __('Original file') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Original file')"
                            :text="__(
                                'The original project path. For a backup without a Workbench record, the archive path is shown.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Row Column Language --}}
                <flux:table.column
                    sortable
                    :sorted="$sortColumn === 'locale'"
                    :direction="$sortDirection"
                    wire:click="sortBy('locale')"
                >
                    <flux:tooltip>
                        <flux:callout.heading>{{ __('admin.translation_list.meta.language') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('admin.translation_list.meta.language')"
                            :text="__('The locale of the original language file.')"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Row Column Removal type --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading>{{ __('Removal type') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Removal type')"
                            :text="__(
                                'Shows whether the whole file or only selected translation keys were removed.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Row Column Removed at --}}
                <flux:table.column
                    sortable
                    :sorted="$sortColumn === 'completed_at'"
                    :direction="$sortDirection"
                    wire:click="sortBy('completed_at')"
                >
                    <flux:tooltip>
                        <flux:callout.heading>{{ __('ui.remove.removed.removed-at') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('ui.remove.removed.removed-at')"
                            :text="__('The date and time the Workbench recorded the removal.')"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Row Column Edited by --}}
                <flux:table.column
                    sortable
                    :sorted="$sortColumn === 'actor'"
                    :direction="$sortDirection"
                    wire:click="sortBy('actor')"
                >
                    <flux:tooltip>
                        <flux:callout.heading>{{ __('Edited by') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Edited by')"
                            :text="__(
                                'The account that confirmed the removal. The account ID is shown if its name is unavailable.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Row Column Reason --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading>{{ __('ui.table.header.reason') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('ui.table.header.reason')"
                            :text="__('The reason recorded when the removal was confirmed.')"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Row Column Archive status --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading>{{ __('Archive status') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('Archive status')"
                            :text="__(
                                'Shows whether the backup matches the recorded checksum, is missing or has no Workbench record.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
                {{-- Table Header Row Column Actions --}}
                <flux:table.column>
                    <flux:tooltip>
                        <flux:callout.heading>{{ __('translation-workbench.action.actions') }}</flux:callout.heading>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('translation-workbench.action.actions')"
                            :text="__(
                                'Open the removal record to inspect the backup and compare it with the current file.',
                            )"
                        />
                    </flux:tooltip>
                </flux:table.column>
            </flux:table.columns>
            {{-- Table Body Rows --}}
            <flux:table.rows>
                @forelse ($rows as $row)
                    {{-- Table Body Row --}}
                    <flux:table.row :key="$row['id'] ?? $row['archive']">
                        {{-- Table Body Row Original File --}}
                        <flux:table.cell class="whitespace-normal">
                            <flux:callout.text class="break-anywhere ml-2 font-mono">
                                <x-ui.text.highlight
                                    :value="$row['path'] ?? '' ?: $row['archive']"
                                    :search="$searchTerm"
                                />
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Language --}}
                        <flux:table.cell>
                            <flux:callout.text class="flex items-center gap-2">
                                @if (isset($row['locale']))
                                    <flux:flag
                                        aria-hidden="true"
                                        :country="$flagCountries[$row['locale']] ?? null"
                                        size="xs"
                                        circle
                                    />
                                @endif
                                <x-ui.text.highlight
                                    :value="$row['locale'] ?? '—'"
                                    :search="$searchTerm"
                                />
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Removal type --}}
                        <flux:table.cell>
                            <flux:callout.text>
                                {{ match ($row['kind'] ?? null) {
                                    'language_entries_removed' => __('Selected translation keys'),
                                    'language_file_removed' => __('Entire file'),
                                    default => '—',
                                } }}
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Removed at --}}
                        <flux:table.cell>
                            @if (isset($row['completed_at']))
                                <x-ui.date-time.date-time :value="$row['completed_at']" />
                            @else
                                —
                            @endif
                        </flux:table.cell>
                        {{-- Table Body Row Edited by --}}
                        <flux:table.cell>
                            <flux:callout.text class="flex items-center gap-2">
                                @if ($row['actorHasProfile'])
                                    <flux:avatar
                                        class="shrink-0"
                                        aria-hidden="true"
                                        :src="$row['actorAvatarUrl']"
                                        :name="$row['actorName']"
                                        size="xs"
                                        circle
                                    />
                                @endif
                                <x-ui.text.highlight
                                    :value="$row['actorName'] ?? '—'"
                                    :search="$searchTerm"
                                />
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Reason --}}
                        <flux:table.cell class="whitespace-normal">
                            <flux:callout.text>
                                <x-ui.text.highlight
                                    :value="$row['reason'] ?? '—'"
                                    :search="$searchTerm"
                                />
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Archive status --}}
                        <flux:table.cell>
                            <flux:badge
                                size="sm"
                                :icon="match($row['state']) {
                                    'verified' => 'check',
                                    'missing', 'mismatch' => 'exclamation-circle',
                                    default => 'question-mark-circle',
                                }"
                                :color="match($row['state']) {
                                    'verified' => 'green',
                                    'missing', 'mismatch' => 'red',
                                    default => 'amber',
                                }"
                            >{{ $statusLabel($row['state']) }}</flux:badge>
                        </flux:table.cell>
                        {{-- Table Body Row Actions --}}
                        <flux:table.cell>
                            @if ($row['id'] !== null)
                                <flux:button.group>
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        square
                                        wire:click="openDetails({{ \Illuminate\Support\Js::from($row['id']) }}, '{{ $row['kind'] === 'language_entries_removed' ? 'removed' : 'snapshot' }}')"
                                    >
                                        <flux:icon.eye class="size-5" />
                                    </flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        wire:click="openDetails({{ \Illuminate\Support\Js::from($row['id']) }}, '{{ $row['kind'] === 'language_entries_removed' ? 'removed' : 'snapshot' }}')"
                                    >
                                        {{ __('View archive details') }}
                                    </flux:button>
                                </flux:button.group>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    {{-- Table Body Row Empty State --}}
                    <flux:table.row>
                        {{-- Table Body Row Empty State --}}
                        <flux:table.cell colspan="8">
                            <flux:callout.text class="ml-2">
                                {{ match (true) {
                                    $filterLanguage !== '' || $filterActor !== '' => __('No archive records match your filters.'),
                                    $searchTerm !== '' => __('No archive records match your search.'),
                                    default => __('No archived language files found.'),
                                } }}
                            </flux:callout.text>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:callout>

    <flux:modal
        class="w-full max-w-7xl"
        name="language-file-archive-details"
        wire:model="detailsOpen"
    >
        @if ($record !== null)
            <div class="space-y-4">
                <flux:heading
                    class="flex items-center gap-2"
                    size="xl"
                >
                    <flux:icon.file-exclamation-point class="size-8" />
                    {{ __('translation-workbench.language.language_file_archive') }}
                </flux:heading>
                <flux:callout
                    heading="{{ __('Language file archive overview') }}"
                    icon="target"
                    color="pink"
                >
                    <x-translation-workbench::ui.common.details class="mt-3">
                        <x-translation-workbench::ui.common.details.item
                            class="font-mono"
                            :label="__('Original file')"
                            :item="$record['path']"
                        />
                        <x-translation-workbench::ui.common.details.item
                            class="font-mono"
                            :label="__('Archive file')"
                            :item="$record['archive']"
                        />
                        <x-translation-workbench::ui.common.details.item
                            class="tabular-nums"
                            :label="__('SHA-256 checksum')"
                            :item="$record['sha256']"
                        />
                    </x-translation-workbench::ui.common.details>
                </flux:callout>

                @if (in_array($detail['state'], ['verified', 'active_missing', 'comparison_unavailable'], true))
                    <div class="flex flex-wrap justify-end gap-2">
                        @if ($record['kind'] === 'language_entries_removed')
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    square
                                    :variant="$mode === 'removed' ? 'filled' : 'outline'"
                                    :aria-pressed="$mode === 'removed' ? 'true' : 'false'"
                                    wire:click="$set('detailMode', 'removed')"
                                >
                                    <flux:icon.delete class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    :variant="$mode === 'removed' ? 'filled' : 'outline'"
                                    :aria-pressed="$mode === 'removed' ? 'true' : 'false'"
                                    wire:click="$set('detailMode', 'removed')"
                                >
                                    {{ __('Removed translation keys') }}
                                </flux:button>
                            </flux:button.group>
                        @endif
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                square
                                :variant="$mode === 'snapshot' ? 'filled' : 'outline'"
                                :aria-pressed="$mode === 'snapshot' ? 'true' : 'false'"
                                wire:click="$set('detailMode', 'snapshot')"
                            >
                                <flux:icon.file-check class="size=5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                :variant="$mode === 'snapshot' ? 'filled' : 'outline'"
                                :aria-pressed="$mode === 'snapshot' ? 'true' : 'false'"
                                wire:click="$set('detailMode', 'snapshot')"
                            >
                                {{ __('Complete archived file') }}
                            </flux:button>
                        </flux:button.group>
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                square
                                :variant="$mode === 'comparison' ? 'filled' : 'outline'"
                                :aria-pressed="$mode === 'comparison' ? 'true' : 'false'"
                                wire:click="$set('detailMode', 'comparison')"
                            >
                                <flux:icon.git-compare-arrows class="size-5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                :variant="$mode === 'comparison' ? 'filled' : 'outline'"
                                :aria-pressed="$mode === 'comparison' ? 'true' : 'false'"
                                wire:click="$set('detailMode', 'comparison')"
                            >
                                {{ __('Compare with current file') }}
                            </flux:button>
                        </flux:button.group>
                    </div>
                @endif

                @if ($detail['state'] !== 'verified')
                    <flux:callout
                        color="amber"
                        icon="badge-check"
                        :heading="$statusLabel($detail['state'])"
                    />
                @elseif ($mode === 'snapshot')
                    <flux:callout
                        color="amber"
                        icon="badge-check"
                        :heading="__('Complete archive file')"
                    >
                        <x-translation-workbench::ui.tw-graph.code-box
                            :source="$detail['snapshot']"
                            max-height="30rem"
                            :line-numbers="true"
                            :aria-label="__('Complete archived file')"
                        />
                    </flux:callout>
                @elseif ($detail['rows'] === [])
                    <flux:text>{{ __('No differences in translation values.') }}</flux:text>
                @else
                    <flux:callout
                        color="sky"
                        icon="badge-check"
                        heading="Language file archive content"
                    >
                        {{-- Table --}}
                        <flux:table container:class="max-h-120 overflow-auto app-table-scrollbar">
                            {{-- Table Header Row --}}
                            <flux:table.columns
                                class="app-table-header-rounded"
                                sticky
                            >
                                {{-- Table Header Row Column Translation Key --}}
                                <flux:table.column>
                                    <flux:callout.heading class="ml-2">
                                        {{ __('translation-workbench.translation.translation_key') }}
                                    </flux:callout.heading>
                                </flux:table.column>
                                {{-- Table Header Row Column Archived Value --}}
                                <flux:table.column>
                                    <flux:callout.heading>
                                        {{ __('Archived value') }}
                                    </flux:callout.heading>
                                </flux:table.column>
                                @if ($mode === 'comparison')
                                    {{-- Table Header Row Column Current Value --}}
                                    <flux:table.column>
                                        <flux:callout.heading>
                                            {{ __('Current value') }}
                                        </flux:callout.heading>
                                    </flux:table.column>
                                @endif
                            </flux:table.columns>
                            {{-- Table Body Rows --}}
                            <flux:table.rows>
                                @foreach ($detail['rows'] as $entry)
                                    {{-- Table Body Row --}}
                                    <flux:table.row :key="$entry['key']">
                                        {{-- Table Body Row Column Ttarnslation Key --}}
                                        <flux:table.cell>
                                            <flux:callout.text class="break-anywhere ml-2 whitespace-normal font-mono">
                                                {{ $entry['key'] }}
                                            </flux:callout.text>
                                        </flux:table.cell>
                                        {{-- Table Body Row Column Archived Value --}}
                                        <flux:table.cell>
                                            <flux:callout.text class="break-anywhere">
                                                {{ $entry['value'] === '' ? __('translation-workbench.translation.intentionally_empty_translation') : $entry['value'] ?? '—' }}
                                            </flux:callout.text>
                                        </flux:table.cell>
                                        @if ($mode === 'comparison')
                                            <flux:table.cell class="whitespace-normal">
                                                <flux:callout.text class="break-anywhere whitespace-pre-wrap">
                                                    {{ $entry['current'] === '' ? __('translation-workbench.translation.intentionally_empty_translation') : $entry['current'] ?? '—' }}
                                                </flux:callout.text>
                                            </flux:table.cell>
                                        @endif
                                    </flux:table.row>
                                @endforeach
                            </flux:table.rows>
                        </flux:table>
                    </flux:callout>
                @endif
            </div>
        @elseif ($this->detailsOpen)
            <flux:heading>{{ __('Archive record unavailable') }}</flux:heading>
        @endif
    </flux:modal>
</div>
