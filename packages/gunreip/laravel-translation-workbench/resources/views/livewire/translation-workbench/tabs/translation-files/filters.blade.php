<x-translation-workbench::ui.common.filter-bar>
    <x-slot name="keyId">
        <flux:field class="min-w-0">
            <x-translation-workbench::ui.common.filter-label
                :heading="__('admin.translation_list.meta.language')"
                :text="__(
                    'Show files for the selected language. The options include all languages found in the existing files, including regional variants.',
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
                    wire:model.live="fileFilters.locale"
                    :placeholder="__('translation-workbench.languages.all_languages')"
                >
                    <flux:select.option value="">{{ __('translation-workbench.languages.all_languages') }}</flux:select.option>
                    @foreach ($translationFileData['locales'] as $locale)
                        <flux:select.option :value="$locale">
                            <span class="inline-flex items-center gap-2">
                                <flux:flag
                                    :country="$translationFileFlags[$locale] ?? null"
                                    size="xs"
                                    circle
                                />
                                <span class="font-mono">{{ $locale }}</span>
                            </span>
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:input.group>
        </flux:field>
    </x-slot>

    <x-slot name="search">
        <flux:field class="min-w-0">
            <x-translation-workbench::ui.common.filter-label
                :heading="__('Translation group')"
                :text="__(
                    'Show files for one translation group across languages. The options include all groups found in the existing language files.',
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
                    wire:model.live="fileFilters.group"
                    :placeholder="__('All groups')"
                >
                    <flux:select.option value="">{{ __('All groups') }}</flux:select.option>
                    @foreach ($translationFileData['groups'] as $group)
                        <flux:select.option :value="$group">{{ $group }}</flux:select.option>
                    @endforeach
                </flux:select>
            </flux:input.group>
        </flux:field>
    </x-slot>

    <x-slot name="context">
        <flux:field class="min-w-0">
            <x-translation-workbench::ui.common.filter-label
                :heading="__('ui.state.status')"
                :text="[
                    __(
                        'Allowed shows files whose translation group is permitted by the configuration. Migration required shows groups that need to be reassigned.',
                    ),
                    __(
                        'Namespace / JSON shows files with a separate Laravel naming scheme. File requires inspection shows files whose entries could not be read.',
                    ),
                ]"
            />
            <flux:input.group>
                <flux:input.group.prefix>
                    <flux:icon.list-check />
                </flux:input.group.prefix>
                <flux:select
                    variant="listbox"
                    wire:model.live="fileFilters.status"
                >
                    <flux:select.option value="">{{ __('translation-workbench.all.all') }}</flux:select.option>
                    <flux:select.option value="allowed">{{ __('Allowed') }}</flux:select.option>
                    <flux:select.option value="migration">{{ __('Migration required') }}</flux:select.option>
                    <flux:select.option value="separate">{{ __('Namespace / JSON') }}</flux:select.option>
                    <flux:select.option value="error">{{ __('translation-workbench.file.file_requires_inspection') }}</flux:select.option>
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
                    wire:model.live="fileFilters.perPage"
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
    </x-slot>
</x-translation-workbench::ui.common.filter-bar>
