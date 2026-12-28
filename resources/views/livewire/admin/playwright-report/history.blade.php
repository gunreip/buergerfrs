@if ($history)
    <flux:callout
        color="cyan"
        icon="clock"
    >
        <flux:callout.heading>{{ __('Test run history') }}
            <flux:icon.dot class="size-4" />
            {{ count($history) }}
        </flux:callout.heading>
        <flux:callout.text>
            {{ __('The last :count runs are kept. Compare screenshots with the same name from two runs.', ['count' => \App\Support\PlaywrightRunArchive::KEEP]) }}
        </flux:callout.text>

        {{-- Table Test Run History --}}
        <flux:table container:class="app-table-scrollbar overflow-auto max-h-90">
            {{-- Table Header Row --}}
            <flux:table.columns class="app-table-header-rounded">
                {{-- Table Header Row Column Run ID  --}}
                <flux:table.column>
                    <flux:callout.heading class="ml-2">{{ __('Run ID') }}</flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Row Column Started --}}
                <flux:table.column>
                    <flux:callout.heading>{{ __('Started') }}</flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Row Column Duration --}}
                <flux:table.column>
                    <flux:callout.heading>{{ __('Duration') }}</flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Row Column Passed --}}
                <flux:table.column>
                    <flux:callout.heading>{{ __('Passed') }}</flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Row Column Failed --}}
                <flux:table.column>
                    <flux:callout.heading>{{ __('Failed') }}</flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Row Column Status --}}
                <flux:table.column>
                    <flux:callout.heading>{{ __('ui.state.status') }}</flux:callout.heading>
                </flux:table.column>
                {{-- Table Header Row Column Actions --}}
                <flux:table.column align="center">
                    <flux:callout.heading>{{ __('translation-workbench.action.actions') }}</flux:callout.heading>
                </flux:table.column>
            </flux:table.columns>
            {{-- Table Body Rows --}}
            <flux:table.rows>
                @foreach ($history as $id => $entry)
                    @php
                        $isSelectedRun = (string) $id === (string) ($summary['startTime'] ?? '');
                    @endphp
                    {{-- Table Body Row --}}
                    <flux:table.row :key="'run-'.$id">
                        {{-- Table Body Row Column Run ID --}}
                        <flux:table.cell>
                            <flux:callout.text class="ml-2 tabular-nums">
                                #{{ $id }}
                                @if ($isSelectedRun)
                                    <flux:badge
                                        class="ml-1"
                                        size="sm"
                                        color="cyan"
                                        icon="mouse-pointer-2"
                                    >{{ __('Selected') }}</flux:badge>
                                @endif
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Column Started --}}
                        <flux:table.cell>
                            <flux:callout.text>
                                {{ \Illuminate\Support\Carbon::createFromTimestampMs($id, config('app.timezone'))->isoFormat('LLL') }}
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Column Duration --}}
                        <flux:table.cell>
                            <flux:callout.text class="tabular-nums">
                                {{ __(':seconds s', ['seconds' => round($entry['duration'] / 1000, 2)]) }}
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Column Expected --}}
                        <flux:table.cell>
                            <flux:callout.text class="tabular-nums">
                                {{ $entry['stats']['expected'] }}
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Column Unexpected --}}
                        <flux:table.cell>
                            <flux:callout.text class="tabular-nums">
                                {{ $entry['stats']['unexpected'] }}
                            </flux:callout.text>
                        </flux:table.cell>
                        {{-- Table Body Row Column Status --}}
                        <flux:table.cell>
                            <flux:badge
                                size="sm"
                                :color="$entry['stats']['ok'] ? 'green' : 'red'"
                            >
                                {{ $entry['stats']['ok'] ? __('Passed') : __('Failed') }}
                            </flux:badge>
                        </flux:table.cell>
                        {{-- Table Body Row Column Actions --}}
                        <flux:table.cell align="center">
                            <div class="ms-auto flex flex-wrap items-center justify-center gap-2">
                                @if ($isSelectedRun)
                                    <flux:tooltip>
                                        <span
                                            class="inline-flex cursor-not-allowed"
                                            tabindex="0"
                                        >
                                            <flux:button
                                                class="pointer-events-none"
                                                size="sm"
                                                variant="outline"
                                                icon="file-chart-column"
                                                disabled
                                            >
                                                {{ __('Open report') }}
                                            </flux:button>
                                        </span>
                                        <x-translation-workbench::ui.common.tooltip-content
                                            :heading="__('Open report')"
                                            :text="__('This report is already open.')"
                                        />
                                    </flux:tooltip>
                                @else
                                    <flux:button.group>
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="fuchsia"
                                            square
                                            :href="route('admin.playwright.run.report', ['run' => $id]).
                                            '#test-results'"
                                        >
                                            <flux:icon.file-chart-column class="size-5" />
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="fuchsia"
                                            :href="route('admin.playwright.run.report', ['run' => $id]).
                                            '#test-results'"
                                        >
                                            {{ __('Open report') }}
                                        </flux:button>
                                    </flux:button.group>
                                @endif
                                @if ($entry['shots'])
                                    <flux:button.group>
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="sky"
                                            square
                                            :href="route('admin.playwright.run.gallery', ['run' => $id])"
                                        >
                                            <flux:icon.image class="size-5" />
                                        </flux:button>
                                        <flux:button
                                            size="sm"
                                            variant="outline"
                                            color="sky"
                                            :href="route('admin.playwright.run.gallery', ['run' => $id])"
                                        >
                                            {{ __('Open gallery') }}
                                        </flux:button>
                                    </flux:button.group>
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:callout>

    <flux:callout
        icon="git-compare-arrows"
        color="sky"
        heading="{{ __('Compare rows') }}"
    >
        @if (count(array_filter(array_column($history, 'shots'))) >= 2)
            <div class="mt-2 grid gap-3 lg:grid-cols-3">
                @foreach (['leftRun' => __('Left run'), 'rightRun' => __('Right run')] as $field => $label)
                    <flux:field>
                        <flux:label>
                            {{ $label }}
                        </flux:label>
                        <flux:input.group>
                            <flux:input.group.prefix>
                                <flux:icon.search class="size-5" />
                            </flux:input.group.prefix>
                            <flux:select
                                variant="listbox"
                                clearable
                                wire:model.live="{{ $field }}"
                            >
                                <flux:select.option
                                    value=""
                                    icon="list-x"
                                >{{ __('Choose a run') }}</flux:select.option>
                                @foreach ($history as $id => $entry)
                                    @if ($entry['shots'])
                                        <flux:select.option
                                            :value="(string) $id"
                                            :disabled="(string) $id === ($field === 'leftRun' ? $rightRun : $leftRun)"
                                            icon="list-checks"
                                        >
                                            {{ \Illuminate\Support\Carbon::createFromTimestampMs($id, config('app.timezone'))->isoFormat('L LTS') }}
                                            · #{{ $id }}
                                        </flux:select.option>
                                    @endif
                                @endforeach
                            </flux:select>
                        </flux:input.group>
                    </flux:field>
                @endforeach
                @if ($common)
                    <flux:field>
                        <flux:label>
                            {{ __('Screenshot') }}
                        </flux:label>
                        <flux:input.group>
                            <flux:input.group.prefix>
                                <flux:icon.search class="size-5" />
                            </flux:input.group.prefix>
                            <flux:select
                                variant="listbox"
                                clearable
                                wire:model.live="shot"
                                wire:key="shots-{{ $leftRun }}-{{ $rightRun }}"
                            >
                                <flux:select.option
                                    value=""
                                    icon="list-x"
                                >{{ __('Choose a screenshot') }}</flux:select.option>
                                @foreach ($common as $name)
                                    <flux:select.option
                                        :value="$name"
                                        icon="monitor-check"
                                    >
                                        {{ \Illuminate\Support\Str::headline($name) }}
                                    </flux:select.option>
                                @endforeach
                            </flux:select>
                        </flux:input.group>
                    </flux:field>
                @endif
            </div>
            @if ($image)
                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    @foreach ([$leftRun, $rightRun] as $selectedId)
                        @php
                            $src = route('admin.playwright.run.image', [
                                'run' => $selectedId,
                                'file' => $image . '.png',
                            ]);
                        @endphp
                        <a
                            href="{{ $src }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            wire:key="compare-{{ $selectedId }}-{{ $image }}"
                        >
                            <img
                                class="w-full rounded-lg"
                                src="{{ $src }}"
                                alt="{{ __(':name from run #:id', ['name' => $image, 'id' => $selectedId]) }}"
                            />
                        </a>
                    @endforeach
                </div>
            @elseif (!$common && $leftRun && $rightRun)
                <flux:callout.text>
                    {{ $leftRun === $rightRun ? __('Choose two different runs.') : __('These runs have no screenshots in common.') }}
                </flux:callout.text>
            @endif
        @endif
    </flux:callout>
@endif
