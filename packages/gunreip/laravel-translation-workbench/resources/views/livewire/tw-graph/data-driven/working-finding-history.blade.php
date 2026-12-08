<flux:card>
    <x-ui.headers.page :title="__('TW-Graph Data Driven Datasets')">
        <flux:button
            size="sm"
            variant="outline"
            :href="route('admin.tw-graph.data-driven.datasets')"
        >{{ __('Browse stored datasets') }}</flux:button>
    </x-ui.headers.page>

    <flux:callout color="violet" class="mt-4">
        <flux:callout.heading>
            {{ __('Finding history from Workbench data') }} · #{{ $finding['id'] }}
        </flux:callout.heading>
        <flux:callout.text>
            <span class="break-anywhere font-mono">{{ $finding['path'] }}:{{ $finding['source_line'] }}:{{ $finding['source_column'] }}</span>
        </flux:callout.text>
        <flux:callout.text>
            @if ($finding['key_id'])
                {{ __('Key #:id', ['id' => $finding['key_id']]) }}
                <span class="break-anywhere font-mono">{{ $finding['name'] }}</span> ·
            @endif
            {{ __('Target language :locale', ['locale' => $targetLocale]) }}
        </flux:callout.text>
        @if ($finding['active_usages'] > 1)
            <flux:callout.text>
                {{ __('This key is shared by :count active findings. Translation events apply to the shared key.', ['count' => $finding['active_usages']]) }}
            </flux:callout.text>
        @endif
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
