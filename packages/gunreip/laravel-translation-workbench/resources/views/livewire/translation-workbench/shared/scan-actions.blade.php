@if ($scanRequirement['last_scan_id'] ?? null)
    @php
        $lastScanExpired = $lastScanExpires === null || now()->getTimestamp() >= $lastScanExpires;
    @endphp
    <flux:button.group
        wire:key="last-scan-{{ $scanRequirement['last_scan_id'] }}-{{ $lastScanExpires }}-{{ (int) $lastScanExpired }}"
        :data-expires="$lastScanExpired ? 0 : $lastScanExpires"
        :data-expired-message="__('translation-workbench.buttons.tooltips.the_last_scan_has_reached_the_configured_age_limit')"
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
        x-bind:title="expired ? $el.dataset.expiredMessage : null"
    >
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
