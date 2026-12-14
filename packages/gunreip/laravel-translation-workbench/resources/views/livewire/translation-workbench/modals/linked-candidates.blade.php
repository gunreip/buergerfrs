<flux:modal
    class="w-full max-w-7xl"
    name="workbench-linked-candidates"
    wire:model.live="linkedCandidatesOpen"
    :dismissible="false"
>
    @if ($linkedCandidatesOpen)
        @php
            $groups = collect($linkedCandidateRows)->groupBy('key_id');
        @endphp
        <div
            class="space-y-4"
            x-data
        >
            <div class="flex items-center justify-between gap-3">
                <flux:heading
                    class="flex items-center gap-3"
                    size="xl"
                >
                    <flux:icon.square-pen class="inline size-8" />
                    {{ __('Automatic workflow shared candidates') }}
                </flux:heading>
            </div>
            <flux:callout
                color="cyan"
                icon="link"
            >
                <flux:callout.heading>
                    {{ __('Assign findings to existing keys') }} ·
                    {{ __(':count keys', ['count' => $groups->count()]) }} ·
                    {{ __(':count findings', ['count' => count($linkedCandidateRows)]) }}
                </flux:callout.heading>
                <flux:callout.text>
                    {{ __('Each finding matches one key with a translation for :locale. Translations and source files stay unchanged.', ['locale' => $linkedCandidateLocale]) }}
                </flux:callout.text>
            </flux:callout>
            @if ($linkedCandidateRows)
                @include('translation-workbench::livewire.translation-workbench.modals.linked-candidates-accordion')

                <flux:callout
                    color="yellow"
                    icon="information-circle"
                    heading="{{ __('Reason') }}"
                >
                    <x-translation-workbench::ui.common.details>
                        <x-translation-workbench::ui.common.details.item
                            :label="__('Reason')"
                            :item="\Gunreip\TranslationWorkbench\Generation\GenerationEditor::linkedCandidateReason()"
                        />
                    </x-translation-workbench::ui.common.details>
                </flux:callout>
            @else
                <flux:callout
                    color="red"
                    icon="triangle-exclamation-point"
                    heading="{{ __('No matches') }}"
                    text="{{ __('No matching shared candidates found.') }}"
                />
            @endif
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button.group>
                        <flux:button
                            size="sm"
                            square
                        >
                            <flux:icon.x class="inline size-5" />
                        </flux:button>
                        <flux:button size="sm">{{ __('Cancel') }}</flux:button>
                    </flux:button.group>
                </flux:modal.close>
                <flux:button.group>
                    <flux:button
                        variant="primary"
                        size="sm"
                        square
                        x-bind:disabled="$wire.linkedCandidateIds.length === 0"
                        wire:click="confirmLinkedCandidates"
                    >
                        <flux:icon.check-check class="inline size-5" />
                    </flux:button>
                    <flux:button
                        variant="primary"
                        size="sm"
                        x-bind:disabled="$wire.linkedCandidateIds.length === 0"
                        wire:click="confirmLinkedCandidates"
                    >
                        {{ __('Confirm assignment') }}
                    </flux:button>
                </flux:button.group>
            </div>
        </div>
    @endif
</flux:modal>
