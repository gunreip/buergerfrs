<flux:accordion>
    <flux:accordion.item>
        <flux:accordion.heading>
            <flux:callout.heading icon="language">{{ __('Translation files summary') }}</flux:callout.heading>
        </flux:accordion.heading>
        <flux:accordion.content>
            @if ($translationFileData['languageSummary'])
                <flux:table container:class="overflow-auto app-table-scrollbar">
                    <flux:table.columns class="app-table-header-rounded">
                        <flux:table.column />
                        @foreach ($translationFileData['languageSummary'] as $language)
                            <flux:table.column align="center">
                                <div class="flex items-center gap-2">
                                    <flux:flag
                                        :country="$translationFileFlags[$language['locale']] ?? null"
                                        size="xs"
                                        circle
                                    />
                                    <flux:callout.heading>{{ $language['locale'] }}</flux:callout.heading>
                                </div>
                            </flux:table.column>
                        @endforeach
                    </flux:table.columns>
                    <flux:table.rows>
                        <flux:table.row>
                            <flux:table.cell class="py-1">
                                <flux:tooltip>
                                    <span
                                        class="ml-2 inline-flex"
                                        tabindex="0"
                                    >
                                        <flux:callout.heading>{{ __('Group files') }}</flux:callout.heading>
                                    </span>
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="__('Group files')"
                                        :text="__(
                                            'Translation group files for the source language, active target language and active target variants, independent of the table filters. This count is the sum of Allowed and Not allowed. Namespace and JSON files are shown separately in parentheses.',
                                        )"
                                    />
                                </flux:tooltip>
                            </flux:table.cell>
                            @foreach ($translationFileData['languageSummary'] as $language)
                                <flux:table.cell
                                    class="py-1"
                                    align="center"
                                >
                                    <div class="inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                        <x-ui.number :value="$language['allowed'] + $language['migration']" />
                                        @if ($language['separate'] > 0)
                                            <flux:tooltip>
                                                <span
                                                    class="inline-flex items-center"
                                                    tabindex="0"
                                                >
                                                    <flux:callout.text>
                                                        (+<x-ui.number :value="$language['separate']" />)
                                                    </flux:callout.text>
                                                </span>
                                                <x-translation-workbench::ui.common.tooltip-content
                                                    :heading="__('Namespace / JSON files')"
                                                    :text="__(
                                                        'Additional namespace and JSON translation files for this language. They are excluded from the group file count and from Allowed / Not allowed because they use a separate naming scheme.',
                                                    )"
                                                />
                                            </flux:tooltip>
                                        @endif
                                    </div>
                                </flux:table.cell>
                            @endforeach
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell class="py-1">
                                <flux:callout.heading class="ml-2">{{ __('Allowed') }}</flux:callout.heading>
                            </flux:table.cell>
                            @foreach ($translationFileData['languageSummary'] as $language)
                                <flux:table.cell
                                    class="py-1"
                                    align="center"
                                ><x-ui.number :value="$language['allowed']" /></flux:table.cell>
                            @endforeach
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell class="py-1">
                                <flux:callout.heading class="ml-2">{{ __('admin.roles.messages.not_allowed.heading') }}</flux:callout.heading>
                            </flux:table.cell>
                            @foreach ($translationFileData['languageSummary'] as $language)
                                <flux:table.cell
                                    class="py-1"
                                    align="center"
                                ><x-ui.number :value="$language['migration']" /></flux:table.cell>
                            @endforeach
                        </flux:table.row>
                    </flux:table.rows>
                </flux:table>
            @else
                <flux:callout.text>{{ __('No language files found.') }}</flux:callout.text>
            @endif
        </flux:accordion.content>
    </flux:accordion.item>
</flux:accordion>
