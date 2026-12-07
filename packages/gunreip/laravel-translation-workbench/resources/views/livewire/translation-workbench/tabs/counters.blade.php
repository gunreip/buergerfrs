<div
    data-workbench-tab-counters
    hidden
    wire:init="refreshCounts"
    wire:poll.60s="refreshCounts"
    x-on:workbench-tab-counts-invalidated.window="$wire.refreshCounts()"
    x-on:workbench-source-usage-saved.window="$wire.refreshCounts()"
></div>
