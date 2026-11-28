<flux:callout
    class="space-y-4"
    color="sky"
    icon="document-text"
    :heading="__('translation-workbench.tabs.translation_files')"
    :text="__('Existing language files and their translation groups. Source usage reflects active findings in the current scan data, including assigned keys.')"
>

    <div class="flex flex-wrap gap-4">
        <flux:callout.heading>
            {{ __('Files') }}:
            <x-ui.number :value="$translationFileData['rows']->total()" />
        </flux:callout.heading>
        <flux:icon.dot class="size-5" />
        <flux:callout.heading>
            {{ __('Distinct translation keys') }}: <x-ui.number :value="$translationFileData['uniqueKeys']" />
        </flux:callout.heading>
        <flux:icon.dot class="size-5" />
        <flux:callout.heading>
            {{ __('Language values') }}: <x-ui.number :value="$translationFileData['values']" />
        </flux:callout.heading>
        @if ($translationFileData['unreadable'])
            <flux:badge color="amber">{{ __('Counts exclude files requiring inspection.') }}</flux:badge>
        @endif
    </div>

    @include('translation-workbench::livewire.translation-workbench.tabs.translation-files.summary')

    @include('translation-workbench::livewire.translation-workbench.tabs.translation-files.filters')

    @include('translation-workbench::livewire.translation-workbench.tabs.translation-files.table')

</flux:callout>

<flux:modal
    class="w-full max-w-lg"
    name="translation-file-sort"
    wire:model="translationFileSortOpen"
>
    @if ($translationFileSortOpen)
        <div class="space-y-4">
            <flux:heading
                class="flex flex-wrap items-center gap-2"
                size="xl"
            ><flux:icon.arrow-down-a-z class="size-6 shrink-0" />
                {{ __('translation-workbench.sort.sort_language_file') }}
            </flux:heading>
            <flux:text>
                {{ __('Sort the keys in this language file alphabetically? Option groups keep their order.') }}
            </flux:text>
            <flux:callout
                color="sky"
                icon="document-text"
            >
                <flux:callout.heading class="flex flex-wrap items-center gap-2">
                    {{ __('Sort translation language file') }}
                    @if ($translationFileFlags[$translationFileData['sortLocale']] ?? null)
                        <flux:flag
                            :country="$translationFileFlags[$translationFileData['sortLocale']]"
                            size="xs"
                            circle
                        />
                    @endif
                </flux:callout.heading>
                <flux:callout.text class="break-all font-mono">
                    lang/{{ $translationFileToSort }}
                </flux:callout.text>
            </flux:callout>

            <flux:error name="translationFileSort" />

            <div class="flex flex-wrap justify-end gap-2">
                <x-ui.button.cancel
                    wire:click="cancelTranslationFileSort"
                    wire:loading.attr="disabled"
                    wire:target="sortTranslationFile"
                />
                <flux:button.group>
                    <flux:button
                        variant="primary"
                        square
                        wire:click="sortTranslationFile"
                        wire:loading.attr="disabled"
                        wire:target="sortTranslationFile"
                    >
                        <flux:icon.arrow-down-a-z class="size-6" />
                    </flux:button>
                    <flux:button
                        variant="primary"
                        wire:click="sortTranslationFile"
                        wire:loading.attr="disabled"
                        wire:target="sortTranslationFile"
                    >
                        {{ __('translation-workbench.sort.sort_language_file') }}
                    </flux:button>
                </flux:button.group>
            </div>
        </div>
    @endif
</flux:modal>

<flux:modal
    class="w-full max-w-7xl"
    name="translation-file-details"
>
    @if ($translationFileData['detail'])
        @php
            $fileDetail = $translationFileData['detail'];
        @endphp
        <div class="space-y-4">
            <flux:heading
                class="flex items-center gap-2"
                size="xl"
            >
                <flux:icon.receipt-text class="size-8 shrink-0" />
                {{ __('Translation file details') }}
            </flux:heading>

            <flux:callout
                color="sky"
                icon="file-input"
                heading="Translation file path"
                text="{{ __('Source usage is based on the latest captured findings. Dynamic key construction may require a separate usage decision.') }}"
            >
                <x-translation-workbench::ui.common.path-preview
                    :path="$fileDetail['path']"
                    :length="100"
                />
            </flux:callout>

            <flux:callout
                color="amber"
                icon="search"
            >
                <flux:field>
                    <x-translation-workbench::ui.common.filter-label
                        :heading="__('Translation key or text')"
                        :text="__(
                            'Search keys and translation texts in this file. A match in either column includes the entry. Use Match case or Whole word to narrow the results.',
                        )"
                    />
                    <flux:input.group>
                        <flux:input.group.prefix>
                            <flux:icon.search class="size-6" />
                        </flux:input.group.prefix>
                        <x-translation-workbench::ui.common.search-input
                            wire:model.live.debounce.300ms="translationFileKeySearch"
                            :placeholder="__('Search translation keys or texts')"
                            :case-sensitive="$textSearchOptions['translationFileKeySearch']['case'] ?? false"
                            :whole-word="$textSearchOptions['translationFileKeySearch']['word'] ?? false"
                            case-action="toggleTextSearchOption('translationFileKeySearch', 'case')"
                            word-action="toggleTextSearchOption('translationFileKeySearch', 'word')"
                        />
                    </flux:input.group>
                </flux:field>
            </flux:callout>

            <flux:callout color="blue">
                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                    <flux:callout.heading icon="language">
                        {{ __('Translation details') }}
                    </flux:callout.heading>
                    <div class="ms-auto">
                        <flux:input.group>
                            <x-translation-workbench::ui.common.per-page-prefix />
                            <flux:select
                                class="w-32"
                                size="sm"
                                variant="listbox"
                                options:class="min-w-48"
                                wire:model.live="translationFileKeysPerPage"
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
                {{-- Table of Translation Files --}}
                <flux:table container:class="overflow-auto max-h-160 rounded-t-lg">
                    {{-- Table Header Row Columns --}}
                    <flux:table.columns
                        class="bg-white dark:bg-zinc-800"
                        sticky
                    >
                        {{-- Table Header Row Colum Translation Key --}}
                        <flux:table.column
                            sortable
                            :sorted="$translationFileKeysSort === 'key'"
                            :direction="$translationFileKeysDirection"
                            :aria-sort="$translationFileKeysSort === 'key' ? ($translationFileKeysDirection === 'asc' ? 'ascending' : 'descending') : null"
                            wire:click="sortTranslationFileKeys('key')"
                        >
                            <flux:tooltip>
                                <span>
                                    <flux:callout.heading class="ml-2">
                                        {{ __('translation-workbench.translation.translation_key') }}
                                    </flux:callout.heading>
                                </span>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.translation.translation_key')"
                                    :text="__(
                                        'The complete translation key for this entry, including its translation group and Laravel namespace where applicable.',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Row Column Translation --}}
                        <flux:table.column
                            sortable
                            :sorted="$translationFileKeysSort === 'value'"
                            :direction="$translationFileKeysDirection"
                            :aria-sort="$translationFileKeysSort === 'value' ? ($translationFileKeysDirection === 'asc' ? 'ascending' : 'descending') : null"
                            wire:click="sortTranslationFileKeys('value')"
                        >
                            <flux:tooltip>
                                <span>
                                    <flux:callout.heading>
                                        {{ __('translation-workbench.translation.translation') }}
                                    </flux:callout.heading>
                                </span>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.translation.translation')"
                                    :text="__(
                                        'translation-workbench.translation.the_translation_text_currently_stored_in_this_language_file_for_the_displayed_key',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Row Column Active Findings --}}
                        <flux:table.column
                            sortable
                            :sorted="$translationFileKeysSort === 'findings'"
                            :direction="$translationFileKeysDirection"
                            :aria-sort="$translationFileKeysSort === 'findings' ? ($translationFileKeysDirection === 'asc' ? 'ascending' : 'descending') : null"
                            wire:click="sortTranslationFileKeys('findings')"
                        >
                            <flux:tooltip>
                                <span>
                                    <flux:callout.heading>
                                        {{ __('translation-workbench.active.active_findings') }}
                                    </flux:callout.heading>
                                </span>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.active.active_findings')"
                                    :text="__(
                                        'translation-workbench.source.number_of_active_captured_source_occurrences_or_active_finding_assignments_for_this_k',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                        {{-- Table Header Row Columns Actions --}}
                        <flux:table.column>
                            <flux:tooltip>
                                <span>
                                    <flux:callout.heading>
                                        {{ __('translation-workbench.action.actions') }}
                                    </flux:callout.heading>
                                </span>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.action.actions')"
                                    :text="__(
                                        'translation-workbench.findings.open_active_findings_for_this_key_if_only_archived_findings_exist_archived_findings_o',
                                    )"
                                />
                            </flux:tooltip>
                        </flux:table.column>
                    </flux:table.columns>
                    {{-- Table Body Rows --}}
                    <flux:table.rows>
                        @forelse ($translationFileData['keys'] as $entry)
                            @php
                                $showArchivedFindings =
                                    $entry['findings'] === 0 && ($entry['archived_findings'] ?? 0) > 0;
                            @endphp
                            {{-- Table Body Row Column Translation Key --}}
                            <flux:table.row :key="'file-key-'.hash('sha256', $entry['key'])">
                                <flux:table.cell class="max-w-sm whitespace-normal">
                                    <x-translation-workbench::ui.common.text-preview
                                        class="ml-2"
                                        :text="$entry['key']"
                                        :search="$translationFileKeySearch"
                                        :case-sensitive="$textSearchOptions['translationFileKeySearch']['case'] ?? false"
                                        :whole-word="$textSearchOptions['translationFileKeySearch']['word'] ?? false"
                                        :length="70"
                                        :mono="true"
                                    />
                                </flux:table.cell>
                                {{-- Table Body Row Column Translation --}}
                                <flux:table.cell class="max-w-lg whitespace-normal">
                                    <x-translation-workbench::ui.common.text-preview
                                        :text="$entry['value']"
                                        :search="$translationFileKeySearch"
                                        :case-sensitive="$textSearchOptions['translationFileKeySearch']['case'] ?? false"
                                        :whole-word="$textSearchOptions['translationFileKeySearch']['word'] ?? false"
                                        :lang="str_replace('_', '-', $fileDetail['locale'])"
                                        :length="120"
                                    />
                                </flux:table.cell>
                                {{-- Table Body Row Column Active Findings --}}
                                <flux:table.cell>
                                    <x-ui.number
                                        :value="$entry['findings']"
                                        :class="$entry['findings'] === 0 ? 'text-red-600! dark:text-red-400!' : ''"
                                    />
                                </flux:table.cell>
                                {{-- Table Body Row Column Actions --}}
                                <flux:table.cell>
                                    <flux:modal.close>
                                        <flux:button.group class="mr-3">
                                            <flux:button
                                                size="sm"
                                                square
                                                :disabled="$entry['findings'] === 0 && !$showArchivedFindings"
                                                wire:click="openFileKeyFindings({{ \Illuminate\Support\Js::from($entry['key']) }}, {{ $showArchivedFindings ? 'true' : 'false' }})"
                                            >
                                                <flux:icon.eye class="size-6" />
                                            </flux:button>
                                            <flux:button
                                                size="sm"
                                                :disabled="$entry['findings'] === 0 && !$showArchivedFindings"
                                                wire:click="openFileKeyFindings({{ \Illuminate\Support\Js::from($entry['key']) }}, {{ $showArchivedFindings ? 'true' : 'false' }})"
                                            >
                                                {{ $showArchivedFindings ? __('translation-workbench.findings.archived_findings') : __('translation-workbench.findings.view_findings') }}
                                            </flux:button>
                                        </flux:button.group>
                                    </flux:modal.close>
                                </flux:table.cell>
                            </flux:table.row>
                        @empty
                            {{-- Table Body Empty State --}}
                            <flux:table.row>
                                {{-- Table Body Row Empty State --}}
                                <flux:table.cell colspan="4">
                                    {{ $fileDetail['error'] ?? __('translation-workbench.translation.no_matching_translation_keys') }}</flux:table.cell>
                            </flux:table.row>
                        @endforelse
                    </flux:table.rows>
                </flux:table>

                <flux:pagination :paginator="$translationFileData['keys']" />

            </flux:callout>

        </div>
    @endif
</flux:modal>
