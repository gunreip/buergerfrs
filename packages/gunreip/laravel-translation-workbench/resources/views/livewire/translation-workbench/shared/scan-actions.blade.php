@if ($scanRequirement['last_scan_id'] ?? null)
    @php
        $lastScanExpired = $lastScanExpires === null || now()->getTimestamp() >= $lastScanExpires;
    @endphp
    <flux:tooltip
        wire:key="last-scan-{{ $scanRequirement['last_scan_id'] }}-{{ $lastScanExpires }}-{{ (int) $lastScanExpired }}"
        :data-expires="$lastScanExpired ? 0 : $lastScanExpires"
        x-data="{
            expired: false,
            timer: null,
            init() {
                const remaining = Number(this.$el.dataset.expires) * 1000 - Date.now();
                if (remaining <= 0) this.expired = true;
                else this.timer = setTimeout(() => this.init(), Math.min(remaining, 2147483647));
            },
            destroy() {
                clearTimeout(this.timer);
            },
        }"
    >
        <flux:button.group>
            <flux:button
                size="sm"
                variant="outline"
                square
                :disabled="$lastScanExpired"
                x-bind:disabled="expired"
                wire:click="openLastScan"
            >
                <flux:icon.history class="size-5" />
            </flux:button>
            <flux:button
                size="sm"
                variant="outline"
                :disabled="$lastScanExpired"
                x-bind:disabled="expired"
                wire:click="openLastScan"
            >{{ __('Open last scan') }}</flux:button>
        </flux:button.group>
        <x-translation-workbench::ui.common.tooltip-content :heading="__('Open last scan')">
            <span x-show="!expired">{{ __('View the results of the last saved scan.') }}</span>
            <span x-show="expired" x-cloak>{{ __('translation-workbench.buttons.tooltips.the_last_scan_has_reached_the_configured_age_limit') }}</span>
        </x-translation-workbench::ui.common.tooltip-content>
    </flux:tooltip>
@endif

<flux:button.group>
    <flux:button
        size="sm"
        variant="outline"
        square
        wire:click="openNewSourceScan"
        :disabled="$automaticWorkflowFollowUpRunning"
    ><flux:icon.arrow-path class="size-5" /></flux:button>
    <flux:button
        size="sm"
        variant="outline"
        wire:click="openNewSourceScan"
        :disabled="$automaticWorkflowFollowUpRunning"
    >{{ __('translation-workbench.buttons.run_new_scan') }}</flux:button>
</flux:button.group>
