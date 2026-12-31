<div class="flex flex-wrap justify-end gap-2">
    @if ($status === 'shared_candidates')
        <x-translation-workbench::ui.common.action-button
            icon="link"
            color="sky"
            wire:click="openLinkedCandidates"
        >
            {{ __('translation-workbench.candidates.automatic_workflow_shared_candidates') }}
        </x-translation-workbench::ui.common.action-button>
    @endif
    @include('translation-workbench::livewire.translation-workbench.shared.scan-actions')
</div>
