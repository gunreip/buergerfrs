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
                color="amber"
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
                color="amber"
                :disabled="$lastScanExpired"
                x-bind:disabled="expired"
                wire:click="openLastScan"
            >{{ __('translation-workbench.scan.open_last_scan') }}</flux:button>
        </flux:button.group>
        <x-translation-workbench::ui.common.tooltip-content :heading="__('translation-workbench.scan.open_last_scan')">
            <span x-show="!expired">{{ __('View the results of the last saved scan.') }}</span>
            <span x-show="expired" x-cloak>{{ __('translation-workbench.buttons.tooltips.the_last_scan_has_reached_the_configured_age_limit') }}</span>
        </x-translation-workbench::ui.common.tooltip-content>
    </flux:tooltip>
@endif
<flux:tooltip>
    <flux:button.group>
        <flux:button
            size="sm"
            variant="outline"
            color="red"
            square
            wire:click="openNewSourceScan"
            :disabled="$automaticWorkflowFollowUpRunning"
        ><flux:icon.arrow-path class="size-5" /></flux:button>
        <flux:button
            size="sm"
            variant="outline"
            color="red"
            wire:click="openNewSourceScan"
            :disabled="$automaticWorkflowFollowUpRunning"
        >{{ __('translation-workbench.buttons.run_new_scan') }}</flux:button>
    </flux:button.group>
    <x-translation-workbench::ui.common.tooltip-content
        :heading="__('translation-workbench.buttons.run_new_scan')"
        :text="__('Open the scan dialog to check the configured source paths for new, moved or removed translation calls. You can preview the results before saving them to the database.')"
    />
</flux:tooltip>
