<flux:card
    class="space-y-6"
    x-data="{ preview: '', caption: '' }"
    x-on:click="const shot = $event.target.closest('[data-shot]'); if (shot) { preview = shot.dataset.shot; caption = shot.dataset.caption; $flux.modal('playwright-preview').show() }"
>
    <x-ui.headers.page
        :title="__('Playwright gallery')"
        :description="$description"
    />

    <flux:callout
        icon="image"
        color="cyan"
    >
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
        <flux:field>
            <flux:label>
                {{ __('Search screenshots') }}
            </flux:label>
            <flux:input.group>
                <flux:input.group.prefix>
                    <flux:icon.search class="size-4" />
                </flux:input.group.prefix>
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    icon="search"
                    clearable
                    copyable
                />
            </flux:input.group>
        </flux:field>
        <flux:field>
            <flux:label>{{ __('Workflow area') }}</flux:label>
            <flux:input.group>
                <flux:input.group.prefix>
                    <flux:icon.folder class="size-4" />
                </flux:input.group.prefix>
                <flux:select
                    wire:model.live="group"
                    variant="listbox"
                >
                    <flux:select.option value="">{{ __('All areas') }}</flux:select.option>
                    @foreach ($options as $id => $title)
                        <flux:select.option :value="$id">{{ $title }}</flux:select.option>
                    @endforeach
                </flux:select>
            </flux:input.group>
        </flux:field>
    </div>

    @forelse ($sections as $id => $section)
        <section
            class="space-y-3"
            wire:key="area-{{ $id }}"
        >
            <div class="flex flex-wrap items-center gap-2">
                <flux:heading size="lg">{{ $section['title'] }}</flux:heading>
                <flux:badge size="sm">{{ count($section['shots']) }}</flux:badge>
            </div>
            <div class="grid gap-4 md:grid-cols-2 2xl:grid-cols-3">
                @foreach ($section['shots'] as $name => $label)
                    <button
                        class="group overflow-hidden rounded-xl border border-zinc-200 text-left hover:border-cyan-500 focus-visible:ring-2 dark:border-white/15 dark:hover:border-cyan-400"
                        data-shot="{{ $images[$name] }}"
                        data-caption="{{ $label }}"
                        type="button"
                        wire:key="shot-{{ $name }}"
                    >
                        <img
                            class="w-full"
                            src="{{ $images[$name] }}"
                            alt=""
                            loading="lazy"
                            width="1440"
                            height="1000"
                        />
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
                        <flux:button
                            data-shot="{{ $images[$related] }}"
                            data-caption="{{ $labels[$related] }}"
                            size="xs"
                        >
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
        <flux:callout
            color="amber"
            icon="information-circle"
        >
            <flux:callout.heading>{{ __('Views without screenshots') }}</flux:callout.heading>
            <flux:callout.text>
                @foreach ($unavailable as $name => $reason)
                    <div><strong>{{ $labels[$name] ?? $name }}</strong> · {{ $reason }}</div>
                @endforeach
            </flux:callout.text>
        </flux:callout>
    @endif

    <flux:modal
        class="w-full md:max-w-7xl"
        name="playwright-preview"
    >
        <flux:heading
            class="mb-4 pe-10"
            size="lg"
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
</flux:card>
