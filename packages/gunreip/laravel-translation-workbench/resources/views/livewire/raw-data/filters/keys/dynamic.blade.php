{{-- packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/filters/keys/dynamic.blade.php --}}

<flux:field class="{{ $fieldClass ?? '' }}">
    <flux:label>{{ __('packages.gunreip.laravel_translation_workbench.resources.views.livewire.entries.dynamic') }}</flux:label>
    <flux:input.group>
        <flux:input.group.prefix>
            <flux:icon.code />
        </flux:input.group.prefix>
        <flux:select
            wire:model.live="keysIsDynamicKey"
            variant="listbox"
        >
            <x-ui.input.select-option
                value="all"
                icon="asterisk"
                icon-class="text-sky-400"
            >
                {{ __('translation-workbench.all.all') }}
            </x-ui.input.select-option>
            <x-ui.input.select-option
                value="yes"
                icon="check"
                icon-class="text-green-400"
            >
                {{ __('ui.filters.yes') }}
            </x-ui.input.select-option>
            <x-ui.input.select-option
                value="no"
                icon="x"
                icon-class="text-red-400"
            >
                {{ __('No') }}
            </x-ui.input.select-option>
        </flux:select>
    </flux:input.group>
</flux:field>
