@forelse ($steps as $step)
    @if (empty($step['steps']) && empty($step['subtitle']) && empty($step['error']) && !isset($step['location']['file'], $step['location']['line']))
        <div data-playwright-step-leaf class="border-b border-zinc-800/10 py-4 ps-7 text-sm font-medium first:pt-0 last:border-b-0 last:pb-0 dark:border-white/10">
            <span class="float-end ms-3 font-mono text-xs tabular-nums">{{ $step['duration'] }} ms</span>
            {{ $step['title'] }}
            @if (!empty($step['skipped']))
                <flux:badge size="sm">{{ __('Skipped') }}</flux:badge>
            @endif
        </div>
        @continue
    @endif

    <details class="py-2 text-sm">
        <summary class="cursor-pointer">
            <span class="float-end ms-3 font-mono text-xs">{{ $step['duration'] }} ms</span>
            {{ $step['title'] }}
            @if (!empty($step['error']))
                <flux:badge size="sm" color="red">{{ __('Failed') }}</flux:badge>
            @elseif (!empty($step['skipped']))
                <flux:badge size="sm">{{ __('Skipped') }}</flux:badge>
            @endif
        </summary>
        <div class="ms-2 mt-1 border-s border-zinc-500/30 ps-4">
            @include('livewire.admin.playwright-report.location', ['location' => $step['location'] ?? null])
            @if (!empty($step['subtitle']))
                <flux:text class="break-all">{{ $step['subtitle'] }}</flux:text>
            @endif
            @if (!empty($step['error']))
                <pre class="whitespace-pre-wrap break-all text-red-500">{{ $step['error']['message'] ?? $step['error'] }}</pre>
            @endif
            @if (!empty($step['steps']))
                @include('livewire.admin.playwright-report.steps', ['steps' => $step['steps']])
            @endif
        </div>
    </details>
@empty
    <flux:text>{{ __('No steps recorded.') }}</flux:text>
@endforelse
