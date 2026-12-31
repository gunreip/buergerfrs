<x-translation-workbench::ui.common.action-button
    class="shrink-0"
    icon="refresh-ccw"
    icon-class="size-6 mx-3"
    variant="filled"
    color="green"
    wire:click="$refresh"
    wire:loading.attr="disabled"
    wire:target="$refresh"
>
    {{ __('Refresh results') }}
</x-translation-workbench::ui.common.action-button>
