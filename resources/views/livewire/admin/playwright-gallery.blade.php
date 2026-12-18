<flux:card
    class="space-y-6"
    x-data="{ preview: '', caption: '' }"
    x-on:click="const shot = $event.target.closest('[data-shot]'); if (shot) { preview = shot.dataset.shot; caption = shot.dataset.caption; $flux.modal('playwright-preview').show() }"
>
    <x-ui.headers.page :title="__('Playwright gallery')" :description="__('Screenshots from the last successful Translation Workbench run.')" />

    <flux:callout icon="image" color="cyan">
        <flux:callout.heading>
            {{ __('Showing :visible of :total screenshots', ['visible' => $count, 'total' => count($images)]) }}
        </flux:callout.heading>
        @if ($capturedAt)
            <flux:callout.text>
                {{ __('Captured at :time', ['time' => \Illuminate\Support\Carbon::parse($capturedAt)->timezone(config('app.timezone'))->isoFormat('LLL')]) }}
            </flux:callout.text>
        @endif
    </flux:callout>

    <div class="grid gap-4 sm:grid-cols-2">
        <flux:input wire:model.live.debounce.300ms="search" icon="search" clearable :label="__('Search screenshots')" />
        <flux:select wire:model.live="group" :label="__('Workflow area')">
            <flux:select.option value="">{{ __('All areas') }}</flux:select.option>
            @foreach ($options as $id => $title)
                <flux:select.option :value="$id">{{ $title }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    @forelse ($sections as $id => $section)
        <section wire:key="area-{{ $id }}" class="space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <flux:heading size="lg">{{ $section['title'] }}</flux:heading>
                <flux:badge size="sm">{{ count($section['shots']) }}</flux:badge>
            </div>
            <div class="grid gap-4 md:grid-cols-2 2xl:grid-cols-3">
                @foreach ($section['shots'] as $name => $label)
                    <button
                        type="button"
                        wire:key="shot-{{ $name }}"
                        data-shot="{{ $images[$name] }}"
                        data-caption="{{ $label }}"
                        class="group overflow-hidden rounded-xl border border-zinc-200 text-left hover:border-cyan-500 focus-visible:ring-2 dark:border-white/15 dark:hover:border-cyan-400"
                    >
                        <img src="{{ $images[$name] }}" alt="" loading="lazy" width="1440" height="1000" class="w-full" />
                        <span class="flex items-center justify-between gap-2 p-3 text-sm font-medium">
                            {{ $label }}
                            <flux:icon.magnifying-glass-plus class="size-4 shrink-0" />
                        </span>
                    </button>
                @endforeach
            </div>
            @if ($section['related'])
                <div class="flex flex-wrap items-center gap-2">
                    <flux:text>{{ __('Related views') }}</flux:text>
                    @foreach ($section['related'] as $related)
                        <flux:button size="xs" data-shot="{{ $images[$related] }}" data-caption="{{ $labels[$related] }}">
                            {{ $labels[$related] }}
                        </flux:button>
                    @endforeach
                </div>
            @endif
        </section>
    @empty
        <flux:text>{{ __('No screenshots match the current filters.') }}</flux:text>
    @endforelse

    @if ($unavailable)
        <flux:callout color="amber" icon="information-circle">
            <flux:callout.heading>{{ __('Views without screenshots') }}</flux:callout.heading>
            <flux:callout.text>
                @foreach ($unavailable as $name => $reason)
                    <div><strong>{{ $labels[$name] ?? $name }}</strong> · {{ $reason }}</div>
                @endforeach
            </flux:callout.text>
        </flux:callout>
    @endif

    <flux:modal name="playwright-preview" class="w-full md:max-w-7xl">
        <flux:heading size="lg" class="mb-4 pe-10" x-text="caption" />
        <template x-if="preview">
            <img x-bind:src="preview" x-bind:alt="caption" class="max-h-[75vh] w-full object-contain" />
        </template>
    </flux:modal>
</flux:card>
