<div
    hidden
    data-workbench-scan-status
    x-data="{
        scanRefresh: null,
        refreshScanWhenIdle() {
            if (document.hidden || document.querySelector('dialog:modal') || this.scanRefresh) return;
            const finished = () => { this.scanRefresh = null };
            this.scanRefresh = $wire.refreshScanFreshness().then(finished, finished);
        },
    }"
    wire:poll.60s="refreshScanFreshness"
    x-on:focus.window.debounce.500ms="refreshScanWhenIdle()"
    x-on:visibilitychange.document="refreshScanWhenIdle()"
></div>
