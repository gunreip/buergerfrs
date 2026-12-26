<div class="flex flex-wrap justify-end gap-2">
    @if ($status === 'shared_candidates')
        <flux:button.group>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                square
                wire:click="openLinkedCandidates"
            >
                <flux:icon.link class="size-5" />
            </flux:button>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                wire:click="openLinkedCandidates"
            >
                {{ __('translation-workbench.candidates.automatic_workflow_shared_candidates') }}
            </flux:button>
        </flux:button.group>
    @endif
    @include('translation-workbench::livewire.translation-workbench.shared.scan-actions')
</div>
