@if ($scanRequirement['last_scan_id'] ?? null)
    @php
        $lastScanExpired = $lastScanExpires === null || now()->getTimestamp() >= $lastScanExpires;
    @endphp
    <div
        class="contents"
        wire:key="last-scan-{{ $scanRequirement['last_scan_id'] }}-{{ $lastScanExpires }}-{{ (int) $lastScanExpired }}"
        data-expires="{{ $lastScanExpired ? 0 : $lastScanExpires }}"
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
        <flux:tooltip :delay="0">
            <x-translation-workbench::ui.common.action-button-group
                icon="history"
                color="amber"
                wire:click="openLastScan"
                :disabled="$lastScanExpired"
                disabled-when="expired"
            >{{ __('translation-workbench.scan.open_last_scan') }}</x-translation-workbench::ui.common.action-button-group>
            <x-translation-workbench::ui.common.tooltip-content :heading="__('translation-workbench.scan.open_last_scan')">
                <span x-show="!expired">{{ __('View the results of the last saved scan.') }}</span>
                <span
                    x-show="expired"
                    x-cloak
                >{{ __('translation-workbench.buttons.tooltips.the_last_scan_has_reached_the_configured_age_limit') }}</span>
            </x-translation-workbench::ui.common.tooltip-content>
        </flux:tooltip>
    </div>
@endif
<flux:tooltip :delay="0">
    <x-translation-workbench::ui.common.action-button-group
        icon="arrow-path"
        color="red"
        wire:click="openNewSourceScan"
        :disabled="$automaticWorkflowFollowUpRunning"
    >{{ __('translation-workbench.buttons.run_new_scan') }}</x-translation-workbench::ui.common.action-button-group>
    <x-translation-workbench::ui.common.tooltip-content
        :heading="__('translation-workbench.buttons.run_new_scan')"
        :text="__('translation-workbench.literal.open_the_scan_dialog_to_check_the_configured_source_paths_for_new_moved_or_removed_tr')"
    >
        @if ($automaticWorkflowFollowUpRunning)
            <span>{{ __('Wait for the automatic follow-up scan to finish before starting a new scan.') }}</span>
        @endif
    </x-translation-workbench::ui.common.tooltip-content>
</flux:tooltip>
