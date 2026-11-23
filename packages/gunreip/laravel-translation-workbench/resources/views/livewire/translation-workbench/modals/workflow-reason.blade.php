<flux:modal
    class="md:w-xl"
    :name="'workbench-create-workflow-reason-'.$this->getId()"
    wire:model="workflowReasonOpen"
>
    <x-translation-workbench::ui.common.modal-loading target="createWorkflowReason" />
    <form
        class="space-y-4"
        wire:submit="createWorkflowReason"
    >
        <div class="-mt-1 flex items-start justify-between gap-3 pe-6">
            <flux:heading
                class="flex items-center gap-2"
                size="xl"
            >
                <flux:icon.pencil-line
                    class="shrink-0"
                    size="sm"
                />
                {{ $this->workflowReasonTitle() }}
            </flux:heading>
            @if ($this->workflowReasonHasLanguage())
                <x-translation-workbench::ui.common.input-language-selector
                    class="shrink-0"
                    wire:model.live="newWorkflowReasonLocale"
                    :target="$this->reasonTargetLocale()"
                    :countries="$translationFlagCountries ?? []"
                    :focus="'workflow-reason-text-' . $this->getId()"
                />
            @endif
        </div>
        <flux:callout.text class="justify-stretch hyphens-auto">
            {{ __('The reason is selected in the form. It is saved only when you confirm the corresponding action.') }}
        </flux:callout.text>
        <flux:callout color="sky">
            <flux:field class="mb-2">
                <flux:label>{{ __('ui.table.header.reason') }}</flux:label>
                <flux:textarea
                    class="min-h-12"
                    spellcheck="true"
                    rows="3"
                    :id="'workflow-reason-text-'.$this->getId()"
                    :lang="$this->workflowReasonHasLanguage() ? $newWorkflowReasonLocale : null"
                    wire:key="workflow-reason-input-{{ $newWorkflowReasonLocale }}"
                    wire:model="newWorkflowReason"
                />

                <flux:error name="newWorkflowReason" />

            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:button.group>
                    <flux:button
                        type="submit"
                        size="xs"
                        variant="primary"
                        color="green"
                    >
                        <flux:icon.check class="size-4" />
                    </flux:button>
                    <flux:button
                        type="submit"
                        size="xs"
                        variant="primary"
                        color="green"
                    >
                        {{ __('Use reason') }}
                    </flux:button>
                </flux:button.group>
            </div>
        </flux:callout>
    </form>
</flux:modal>
