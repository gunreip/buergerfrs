<flux:card class="space-y-6 [&_[data-flux-callout]_.flex-1]:min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="xl">{{ __('Playwright report') }}</flux:heading>
        <div class="flex flex-wrap gap-2">
            @if ($galleryUrl)
                <flux:button.group>
                    <flux:button
                        size="sm"
                        variant="outline"
                        color="sky"
                        square
                        :href="$galleryUrl"
                    >
                        <flux:icon.image class="size-6" />
                    </flux:button>
                    <flux:button
                        size="sm"
                        variant="outline"
                        color="sky"
                        :href="$galleryUrl"
                    >
                        {{ __('Gallery') }}
                    </flux:button>
                </flux:button.group>
            @endif
            <flux:button.group>
                <flux:button
                    size="sm"
                    variant="outline"
                    color="teal"
                    square
                    target="_blank"
                    rel="noopener noreferrer"
                    :href="$originalUrl"
                >
                    <flux:icon.external-link class="size-6" />
                </flux:button>
                <flux:button
                    size="sm"
                    variant="outline"
                    color="teal"
                    target="_blank"
                    rel="noopener noreferrer"
                    :href="$originalUrl"
                >
                    {{ __('Open original report') }}
                </flux:button>
            </flux:button.group>
        </div>
    </div>

    @if (!$summary)
        <flux:callout
            color="amber"
            icon="information-circle"
            :heading="__('The test report could not be read.')"
            :text="__('Open the original report or refresh this page after the test run finishes.')"
        />
    @else
        <flux:callout
            icon="monitor-activity"
            :color="$summary['stats']['ok'] ? 'green' : 'red'"
        >
            <flux:callout.heading>
                {{ __('Test run overview') }}
                <flux:icon.dot class="size-4" />{{ $summary['stats']['ok'] ? __('Passed') : __('Failed') }}
            </flux:callout.heading>
            <flux:field class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <flux:callout
                    :color="$summary['stats']['ok'] ? 'green' : 'red'"
                    icon="rotate-cw-clock"
                    :heading="__('Started')"
                    :text="\Illuminate\Support\Carbon::createFromTimestampMs($summary['startTime'], config('app.timezone'))->isoFormat('LLL')"
                />
                <flux:callout
                    :color="$summary['stats']['ok'] ? 'green' : 'red'"
                    icon="clock-fading"
                    :heading="__('Duration')"
                    :text="__(':seconds s', ['seconds' => round($summary['duration'] / 1000, 2)])"
                />
                <flux:callout
                    :color="$summary['stats']['ok'] ? 'green' : 'red'"
                    icon="square-dashed-mouse-pointer"
                    :heading="__('Browser')"
                    :text="$summary['metadata']['browser'] ?? __('Not recorded')"
                />
                <flux:callout
                    :color="$summary['stats']['ok'] ? 'green' : 'red'"
                    icon="target"
                    :heading="__('Project')"
                    :text="implode(', ', array_filter($summary['projectNames'] ?? [])) ? : __('Default project')"
                />
            </flux:field>

            <div class="mt-4 flex flex-wrap justify-end gap-2">
                @foreach ($outcomes as $key => [$label, $color, $hint])
                    <flux:tooltip class="hover:cursor-default">
                        <flux:badge
                            :color="$color"
                            size="sm"
                        >{{ $label }} · {{ $summary['stats'][$key] }}
                        </flux:badge>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="$label"
                            :text="$hint"
                        />
                    </flux:tooltip>
                @endforeach
            </div>
        </flux:callout>
        @foreach ($summary['errors'] ?? [] as $error)
            <flux:callout
                color="red"
                icon="bug"
            >
                <flux:callout.heading>{{ __('Run error') }}</flux:callout.heading>
                <flux:callout.text>
                    <pre class="whitespace-pre-wrap break-all text-sm">{{ $error['message'] ?? $error }}</pre>
                </flux:callout.text>
            </flux:callout>
        @endforeach

        @include('livewire.admin.playwright-report.history')

        <flux:callout
            class="scroll-mt-24"
            id="test-results"
            color="cyan"
            icon="table-cells"
        >
            <flux:callout.heading>{{ __('Test results') }}
                <flux:icon.dot class="size-4" />{{ $tests->count() }}
                <flux:icon.dot class="size-4" />
                <span class="tabular-nums">{{ __('Run ID') }} #{{ $summary['startTime'] }}</span>
            </flux:callout.heading>
            <flux:callout.text>
                {{ __('Each row shows one test from the selected run. Open Test details to review the steps, screenshots, errors and attachments for each attempt.') }}
            </flux:callout.text>
            <div class="my-4 grid gap-3 sm:grid-cols-2">
                <flux:field>
                    <flux:label>{{ __('Search tests, projects or files') }}</flux:label>
                    <flux:input.group>
                        <flux:input.group.prefix>
                            <flux:icon.search class="size-4" />
                        </flux:input.group.prefix>
                        <flux:input
                            wire:model.live.debounce.300ms="search"
                            clearable
                            copyable
                        />
                    </flux:input.group>
                </flux:field>
                <flux:field>
                    <flux:label>{{ __('ui.state.status') }}</flux:label>
                    <flux:input.group>
                        <flux:input.group.prefix>
                            <flux:icon.list-bullet class="size-4" />
                        </flux:input.group.prefix>
                        <flux:select
                            wire:model.live="status"
                            variant="listbox"
                        >
                            <flux:select.option value="">{{ __('All statuses') }}</flux:select.option>
                            @foreach ($outcomes as $key => [$label])
                                <flux:select.option :value="$key">{{ $label }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:input.group>
                </flux:field>
            </div>
            {{-- Table Test Results --}}
            <flux:table container:class="app-table-scrollbar overflow-auto max-h-90">
                {{-- Table Header Row --}}
                <flux:table.columns class="app-table-header-rounded">
                    {{-- Table Header Row Column Test --}}
                    <flux:table.column>
                        <flux:callout.heading class="ml-2">
                            {{ __('Test') }}
                        </flux:callout.heading>
                    </flux:table.column>
                    {{-- Table Header Row Column Status --}}
                    <flux:table.column>
                        <flux:callout.heading>
                            {{ __('ui.state.status') }}
                        </flux:callout.heading>
                    </flux:table.column>
                    {{-- Table Header Row Column Duration --}}
                    <flux:table.column>
                        <flux:callout.heading>
                            {{ __('Duration') }}
                        </flux:callout.heading>
                    </flux:table.column>
                    {{-- Table Header Row Column Actions --}}
                    <flux:table.column align="center">
                        <flux:callout.heading>
                            {{ __('translation-workbench.action.actions') }}
                        </flux:callout.heading>
                    </flux:table.column>
                </flux:table.columns>
                {{-- Table Body Rows --}}
                <flux:table.rows>
                    @foreach ($tests as $test)
                        {{-- Table Body Row --}}
                        <flux:table.row :key="$test['testId']">
                            {{-- Table Body Row Column Test --}}
                            <flux:table.cell>
                                <flux:callout.text class="ml-2">
                                    <div>{{ $test['title'] }}</div>
                                    @include('livewire.admin.playwright-report.location', [
                                        'location' => $test['location'],
                                    ])
                                </flux:callout.text>
                            </flux:table.cell>
                            {{-- Table Body Row Column Status --}}
                            <flux:table.cell>
                                <flux:badge :color="$outcomes[$test['outcome']][1]">
                                    {{ $outcomes[$test['outcome']][0] }}</flux:badge>
                            </flux:table.cell>
                            {{-- Table Body Row Column Duration --}}
                            <flux:table.cell>
                                <flux:callout.text class="tabular-nums">
                                    {{ __(':seconds s', ['seconds' => round($test['duration'] / 1000, 2)]) }}
                                </flux:callout.text>
                            </flux:table.cell>
                            {{-- Table Body Row Column Actions --}}
                            <flux:table.cell align="center">
                                <flux:button.group class="justify-center">
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        color="fuchsia"
                                        square
                                        wire:click="openTest({{ Js::from($test['testId']) }}, {{ max(0, count($test['results']) - 1) }})"
                                    >
                                        <flux:icon.list-bullet class="size-5" />
                                    </flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="outline"
                                        color="fuchsia"
                                        wire:click="openTest({{ Js::from($test['testId']) }}, {{ max(0, count($test['results']) - 1) }})"
                                    >
                                        {{ __('Test details') }}
                                    </flux:button>
                                </flux:button.group>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
            @if ($tests->isEmpty())
                <flux:callout.text>{{ __('No tests match the current filters.') }}</flux:callout.text>
            @endif
        </flux:callout>
        @include('livewire.admin.playwright-report.details')
    @endif
</flux:card>
