<div class="mt-2 flex flex-wrap justify-end gap-2">
    @foreach ($occupants as $occupant)
        <flux:button.group>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                square
                wire:click="inspectSourcePositionOccupant({{ $occupant['id'] }})"
            >
                <flux:icon.search-code class="size-4" />
            </flux:button>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                wire:click="inspectSourcePositionOccupant({{ $occupant['id'] }})"
            >
                {{ __('Inspect finding #:id at :position', ['id' => $occupant['id'], 'position' => $coordinate]) }}
            </flux:button>
        </flux:button.group>
    @endforeach
</div>
