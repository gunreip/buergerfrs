<flux:modal
    class="md:w-lxl"
    name="workbench-create-change-reason"
    data-workbench-notice-form="change-reason"
    wire:model="changeReasonOpen"
>
    <x-translation-workbench::ui.common.modal-loading target="createChangeReason" />
    <form
        class="space-y-4"
        wire:submit="createChangeReason"
    >
        <div class="-mt-1 flex items-start justify-between gap-3 pe-6">
            <flux:heading
                class="flex items-center gap-2"
                size="xl"
            >
                <flux:icon.pencil-line
                    class="shrink-0"
                    size="lg"
                />
                {{ __('translation-workbench.translation.create_a_translation_reason') }}
            </flux:heading>
            <x-translation-workbench::ui.common.input-language-selector
                class="shrink-0"
                wire:model.live="newChangeReasonLocale"
                :target="$this->reasonTargetLocale()"
                :countries="$translationFlagCountries"
                :focus="'change-reason-text-' . $this->getId()"
            />
        </div>
        <flux:callout.text class="justify-stretch hyphens-auto">
            {{ __('The reason is selected here and saved with the translation draft. Saved reasons can be reused.') }}
        </flux:callout.text>

        <flux:callout
            class="mb-2"
            color="sky"
            icon="pencil-line"
            heading="{{ __('translation-workbench.translation.create_a_translation_reason') }}"
        >
            <flux:field>
                <flux:label>
                    <flux:callout.text>
                        {{ __('Reason for a translation change') }}
                    </flux:callout.text>
                </flux:label>
                <flux:textarea
                    class="min-h-12"
                    :id="'change-reason-text-'.$this->getId()"
                    wire:key="change-reason-input-{{ $newChangeReasonLocale }}"
                    wire:model.live.debounce.300ms="newChangeReason"
                    :invalid="$errors->has('newChangeReason')"
                    :lang="$newChangeReasonLocale"
                    spellcheck="true"
                    rows="3"
                />

            </flux:field>
        </flux:callout>

        <div class="flex justify-end gap-2">
            <flux:button.group>
                <flux:button
                    type="submit"
                    color="green"
                    size="sm"
                    variant="primary"
                    square
                    {{-- icon="check" --}}
                >
                    <flux:icon.check
                        class="shrink-0"
                        size="sm"
                    />
                </flux:button>
                <flux:button
                    type="submit"
                    size="sm"
                    variant="primary"
                    color="green"
                >
                    {{ __('Use reason') }}
                </flux:button>
            </flux:button.group>
        </div>
    </form>
</flux:modal>
