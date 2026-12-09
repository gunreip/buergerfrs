<div>
    @php
        $statusLabel = fn (string $state) => match ($state) {
            'verified' => __('Checksum verified'),
            'missing' => __('Archive file missing'),
            'mismatch' => __('Archive checksum mismatch'),
            'unlinked' => __('No Workbench record'),
            'active_missing' => __('The original file is currently absent.'),
            'comparison_unavailable' => __('The current file and archive could not be compared.'),
            default => __('Archive file unavailable'),
        };
    @endphp

    <flux:callout
        color="sky"
        icon="archive-box"
        :heading="__('Language file archive')"
        :text="__('The archive lists removed language files and translation keys. Open a verified backup to see the original values and compare them with the current file.')"
    >
        <x-translation-workbench::ui.common.filter-bar>
            <x-slot name="findingId">
                <flux:field class="min-w-0">
                    <x-translation-workbench::ui.common.filter-label
                        :heading="__('Main language')"
                        :text="__('Choose a main language to show records for that language and its variants.')"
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
                            :aria-label="__('Main language')"
                            :placeholder="__('All languages')"
                        >
                            <flux:select.option value="">{{ __('All languages') }}</flux:select.option>
                            @foreach ($languageOptions as $locale)
                                <flux:select.option :value="$locale">
                                    <span class="inline-flex items-center gap-2">
                                        <flux:flag
                                            :country="$flagCountries[$locale] ?? null"
                                            size="xs"
                                            circle
                                            aria-hidden="true"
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
                    <flux:field class="min-w-0" wire:key="archive-locales-{{ $filterLanguage }}">
                        <x-translation-workbench::ui.common.filter-label
                            :heading="__('Language variant')"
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
                                :aria-label="__('Language variant')"
                                :placeholder="__('All variants')"
                            >
                                <flux:select.option value="">{{ __('All variants') }}</flux:select.option>
                                @foreach ($localeOptions as $locale)
                                    <flux:select.option :value="$locale">
                                        <span class="inline-flex items-center gap-2">
                                            <flux:flag
                                                :country="$flagCountries[$locale] ?? null"
                                                size="xs"
                                                circle
                                                aria-hidden="true"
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
                            wire:model.live="filterActor"
                            :aria-label="__('Edited by')"
                            :placeholder="__('All users')"
                        >
                            <flux:select.option value="">{{ __('All users') }}</flux:select.option>
                            @foreach ($editorOptions as $id => $editor)
                                <flux:select.option :value="(string) $id">
                                    <span class="inline-flex items-center gap-2">
                                        @if ($editor['hasProfile'])
                                            <flux:avatar
                                                :src="$editor['avatarUrl']"
                                                :name="$editor['name']"
                                                size="xs"
                                                circle
                                                aria-hidden="true"
                                            />
                                        @endif
                                        {{ $editor['name'] }}
                                    </span>
                                </flux:select.option>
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
                                <flux:select.option :value="$pageSize" icon="list">{{ $pageSize }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:input.group>
                </div>
            </x-slot>
        </x-translation-workbench::ui.common.filter-bar>

        <div class="mt-4 overflow-x-auto">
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
                    {-- Table Header Row Column Original File --}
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
                                :text="__('The original project path. For a backup without a Workbench record, the archive path is shown.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                    {-- Table Header Row Column Language --}
                    <flux:table.column
                        sortable
                        :sorted="$sortColumn === 'locale'"
                        :direction="$sortDirection"
                        wire:click="sortBy('locale')"
                    >
                        <flux:tooltip>
                            <flux:callout.heading>{{ __('Language') }}</flux:callout.heading>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('Language')"
                                :text="__('The locale of the original language file.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                    {-- Table Header Row Column Removal type --}
                    <flux:table.column>
                        <flux:tooltip>
                            <flux:callout.heading>{{ __('Removal type') }}</flux:callout.heading>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('Removal type')"
                                :text="__('Shows whether the whole file or only selected translation keys were removed.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                    {-- Table Header Row Column Removed at --}
                    <flux:table.column
                        sortable
                        :sorted="$sortColumn === 'completed_at'"
                        :direction="$sortDirection"
                        wire:click="sortBy('completed_at')"
                    >
                        <flux:tooltip>
                            <flux:callout.heading>{{ __('Removed at') }}</flux:callout.heading>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('Removed at')"
                                :text="__('The date and time the Workbench recorded the removal.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                    {-- Table Header Row Column Edited by --}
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
                                :text="__('The account that confirmed the removal. The account ID is shown if its name is unavailable.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                    {-- Table Header Row Column Reason --}
                    <flux:table.column>
                        <flux:tooltip>
                            <flux:callout.heading>{{ __('Reason') }}</flux:callout.heading>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('Reason')"
                                :text="__('The reason recorded when the removal was confirmed.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                    {-- Table Header Row Column Archive status --}
                    <flux:table.column>
                        <flux:tooltip>
                            <flux:callout.heading>{{ __('Archive status') }}</flux:callout.heading>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('Archive status')"
                                :text="__('Shows whether the backup matches the recorded checksum, is missing or has no Workbench record.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                    {-- Table Header Row Column Actions --}
                    <flux:table.column>
                        <flux:tooltip>
                            <flux:callout.heading class="mr-3">{{ __('Actions') }}</flux:callout.heading>
                            <x-translation-workbench::ui.common.tooltip-content
                                :heading="__('Actions')"
                                :text="__('Open the removal record to inspect the backup and compare it with the current file.')"
                            />
                        </flux:tooltip>
                    </flux:table.column>
                </flux:table.columns>
                {{-- Table Body Rows --}}
                <flux:table.rows>
                    @forelse ($rows as $row)
                        <flux:table.row :key="$row['id'] ?? $row['archive']">
                            <flux:table.cell class="whitespace-normal">
                                <span class="break-anywhere font-mono"><x-ui.text.highlight :value="($row['path'] ?? '') ?: $row['archive']" :search="$searchTerm" /></span>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:callout.text class="flex items-center gap-2">
                                    @if (isset($row['locale']))
                                        <flux:flag
                                            :country="$flagCountries[$row['locale']] ?? null"
                                            size="xs"
                                            circle
                                            aria-hidden="true"
                                        />
                                    @endif
                                    <x-ui.text.highlight :value="$row['locale'] ?? '—'" :search="$searchTerm" />
                                </flux:callout.text>
                            </flux:table.cell>
                            <flux:table.cell>
                                {{ match ($row['kind'] ?? null) {
                                    'language_entries_removed' => __('Selected translation keys'),
                                    'language_file_removed' => __('Entire file'),
                                    default => '—',
                                } }}
                            </flux:table.cell>
                            <flux:table.cell>
                                @if (isset($row['completed_at']))
                                    <x-ui.date-time.date-time :value="$row['completed_at']" />
                                @else
                                    —
                                @endif
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:callout.text class="flex items-center gap-2">
                                    @if ($row['actorHasProfile'])
                                        <flux:avatar
                                            :src="$row['actorAvatarUrl']"
                                            :name="$row['actorName']"
                                            size="xs"
                                            circle
                                            class="shrink-0"
                                            aria-hidden="true"
                                        />
                                    @endif
                                    <x-ui.text.highlight :value="$row['actorName'] ?? '—'" :search="$searchTerm" />
                                </flux:callout.text>
                            </flux:table.cell>
                            <flux:table.cell class="whitespace-normal"><x-ui.text.highlight :value="$row['reason'] ?? '—'" :search="$searchTerm" /></flux:table.cell>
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
                            <flux:table.cell>
                                @if ($row['id'] !== null)
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        wire:click="openDetails({{ \Illuminate\Support\Js::from($row['id']) }}, '{{ $row['kind'] === 'language_entries_removed' ? 'removed' : 'snapshot' }}')"
                                    >{{ __('View archive details') }}</flux:button>
                                @endif
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="8">{{ match (true) {
                                        $filterLanguage !== '' || $filterActor !== '' => __('No archive records match your filters.'),
                                        $searchTerm !== '' => __('No archive records match your search.'),
                                        default => __('No archived language files found.'),
                                    } }}</flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </flux:callout>

    <flux:modal name="language-file-archive-details" wire:model="detailsOpen" class="w-full max-w-5xl">
        @if ($record !== null)
            <div class="space-y-4">
                <flux:heading size="lg">{{ __('Language file archive') }}</flux:heading>
                <dl>
                    <dt>{{ __('Original file') }}</dt>
                    <dd class="break-anywhere font-mono">{{ $record['path'] }}</dd>
                    <dt>{{ __('Archive file') }}</dt>
                    <dd class="break-anywhere font-mono">{{ $record['archive'] }}</dd>
                    <dt>{{ __('SHA-256 checksum') }}</dt>
                    <dd class="break-anywhere font-mono">{{ $record['sha256'] }}</dd>
                </dl>
                @if (in_array($detail['state'], ['verified', 'active_missing', 'comparison_unavailable'], true))
                    <div class="flex flex-wrap gap-2">
                        @if ($record['kind'] === 'language_entries_removed')
                            <flux:button size="sm" :variant="$mode === 'removed' ? 'filled' : 'outline'"
                                :aria-pressed="$mode === 'removed' ? 'true' : 'false'" wire:click="$set('detailMode', 'removed')"
                            >{{ __('Removed translation keys') }}</flux:button>
                        @endif
                        <flux:button size="sm" :variant="$mode === 'snapshot' ? 'filled' : 'outline'"
                            :aria-pressed="$mode === 'snapshot' ? 'true' : 'false'" wire:click="$set('detailMode', 'snapshot')"
                        >{{ __('Complete archived file') }}</flux:button>
                        <flux:button size="sm" :variant="$mode === 'comparison' ? 'filled' : 'outline'"
                            :aria-pressed="$mode === 'comparison' ? 'true' : 'false'" wire:click="$set('detailMode', 'comparison')"
                        >{{ __('Compare with current file') }}</flux:button>
                    </div>
                @endif

                @if ($detail['state'] !== 'verified')
                    <flux:callout color="amber" :heading="$statusLabel($detail['state'])" />
                @elseif ($mode === 'snapshot')
                    <x-translation-workbench::ui.tw-graph.code-box
                        :source="$detail['snapshot']"
                        max-height="30rem"
                        :line-numbers="true"
                        :aria-label="__('Complete archived file')"
                    />
                @elseif ($detail['rows'] === [])
                    <flux:text>{{ __('No differences in translation values.') }}</flux:text>
                @else
                    <div class="max-h-96 overflow-auto">
                        <flux:table container:class="app-table-scrollbar">
                            <flux:table.columns class="app-table-header-rounded">
                                <flux:table.column>{{ __('Translation key') }}</flux:table.column>
                                <flux:table.column>{{ __('Archived value') }}</flux:table.column>
                                @if ($mode === 'comparison')
                                    <flux:table.column>{{ __('Current value') }}</flux:table.column>
                                @endif
                            </flux:table.columns>
                            <flux:table.rows>
                                @foreach ($detail['rows'] as $entry)
                                    <flux:table.row :key="$entry['key']">
                                        <flux:table.cell class="break-anywhere whitespace-normal font-mono">{{ $entry['key'] }}</flux:table.cell>
                                        <flux:table.cell class="whitespace-normal"><span class="break-anywhere whitespace-pre-wrap">{{ $entry['value'] === '' ? __('Intentionally empty translation') : ($entry['value'] ?? '—') }}</span></flux:table.cell>
                                        @if ($mode === 'comparison')
                                            <flux:table.cell class="whitespace-normal"><span class="break-anywhere whitespace-pre-wrap">{{ $entry['current'] === '' ? __('Intentionally empty translation') : ($entry['current'] ?? '—') }}</span></flux:table.cell>
                                        @endif
                                    </flux:table.row>
                                @endforeach
                            </flux:table.rows>
                        </flux:table>
                    </div>
                @endif
            </div>
        @elseif ($this->detailsOpen)
            <flux:heading>{{ __('Archive record unavailable') }}</flux:heading>
        @endif
    </flux:modal>
</div>
