{{-- Table --}}
<flux:table container:class="overflow-auto max-h-120 app-table-scrollbar">
    {{-- Table Header Row --}}
    <flux:table.columns
        class="app-table-header-rounded"
        sticky
    >
        {{-- Table Header Row Column Translation Group --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading class="ml-2">{{ __('Translation group') }}</flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('Translation group')"
                    :text="__(
                        'The group comes from the PHP filename. Namespaced files also show their Laravel namespace.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Row Column Language --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>{{ __('admin.translation_list.meta.language') }}</flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('admin.translation_list.meta.language')"
                    :text="__('The locale of the file, including its regional variant when present.')"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Row Column File --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>{{ __('File') }}</flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('File')"
                    :text="__('The path to the language file. Use the link beside it to open the file in VS Code.')"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Row Column Translation Keys --}}
        <flux:table.column>
            <flux:tooltip>
                <span>
                    <flux:callout.heading>{{ __('Translation keys') }}</flux:callout.heading>
                </span>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('Translation keys')"
                    :text="__(
                        'Number of translation entries in this language file. The same key may occur in several languages.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Row Column Source Usage --}}
        <flux:table.column>
            <flux:tooltip>
                <span>
                    <flux:callout.heading>{{ __('Source usage') }}</flux:callout.heading>
                </span>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('Source usage')"
                    :text="__(
                        'Number of keys in this file with active captured occurrences or active finding assignments. Dynamic uses may require further inspection.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
        {{-- Table Header Row Column Status --}}
        <flux:table.column>
            <flux:tooltip>
                <flux:callout.heading>{{ __('ui.state.status') }}</flux:callout.heading>
                <x-translation-workbench::ui.common.tooltip-content
                    :heading="__('ui.state.status')"
                    :text="__(
                        'Shows whether the group is allowed, needs migration, or uses a separate naming scheme. Additional badges show synchronization, unused files, or files that need inspection.',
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
                        'Open file details or use the available actions to sort the file or review migration or removal.',
                    )"
                />
            </flux:tooltip>
        </flux:table.column>
    </flux:table.columns>
    {{-- Table Body Rows --}}
    <flux:table.rows>
        @forelse ($translationFileData['rows'] as $file)
            @php
                $unusedMigrationFile = !$file['error'] && $file['status'] === 'migration' && $file['used'] === 0;
                $emptyMigrationFile = $unusedMigrationFile && count($file['keys']) === 0;
                $translationGroupHint =
                    $file['status'] === 'separate'
                        ? __('Laravel namespace files and JSON translations use a separate naming scheme.')
                        : __('Allowed translation groups: :groups.', [
                            'groups' => implode(
                                ', ',
                                config('translation-workbench.allowed_first_translation_key_segments', []),
                            ),
                        ]);
            @endphp
            {{-- Table Body Row Columns --}}
            <flux:table.row :key="'translation-file-'.hash('sha256', $file['relative'])">
                {{-- Table Body Row Column Translation Group --}}
                <flux:table.cell>
                    <flux:callout.text class="ml-2">
                        {{ $file['namespace'] !== '' ? $file['namespace'] . '::' : '' }}{{ $file['group'] }}
                    </flux:callout.text>
                </flux:table.cell>
                {{-- Table Body Row Column Language --}}
                <flux:table.cell>
                    <div class="flex items-center gap-2">
                        <flux:flag
                            :country="$translationFileFlags[$file['locale']] ?? null"
                            size="xs"
                            circle
                        />
                        <flux:callout.text>
                            {{ $file['locale'] }}
                        </flux:callout.text>
                    </div>
                </flux:table.cell>
                {{-- Table Body Row Column Path --}}
                <flux:table.cell class="max-w-sm whitespace-normal">
                    <x-translation-workbench::ui.common.path-preview
                        :path="$file['path']"
                        :length="55"
                    />
                </flux:table.cell>
                {{-- Table Body Row Column Keys --}}
                <flux:table.cell>
                    <x-ui.number
                        :value="$file['error'] ? null : count($file['keys'])"
                        :class="$emptyMigrationFile
                            ? 'text-green-600! dark:text-green-400!'
                            : (!$file['error'] && count($file['keys']) > 0 && $file['used'] === 0
                                ? 'text-red-600! dark:text-red-400!'
                                : '')"
                    />
                </flux:table.cell>
                {{-- Table Body Row Column Used --}}
                <flux:table.cell>
                    <x-ui.number
                        :value="$file['error'] ? null : $file['used']"
                        :class="$emptyMigrationFile ? 'text-green-600! dark:text-green-400!' : ''"
                    />
                </flux:table.cell>
                {{-- Table Body Row Column Status --}}
                <flux:table.cell>
                    <div class="flex flex-wrap gap-2">
                        @unless ($unusedMigrationFile)
                            <flux:tooltip>
                                <flux:badge
                                    as="button"
                                    size="sm"
                                    :icon="match($file['status']) {
                                        'allowed' => 'check',
                                        'migration' => 'arrow-right',
                                        default => 'code-bracket',
                                    }"
                                    :color="$file['status'] === 'allowed' ? 'green' : ($file['status'] === 'migration' ?
                                        'amber' :
                                        'sky')"
                                >
                                    {{ $file['status'] === 'allowed' ? __('Allowed') : ($file['status'] === 'migration' ? __('Migration required') : __('Namespace / JSON')) }}
                                </flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('Translation group')"
                                    :text="$translationGroupHint"
                                />
                            </flux:tooltip>
                        @endunless
                        @if ($file['synchronized'] ?? false)
                            <flux:tooltip>
                                <flux:badge
                                    as="button"
                                    size="sm"
                                    color="green"
                                    icon="file-database"
                                >{{ __('translation-workbench.sync.in_sync') }}</flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.sync.in_sync')"
                                    :text="__(
                                        'translation-workbench.literal.the_file_matches_the_recorded_workbench_state_every_key_in_this_file_has_at_least_one',
                                    )"
                                />
                            </flux:tooltip>
                        @endif
                        @if ($unusedMigrationFile || (!$file['error'] && count($file['keys']) > 0 && $file['used'] === 0))
                            <flux:tooltip>
                                <flux:badge
                                    as="button"
                                    size="sm"
                                    color="fuchsia"
                                    icon="eye-slash"
                                >
                                    {{ __('translation-workbench.usage.no_active_usage_recorded') }}
                                </flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.usage.no_active_usage_recorded')"
                                    :text="__(
                                        'The scan data contains no active findings or key assignments for this file. Check dynamic key usage and language fallbacks before removing it.',
                                    )"
                                />
                            </flux:tooltip>
                        @endif
                        @if ($file['error'])
                            <flux:tooltip>
                                <flux:badge
                                    as="button"
                                    size="sm"
                                    color="red"
                                    icon="exclamation-triangle"
                                >{{ __('translation-workbench.file.file_requires_inspection') }}</flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('translation-workbench.file.file_requires_inspection')"
                                    :text="$file['error']"
                                />
                            </flux:tooltip>
                        @endif
                        @if (!empty($file['sorted_at']))
                            <flux:tooltip toggleable>
                                <flux:badge
                                    as="button"
                                    color="green"
                                    size="sm"
                                    icon="arrow-down-a-z"
                                >{{ __('Sorted') }}</flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content :heading="__('Last sort')">
                                    <x-ui.date-time.date-time :value="$file['sorted_at']" />
                                </x-translation-workbench::ui.common.tooltip-content>
                            </flux:tooltip>
                        @endif
                    </div>
                </flux:table.cell>
                {{-- Table Body Row Column Actions --}}
                <flux:table.cell>
                    <div class="flex flex-wrap gap-2">
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                variant="outline"
                                color="amber"
                                square
                                wire:click="showTranslationFile({{ \Illuminate\Support\Js::from($file['relative']) }})"
                            >
                                <flux:icon.eye class="size-6" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                variant="outline"
                                color="amber"
                                wire:click="showTranslationFile({{ \Illuminate\Support\Js::from($file['relative']) }})"
                            >
                                {{ __('translation-workbench.details.details') }}
                            </flux:button>
                        </flux:button.group>
                        @if ($file['status'] === 'allowed' && !$file['error'])
                            <flux:button.group>
                                <flux:button
                                    aria-label="{{ __('translation-workbench.sort.sort_language_file') }}"
                                    size="sm"
                                    variant="outline"
                                    color="teal"
                                    square
                                    wire:click="confirmTranslationFileSort({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                    wire:loading.attr="disabled"
                                    wire:target="confirmTranslationFileSort, sortTranslationFile"
                                >
                                    <flux:icon.arrow-down-a-z class="size-6" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    variant="outline"
                                    color="teal"
                                    wire:click="confirmTranslationFileSort({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                    wire:loading.attr="disabled"
                                    wire:target="confirmTranslationFileSort, sortTranslationFile"
                                >
                                    {{ __('translation-workbench.sort.sort_language_file') }}
                                </flux:button>
                            </flux:button.group>
                        @endif
                        @if ($unusedMigrationFile && $this->testToken === '')
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    square
                                    wire:click="reviewTranslationFileRemoval({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                >
                                    <flux:icon.trash
                                        class="size-5"
                                        color="red"
                                    />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    wire:click="reviewTranslationFileRemoval({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                >
                                    {{ __('translation-workbench.file.review_file_removal') }}
                                </flux:button>
                            </flux:button.group>
                        @elseif ($file['status'] === 'migration' && !$file['error'])
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    square
                                    wire:click="showTranslationFileMigration({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                >
                                    <flux:icon.arrow-right class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    wire:click="showTranslationFileMigration({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                >
                                    {{ __('translation-workbench.review.review_migration') }}
                                </flux:button>
                            </flux:button.group>
                        @endif
                    </div>
                </flux:table.cell>
            </flux:table.row>
        @empty
            {{-- Table Body Row Column Empty --}}
            <flux:table.row>
                <flux:table.cell colspan="7">
                    <flux:callout.text class="ml-2">
                        {{ __('No matching translation files.') }}
                    </flux:callout.text>
                </flux:table.cell>
            </flux:table.row>
        @endforelse
    </flux:table.rows>
</flux:table>

<flux:pagination :paginator="$translationFileData['rows']" />
