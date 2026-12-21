{{-- packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/filters/findings/search.blade.php --}}

<flux:field class="{{ $fieldClass ?? '' }}">
    <flux:label>{{ __('ui.actions.search') }}</flux:label>
    <flux:input.group>
        <flux:input.group.prefix>
            <flux:icon.magnifying-glass />
        </flux:input.group.prefix>
        <flux:input
            clearable
            copyable
            wire:model.live.debounce.300ms="findingsSearch"
            placeholder="{{ __('Literal, key, expression, line or fingerprint') }}"
        />
    </flux:input.group>
</flux:field>
