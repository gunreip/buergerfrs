<flux:accordion variant="reverse">
    @forelse ($steps as $step)
        @if (empty($step['steps']) &&
                empty($step['subtitle']) &&
                empty($step['error']) &&
                !isset($step['location']['file'], $step['location']['line']))
            <div
                class="border-b border-zinc-800/10 py-4 ps-7 text-sm font-medium first:pt-0 last:border-b-0 last:pb-0 dark:border-white/10"
                data-playwright-step-leaf
            >
                <flux:callout.text class="float-end ms-3 font-mono text-xs tabular-nums">{{ $step['duration'] }} ms
                </flux:callout.text>
                <flux:callout.heading>{{ $step['title'] }}</flux:callout.heading>
                @if (!empty($step['skipped']))
                    <flux:badge size="sm">{{ __('Skipped') }}</flux:badge>
                @endif
            </div>
            @continue
        @endif

        <flux:accordion.item transition>
            <flux:accordion.heading>
                <flux:callout.heading
                    class="float-end ms-3 font-mono text-xs tabular-nums"
                    inline
                >{{ $step['duration'] }} ms</flux:callout.heading>
                <flux:callout.heading>{{ $step['title'] }}</flux:callout.heading>
                @if (!empty($step['error']))
                    {{ $step['title'] }}
                    <flux:badge
                        size="sm"
                        color="red"
                    >{{ __('Failed') }}</flux:badge>
                @elseif (!empty($step['skipped']))
                    <flux:badge size="sm">{{ __('Skipped') }}</flux:badge>
                @endif
            </flux:accordion.heading>
            <flux:accordion.content class="ms-2">
                @if (!empty($step['subtitle']))
                    <flux:callout.text class="ml-6 break-all">{{ $step['subtitle'] }}
                    </flux:callout.text>
                @endif
                @if (!empty($step['error']))
                    <pre class="whitespace-pre-wrap break-all text-red-500">{{ $step['error']['message'] ?? $step['error'] }}</pre>
                @endif
                @if (!empty($step['steps']))
                    @include('livewire.admin.playwright-report.steps', [
                        'steps' => $step['steps'],
                    ])
                @endif
                @include('livewire.admin.playwright-report.location', [
                    'location' => $step['location'] ?? null,
                ])
            </flux:accordion.content>
        </flux:accordion.item>
    @empty
        <flux:callout.text>{{ __('No steps recorded.') }}</flux:callout.text>
    @endforelse
</flux:accordion>
