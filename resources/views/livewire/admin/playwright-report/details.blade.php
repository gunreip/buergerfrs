<flux:modal
    class="w-full md:max-w-7xl"
    name="playwright-details"
    wire:model.self="showDetails"
>
    <flux:heading
        class="inline-flex items-center gap-2 pe-8"
        size="xl"
    >
        <flux:icon.receipt-text class="size-8" />
        {{ __('Test details') }}
    </flux:heading>
    @if ($detail && $result)
        <div class="my-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <flux:heading>{{ $detail['title'] }}</flux:heading>
                {{-- @include('livewire.admin.playwright-report.location', [
                    'location' => $detail['location'],
                ]) --}}
            </div>
            @if (count($detail['results']) > 1)
                <flux:select
                    class="max-w-xs"
                    wire:model.live.number="attempt"
                    :label="__('Attempt')"
                >
                    @foreach ($detail['results'] as $index => $run)
                        <flux:select.option :value="$index">{{ $index + 1 }} ·
                            {{ match ($run['status']) {
                                'passed' => __('Passed'),
                                'failed' => __('Failed'),
                                'timedOut' => __('Timed out'),
                                'interrupted' => __('Interrupted'),
                                'skipped' => __('Skipped'),
                                default => $run['status'],
                            } }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            @endif
        </div>
        <div wire:key="details-{{ $detail['testId'] }}-{{ $attempt }}">
            <flux:tab.group>
                <flux:tabs>
                    <flux:tab name="steps"><flux:icon.person-walking />{{ __('Steps') }}
                        ({{ count($result['steps']) }})</flux:tab>
                    <flux:tab name="screenshots">
                        <flux:icon.wallpaper />{{ __('Screenshots') }} ({{ count($screenshots) }})
                    </flux:tab>
                    <flux:tab name="errors">
                        <flux:icon.bug />{{ __('Errors') }} ({{ count($result['errors']) }})
                    </flux:tab>
                    <flux:tab name="attachments">
                        <flux:icon.paperclip />{{ __('Attachments') }} ({{ count($attachments) }})
                    </flux:tab>
                </flux:tabs>
                {{-- Panel Steps --}}
                <flux:tab.panel name="steps">
                    <flux:callout
                        class="mb-1 max-h-[60vh] overflow-auto"
                        color="sky"
                        icon="person-walking"
                    >
                        <flux:callout.heading>{{ __('Steps') }}</flux:callout.heading>
                        <flux:callout.text class="mb-3">
                            {{ __('Playwright lists the steps for this test attempt in the order they ran. The time on the right shows how long each step took in milliseconds. Expand a step marked with an arrow to see nested steps, source locations, URLs or error messages.') }}
                        </flux:callout.text>
                        @include('livewire.admin.playwright-report.steps', [
                            'steps' => $result['steps'],
                        ])
                    </flux:callout>
                </flux:tab.panel>
                {{-- Panel Screenshots --}}
                <flux:tab.panel name="screenshots">
                    <div x-data="{ preview: '', caption: '' }">
                        <flux:callout
                            class="mb-1 max-h-[60vh] overflow-auto"
                            color="sky"
                            icon="wallpaper"
                        >
                            <flux:callout.heading>{{ __('Screenshots') }}</flux:callout.heading>
                            @if (count($screenshots))
                                <flux:callout.text class="mb-3">
                                    {{ __('These screenshots show what the browser displayed during this test attempt. Select a thumbnail to open a larger preview.') }}
                                </flux:callout.text>
                            @endif
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @forelse ($screenshots as $shot)
                                    @if ($shot['url'])
                                        <button
                                            class="overflow-hidden rounded-lg border border-zinc-500/30 text-left hover:cursor-pointer hover:border-cyan-500"
                                            type="button"
                                            x-on:click="preview = $el.querySelector('img').src; caption = $el.querySelector('img').alt; $flux.modal('report-preview').show()"
                                        >
                                            <img
                                                class="w-full"
                                                src="{{ $shot['url'] }}"
                                                alt="{{ $shot['name'] }}"
                                                loading="lazy"
                                            />
                                            <flux:callout.text class="block p-2 text-sm">{{ $shot['name'] }}
                                            </flux:callout.text>
                                        </button>
                                    @else
                                        <flux:callout.text>
                                            {{ __('Screenshot unavailable: :name', ['name' => $shot['name']]) }}
                                        </flux:callout.text>
                                    @endif
                                @empty
                                    <flux:callout.text>{{ __('No screenshots for this attempt.') }}</flux:callout.text>
                                @endforelse
                            </div>
                        </flux:callout>
                        <flux:modal
                            class="w-full md:max-w-7xl"
                            name="report-preview"
                        >
                            <flux:heading
                                class="mb-3 pe-8"
                                x-text="caption"
                            />
                            <template x-if="preview">
                                <img
                                    class="max-h-[75vh] w-full object-contain"
                                    x-bind:src="preview"
                                    x-bind:alt="caption"
                                />
                            </template>
                        </flux:modal>
                    </div>
                </flux:tab.panel>
                {{-- Panel Errors --}}
                <flux:tab.panel name="errors">
                    <flux:callout
                        class="mb-1 max-h-[60vh] overflow-auto"
                        color="sky"
                        icon="bug"
                    >
                        <flux:callout.heading>{{ __('Errors') }}</flux:callout.heading>
                        @if (count($result['errors']))
                            <flux:callout.text class="mb-3">
                                {{ __('Review the errors Playwright recorded during this test attempt. Use the source location above each message to find the relevant code.') }}
                            </flux:callout.text>
                        @endif
                        @forelse ($result['errors'] as $error)
                            <div @class(['border-t border-current/20 mt-4 pt-4' => !$loop->first])>
                                @include('livewire.admin.playwright-report.location', [
                                    'location' => $error['location'] ?? $detail['location'],
                                ])
                                <pre class="mt-2 whitespace-pre-wrap break-all text-sm text-red-700 dark:text-red-300">{{ $error['message'] ?? $error }}</pre>
                            </div>
                        @empty
                            <flux:callout.text>{{ __('No errors for this attempt.') }}</flux:callout.text>
                        @endforelse
                    </flux:callout>
                </flux:tab.panel>
                {{-- Panel Attachments --}}
                <flux:tab.panel name="attachments">
                    <flux:callout
                        class="mb-1 max-h-[60vh] overflow-auto"
                        color="sky"
                        icon="paperclip"
                    >
                        <flux:callout.heading>{{ __('Attachments') }}</flux:callout.heading>
                        @if (count($attachments))
                            <flux:callout.text class="mb-3">
                                {{ __('Review the files and output attached to this test attempt. Each entry shows its name, content type and a preview when available. Screenshots appear in their own tab.') }}
                            </flux:callout.text>
                        @endif
                        @forelse ($attachments as $attachment)
                            <div @class(['border-t border-current/20 mt-4 pt-4' => !$loop->first])>
                                <x-translation-workbench::ui.common.details
                                    class="mb-3"
                                    row-gap=".2rem"
                                >
                                    <x-translation-workbench::ui.common.details.item
                                        :label="__('translation-workbench.name.name')"
                                        :item="$attachment['name']"
                                    />
                                    <x-translation-workbench::ui.common.details.item
                                        :label="__('Content Type')"
                                        :item="$attachment['contentType']"
                                    />
                                </x-translation-workbench::ui.common.details>
                                @if ($attachment['rows'])
                                    <flux:callout.heading
                                        class="mb-3"
                                        icon="square-text"
                                    >{{ __('Content') }}</flux:callout.heading>
                                    <x-translation-workbench::ui.common.details
                                        class="mb-3"
                                        row-gap=".2rem"
                                    >
                                        @foreach ($attachment['rows'] as $row)
                                            @if (isset($row['label']))
                                                <x-translation-workbench::ui.common.details.item
                                                    class="font-mono"
                                                    :label="$row['label']"
                                                    :item="$row['value']"
                                                />
                                            @else
                                                <dt class="sr-only">{{ __('Output') }}</dt>
                                                <dd class="col-span-2 min-h-5 whitespace-pre-wrap break-all font-mono">
                                                    {{ $row['value'] }}</dd>
                                            @endif
                                        @endforeach
                                    </x-translation-workbench::ui.common.details>
                                @else
                                    <pre class="mt-2 whitespace-pre-wrap break-all text-sm">{{ $attachment['body'] ?? __('No inline preview available.') }}</pre>
                                @endif
                            </div>
                        @empty
                            <flux:callout.text>{{ __('No other attachments for this attempt.') }}</flux:callout.text>
                        @endforelse
                    </flux:callout>
                </flux:tab.panel>
            </flux:tab.group>
        </div>
    @elseif ($showDetails)
        <flux:text>{{ __('This test attempt is no longer available.') }}</flux:text>
    @endif
</flux:modal>
