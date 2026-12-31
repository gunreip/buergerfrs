<flux:modal
    data-workbench-notice-form="publication-languages"
    class="w-full max-w-6xl"
    name="workbench-publication-languages"
    wire:model="publicationSelectionOpen"
>
    <x-translation-workbench::ui.common.modal-loading
        target="preparePublication, openWorkflowReason"
    />
    @if ($publicationSelectionOpen)
        <div class="space-y-4">
            <flux:heading
                class="flex items-center gap-2"
                size="xl"
            >
                <flux:icon.square-check
                    class="shrink-0"
                    size="xl"
                />
                {{ __('Select languages for publication') }}
            </flux:heading>
            <flux:callout
                size="sm"
                variant="info"
                icon="languages"
                heading="{{ __('Publication languages') }}"
                text="{{ __('Select the approved English source, main language and language variants to publish together. Drafts need approval first. The next step previews the file changes; it does not write files yet.') }}"
            />

            @include(
                'translation-workbench::livewire.translation-workbench.shared.workflow-language-selection',
                [
                    'languageChoices' => $publicationChoices,
                    'languageSelection' => 'publicationLocales',
                    'languageApprovalRequired' => true,
                ]
            )
            @include('translation-workbench::livewire.translation-workbench.shared.reason-select', [
                'reasonField' => 'publicationReason',
                'reasonLabel' => __('Reason for publication'),
                'reasonInputLocale' => $publicationReasonLocale,
                'reasonLocaleField' => 'publicationReasonLocale',
                'reasonSearchId' => 'publication-reason-search-' . $this->getId(),
            ])

            <div class="flex justify-end gap-3">
                <x-translation-workbench::ui.common.action-button
                    icon="book-plus"
                    icon-class="size-6 mx-3"
                    variant="filled"
                    color="sky"
                    :disabled="$publicationLocales === []"
                    :disabled-tooltip="false"
                    wire:loading.attr="disabled"
                    wire:target="preparePublication"
                    wire:click="preparePublication"
                >
                    {{ __('translation-workbench.publication.prepare_publication_preview') }}
                </x-translation-workbench::ui.common.action-button>
            </div>
        </div>
    @endif
</flux:modal>
