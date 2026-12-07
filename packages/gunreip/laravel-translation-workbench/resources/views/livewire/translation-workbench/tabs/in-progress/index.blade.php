@php
    $workRows = $workTasks->items();
    $showAutomaticWorkflow = $testToken === '';
    $automaticWorkflowEligible = $showAutomaticWorkflow
        ? collect($workRows)
            ->filter(fn($work) => $work['finding_id'] && !in_array($work['step'], ['archived', 'complete'], true))
            ->keyBy('key_id')
        : collect();
@endphp

<flux:callout
    class="space-y-4"
    color="sky"
    icon="pencil-square"
    heading="{{ __('translation-workbench.tabs.in_progress') }} · {{ number_format($workTasks->total()) }}"
    text="{{ __('translation-workbench.tab.in-progress.content.started_work_ordered_by_the_last_manual_edit_status_reflects_saved_revisions_and') }}"
>

    @include('translation-workbench::livewire.translation-workbench.tabs.in-progress.filters')

    @if ($testToken === '')
        @include('translation-workbench::livewire.translation-workbench.tabs.in-progress.automatic-workflow')
    @endif

    <flux:checkbox.group
        wire:key="automatic-workflow-selection-{{ hash('sha256', $automaticWorkflowEligible->keys()->sort()->implode(',')) }}"
        wire:model.live="automaticWorkflowKeys"
    >
        @include('translation-workbench::livewire.translation-workbench.shared.work-table')
    </flux:checkbox.group>

    <flux:pagination :paginator="$workTasks" />

</flux:callout>
