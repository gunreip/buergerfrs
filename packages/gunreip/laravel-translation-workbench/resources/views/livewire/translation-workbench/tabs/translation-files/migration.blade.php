<div wire:key="translation-file-migration-container">
    @if ($translationFileData['migration'])
        @php($migration = $translationFileData['migration'])
        <flux:modal
            class="w-full max-w-7xl"
            name="translation-file-migration"
            wire:model="translationFileMigrationOpen"
        >
            <div class="space-y-4">
                <flux:heading
                    class="flex flex-wrap items-center gap-2"
                    size="xl"
                >
                    <flux:icon.arrow-right class="size-6" />
                    {{ __('translation-workbench.review.review_migration') }}
                </flux:heading>

                <div class="grid gap-3 md:grid-cols-2">
                    <flux:callout
                        color="sky"
                        icon="document-text"
                        :heading="__('Source language file')"
                    >
                        <flux:callout.text>
                            <code class="wrap-anywhere">lang/{{ $migration['path'] }}</code>
                        </flux:callout.text>
                    </flux:callout>
                    <flux:callout
                        color="green"
                        icon="file-text-sparkles"
                        heading="{{ __('ui.title.overview') }}"
                    >
                        <x-translation-workbench::ui.common.details label-width="max-content">
                            <x-translation-workbench::ui.common.details.item :label="__('Translation keys in this file')">
                                <x-ui.number :value="$migration['error'] === null ? $migration['total_keys'] : null" />
                            </x-translation-workbench::ui.common.details.item>
                            <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.active.active_findings')">
                                <x-ui.number :value="$migration['error'] === null ? $migration['active_findings'] : null" />
                            </x-translation-workbench::ui.common.details.item>
                        </x-translation-workbench::ui.common.details>
                    </flux:callout>
                </div>

                @if ($migration['error'] !== null)
                    <flux:callout
                        color="amber"
                        icon="exclamation-triangle"
                        :heading="__('translation-workbench.file.file_requires_inspection')"
                    >
                        <flux:callout.text>{{ $migration['error'] }}</flux:callout.text>
                    </flux:callout>
                @else
                    <flux:callout
                        color="sky"
                        icon="list"
                    >
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <flux:callout.heading>{{ __('Translation keys in this file') }}</flux:callout.heading>
                            <flux:toggle
                                class="hover:cursor-pointer"
                                size="sm"
                                color="red"
                                wire:model.live="translationFileMigrationOnlyActive"
                                on:label="{{ __('Show all keys') }}"
                                off:label="{{ __('Only keys with active findings') }}"
                            >
                                <x-slot:icon>
                                    <flux:icon.eye
                                        class="group-data-checked:block text-(--color-accent-content) hidden size-5"
                                        variant="outline"
                                    />
                                    <flux:icon.circle-x
                                        class="group-data-checked:hidden size-5 text-zinc-500/85 dark:text-zinc-300/80"
                                        variant="outline"
                                    />
                                </x-slot:icon>
                            </flux:toggle>
                        </div>
                        {{-- Table --}}
                        <flux:table container:class="overflow-auto max-h-120 app-table-scrollbar">
                            {{-- Table Row Header Columns --}}
                            <flux:table.columns
                                class="app-table-header-rounded"
                                sticky
                            >
                                {{-- Table Row Header Column Source Key  --}}
                                <flux:table.column
                                    sortable
                                    :sorted="$translationFileMigrationSort === 'key'"
                                    :direction="$translationFileMigrationDirection"
                                    :aria-sort="$translationFileMigrationSort === 'key' ? (
                                        $translationFileMigrationDirection === 'asc' ? 'ascending' :
                                        'descending') : null"
                                    wire:click="sortTranslationFileMigration('key')"
                                >
                                    <flux:tooltip>
                                        <span>
                                            <flux:callout.heading class="ml-2">{{ __('Source key') }}
                                            </flux:callout.heading>
                                        </span>
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('Source key')"
                                            :text="__(
                                                'The full translation key stored in the selected language file.',
                                            )"
                                        />
                                    </flux:tooltip>
                                </flux:table.column>
                                {{-- Table Row Header Column Active Findings --}}
                                <flux:table.column
                                    sortable
                                    :sorted="$translationFileMigrationSort === 'findings'"
                                    :direction="$translationFileMigrationDirection"
                                    :aria-sort="$translationFileMigrationSort === 'findings' ? (
                                        $translationFileMigrationDirection === 'asc' ? 'ascending' :
                                        'descending') : null"
                                    wire:click="sortTranslationFileMigration('findings')"
                                >
                                    <flux:tooltip>
                                        <span>
                                            <flux:callout.heading>{{ __('translation-workbench.active.active_findings') }}</flux:callout.heading>
                                        </span>
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('translation-workbench.active.active_findings')"
                                            :text="[
                                                __('The number of active source occurrences or assignments for this key. Click the count to open those findings.'),
                                                __('When sorting this column, keys marked In progress appear after the other keys.'),
                                            ]"
                                        />
                                    </flux:tooltip>
                                </flux:table.column>
                            </flux:table.columns>
                            {{-- Table Body Rows --}}
                            <flux:table.rows>
                                @forelse ($migration['keys'] as $entry)
                                    {{-- Table Body Row Columns --}}
                                    <flux:table.row :key="'migration-'.hash('sha256', $entry['key'])">
                                        {{-- Table Body Row Column Source Key --}}
                                        <flux:table.cell class="max-w-64 whitespace-normal">
                                            <flux:callout.text class="ml-2">
                                                <code class="wrap-anywhere">{{ $entry['key'] }}</code>
                                            </flux:callout.text>
                                        </flux:table.cell>
                                        {{-- Table Body Row Column Active Findings --}}
                                        <flux:table.cell>
                                            <div class="flex flex-wrap items-center gap-2">
                                                @if ($entry['findings'] > 0)
                                                    <flux:button.group>
                                                        <flux:button
                                                            size="sm"
                                                            square
                                                            wire:click="openFileKeyFindings({{ \Illuminate\Support\Js::from($entry['key']) }})"
                                                            :aria-label="__('translation-workbench.findings.open_active_findings_for_key',
                                                                ['key' => $entry['key']])"
                                                        >
                                                            <flux:icon.eye class="size-5" />
                                                        </flux:button>
                                                        <flux:button
                                                            size="sm"
                                                            wire:click="openFileKeyFindings({{ \Illuminate\Support\Js::from($entry['key']) }})"
                                                            :aria-label="__('translation-workbench.findings.open_active_findings_for_key',
                                                                ['key' => $entry['key']])"
                                                        >
                                                            <x-ui.number :value="$entry['findings']" />
                                                        </flux:button>
                                                    </flux:button.group>
                                                @else
                                                    <x-ui.number :value="0" />
                                                @endif
                                                @if (isset($migration['in_progress'][$entry['key']]))
                                                    <flux:badge
                                                        size="sm"
                                                        color="amber"
                                                    >{{ __('translation-workbench.tabs.in_progress') }}</flux:badge>
                                                @endif
                                            </div>
                                        </flux:table.cell>
                                    </flux:table.row>
                                @empty
                                    {{-- Table Body Row Empty --}}
                                    <flux:table.row>
                                        <flux:table.cell colspan="2">
                                            <flux:callout.text class="ml-2">
                                                @if ($translationFileMigrationOnlyActive && $migration['total_keys'] > 0)
                                                    {{ __('No translation keys with active findings in this file.') }}
                                                @else
                                                    {{ __('This language file contains no translation keys.') }}
                                                @endif
                                            </flux:callout.text>
                                        </flux:table.cell>
                                    </flux:table.row>
                                @endforelse
                            </flux:table.rows>
                        </flux:table>

                        <flux:pagination :paginator="$migration['keys']" />
                    </flux:callout>
                @endif
            </div>
        </flux:modal>
    @endif
</div>
