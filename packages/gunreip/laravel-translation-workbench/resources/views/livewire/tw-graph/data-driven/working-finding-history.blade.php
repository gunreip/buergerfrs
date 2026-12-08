<flux:card>
    <x-ui.headers.page :title="__('TW-Graph Data Driven Datasets')">
        <flux:button
            size="sm"
            variant="outline"
            :href="route('admin.tw-graph.data-driven.datasets')"
        >{{ __('Browse stored datasets') }}</flux:button>
    </x-ui.headers.page>

    <flux:callout
        class="mt-4"
        color="violet"
        icon="landmark"
        heading="{{ __('Finding history from Workbench data') }}"
    >
        <x-translation-workbench::ui.common.details>
            <x-translation-workbench::ui.common.details.item
                :label="__('Finding ID')"
                item="#{{ $finding['id'] }}"
            />
            <x-translation-workbench::ui.common.details.item
                class="break-all"
                :label="__('Source code path')"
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
                :label="__('Translation key ID')"
                :item="$finding['key_id'] === null ? __('Not assigned') : '#'.$finding['key_id']"
            />
            <x-translation-workbench::ui.common.details.item :label="__('Translation Key')">
                @if ($finding['key_id'])
                    <flux:callout.text class="break-anywhere font-mono">
                        {{ $finding['name'] }}
                    </flux:callout.text>
                @endif
            </x-translation-workbench::ui.common.details.item>
            <x-translation-workbench::ui.common.details.item :label="__('Source literal')">
                <flux:callout.text class="flex items-start gap-2">
                    <flux:flag
                        :country="$flagCountries[$sourceLocale]"
                        :alt="$sourceLocale"
                        size="xs"
                        circle
                    />
                    <span class="whitespace-pre-wrap">{{ match ($sourceLiteral) {
                        null => __('Source literal missing'),
                        '' => __('Intentionally empty translation'),
                        default => $sourceLiteral,
                    } }}</span>
                </flux:callout.text>
            </x-translation-workbench::ui.common.details.item>
            <x-translation-workbench::ui.common.details.item :label="__('Target literal')">
                <flux:callout.text class="flex items-start gap-2">
                    <flux:flag
                        :country="$flagCountries[$targetLocale]"
                        :alt="$targetLocale"
                        size="xs"
                        circle
                    />
                    <span class="whitespace-pre-wrap">{{ match ($targetLiteral) {
                        null => __('Missing translation'),
                        '' => __('Intentionally empty translation'),
                        default => $targetLiteral,
                    } }}</span>
                </flux:callout.text>
            </x-translation-workbench::ui.common.details.item>
            <x-translation-workbench::ui.common.details.item
                :label="__('Target language')"
                item="{{ $targetLocale }}"
            />
            @if ($finding['active_usages'] > 1)
                <x-translation-workbench::ui.common.details.item
                    :label="__('Shared key')"
                    :item="__(
                        'This key is shared by :count active findings. Translation events apply to the shared key.',
                        ['count' => $finding['active_usages']],
                    )"
                />
            @endif
        </x-translation-workbench::ui.common.details>

    </flux:callout>

    @if ($events->isNotEmpty())
        <div class="mt-4">
            <flux:pagination :paginator="$events" />
            <x-translation-workbench::ui.tw-graph.preview-tools :dev="false">
                <div class="mt-3 max-h-[48rem] overflow-auto">
                    <x-translation-workbench::ui.tw-graph
                        :graph-id="'working-history-'.$finding['id'].'-'.$targetLocale.'-'.$events->currentPage()"
                        :dev-counter-auto="true"
                        horizontal-padding="4rem"
                    >
                        <x-translation-workbench::ui.tw-graph.strang.flow-start
                            id="working-history.start"
                            direction="top-bottom"
                            color="violet"
                            :start-label="['text' => [__('Selected finding #:id', ['id' => $finding['id']]), $targetLocale], 'width' => 'long']"
                        />
                        @foreach ($events as $event)
                            @php
                                $scope = $event['scope'] === 'translation'
                                    ? __('Target language :locale', ['locale' => $targetLocale]).' · #'.$event['revision_id']
                                    : __('Source occurrence').' · '.$event['finding_ids'];
                                $lines = [$event['label'], $scope, (string) $event['occurred_at']];
                                if ($event['value'] !== null) {
                                    $lines[] = $event['value'] === ''
                                        ? __('Intentionally empty translation')
                                        : str($event['value'])->squish()->limit(100)->toString();
                                }
                            @endphp
                            <x-translation-workbench::ui.tw-graph.strang.flow-step
                                :id="'working-history.event-'.$loop->iteration"
                                :attach-to="$loop->first ? 'working-history.start.anchorNode-end' : 'working-history.event-'.$loop->index.'.anchorNode-end'"
                                direction="top-bottom"
                                :color="$event['scope'] === 'translation' ? 'green' : 'sky'"
                                :step-label="['text' => $lines, 'width' => 'long']"
                            />
                        @endforeach
                    </x-translation-workbench::ui.tw-graph>
                </div>
            </x-translation-workbench::ui.tw-graph.preview-tools>
        </div>

        <flux:accordion class="mt-4">
            @foreach ($events as $event)
                <flux:accordion.item :heading="$loop->iteration.' · '.$event['label']">
                    @if ($event['value'] !== null)
                        <flux:text class="whitespace-pre-wrap break-anywhere">{{ $event['value'] === '' ? __('Intentionally empty translation') : $event['value'] }}</flux:text>
                    @endif
                    @if ($event['reason'] !== null)
                        <flux:text>{{ $event['reason'] }}</flux:text>
                    @endif
                    <flux:text class="font-mono">{{ $event['event_id'] }}</flux:text>
                </flux:accordion.item>
            @endforeach
        </flux:accordion>
    @else
        <flux:text class="mt-4">{{ __('No events recorded for this finding and target language.') }}</flux:text>
    @endif

    @if ($baselines !== [])
        <flux:callout class="mt-4" color="zinc">
            <flux:callout.heading>{{ __('Imported language file evidence') }}</flux:callout.heading>
            <flux:callout.text>{{ __('These recorded snapshots have no dated revision history.') }}</flux:callout.text>
            @foreach ($baselines as $baseline)
                <flux:callout.text class="mt-2">
                    <span class="break-anywhere font-mono">{{ $baseline['path'] }} · {{ $baseline['full_name'] }}</span>
                    <span class="block whitespace-pre-wrap break-anywhere">{{ $baseline['value'] === '' ? __('Intentionally empty translation') : $baseline['value'] }}</span>
                </flux:callout.text>
            @endforeach
        </flux:callout>
    @endif
</flux:card>
