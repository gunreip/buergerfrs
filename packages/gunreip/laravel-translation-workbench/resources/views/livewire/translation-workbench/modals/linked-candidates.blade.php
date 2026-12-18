<flux:modal
    class="w-full max-w-7xl"
    name="workbench-linked-candidates"
    wire:model.live="linkedCandidatesOpen"
    :dismissible="false"
>
    @if ($linkedCandidatesOpen)
        @php
            $groups = collect($linkedCandidateRows)->groupBy('key_id');
            // Each candidate repeats the linked count for its expression group.
            $assignedByKey = $groups->map(fn($rows) => $rows->uniqueStrict('expression_group')->sum('linked'));
        @endphp
        <div
            class="space-y-4"
            x-data="{
                assignedByKey: @js($assignedByKey),
                get selectedKeys() {
                    const checked = new Set($wire.linkedCandidateIds.map(String));
                    return new Set($wire.linkedCandidateRows
                        .filter(row => checked.has(String(row.id)))
                        .map(row => row.key_id));
                },
                get findingsOverall() {
                    let total = $wire.linkedCandidateIds.length;
                    for (const key of this.selectedKeys) total += this.assignedByKey[key];
                    return total;
                }
            }"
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
                    {{ __('Assign findings to existing keys') }}
                </flux:callout.heading>
                <flux:callout.text>
                    {{ __('Each finding matches one key with a translation for :locale. Missing drafts can be created from verified language files. The files stay unchanged.', ['locale' => $linkedCandidateLocale]) }}
                </flux:callout.text>
                <div class="grid grid-cols-2 gap-4">
                    <flux:callout
                        color="cyan"
                        heading="{{ __('Details') }}"
                        icon="list-collapse"
                    >
                        <x-translation-workbench::ui.common.details
                            class="grid w-full grid-cols-2 gap-4"
                            row-gap="0.2rem"
                        >
                            <x-translation-workbench::ui.common.details.item
                                :label="__('Existing keys')"
                                :tooltip="__('Number of distinct translation keys that match at least one unassigned finding.')"
                                :item="$groups->count()"
                            />
                            <x-translation-workbench::ui.common.details.item
                                :label="__('Assigned findings')"
                                :tooltip="__('Active findings already linked to the keys listed here.')"
                                :item="$assignedByKey->sum()"
                            />
                            <x-translation-workbench::ui.common.details.item
                                :label="__('Unassigned findings')"
                                :tooltip="__('Findings available for selection. Each matches one existing key with a translation in the target language.')"
                                :item="count($linkedCandidateRows)"
                            />
                        </x-translation-workbench::ui.common.details>
                    </flux:callout>
                    <flux:callout
                        color="green"
                        heading="{{ __('Summary') }}"
                        icon="square-dashed-mouse-pointer"
                    >
                        <x-translation-workbench::ui.common.details
                            class="grid w-full grid-cols-2 gap-4"
                            row-gap="0.2rem"
                        >
                            <x-translation-workbench::ui.common.details.item
                                :label="__('Selected existing keys')"
                                :tooltip="__('Each key with at least one selected finding counts once.')"
                            >
                                <flux:callout.text x-text="selectedKeys.size">0</flux:callout.text>
                            </x-translation-workbench::ui.common.details.item>
                            <x-translation-workbench::ui.common.details.item
                                :label="__('Selected findings')"
                                :tooltip="__('Unassigned findings you have selected to link to existing keys.')"
                            >
                                <flux:callout.text x-text="$wire.linkedCandidateIds.length">0</flux:callout.text>
                            </x-translation-workbench::ui.common.details.item>
                            <x-translation-workbench::ui.common.details.item
                                :label="__('Findings overall')"
                                :tooltip="__('Findings already linked to the selected keys plus the newly selected findings.')"
                            >
                                <flux:callout.text x-text="findingsOverall">0</flux:callout.text>
                            </x-translation-workbench::ui.common.details.item>
                        </x-translation-workbench::ui.common.details>
                    </flux:callout>
                </div>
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
                <flux:callout
                    color="green"
                    icon="square-check-big"
                    :heading="__('Source code replacement')"
                >
                    <flux:callout.text>
                        {{ __('After assignment, the workflow replaces only the selected occurrences in the source code when both languages are published. It then scans the changed files. Blocked findings stay assigned.') }}
                    </flux:callout.text>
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
                        {{ __('Confirm assignment and replace source code') }}
                    </flux:button>
                </flux:button.group>
            </div>
        </div>
    @endif
</flux:modal>
