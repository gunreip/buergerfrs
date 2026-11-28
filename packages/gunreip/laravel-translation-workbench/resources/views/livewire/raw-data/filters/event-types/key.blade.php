{{-- packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/filters/event-types/key.blade.php --}}

<flux:field class="{{ $fieldClass ?? '' }}">
    <flux:label>{{ __('translation-workbench.key.key') }}</flux:label>
    <flux:input.group>
        <flux:input.group.prefix>
            <flux:icon.key-round />
        </flux:input.group.prefix>
        <flux:select
            wire:model.live="eventTypesKey"
            variant="listbox"
            searchable
        >
            <x-ui.input.select-option
                value="all"
                icon="key-round"
            >
                {{ __('All keys') }}
            </x-ui.input.select-option>

            @foreach ($eventTypeOptions['keys'] ?? [] as $key)
                <x-ui.input.select-option
                    value="{{ $key }}"
                    icon="key-round"
                    text-class="text-sm"
                >
                    {{ $key }}
                </x-ui.input.select-option>
            @endforeach
        </flux:select>
    </flux:input.group>
</flux:field>
