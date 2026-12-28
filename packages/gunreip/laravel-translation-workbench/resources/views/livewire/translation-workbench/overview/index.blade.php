@php($reviewFindings = (int) ($scanRequirement['review_findings'] ?? 0))

<flux:callout
    :color="$scanRequirement['required'] || $reviewFindings > 0 ? 'amber' : 'sky'"
    icon="summary"
>
    <flux:accordion transition>
        <flux:accordion.item wire:model.live="overviewOpen">
            <flux:accordion.heading>
                <flux:callout.heading class="flex flex-wrap items-center gap-2">
                    {{ __('translation-workbench.literal.translation-workbench.translation_workbench_overview') }}
                    @if ($scanRequirement['required'])
                        <flux:badge
                            color="amber"
                            size="sm"
                            icon="scan-text"
                        >
                            {{ __('translation-workbench.buttons.new_scan_required') }}
                        </flux:badge>
                    @endif
                    @if ($reviewFindings > 0)
                        <flux:badge
                            color="amber"
                            size="sm"
                            icon="list-clock"
                        >
                            {{ __('translation-workbench.source.source_review_pending') }} ·
                            {{ number_format($reviewFindings) }}
                        </flux:badge>
                    @endif
                    @if ($scanRequirement['last_scan_at'] ?? null)
                        <span class="inline-flex flex-wrap items-baseline gap-x-2 font-normal">
                            <flux:icon.dot class="size-4" />
                            {{ __('translation-workbench.scan.last_saved_regular_scan') }}:
                            <x-ui.date-time.date-time :value="$scanRequirement['last_scan_at']" />
                            <x-ui.date-time.ago :value="$scanRequirement['last_scan_at']" />
                        </span>
                    @endif
                </flux:callout.heading>
            </flux:accordion.heading>

            <flux:accordion.content class="mt-3 flex flex-col gap-2">
                @if ($overviewOpen)
                    @include('translation-workbench::livewire.translation-workbench.overview.recent-work')
                    @include('translation-workbench::livewire.translation-workbench.overview.working-data')
                    @include('translation-workbench::livewire.translation-workbench.overview.scan-results')
                    @include('translation-workbench::livewire.translation-workbench.overview.publication-runs')
                    @include('translation-workbench::livewire.translation-workbench.overview.source-runs')
                @endif
            </flux:accordion.content>
        </flux:accordion.item>
    </flux:accordion>

    @if ($reviewFindings > 0)
        <flux:callout
            class="mt-3"
            inline
            color="amber"
            icon="scale"
            :heading="__('translation-workbench.source.source_review_pending')"
            :text="__('translation-workbench.literal.the_last_saved_scan_flagged_these_findings_for_manual_review_open_source_issues_to_co')"
        >
            <x-slot name="actions">
                <flux:tooltip>
                    <flux:button.group>
                        <flux:button
                            size="sm"
                            variant="outline"
                            color="red"
                            square
                            wire:click="$set('tab', 'source-issues')"
                        >
                            <flux:icon.message-square-diff class="size-5" />
                        </flux:button>
                        <flux:button
                            size="sm"
                            variant="outline"
                            color="red"
                            wire:click="$set('tab', 'source-issues')"
                        >
                            {{ __('translation-workbench.tabs.source_issues') }}
                        </flux:button>
                    </flux:button.group>
                    <x-translation-workbench::ui.common.tooltip-content
                        :heading="__('translation-workbench.source.source_review_pending')"
                        :text="__(
                            'translation-workbench.literal.the_last_saved_scan_flagged_these_findings_for_manual_review_open_source_issues_to_co',
                        )"
                    />
                </flux:tooltip>
            </x-slot>
        </flux:callout>
    @endif

    @if ($scanRequirement['required'] && !$automaticWorkflowFollowUpRunning)
        <flux:callout
            class="mt-3"
            data-workbench-scan-required
            inline
            color="amber"
            icon="radar"
            heading="{{ __('translation-workbench.buttons.new_scan_required') }}"
            text="{{ __('translation-workbench.literal.stored_positions_for_findings_in_source_files_no_longer_match_or_could_not_be_verified') }}"
        >
            <flux:callout.text>
                {{ __('translation-workbench.literal.use_run_scan_to_preview_changes_and_then_save_the_checked_scan_results_source_replace') }}
            </flux:callout.text>
            <x-slot
                class="shrink-0"
                name="actions"
            >
                <div class="flex flex-wrap items-center justify-end gap-2">
                    <flux:tooltip>
                        <flux:button.group>
                            <flux:button
                                size="sm"
                                color="amber"
                                variant="outline"
                                square
                            >
                                <flux:icon.information-circle class="size-5" />
                            </flux:button>
                            <flux:button
                                size="sm"
                                color="amber"
                                variant="outline"
                            >
                                {{ __('translation-workbench.findings.affected_findings') }}
                            </flux:button>
                        </flux:button.group>
                        <x-translation-workbench::ui.common.tooltip-content-tabular
                            max-width="32rem"
                            :heading="($scanRequirement['findings'] ?? 0) > 5
                                ? __('translation-workbench.findings.affected_findings_first_five')
                                : __('translation-workbench.findings.affected_findings')"
                            :text="empty($scanRequirement['examples'])
                                ? __(
                                    'translation-workbench.literal.no_example_positions_are_available_refresh_the_source_check_to_see_which_findings_sti',
                                )
                                : __(
                                    'translation-workbench.literal.the_source_check_could_not_verify_the_saved_positions_listed_below_run_a_new_scan_to',
                                )"
                            :rows="collect($scanRequirement['examples'] ?? [])
                                ->map(
                                    fn($example) => [
                                        'label' => '#' . $example['finding'],
                                        'value' => $example['path'] . ':' . $example['line'] . ':' . $example['column'],
                                    ],
                                )
                                ->all()"
                        />
                    </flux:tooltip>

                    <flux:tooltip>
                        <flux:button.group>
                            <flux:button
                                variant="outline"
                                square
                                color="red"
                                size="sm"
                                wire:click="refreshScanRequirement"
                                wire:loading.attr="disabled"
                                wire:target="refreshScanRequirement"
                            >
                                <flux:icon.arrow-path class="size-5" />
                            </flux:button>
                            <flux:button
                                variant="outline"
                                color="red"
                                size="sm"
                                wire:click="refreshScanRequirement"
                                wire:loading.attr="disabled"
                                wire:target="refreshScanRequirement"
                            >
                                {{ __('translation-workbench.source.refresh_source_check') }}
                            </flux:button>
                        </flux:button.group>
                        <x-translation-workbench::ui.common.tooltip-content
                            :heading="__('translation-workbench.source.refresh_source_check')"
                            :text="__(
                                'translation-workbench.literal.checks_the_stored_positions_of_active_findings_against_the_current_source_files_and_r',
                            )"
                        />
                    </flux:tooltip>
                </div>
            </x-slot>
        </flux:callout>
    @endif

    <div class="mt-3 flex flex-wrap justify-end gap-2">
        @include('translation-workbench::livewire.translation-workbench.shared.scan-actions')
    </div>

</flux:callout>
