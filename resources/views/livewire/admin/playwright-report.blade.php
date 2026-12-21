<flux:card class="space-y-6 [&_[data-flux-callout]_.flex-1]:min-w-0">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="2xl">{{ __('Playwright report') }}</flux:heading>
        <div class="flex flex-wrap gap-2">
            @if ($galleryUrl)
                <flux:button icon="image" size="sm" :href="$galleryUrl">{{ __('Gallery') }}</flux:button>
            @endif
            <flux:button icon="external-link" size="sm" target="_blank" rel="noopener noreferrer"
                :href="$originalUrl">
                {{ __('Open original report') }}
            </flux:button>
        </div>
    </div>

    @include('livewire.admin.playwright-report.history')

    @if (!$summary)
        <flux:callout color="amber" icon="information-circle">
            <flux:callout.heading>{{ __('The test report could not be read.') }}</flux:callout.heading>
            <flux:callout.text>{{ __('Open the original report or refresh this page after the test run finishes.') }}</flux:callout.text>
        </flux:callout>
    @else
        <flux:callout icon="monitor-activity" :color="$summary['stats']['ok'] ? 'green' : 'red'">
            <flux:callout.heading>
                {{ __('Test run overview') }} · {{ $summary['stats']['ok'] ? __('Passed') : __('Failed') }}
            </flux:callout.heading>
            <flux:callout.text>
                <dl class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <div><dt class="font-semibold">{{ __('Started') }}</dt>
                        <dd>{{ \Illuminate\Support\Carbon::createFromTimestampMs($summary['startTime'], config('app.timezone'))->isoFormat('LLL') }}</dd>
                    </div>
                    <div><dt class="font-semibold">{{ __('Duration') }}</dt><dd>{{ __(':seconds s', ['seconds' => round($summary['duration'] / 1000, 2)]) }}</dd></div>
                    <div><dt class="font-semibold">{{ __('Browser') }}</dt><dd>{{ $summary['metadata']['browser'] ?? __('Not recorded') }}</dd></div>
                    <div><dt class="font-semibold">{{ __('Project') }}</dt><dd>{{ implode(', ', array_filter($summary['projectNames'] ?? [])) ?: __('Default project') }}</dd></div>
                </dl>
            </flux:callout.text>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($outcomes as $key => [$label, $color, $hint])
                    <x-ui.tooltip.trigger :title="$label" :text="$hint">
                        <flux:badge :color="$color">{{ $label }} · {{ $summary['stats'][$key] }}</flux:badge>
                    </x-ui.tooltip.trigger>
                @endforeach
            </div>
        </flux:callout>
        @foreach ($summary['errors'] ?? [] as $error)
            <flux:callout color="red">
                <flux:callout.heading>{{ __('Run error') }}</flux:callout.heading>
                <pre class="whitespace-pre-wrap break-all text-sm">{{ $error['message'] ?? $error }}</pre>
            </flux:callout>
        @endforeach

        <flux:callout id="test-results" class="scroll-mt-24" color="cyan" icon="table-cells">
            <flux:callout.heading>{{ __('Test results') }} · {{ $tests->count() }}
                ·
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
                        <flux:input wire:model.live.debounce.300ms="search" clearable copyable />
                    </flux:input.group>
                </flux:field>
                <flux:field>
                    <flux:label>{{ __('Status') }}</flux:label>
                    <flux:input.group>
                        <flux:input.group.prefix>
                            <flux:icon.list-bullet class="size-4" />
                        </flux:input.group.prefix>
                        <flux:select wire:model.live="status" variant="listbox">
                            <flux:select.option value="">{{ __('All statuses') }}</flux:select.option>
                            @foreach ($outcomes as $key => [$label])
                                <flux:select.option :value="$key">{{ $label }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:input.group>
                </flux:field>
            </div>
            <flux:table container:class="app-table-scrollbar">
                <flux:table.columns class="app-table-header-rounded">
                    <flux:table.column>{{ __('Test') }}</flux:table.column>
                    <flux:table.column>{{ __('Status') }}</flux:table.column>
                    <flux:table.column>{{ __('Duration') }}</flux:table.column>
                    <flux:table.column align="end">{{ __('Actions') }}</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach ($tests as $test)
                        <flux:table.row :key="$test['testId']">
                            <flux:table.cell>
                                <div class="max-w-xl whitespace-normal font-semibold">{{ $test['title'] }}</div>
                                @include('livewire.admin.playwright-report.location', ['location' => $test['location']])
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:badge :color="$outcomes[$test['outcome']][1]">{{ $outcomes[$test['outcome']][0] }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>{{ __(':seconds s', ['seconds' => round($test['duration'] / 1000, 2)]) }}</flux:table.cell>
                            <flux:table.cell align="end">
                                <flux:button size="sm" icon="list-bullet" wire:click="openTest({{ Js::from($test['testId']) }}, {{ max(0, count($test['results']) - 1) }})">
                                    {{ __('Test details') }}
                                </flux:button>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
            @if ($tests->isEmpty())
                <flux:text>{{ __('No tests match the current filters.') }}</flux:text>
            @endif
        </flux:callout>
        @include('livewire.admin.playwright-report.details')
    @endif
</flux:card>
