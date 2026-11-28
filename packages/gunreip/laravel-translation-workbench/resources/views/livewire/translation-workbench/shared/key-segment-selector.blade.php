@php
    $optionPrefix = $this->assignmentKeyOptionPrefix();
    $segmentOptions = array_diff($this->assignmentKeyOptions(), [$assignmentKey]);
@endphp

<flux:input.group class="min-w-0">
    <flux:input.group.prefix>
        <flux:icon.key />
    </flux:input.group.prefix>
    <flux:select
        class="min-w-0 flex-1"
        data-editor-error-target="assignmentKey"
        wire:model.live="assignmentKey"
        variant="listbox"
        searchable
        clearable
        clear="none"
        filter="manual"
        :placeholder="__('Choose a translation key')"
        x-data="{
            optionsLoading: false,
            optionsRequest: 0,
            async loadOptions(search) {
                const request = ++this.optionsRequest;
                this.optionsLoading = true;
                const input = this.$root.querySelector('[data-translation-key-input]');
                input.setAttribute('data-loading', '');
                try {
                    const html = await this.$wire.searchAssignmentKeyOptions(search);
                    if (request === this.optionsRequest) {
                        this.$root.querySelector('[data-translation-key-options]').innerHTML = html;
                    }
                } finally {
                    if (request === this.optionsRequest) {
                        this.optionsLoading = false;
                        input.removeAttribute('data-loading');
                    }
                }
            }
        }"
        x-on:open="
            const input = $el.querySelector('[data-translation-key-input]');
            input.value = $wire.assignmentKey;
            await loadOptions(input.value);
            if ($el.hasAttribute('data-open')) {
                input.focus();
                input.setSelectionRange(input.value.length, input.value.length);
            }
        "
    >
        <x-slot name="trigger">
            <flux:select.button
                clearable
                :invalid="$errors->has('assignmentKey')"
                :aria-invalid="$errors->has('assignmentKey') ? 'true' : null"
            >
                <span
                    class="min-w-0 flex-1 truncate text-start text-zinc-700 dark:text-zinc-300 data-flux-select-placeholder:text-zinc-400 dark:data-flux-select-placeholder:text-zinc-400"
                    x-bind:data-selected="$wire.assignmentKey !== '' ? '' : null"
                    x-bind:data-flux-select-placeholder="$wire.assignmentKey === '' ? '' : null"
                    x-text="$wire.assignmentKey || @js(__('Choose a translation key'))"
                >
                    {{ $assignmentKey !== '' ? $assignmentKey : __('Choose a translation key') }}
                </span>
            </flux:select.button>
        </x-slot>
        <x-slot name="search">
            <flux:select.search
                data-translation-key-input
                x-on:input.debounce.200ms="loadOptions($event.target.value)"
                autocapitalize="off"
                :spellcheck="false"
            />
            <div
                x-cloak
                x-show="optionsLoading"
                class="absolute inset-0 z-10 flex items-center justify-center rounded-lg bg-white dark:bg-zinc-700"
                role="status"
                aria-live="polite"
            >
                <flux:icon.loading class="size-5" />
                <span class="sr-only">{{ __('Loading...') }}</span>
            </div>
        </x-slot>
        <flux:select.option.create
            x-on:click="$wire.openTranslationKey($el.closest('ui-select').querySelector('[data-translation-key-input]').value || $wire.assignmentKey)"
        >
            {{ __('Create a translation key') }}
        </flux:select.option.create>
        <div wire:ignore data-translation-key-options>
            @include('translation-workbench::livewire.translation-workbench.shared.key-segment-options')
        </div>
    </flux:select>
</flux:input.group>
