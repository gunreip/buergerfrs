<div class="mt-2 flex flex-wrap justify-end gap-2">
    @foreach ($occupants as $occupant)
        <x-translation-workbench::ui.common.action-button
            icon="search-code"
            icon-class="size-4 mx-2"
            color="sky"
            wire:click="inspectSourcePositionOccupant({{ $occupant['id'] }})"
        >
            {{ __('Inspect finding #:id at :position', ['id' => $occupant['id'], 'position' => $coordinate]) }}
        </x-translation-workbench::ui.common.action-button>
    @endforeach
</div>
