@props([
    'withLabel' => false,
    'context' => 'finding',
    'findingId' => null,
    'color' => 'zinc',
    'size' => 'sm',
    'iconClass' => null,
    'disabled' => false,
])

@php
    $label = __('translation-workbench.workflow.workflow_status');
    $description = match ($context) {
        'key' => __('View the workflow status for this translation key.'),
        'usage' => __('Show the source usage decision and the next step for this source occurrence.'),
        'preview' => __(
            'View completed and outstanding steps for finding #:finding and its assigned translation key. Use Next step there to continue at the required workflow step.',
            ['finding' => $findingId],
        ),
        'finding' => $findingId === null
            ? __('translation-workbench.workflow.view_the_workflow_status_for_this_finding')
            : __(
                'translation-workbench.literal.view_completed_and_outstanding_steps_for_finding_finding_and_its_assigned_translation_key',
                ['finding' => $findingId],
            ),
    };
@endphp

<flux:tooltip>
    @if ($withLabel)
        <x-translation-workbench::ui.common.action-button
            icon="queue-list"
            :icon-class="$iconClass ?? 'size-5 mx-1.5'"
            :size="$size"
            :color="$color"
            :disabled="$disabled"
            :aria-label="$label"
            {{ $attributes }}
        >
            {{ $label }}
        </x-translation-workbench::ui.common.action-button>
    @else
        @if ($disabled)
            <span class="inline-flex" role="group" aria-label="{{ $label }}" tabindex="0">
        @endif
        <flux:button
            square
            variant="outline"
            :size="$size"
            :color="$color"
            :disabled="$disabled"
            :aria-label="$label"
            {{ $attributes }}
        >
            <flux:icon.queue-list :class="$iconClass ?? 'size-5'" />
        </flux:button>
        @if ($disabled)
            </span>
        @endif
    @endif
    <x-translation-workbench::ui.common.tooltip-content :heading="$label" :text="$description" />
</flux:tooltip>
