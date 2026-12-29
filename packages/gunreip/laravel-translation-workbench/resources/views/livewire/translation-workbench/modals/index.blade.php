@include('translation-workbench::livewire.translation-workbench.modals.linked-candidates')
@island(name: 'findingEditor', always: true)
    @include('translation-workbench::livewire.translation-workbench.modals.finding-editor', $this->findingEditorData)
@endisland
@include('translation-workbench::livewire.translation-workbench.modals.short-track')
@if ($automaticWorkflowOpen)
    @include('translation-workbench::livewire.translation-workbench.modals.automatic-workflow')
@endif
@include('translation-workbench::livewire.translation-workbench.modals.shared-findings')
@include('translation-workbench::livewire.translation-workbench.modals.assignment-confirmation')
@include('translation-workbench::livewire.translation-workbench.modals.assignment-reason')
@include('translation-workbench::livewire.translation-workbench.modals.change-reason')
@include('translation-workbench::livewire.translation-workbench.modals.translation-key')
@include('translation-workbench::livewire.translation-workbench.modals.revision-review')
@include('translation-workbench::livewire.translation-workbench.modals.review-batch')
@include('translation-workbench::livewire.translation-workbench.modals.publication-task')
@include('translation-workbench::livewire.translation-workbench.modals.publication')
@include('translation-workbench::livewire.translation-workbench.modals.source-preview')
@include('translation-workbench::livewire.translation-workbench.modals.source-run')
@include('translation-workbench::livewire.translation-workbench.modals.scan-results')
@include('translation-workbench::livewire.translation-workbench.modals.scan-usage')

@include('translation-workbench::livewire.translation-workbench.modals.shared-assignment-confirmation')

@include('translation-workbench::livewire.translation-workbench.modals.workflow-reason')

@include('translation-workbench::livewire.translation-workbench.modals.publication-languages')

@include('translation-workbench::livewire.translation-workbench.modals.workflow-status')

@include('translation-workbench::livewire.translation-workbench.modals.source-comparison')
@include('translation-workbench::livewire.translation-workbench.modals.source-issue-archive')

@include('translation-workbench::livewire.translation-workbench.modals.run-scan')
@if ($automaticWorkflowResults !== [])
    @include('translation-workbench::livewire.translation-workbench.modals.automatic-workflow-results')
@endif
