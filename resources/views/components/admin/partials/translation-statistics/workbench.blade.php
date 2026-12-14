<flux:card class="mt-6 space-y-4">
    <div class="flex flex-wrap items-center gap-3">
        <x-ui.headers.card :title="__('Current Workbench')" />
        @if ($workbench['test'] ?? false)
            <flux:badge
                color="amber"
                size="sm"
            >{{ __('Test environment') }}</flux:badge>
        @endif
    </div>

    @if ($workbench === null)
        <flux:callout
            color="amber"
            icon="triangle-alert"
            :heading="__('Workbench statistics are currently unavailable.')"
        />
    @else
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
        'translations' => [__('Keys awaiting translation'), 'language'],
        'review' => [__('Revisions awaiting review'), 'clipboard-document-check'],
        'publication' => [__('Revisions awaiting publication'), 'book-open'],
    ] as $tab => [$label, $icon])
                <flux:callout
                    color="sky"
                    :icon="$icon"
                    :heading="$label"
                >
                    <flux:link
                        class="text-2xl! font-semibold tabular-nums"
                        :href="route('admin.translation-workbench', ['tab' => $tab])"
                        :aria-label="__('Open worklist for :label (:count)', ['label' => $label, 'count' => number_format($workbench[
                            'queues'][$tab])])"
                        wire:navigate
                    >
                        {{ number_format($workbench['queues'][$tab]) }}
                    </flux:link>
                </flux:callout>
            @endforeach

            <flux:callout
                color="sky"
                icon="code-bracket"
                :heading="__('Pending source replacement files')"
                :text="__('Prepared file operations awaiting completion or closure.')"
            >
                <flux:callout.text class="text-2xl! font-semibold tabular-nums">
                    {{ number_format($workbench['pending_source_files']) }}
                </flux:callout.text>
            </flux:callout>
        </div>

        <flux:callout
            class="min-w-0 [&>div]:min-w-0"
            color="sky"
            icon="language"
            :heading="__('Language progress')"
            :text="__('Counts scalar translation keys with active findings. An open revision can coexist with an earlier recorded publication.')"
        >
            <flux:table container:class="overflow-x-auto app-table-scrollbar">
                <flux:table.columns class="app-table-header-rounded">
                    <flux:table.column>{{ __('admin.translation_list.meta.language') }}</flux:table.column>
                    <flux:table.column align="end">{{ __('Keys') }}</flux:table.column>
                    <flux:table.column align="end">{{ __('Recorded publications') }}</flux:table.column>
                    <flux:table.column align="end">{{ __('Without publication') }}</flux:table.column>
                    <flux:table.column align="end">{{ __('Open revisions') }}</flux:table.column>
                </flux:table.columns>

                <flux:table.rows>
                    @foreach ($workbench['language_progress'] as $language)
                        <flux:table.row>
                            <flux:table.cell>
                                {{ $language['locale'] }}
                                @if ($language['locale'] === $workbench['source_locale'])
                                    <flux:badge size="sm" color="sky">{{ __('ui.source.source-language') }}</flux:badge>
                                @endif
                            </flux:table.cell>
                            @foreach (['keys', 'published', 'unpublished', 'open_revisions'] as $field)
                                <flux:table.cell class="tabular-nums" align="end">
                                    @if (in_array($field, ['unpublished', 'open_revisions'], true) && $language[$field] > 0)
                                        <flux:button
                                            size="xs"
                                            variant="ghost"
                                            class="underline underline-offset-4"
                                            :aria-label="__('Show :category for :locale (:count)', [
                                                'category' => $field === 'unpublished' ? __('Without publication') : __('Open revisions'),
                                                'locale' => $language['locale'],
                                                'count' => number_format($language[$field]),
                                            ])"
                                            wire:click="openLanguageDetails(@js($language['locale']), @js($field))"
                                        >
                                            {{ number_format($language[$field]) }}
                                        </flux:button>
                                    @else
                                        {{ number_format($language[$field]) }}
                                    @endif
                                </flux:table.cell>
                            @endforeach
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </flux:callout>

        @include('components.admin.partials.translation-statistics.language-details')

        <flux:callout
            class="min-w-0 [&>div]:min-w-0"
            color="sky"
            icon="radar"
            :heading="__('Last saved scan')"
        >
            @if ($workbench['recent_scans'] !== [])
                @php
                    [$scan] = $workbench['recent_scans'];
                    $previousScans = array_slice($workbench['recent_scans'], 1);
                    $scanColumns = [
                        'confirmed' => __('Confirmed findings'),
                        'created' => __('translation-workbench.findings.new_findings'),
                        'moved' => __('translation-workbench.findings.moved_findings'),
                        'removed' => __('Removed findings'),
                        'review_files' => __('translation-workbench.files.files_requiring_review'),
                    ];
                @endphp
                <x-translation-workbench::ui.common.details label-width="min(14rem, 55%)">
                    <x-translation-workbench::ui.common.details.item :label="__('Saved at')">
                        <x-ui.date-time.date-time :value="$scan['completed_at']" />
                    </x-translation-workbench::ui.common.details.item>
                    @foreach ($scanColumns as $field => $label)
                        <x-translation-workbench::ui.common.details.item
                            class="tabular-nums"
                            :label="$label"
                        >
                            @include('components.admin.partials.translation-statistics.scan-count', ['entry' => $scan])
                        </x-translation-workbench::ui.common.details.item>
                    @endforeach
                </x-translation-workbench::ui.common.details>

                @if ($previousScans !== [])
                    <flux:accordion class="mt-2">
                        <flux:accordion.item>
                            <flux:accordion.heading>
                                {{ __('Previous scans (:count)', ['count' => count($previousScans)]) }}
                            </flux:accordion.heading>
                            <flux:accordion.content>
                                <flux:callout.text class="mb-2">
                                    {{ __('Counts reflect the scope of each saved scan.') }}
                                </flux:callout.text>
                                <flux:table container:class="overflow-x-auto app-table-scrollbar">
                                    <flux:table.columns class="app-table-header-rounded">
                                        <flux:table.column>{{ __('Saved at') }}</flux:table.column>
                                        @foreach ($scanColumns as $label)
                                            <flux:table.column align="end">{{ $label }}</flux:table.column>
                                        @endforeach
                                    </flux:table.columns>
                                    <flux:table.rows>
                                        @foreach ($previousScans as $previousScan)
                                            <flux:table.row :key="$previousScan['id']">
                                                <flux:table.cell>
                                                    <x-ui.date-time.date-time :value="$previousScan['completed_at']" />
                                                </flux:table.cell>
                                                @foreach ($scanColumns as $field => $label)
                                                    <flux:table.cell class="tabular-nums" align="end">
                                                        @include('components.admin.partials.translation-statistics.scan-count', ['entry' => $previousScan])
                                                    </flux:table.cell>
                                                @endforeach
                                            </flux:table.row>
                                        @endforeach
                                    </flux:table.rows>
                                </flux:table>
                            </flux:accordion.content>
                        </flux:accordion.item>
                    </flux:accordion>
                @endif
            @else
                <flux:callout.text>{{ __('No saved scan yet.') }}</flux:callout.text>
            @endif
        </flux:callout>
    @endif
</flux:card>
