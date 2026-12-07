<flux:modal
    class="w-full max-w-3xl"
    data-workbench-notice-form="workflow-reason"
    :name="'workbench-create-workflow-reason-'.$this->getId()"
    wire:model="workflowReasonOpen"
>
    <x-translation-workbench::ui.common.modal-loading target="createWorkflowReason" />
    <form
        class="space-y-4"
        wire:submit="createWorkflowReason"
    >
        @php($reasonCategories = $this->workflowReasonCategoryOptions())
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
            @if ($reasonCategories)
                {{ __('The reason will be available for the selected category. It is saved only when you apply a decision with that reason.') }}
            @else
                {{ __('The reason is selected in the form. It is saved only when you confirm the corresponding action.') }}
            @endif
        </flux:callout.text>
        <flux:callout
            color="sky"
            icon="scale"
        >
            @if ($reasonCategories)
                <flux:radio.group
                    class="h-auto! min-h-8"
                    variant="segmented"
                    size="sm"
                    wire:model.live="newWorkflowReasonCategory"
                    :label="__('Decision category')"
                    :invalid="$errors->has('newWorkflowReasonCategory')"
                >
                    @foreach ($reasonCategories as $category => $label)
                        <flux:radio
                            class="min-w-0 whitespace-normal! text-center"
                            :value="$category"
                            :label="$label"
                            :icon="match ($category) {
                                'source_position_moved' => 'arrow-right-from-line',
                                'source_position_removed' => 'archive-x',
                                'source_position_duplicate' => 'copy-check',
                                default => null,
                            }"
                        />
                    @endforeach
                </flux:radio.group>
            @endif
            <flux:field class="mb-2">
                <flux:label>{{ __('ui.table.header.reason') }}</flux:label>
                <flux:textarea
                    class="min-h-12"
                    spellcheck="true"
                    rows="3"
                    :id="'workflow-reason-text-'.$this->getId()"
                    :lang="$this->workflowReasonHasLanguage() ? $newWorkflowReasonLocale : null"
                    wire:key="workflow-reason-input-{{ $newWorkflowReasonLocale }}"
                    wire:model.live.debounce.300ms="newWorkflowReason"
                    :invalid="$errors->has('newWorkflowReason')"
                />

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
