<flux:card>
    <x-ui.headers.page :title="__('translation-workbench.datasets.tw_graph_data_driven_datasets')">
        <flux:button
            size="sm"
            variant="outline"
            :href="route('admin.tw-graph.data-driven.datasets')"
        >{{ __('translation-workbench.datasets.browse_stored_datasets') }}</flux:button>
    </x-ui.headers.page>

    <flux:callout
        class="mt-4"
        color="violet"
        icon="landmark"
        heading="{{ __('translation-workbench.finding.finding_history_from_workbench_data') }}"
    >
        <x-translation-workbench::ui.common.details>
            <x-translation-workbench::ui.common.details.item
                :label="__('translation-workbench.finding.finding_id')"
                item="#{{ $finding['id'] }}"
            />
            <x-translation-workbench::ui.common.details.item
                class="break-all"
                :label="__('translation-workbench.source.source_code_path')"
            >
                <x-translation-workbench::ui.common.path-preview
                    :path="$finding['path']"
                    :vsc="$finding['status'] === 'active'"
                    :length="60"
                    side="center"
                    :line="$finding['source_line']"
                    :column="$finding['source_column']"
                    :heading="__('translation-workbench.literal.source_file')"
                />
            </x-translation-workbench::ui.common.details.item>
            <x-translation-workbench::ui.common.details.item
                :label="__('translation-workbench.translation.translation_key_id')"
                :item="$finding['key_id'] === null ? __('translation-workbench.assigned.not_assigned') : '#' . $finding['key_id']"
            />
            <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.translation.key.translation-key')">
                @if ($finding['key_id'])
                    <flux:callout.text class="break-anywhere font-mono">
                        {{ $finding['name'] }}
                    </flux:callout.text>
                @endif
            </x-translation-workbench::ui.common.details.item>
            <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.source.source_literal')">
                <flux:callout.text class="flex items-start gap-2">
                    <flux:flag
                        :country="$flagCountries[$sourceLocale]"
                        :alt="$sourceLocale"
                        size="xs"
                        circle
                    />
                    <span
                        class="whitespace-pre-wrap">{{ match ($sourceLiteral) {
                            null => __('translation-workbench.source.source_literal_missing'),
                            '' => __('translation-workbench.translation.intentionally_empty_translation'),
                            default => $sourceLiteral,
                        } }}</span>
                </flux:callout.text>
            </x-translation-workbench::ui.common.details.item>
            <x-translation-workbench::ui.common.details.item :label="__('translation-workbench.literal.target_literal')">
                <flux:callout.text class="flex items-start gap-2">
                    <flux:flag
                        :country="$flagCountries[$targetLocale]"
                        :alt="$targetLocale"
                        size="xs"
                        circle
                    />
                    <span
                        class="whitespace-pre-wrap">{{ match ($targetLiteral) {
                            null => __('translation-workbench.translation.missing_translation'),
                            '' => __('translation-workbench.translation.intentionally_empty_translation'),
                            default => $targetLiteral,
                        } }}</span>
                </flux:callout.text>
            </x-translation-workbench::ui.common.details.item>
            @if ($finding['active_usages'] > 1)
                <x-translation-workbench::ui.common.details.item
                    :label="__('translation-workbench.key.shared_key')"
                    :item="__(
                        'translation-workbench.blade-var-findings.this_key_is_shared_by_count_active_findings_translation_events_apply_to_the_shared_key',
                        ['count' => $finding['active_usages']],
                    )"
                />
            @endif
        </x-translation-workbench::ui.common.details>

    </flux:callout>

    @if ($events->isNotEmpty())
        <div class="mt-4">
            <flux:pagination
                class="mb-2"
                :paginator="$events"
            />
            <x-translation-workbench::ui.tw-graph.preview-tools :dev="false">
                <flux:callout
                    class="mt-2"
                    color="sky"
                    icon="timeline"
                    heading="{{ __('translation-workbench.blade-var-findings.timeline_for_id_id', ['id' => $finding['id']]) }}"
                >
                    <div class="max-h-192 mt-3 overflow-auto">
                        <x-translation-workbench::ui.tw-graph
                            :graph-id="'working-history-' .
                                $finding['id'] .
                                '-' .
                                $targetLocale .
                                '-' .
                                $events->currentPage()"
                            :dev-counter-auto="true"
                            horizontal-padding="4rem"
                        >
                            <x-translation-workbench::ui.tw-graph.strang.flow-start
                                id="working-history.start"
                                direction="top-bottom"
                                color="violet"
                                :start-label="[
                                    'text' => [__('translation-workbench.blade-var-findings.selected_finding_id', ['id' => $finding['id']]), $targetLocale],
                                    'width' => 'long',
                                ]"
                            />
                            @foreach ($events as $event)
                                @php
                                    $scope =
                                        $event['scope'] === 'translation'
                                            ? __('translation-workbench.blade-var-findings.target_language_locale', ['locale' => $targetLocale]) .
                                                ' · #' .
                                                $event['revision_id']
                                            : __('translation-workbench.source.source_occurrence') . ' · ' . $event['finding_ids'];
                                    $lines = [$event['label'], $scope, (string) $event['occurred_at']];
                                    if ($event['value'] !== null) {
                                        $lines[] =
                                            $event['value'] === ''
                                                ? __('translation-workbench.translation.intentionally_empty_translation')
                                                : str($event['value'])->squish()->limit(100)->toString();
                                    }
                                @endphp
                                <x-translation-workbench::ui.tw-graph.strang.flow-step
                                    :id="'working-history.event-' . $loop->iteration"
                                    :attach-to="$loop->first
                                        ? 'working-history.start.anchorNode-end'
                                        : 'working-history.event-' . $loop->index . '.anchorNode-end'"
                                    direction="top-bottom"
                                    :color="$event['scope'] === 'translation' ? 'green' : 'sky'"
                                    :step-label="['text' => $lines, 'width' => 'long']"
                                />
                            @endforeach
                        </x-translation-workbench::ui.tw-graph>
                    </div>
                </flux:callout>
            </x-translation-workbench::ui.tw-graph.preview-tools>
        </div>

        {{-- <flux:accordion class="mt-4">
            @foreach ($events as $event)
                <flux:accordion.item :heading="$loop->iteration.' · '.$event['label']">
                    @if ($event['value'] !== null)
                        <flux:text class="break-anywhere whitespace-pre-wrap">
                            {{ $event['value'] === '' ? __('Intentionally empty translation') : $event['value'] }}
                        </flux:text>
                    @endif
                    @if ($event['reason'] !== null)
                        <flux:text>{{ $event['reason'] }}</flux:text>
                    @endif
                    <flux:text class="font-mono">{{ $event['event_id'] }}</flux:text>
                </flux:accordion.item>
            @endforeach
        </flux:accordion> --}}
    @else
        <flux:text class="mt-4">{{ __('translation-workbench.literal.no_events_recorded_for_this_finding_and_target_language') }}</flux:text>
    @endif

    @if ($baselines !== [])
        <flux:callout
            class="mt-4"
            color="zinc"
        >
            <flux:callout.heading>{{ __('translation-workbench.language.imported_language_file_evidence') }}</flux:callout.heading>
            <flux:callout.text>{{ __('translation-workbench.literal.these_recorded_snapshots_have_no_dated_revision_history') }}</flux:callout.text>
            @foreach ($baselines as $baseline)
                <flux:callout.text class="mt-2">
                    <span class="break-anywhere font-mono">{{ $baseline['path'] }} ·
                        {{ $baseline['full_name'] }}</span>
                    <span
                        class="break-anywhere block whitespace-pre-wrap">{{ $baseline['value'] === '' ? __('translation-workbench.translation.intentionally_empty_translation') : $baseline['value'] }}</span>
                </flux:callout.text>
            @endforeach
        </flux:callout>
    @endif
</flux:card>
