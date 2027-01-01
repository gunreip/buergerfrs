@php($followUpState = $automaticWorkflowFollowUp['state'])

<flux:callout
    :color="match ($followUpState) { 'complete' => 'green', 'failed' => 'amber', default => 'sky' }"
    :icon="match ($followUpState) { 'complete' => 'check-circle', 'failed' => 'exclamation-triangle', default => 'loading' }"
    :heading="__('translation-workbench.scan.automatic_follow_up')"
>
    <flux:callout.text>
        {{ match ($followUpState) {
            'queued_apply' => __('translation-workbench.scan.automatic_follow_up_queued'),
            'applying' => __('translation-workbench.scan.automatic_follow_up_running'),
            'complete' => __('translation-workbench.scan.automatic_follow_up_saved'),
            'failed' => $automaticWorkflowFollowUp['error'],
        } }}
    </flux:callout.text>
    @if ($followUpState === 'complete')
        <x-slot name="actions">
            <x-translation-workbench::ui.common.action-button
                icon="scan-search"
                size="sm"
                wire:click="openAutomaticWorkflowScanResults"
            >
                {{ __('translation-workbench.scan.scan_results') }}
            </x-translation-workbench::ui.common.action-button>
        </x-slot>
    @endif
</flux:callout>
