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
        :data-direct-assignment-pattern="$directAssignmentKeyPattern ?? null"
        :placeholder="$keySelectPlaceholder ?? __('translation-workbench.translation.choose_a_translation_key')"
        x-data="{
            optionsLoading: false,
            optionsRequest: 0,
            prepareOptions(value, searching = false) {
                this.optionsRequest++;
                const search = value.trim();
                const options = this.$root.querySelector('[data-translation-key-options]');
                const dot = search.lastIndexOf('.');
                const endsWithDot = search.endsWith('.');
                const rootSearch = dot === -1 || (searching && endsWithDot && search.indexOf('.') === dot);
                this.optionsLoading = searching && !rootSearch && (endsWithDot || search.length - dot > 2);

                if (rootSearch) {
                    const roots = this.$root.querySelector('[data-translation-key-roots]').content.cloneNode(true);
                    for (const option of roots.querySelectorAll('ui-option')) {
                        if (!option.getAttribute('value').startsWith(search)) option.remove();
                    }
                    options.replaceChildren(roots);
                } else {
                    options.replaceChildren();
                    if (searching && this.offerEnteredKey(search, options)) return;
                    if (!this.optionsLoading) {
                        options.append(this.$root.querySelector('[data-translation-key-hint]').content.cloneNode(true));
                    }
                }
            },
            offerEnteredKey(search, options) {
                const pattern = this.$root.dataset.directAssignmentPattern;
                if (!pattern || search === this.$wire.assignmentKey || !new RegExp(pattern).test(search)) return false;
                if (Array.from(options.querySelectorAll('ui-option')).some(option => option.getAttribute('value') === search)) return true;

                const entry = this.$root.querySelector('[data-entered-translation-key]').content.cloneNode(true);
                entry.querySelector('ui-option').setAttribute('value', search);
                const label = entry.querySelector('[data-entered-key-label]');
                label.textContent = label.textContent.replace(':key', search);
                options.prepend(entry);
                return true;
            },
            async loadOptions(search) {
                if (!this.optionsLoading) return;

                const request = this.optionsRequest;
                try {
                    const html = await this.$wire.searchAssignmentKeyOptions(search);
                    if (request === this.optionsRequest) {
                        const options = this.$root.querySelector('[data-translation-key-options]');
                        options.innerHTML = html;
                        this.offerEnteredKey(search.trim(), options);
                    }
                } finally {
                    if (request === this.optionsRequest) this.optionsLoading = false;
                }
            }
        }"
        x-on:open="
            const input = $el.querySelector('[data-translation-key-input]');
            input.value = $wire.assignmentKey;
            prepareOptions(input.value);
            // Flux focuses and selects the search text after opening.
            setTimeout(() => {
                if (!$el.hasAttribute('data-open')) return;
                input.focus();
                input.setSelectionRange(input.value.length, input.value.length);
            });
        "
        x-on:close="optionsRequest++; optionsLoading = false"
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
                    x-text="$wire.assignmentKey || @js($keySelectPlaceholder ?? __('translation-workbench.translation.choose_a_translation_key'))"
                >
                    {{ $assignmentKey !== '' ? $assignmentKey : ($keySelectPlaceholder ?? __('translation-workbench.translation.choose_a_translation_key')) }}
                </span>
            </flux:select.button>
        </x-slot>
        <x-slot name="search">
            <flux:select.search
                data-translation-key-input
                x-on:input="prepareOptions($event.target.value, true)"
                x-on:input.debounce.200ms="loadOptions($event.target.value)"
                autocapitalize="off"
                maxlength="255"
                :spellcheck="false"
            />
        </x-slot>

        <x-slot name="empty">
            <flux:select.option.empty class="hidden!" />
        </x-slot>

        @if (isset($directAssignmentKeyPattern))
            <template data-entered-translation-key>
                <flux:select.option variant="listbox" value="">
                    <span data-entered-key-label>{{ __('Use entered key: :key') }}</span>
                </flux:select.option>
            </template>
        @endif
        {{-- Keep this action independent of Flux's automatic create suggestion. --}}
        <div>
            <flux:select.option.create
                x-on:click="$wire.openTranslationKey($el.closest('ui-select').querySelector('[data-translation-key-input]').value || $wire.assignmentKey)"
            >
                {{ __('translation-workbench.translation.create_a_translation_key') }}
            </flux:select.option.create>
        </div>
        <div
            x-cloak
            x-show="optionsLoading"
            class="flex items-center px-2 py-1.5"
            role="status"
        >
            <flux:icon.loading class="size-5" />
            <span class="sr-only">{{ __('Loading...') }}</span>
        </div>
        <template data-translation-key-roots>
            @foreach (\Gunreip\TranslationWorkbench\Generation\TranslationKeySegments::configured()->options([]) as $root)
                <flux:select.option variant="listbox" :value="$root.'.'">{{ $root }}.</flux:select.option>
            @endforeach
        </template>
        <template data-translation-key-hint>
            <p class="px-3 py-2 text-sm text-zinc-500 dark:text-zinc-400" role="status">
                {{ $keySearchHint ?? __('translation-workbench.characters.type_at_least_two_characters_in_the_current_key_segment_to_search') }}
            </p>
        </template>
        <div wire:ignore data-translation-key-options></div>
    </flux:select>
</flux:input.group>
