<div>
    <flux:callout
        color="sky"
        icon="document-text"
        :heading="$packageName"
    >
        <flux:callout.text>
            {{ __('Read-only language files from packages registered with Laravel.') }}
        </flux:callout.text>

        <x-translation-workbench::ui.common.filter-bar>
            <x-slot name="keyId">
                <flux:field class="min-w-0">
                    <x-translation-workbench::ui.common.filter-label
                        :heading="__('admin.translation_list.meta.language')"
                        :text="__('Show package files for the selected language or regional variant.')"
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
                            :aria-label="__('admin.translation_list.meta.language')"
                            :placeholder="__('translation-workbench.languages.all_languages')"
                        >
                            <flux:select.option value="">{{ __('translation-workbench.languages.all_languages') }}</flux:select.option>
                            @foreach ($localeOptions as $locale)
                                <flux:select.option :value="$locale">
                                    <span class="inline-flex items-center gap-2">
                                        @if ($flags[$locale] ?? null)
                                            <flux:flag
                                                aria-hidden="true"
                                                :country="$flags[$locale]"
                                                size="xs"
                                                circle
                                            />
                                        @endif
                                        {{ $locale }}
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
                            wire:model.live="filesPerPage"
                            :aria-label="__('translation-workbench.page.per_page')"
                        >
                            @foreach ($pageSizes as $pageSize)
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
        <flux:table container:class="overflow-auto max-h-120 app-table-scrollbar">
            {{-- Table Header Columns --}}
            <flux:table.columns
                class="app-table-header-rounded"
                sticky
            >
                {{-- Table Header Column Namespace --}}
                <flux:table.column>
                    <flux:callout.heading class="ml-2">
                        {{ __('translation-workbench.namespace.namespace') }}
                    </flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Column Language --}}
                <flux:table.column>
                    <flux:callout.heading>
                        {{ __('admin.translation_list.meta.language') }}
                    </flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Column Package file --}}
                <flux:table.column>
                    <flux:callout.heading>
                        {{ __('Package file') }}
                    </flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Column Translation Keys --}}
                <flux:table.column>
                    <flux:callout.heading>
                        {{ __('Translation keys') }}
                    </flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Column Local Overrides --}}
                <flux:table.column>
                    <flux:callout.heading>
                        {{ __('Local overrides') }}
                    </flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Column Actions --}}
                <flux:table.column>
                    <flux:callout.heading>
                        {{ __('translation-workbench.action.actions') }}
                    </flux:callout.heading>
                </flux:table.column>
            </flux:table.columns>
            {{-- Table Body Rows --}}
            <flux:table.rows>
                @forelse ($files as $item)
                    {{-- Table Body Row Column Namespace --}}
                    <flux:table.row :key="$item['id']">
                        <flux:table.cell>
                            <flux:callout.text class="ml-2">
                                <code>{{ $item['namespace'] }}::{{ $item['group'] }}</code>
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Column Language --}}
                        <flux:table.cell>
                            <span class="inline-flex items-center gap-2">
                                @if ($flags[$item['locale']] ?? null)
                                    <flux:flag
                                        :country="$flags[$item['locale']]"
                                        size="xs"
                                        circle
                                    />
                                @endif
                                <flux:callout.text>
                                    {{ $item['locale'] }}
                                </flux:callout.text>
                            </span>
                        </flux:table.cell>
                        {{-- Table Body Row Column Package File --}}
                        <flux:table.cell class="whitespace-normal">
                            <x-translation-workbench::ui.common.path-preview
                                :path="$item['path']"
                                :length="75"
                                :vsc="false"
                            />
                        </flux:table.cell>
                        {{-- Table Body Row Column Package File --}}
                        <flux:table.cell>
                            @if ($item['count'] === null)
                                <flux:badge
                                    size="sm"
                                    color="amber"
                                >
                                    {{ __('translation-workbench.file.file_requires_inspection') }}
                                </flux:badge>
                            @else
                                <x-ui.number :value="$item['count']" />
                            @endif
                        </flux:table.cell>
                        {{-- Table Body Row Column Overrides --}}
                        <flux:table.cell>
                            <x-ui.number :value="count($item['overrides'])" />
                        </flux:table.cell>
                        {{-- Table Body Row Column Actions --}}
                        <flux:table.cell>
                            <flux:button.group>
                                <flux:button
                                    size="sm"
                                    square
                                    wire:click="openDetails('{{ $item['id'] }}')"
                                >
                                    <flux:icon.eye class="size-5" />
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    wire:click="openDetails('{{ $item['id'] }}')"
                                >
                                    {{ __('translation-workbench.details.details') }}
                                </flux:button>
                            </flux:button.group>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6">
                            {{ $filterLocale === '' ? __('No registered package language files found.') : __('No package language files match the selected language.') }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
        <flux:pagination :paginator="$files" />
    </flux:callout>

    <flux:modal
        class="w-full max-w-7xl"
        name="package-translation-details"
        wire:model="detailsOpen"
    >
        @if ($detailsOpen)
            <div class="space-y-4">
                <flux:heading
                    class="flex flex-wrap items-center gap-2"
                    size="xl"
                >
                    <flux:icon.package class="size-8" />
                    {{ __('Package translation details') }}
                </flux:heading>
                @if ($file)
                    <flux:callout
                        color="sky"
                        icon="package"
                        heading="{{ __('Package overview') }}"
                    >
                        <x-translation-workbench::ui.common.details label-width="max-content">
                            <x-translation-workbench::ui.common.details.item :label="__('Package file')">
                                <flux:callout.text>
                                    <code class="wrap-anywhere">{{ $file['path'] }}</code>
                                </flux:callout.text>
                            </x-translation-workbench::ui.common.details.item>
                            <x-translation-workbench::ui.common.details.item :label="__('admin.translation_list.meta.language')">
                                <flux:callout.text>
                                    {{ $file['locale'] }}
                                </flux:callout.text>
                            </x-translation-workbench::ui.common.details.item>
                            @foreach ($file['overrides'] as $override)
                                <x-translation-workbench::ui.common.details.item :label="__('Local override file')">
                                    <flux:callout.text>
                                        <code class="wrap-anywhere">{{ $override }}</code>
                                    </flux:callout.text>
                                </x-translation-workbench::ui.common.details.item>
                            @endforeach
                        </x-translation-workbench::ui.common.details>

                        @if ($unreadable)
                            <flux:callout
                                color="amber"
                                icon="exclamation-triangle"
                                :text="__('Some translation values could not be read from the files.')"
                            />
                        @endif
                    </flux:callout>

                    <flux:callout
                        color="sky"
                        icon="search"
                        heading="{{ __('translation-workbench.translation.search_translation_keys_or_texts') }}"
                    >
                        <div class="flex items-end gap-3">
                            <flux:field class="min-w-0 flex-1">
                                <flux:label>
                                    <flux:callout.text>
                                        {{ __('translation-workbench.translation.translation_key_or_text') }}
                                    </flux:callout.text>
                                </flux:label>
                                <flux:input.group>
                                    <flux:input.group.prefix>
                                        <flux:icon.magnifying-glass class="size-5" />
                                    </flux:input.group.prefix>
                                    <flux:input
                                        type="search"
                                        clearable
                                        copyable
                                        wire:model.live.debounce.300ms="search"
                                        :placeholder="__('translation-workbench.translation.search_translation_keys_or_texts')"
                                    />
                                </flux:input.group>
                            </flux:field>
                            <div class="shrink-0">
                                <flux:input.group>
                                    <x-translation-workbench::ui.common.per-page-prefix />
                                    <flux:select
                                        class="w-20 sm:w-32"
                                        variant="listbox"
                                        options:class="min-w-48"
                                        wire:model.live="keysPerPage"
                                        :aria-label="__('translation-workbench.page.per_page')"
                                    >
                                        @foreach ($pageSizes as $pageSize)
                                            <flux:select.option
                                                :value="$pageSize"
                                                icon="list"
                                            >{{ $pageSize }}</flux:select.option>
                                        @endforeach
                                    </flux:select>
                                </flux:input.group>
                            </div>
                        </div>
                    </flux:callout>

                    <flux:callout
                        color="lime"
                        icon="sheet"
                        heading="{{ __('Package translation details') }}"
                    >
                        {{-- Table --}}
                        <flux:table
                            class="w-full"
                            container:class="max-h-120 overflow-auto app-table-scrollbar"
                        >
                            {{-- Table Header Row --}}
                            <flux:table.columns
                                class="app-table-header-rounded"
                                sticky
                            >
                                {{-- Table Header Row Column Translation Key --}}
                                <flux:table.column class="w-2/5 whitespace-normal">
                                    <flux:callout.heading class="ml-2">
                                        {{ __('translation-workbench.translation.translation_key') }}
                                    </flux:callout.heading>
                                </flux:table.column>
                                {{-- Table Header Row Column Package Translation --}}
                                <flux:table.column class="whitespace-normal">
                                    <flux:callout.heading>
                                        {{ __('Package translation') }}
                                    </flux:callout.heading>
                                </flux:table.column>
                                {{-- Table Header Row Column Local Override --}}
                                @if ($file['overrides'])
                                    <flux:table.column class="whitespace-normal">
                                        <flux:callout.heading>
                                            {{ __('Local override') }}
                                        </flux:callout.heading>
                                    </flux:table.column>
                                @endif
                            </flux:table.columns>
                            {{-- Table Body Rows --}}
                            <flux:table.rows>
                                @forelse ($entries as $entry)
                                    {{-- Table Body Row --}}
                                    <flux:table.row :key="hash('sha256', $entry['key'])">
                                        {{-- Table Body Row Column Translation Key --}}
                                        <flux:table.cell class="whitespace-normal align-top">
                                            <flux:callout.text class="wrap-anywhere ml-2 font-mono">
                                                {{ $entry['key'] }}
                                            </flux:callout.text>
                                        </flux:table.cell>
                                        {{-- Table Body Row Column Package Translation --}}
                                        <flux:table.cell
                                            class="align-top"
                                            :lang="str_replace('_', '-', $file['locale'])"
                                        >
                                            <flux:callout.text
                                                class="wrap-anywhere whitespace-pre-line"
                                                dir="auto"
                                            >{{ $entry['package'] ?? '—' }}</flux:callout.text>
                                        </flux:table.cell>
                                        @if ($file['overrides'])
                                            {{-- Table Body Row Column Local Override --}}
                                            <flux:table.cell
                                                class="align-top"
                                                :lang="str_replace('_', '-', $file['locale'])"
                                            >
                                                <flux:callout.text
                                                    class="wrap-anywhere whitespace-pre-line"
                                                    dir="auto"
                                                >{{ $entry['local'] ?? '—' }}</flux:callout.text>
                                            </flux:table.cell>
                                        @endif
                                    </flux:table.row>
                                @empty
                                    {{-- Table Body Row Empty --}}
                                    <flux:table.row>
                                        <flux:table.cell :colspan="$file['overrides'] ? 3 : 2">
                                            <flux:callout.text>
                                                {{ __('No matching package translation keys.') }}
                                            </flux:callout.text>
                                        </flux:table.cell>
                                    </flux:table.row>
                                @endforelse
                            </flux:table.rows>
                        </flux:table>

                        <flux:pagination :paginator="$entries" />
                    </flux:callout>
                @else
                    <flux:text>{{ __('This package language file is no longer available.') }}</flux:text>
                @endif
            </div>
        @endif
    </flux:modal>
</div>
