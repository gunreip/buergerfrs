@if ($history)
    <flux:callout color="cyan" icon="clock">
        <flux:callout.heading>{{ __('Test run history') }} · {{ count($history) }}</flux:callout.heading>
        <flux:callout.text>
            {{ __('The last :count runs are kept. Compare screenshots with the same name from two runs.', ['count' => \App\Support\PlaywrightRunArchive::KEEP]) }}
        </flux:callout.text>

        <flux:table container:class="app-table-scrollbar">
            <flux:table.columns class="app-table-header-rounded">
                <flux:table.column>{{ __('Run ID') }}</flux:table.column>
                <flux:table.column>{{ __('Started') }}</flux:table.column>
                <flux:table.column>{{ __('Duration') }}</flux:table.column>
                <flux:table.column>{{ __('Passed') }}</flux:table.column>
                <flux:table.column>{{ __('Failed') }}</flux:table.column>
                <flux:table.column>{{ __('Status') }}</flux:table.column>
                <flux:table.column align="end">{{ __('Actions') }}</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($history as $id => $entry)
                    @php
                        $isSelectedRun = (string) $id === (string) ($summary['startTime'] ?? '');
                    @endphp
                    <flux:table.row :key="'run-'.$id">
                        <flux:table.cell>
                            #{{ $id }}
                            @if ($isSelectedRun)
                                <flux:badge size="sm" color="cyan">{{ __('Selected') }}</flux:badge>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ \Illuminate\Support\Carbon::createFromTimestampMs($id, config('app.timezone'))->isoFormat('L LTS') }}</flux:table.cell>
                        <flux:table.cell>{{ __(':seconds s', ['seconds' => round($entry['duration'] / 1000, 2)]) }}</flux:table.cell>
                        <flux:table.cell>{{ $entry['stats']['expected'] }}</flux:table.cell>
                        <flux:table.cell>{{ $entry['stats']['unexpected'] }}</flux:table.cell>
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$entry['stats']['ok'] ? 'green' : 'red'">
                                {{ $entry['stats']['ok'] ? __('Passed') : __('Failed') }}
                            </flux:badge>
                        </flux:table.cell>
                        <flux:table.cell align="end">
                            @if ($isSelectedRun)
                                <flux:tooltip>
                                    <span class="inline-flex cursor-not-allowed" tabindex="0">
                                        <flux:button class="pointer-events-none" size="sm" variant="outline" icon="file-chart-column" disabled>
                                            {{ __('Open report') }}
                                        </flux:button>
                                    </span>
                                    <x-translation-workbench::ui.common.tooltip-content
                                        :heading="__('Open report')"
                                        :text="__('This report is already open.')"
                                    />
                                </flux:tooltip>
                            @else
                                <flux:button size="xs" icon="file-chart-column" :href="route('admin.playwright.run.report', ['run' => $id]).'#test-results'">
                                    {{ __('Open report') }}
                                </flux:button>
                            @endif
                            @if ($entry['shots'])
                                <flux:button size="xs" icon="image" :href="route('admin.playwright.run.gallery', ['run' => $id])">
                                    {{ __('Open gallery') }}
                                </flux:button>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>

        @if (count(array_filter(array_column($history, 'shots'))) >= 2)
            <flux:heading class="mt-4">{{ __('Compare runs') }}</flux:heading>
            <div class="mt-2 grid gap-3 lg:grid-cols-3">
                @foreach (['leftRun' => __('Left run'), 'rightRun' => __('Right run')] as $field => $label)
                    <flux:select wire:model.live="{{ $field }}" :label="$label">
                        <flux:select.option value="">{{ __('Choose a run') }}</flux:select.option>
                        @foreach ($history as $id => $entry)
                            @if ($entry['shots'])
                                <flux:select.option :value="(string) $id" :disabled="(string) $id === ($field === 'leftRun' ? $rightRun : $leftRun)">
                                    {{ \Illuminate\Support\Carbon::createFromTimestampMs($id, config('app.timezone'))->isoFormat('L LTS') }} · #{{ $id }}
                                </flux:select.option>
                            @endif
                        @endforeach
                    </flux:select>
                @endforeach
                @if ($common)
                    <flux:select wire:model.live="shot" :label="__('Screenshot')" wire:key="shots-{{ $leftRun }}-{{ $rightRun }}">
                        <flux:select.option value="">{{ __('Choose a screenshot') }}</flux:select.option>
                        @foreach ($common as $name)
                            <flux:select.option :value="$name">{{ \Illuminate\Support\Str::headline($name) }}</flux:select.option>
                        @endforeach
                    </flux:select>
                @endif
            </div>
            @if ($image)
                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    @foreach ([$leftRun, $rightRun] as $selectedId)
                        @php
                            $src = route('admin.playwright.run.image', ['run' => $selectedId, 'file' => $image.'.png']);
                        @endphp
                        <a href="{{ $src }}" target="_blank" rel="noopener noreferrer" wire:key="compare-{{ $selectedId }}-{{ $image }}">
                            <img class="w-full rounded-lg" src="{{ $src }}" alt="{{ __(':name from run #:id', ['name' => $image, 'id' => $selectedId]) }}" />
                        </a>
                    @endforeach
                </div>
            @elseif (!$common && $leftRun && $rightRun)
                <flux:callout.text>{{ $leftRun === $rightRun ? __('Choose two different runs.') : __('These runs have no screenshots in common.') }}</flux:callout.text>
            @endif
        @endif
    </flux:callout>
@endif
