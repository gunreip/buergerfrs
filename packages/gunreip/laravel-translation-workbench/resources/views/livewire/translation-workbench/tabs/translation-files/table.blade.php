{{-- Table --}}
<flux:table container:class="overflow-auto max-h-[100vh] rounded-t-lg">
    {{-- Table Header Row --}}
    <flux:table.columns
        class="bg-white dark:bg-zinc-800"
        sticky
    >
        {{-- Table Header Row Column Translation Group --}}
        <flux:table.column>
            <flux:callout.heading class="ml-2">
                {{ __('Translation group') }}
            </flux:callout.heading>
        </flux:table.column>
        {{-- Table Header Row Column Language --}}
        <flux:table.column>
            <flux:callout.heading>
                {{ __('Language') }}
            </flux:callout.heading>
        </flux:table.column>
        {{-- Table Header Row Column File --}}
        <flux:table.column>
            <flux:callout.heading>
                {{ __('File') }}
            </flux:callout.heading>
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
            <flux:callout.heading>
                {{ __('Status') }}
            </flux:callout.heading>
        </flux:table.column>
        {{-- Table Header Row Column Actions --}}
        <flux:table.column>
            <flux:callout.heading>{{ __('translation-workbench.action.actions') }}</flux:callout.heading>
        </flux:table.column>
    </flux:table.columns>
    {{-- Table Body Rows --}}
    <flux:table.rows>
        @forelse ($translationFileData['rows'] as $file)
            @php
                $emptyMigrationFile =
                    !$file['error'] &&
                    $file['status'] === 'migration' &&
                    count($file['keys']) === 0 &&
                    $file['used'] === 0;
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
                        @unless ($emptyMigrationFile)
                            <flux:tooltip>
                                <flux:badge
                                    as="button"
                                    size="sm"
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
                        @if ($emptyMigrationFile)
                            <flux:badge
                                size="sm"
                                color="red"
                            >{{ __('Delete file') }}</flux:badge>
                        @endif
                        @if (!$file['error'] && count($file['keys']) > 0 && $file['used'] === 0)
                            <flux:tooltip>
                                <flux:badge
                                    as="button"
                                    size="sm"
                                    color="fuchsia"
                                >
                                    {{ __('No active usage recorded') }}
                                </flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('No active usage recorded')"
                                    :text="__(
                                        'This file contains translation entries, but no active findings or key assignments are recorded for them. Dynamic key usage and source changes since the last scan may not be reflected here. This does not confirm that the file can be deleted.',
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
                                >{{ __('File requires inspection') }}</flux:badge>
                                <x-translation-workbench::ui.common.tooltip-content
                                    :heading="__('File requires inspection')"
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
                                square
                                wire:click="showTranslationFile({{ \Illuminate\Support\Js::from($file['relative']) }})"
                            >
                                <flux:icon.eye class="size-6" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                wire:click="showTranslationFile({{ \Illuminate\Support\Js::from($file['relative']) }})"
                            >
                                {{ __('Details') }}
                            </flux:button>
                        </flux:button.group>
                        @if ($file['status'] === 'allowed' && !$file['error'])
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    square
                                    wire:click="sortTranslationFile({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                    wire:confirm="{{ __('Sort the keys in this language file alphabetically? Option groups keep their order.') }}"
                                    wire:loading.attr="disabled"
                                    wire:target="sortTranslationFile"
                                >
                                    <flux:icon.arrow-down-a-z class="size-6" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    wire:click="sortTranslationFile({{ \Illuminate\Support\Js::from($file['relative']) }})"
                                    wire:confirm="{{ __('Sort the keys in this language file alphabetically? Option groups keep their order.') }}"
                                    wire:loading.attr="disabled"
                                    wire:target="sortTranslationFile"
                                >
                                    {{ __('Sort language file') }}
                                </flux:button>
                            </flux:button.group>
                        @endif
                    </div>
                </flux:table.cell>
            </flux:table.row>
        @empty
            <flux:table.row>
                <flux:table.cell colspan="7">{{ __('No matching translation files.') }}</flux:table.cell>
            </flux:table.row>
        @endforelse
    </flux:table.rows>
</flux:table>
<flux:pagination :paginator="$translationFileData['rows']" />
