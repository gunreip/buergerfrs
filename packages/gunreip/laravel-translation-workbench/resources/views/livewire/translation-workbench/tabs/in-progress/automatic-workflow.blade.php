<div class="flex flex-wrap items-end justify-end gap-2">
    @if ($automaticWorkflowResults !== [])
        <flux:modal.trigger name="workbench-automatic-workflow-results">
            <flux:button.group>
                <flux:button
                    aria-haspopup="dialog"
                    size="sm"
                    variant="outline"
                    color="sky"
                    square
                >
                    <flux:icon.list-bullet class="size-6" />
                </flux:button>
                <flux:button
                    aria-haspopup="dialog"
                    variant="outline"
                    color="sky"
                    size="sm"
                >
                    {{ __('translation-workbench.workflow.last_workflow_results') }}
                </flux:button>
            </flux:button.group>
        </flux:modal.trigger>
    @endif
    @if (array_intersect($automaticWorkflowSourceStatuses, ['source_changed', 'awaiting_scan']) !== [])
        <flux:button.group>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                square
                wire:key="automatic-workflow-new-scan"
                wire:click="openNewSourceScan"
                :disabled="$automaticWorkflowFollowUpRunning"
            >
                <flux:icon.arrow-path class="size-6" />
            </flux:button>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                wire:key="automatic-workflow-new-scan"
                wire:click="openNewSourceScan"
                :disabled="$automaticWorkflowFollowUpRunning"
            >
                {{ __('translation-workbench.buttons.run_new_scan') }}
            </flux:button>
        </flux:button.group>
    @endif
    @if (
        $automaticWorkflowRun !== '' &&
            (($automaticWorkflowSourceScan['pending'] ?? false) ||
                collect($automaticWorkflowResults)->contains(fn($item) => !$item['error'] &&
                        ($item['linked_only'] ?? false ? !isset($item['state']) : ($item['state'] ?? null) !== 'complete'))))
        <flux:button.group>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                square
                wire:click="resumeAutomaticWorkflow"
            >
                <flux:icon.circle-fading-play class="size-6" />
            </flux:button>
            <flux:button
                size="sm"
                variant="outline"
                color="sky"
                wire:click="resumeAutomaticWorkflow"
            >
                {{ __('translation-workbench.workflow.resume_automatic_workflow') }}
            </flux:button>
        </flux:button.group>
    @endif
    <flux:button.group>
        <flux:button
            size="sm"
            variant="outline"
            color="sky"
            square
            wire:click="prepareAutomaticWorkflow"
            :disabled="$automaticWorkflowKeys === []"
        >
            <flux:icon.play class="size-6" />
        </flux:button>
        <flux:button
            size="sm"
            variant="outline"
            color="sky"
            wire:click="prepareAutomaticWorkflow"
            :disabled="$automaticWorkflowKeys === []"
        >
            {{ __('translation-workbench.selection.check_selection') }}
            @if ($automaticWorkflowKeys !== [])
                · {{ count($automaticWorkflowKeys) }}
            @endif
        </flux:button>
    </flux:button.group>
</div>
