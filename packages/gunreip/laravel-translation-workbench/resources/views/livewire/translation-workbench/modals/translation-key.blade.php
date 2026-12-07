<flux:modal
    data-workbench-notice-form="translation-key"
    class="w-full max-w-5xl"
    name="workbench-create-translation-key"
    wire:model="translationKeyOpen"
>
    <x-translation-workbench::ui.common.modal-loading
        :delay="false"
        :labels="[
            'appendSuggestedKeySegment' => __('Copying last key segment …'),
            'createTranslationKey' => __('Checking translation key …'),
        ]"
    />
    @php
        $proposedKey = trim($newTranslationKey);
        $proposedKeyValid =
            mb_strlen($proposedKey) <= 255 &&
            \Gunreip\TranslationWorkbench\Generation\TranslationKeySegments::configured()->allows($proposedKey);
        $canCopyLastSegment =
            filled($context['finding']['suggested_key'] ?? null) &&
            \Gunreip\TranslationWorkbench\Generation\TranslationKeyInput::canAppendSegment($proposedKey);
    @endphp
    <form
        class="space-y-4"
        wire:submit="createTranslationKey"
    >
        <flux:heading
            class="flex items-center gap-2"
            size="xl"
        >
            <flux:icon.key class="size-5 shrink-0" />
            {{ __('translation-workbench.translation.create_a_translation_key') }}
        </flux:heading>
        <flux:text>
            {{ __('The key is selected here and saved with the confirmed key assignment. Existing keys are reused.') }}
        </flux:text>

        <flux:callout
            icon="key"
            heading="{{ __('Current assigned translation key') }}"
            color="sky"
        >
            <flux:field>
                <flux:input.group>
                    <flux:input.group.prefix>
                        <flux:icon.key class="text-zinc-400" />
                    </flux:input.group.prefix>
                    <flux:input
                        readonly
                        copyable
                        :value="!empty($context['finding']['key_id']) ?
                            (($context['finding']['namespace'] ?? '') !== '' ? $context['finding']['namespace'].
                                '::' : '').$context['finding']['full_name'] :
                            __('translation-workbench.assigned.not_assigned')"
                    />
                </flux:input.group>
            </flux:field>
        </flux:callout>

        <flux:callout
            icon="key"
            color="rose"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <flux:callout.heading>{{ __('Suggested translation key') }}</flux:callout.heading>
                <flux:button.group>
                    <flux:button
                        type="button"
                        size="xs"
                        variant="filled"
                        color="sky"
                        square
                        :aria-label="__('translation-workbench.segment.copy_last_segment')"
                        wire:click="appendSuggestedKeySegment"
                        wire:loading.attr="disabled"
                        wire:target="appendSuggestedKeySegment"
                        :disabled="!$canCopyLastSegment"
                    >
                        <flux:icon.copy class="size-4" />
                    </flux:button>
                    <flux:button
                        type="button"
                        size="xs"
                        variant="filled"
                        color="sky"
                        wire:click="appendSuggestedKeySegment"
                        wire:loading.attr="disabled"
                        wire:target="appendSuggestedKeySegment"
                        :disabled="!$canCopyLastSegment"
                    >
                        {{ __('translation-workbench.segment.copy_last_segment') }}
                    </flux:button>
                </flux:button.group>
            </div>
            <flux:input
                readonly
                copyable
                :value="$context['finding']['suggested_key'] ?? ''"
            />
        </flux:callout>

        <flux:callout
            icon="language"
            heading="{{ __('translation-workbench.translation.assign_a_translation_key') }}"
            color="green"
        >
            <flux:field>
                <div class="flex items-center justify-between gap-3">
                    <flux:label>
                        <flux:callout.text>
                            {{ __('translation-workbench.translation.at_least_three_dot_separated_segments_for_example_ui_button_save') }}
                        </flux:callout.text>
                    </flux:label>
                    <flux:badge
                        class="shrink-0"
                        size="sm"
                        icon="key"
                        icon-variant="outline"
                        :color="$proposedKeyValid ? 'green' : 'amber'"
                    >
                        {{ $proposedKeyValid ? __('translation-workbench.translation.valid_translation_key') : __('translation-workbench.translation.invalid_translation_key') }}
                    </flux:badge>
                </div>
                <flux:input.group>
                    <flux:input.group.prefix>
                        <flux:icon.key class="text-green-600" />
                    </flux:input.group.prefix>
                    <flux:input
                        data-translation-key-input
                        autofocus
                        clearable
                        wire:model.live.debounce.200ms="newTranslationKey"
                        :invalid="$errors->has('newTranslationKey')"
                        autocapitalize="off"
                        :spellcheck="false"
                        placeholder="ui.button.save"
                    />

                </flux:input.group>


            </flux:field>
        </flux:callout>

        <div class="flex flex-wrap justify-end gap-2">
            <flux:button.group>
                <flux:button
                    type="submit"
                    size="sm"
                    color="green"
                    variant="primary"
                    square
                    :aria-label="__('translation-workbench.translation.use_translation_key')"
                    :disabled="!$proposedKeyValid"
                    wire:loading.attr="disabled"
                    wire:target="newTranslationKey,createTranslationKey"
                >
                    <flux:icon.check />
                </flux:button>
                <flux:button
                    type="submit"
                    size="sm"
                    color="green"
                    variant="primary"
                    :disabled="!$proposedKeyValid"
                    wire:loading.attr="disabled"
                    wire:target="newTranslationKey,createTranslationKey"
                >
                    {{ __('translation-workbench.translation.use_translation_key') }}
                </flux:button>
            </flux:button.group>
        </div>
    </form>
</flux:modal>
