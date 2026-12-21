<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchBulkKeyWriter;
use Gunreip\TranslationWorkbench\Generation\TranslationKeyInput;
use Gunreip\TranslationWorkbench\Generation\TranslationKeySegments;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

trait NotifiesWorkbenchFormErrors
{
    public function exceptionNotifiesWorkbenchFormErrors($e, $stopPropagation): void
    {
        if ($e instanceof ValidationException) {
            $this->notifyWorkbenchFormErrors($e->errors(), failedRules: $e->validator->failed());
        }
    }

    private function workbenchNoticeForm(string $field): ?string
    {
        return match ($field) {
            'newAssignmentReason' => 'assignment-reason',
            'newChangeReason' => 'change-reason',
            'newWorkflowReason', 'newWorkflowReasonCategory' => 'workflow-reason',
            'newTranslationKey' => 'translation-key',
            'assignment' => ($this->confirmOpen ?? false) ? 'assignment-confirmation' : null,
            'sharedReason', 'sharedSelection' => 'shared-findings',
            'sharedAssignment' => ($this->sharedConfirmOpen ?? false) ? 'shared-assignment-confirmation' : 'shared-findings',
            'scanUsageChoice', 'scanUsageReason', 'scanUsage' => ($this->scanUsageOpen ?? false) ? 'scan-usage' : 'scan-results',
            'sourcePositionChoice', 'sourcePositionReason', 'sourcePositionConfirmed' => 'source-comparison',
            'sourceIssueArchiveReason', 'sourceIssueArchiveConfirmed' => 'source-issue-archive',
            'translationFileSort' => 'translation-file-sort',
            'automaticWorkflow', 'automaticWorkflowKeys' => ($this->automaticWorkflowOpen ?? false) ? 'automatic-workflow' : 'in-progress',
            'resumeWork' => 'in-progress',
            'workflowStatus' => 'workflow-status',
            'reviewReason' => 'revision-review',
            'review' => ($this->reviewOpen ?? false) ? 'revision-review' : null,
            'reviewBatchReason' => 'review-batch',
            'publicationReason' => ($this->publicationTaskOpen ?? false) ? 'publication-task' : 'publication-languages',
            'publication' => ($this->publicationSelectionOpen ?? false) ? 'publication-languages' : null,
            'selectedPublicationRevisions' => 'publication-selection',
            'closureReason' => 'publication',
            'sourceReason' => 'source-preview',
            'sourceCloseReason' => 'source-run',
            'sourceRun' => 'source-run',
            'sourceReplacementGroup' => 'source-replacement',
            'sourcePreview' => match (true) {
                $this->sourceComparisonOpen ?? false => 'source-comparison',
                $this->sourcePreviewOpen ?? false => 'source-preview',
                $this->editorOpen ?? false => null,
                default => 'source-replacement',
            },
            'scanWorkflow' => 'run-scan',
            'scanReview' => 'scan-results',
            'scan', 'testcase' => 'workbench',
            'datasetIdInput', 'datasetIdType', 'datasetLookup' => 'timeline-dataset',
            'bulkEqualizeTranslationKey', 'bulkEqualizeSelectedFindingIds' => 'entries-bulk-key',
            'dynamicSourceLinkRelatedSourceId' => 'entries-dynamic-source-link',
            'storedPublicationComparison' => 'entries-edit',
            'scalarEditConflict' => ($this->dynamicEditModalOpen ?? false) ? 'entries-dynamic-edit' : 'entries-edit',
            'dynamicMultiSourceValues' => 'entries-dynamic-multi-edit',
            'valueApproval' => 'entries-value-approval',
            'pipelineRun' => 'entries-pipeline',
            'ownershipTargetKeyId', 'ownershipMergeConfirmed', 'ownershipSeparateKeyId', 'ownershipSeparateTarget' => 'entries-key-ownership',
            'selectedAssignmentKeyId', 'translationKeyValue' => match (true) {
                $this->keyAssignmentConfirmOpen ?? false => 'entries-key-assignment',
                $this->keyOwnershipModalOpen ?? false => 'entries-key-ownership',
                default => 'entries-key-edit',
            },
            default => null,
        };
    }

    private function notifyWorkbenchFormErrors(array $errors, bool $validation = true, array $failedRules = []): void
    {
        $fields = [];
        foreach ($errors as $field => $messages) {
            $field = explode('.', $field, 2)[0];
            if ($this->workbenchNoticeForm($field) !== null) {
                $fields[$field] = [...($fields[$field] ?? []), ...$messages];
            }
        }
        foreach ($fields as $field => $messages) {
            $heading = match ($field) {
                'reviewBatchReason' => isset($failedRules[$field]['Required'])
                    ? __('translation-workbench.reason.required_reason_is_missing') : __('Review reason is invalid'),
                default => $validation ? __('translation-workbench.value.check_the_field_value') : __('Action could not be completed'),
            };
            $this->dispatchWorkbenchFormNotice($field, $heading, implode("\n", array_unique($messages)), $validation ? 0 : 8000);
        }
    }

    public function updatedNotifiesWorkbenchFormErrors(string $property): void
    {
        $field = explode('.', $property, 2)[0];
        if ($this->workbenchNoticeForm($field) === null
            || ($this->getErrorBag()->get($field) === [] && $this->getErrorBag()->get($field.'.*') === [])) {
            return;
        }

        $rules = match ($field) {
            'newAssignmentReason', 'newChangeReason', 'newWorkflowReason', 'sharedReason', 'scanUsageReason', 'sourcePositionReason',
            'reviewReason', 'reviewBatchReason', 'publicationReason', 'closureReason', 'sourceReason', 'sourceCloseReason',
            'sourceIssueArchiveReason' => 'required|string|min:3|max:2000',
            'newTranslationKey' => ['required', 'string', 'max:255', 'regex:'.TranslationKeyInput::PATTERN],
            'sharedSelection' => 'required|array|min:1',
            'automaticWorkflowKeys', 'selectedPublicationRevisions' => 'required|array|min:1',
            'scanUsageChoice' => 'required|in:translate,database_value',
            'sourcePositionChoice' => 'required|in:moved,removed,duplicate',
            'newWorkflowReasonCategory' => ['required', Rule::in(array_keys($this->workflowReasonCategoryOptions()))],
            'sourcePositionConfirmed', 'sourceIssueArchiveConfirmed' => 'accepted',
            'datasetIdInput' => 'required|integer|min:1',
            'datasetIdType' => 'required|in:dataset,finding,key',
            'bulkEqualizeTranslationKey', 'translationKeyValue' => TranslationWorkbenchBulkKeyWriter::TARGET_KEY_RULES,
            'selectedAssignmentKeyId', 'ownershipTargetKeyId', 'ownershipSeparateKeyId' => 'required|integer|min:1',
            'ownershipMergeConfirmed' => 'accepted',
            'ownershipSeparateTarget' => 'required|string',
            default => null,
        };
        if ($rules === null) {
            return;
        }
        $value = $this->{$field};
        $validation = [$field => $rules];
        if ($field === 'sharedSelection') {
            $validation[$field.'.*'] = 'required|integer|min:1|distinct';
        }
        if (in_array($field, ['automaticWorkflowKeys', 'selectedPublicationRevisions'], true)) {
            $validation[$field.'.*'] = 'required|integer|min:1';
        }
        if (Validator::make([$field => is_string($value) ? trim($value) : $value], $validation)->fails()) {
            return;
        }
        if ($field === 'newTranslationKey') {
            try {
                TranslationKeySegments::configured()->assertAllowed(trim($value));
            } catch (\RuntimeException) {
                return;
            }
        }

        $this->resetValidation([$field, $field.'.*']);
        $this->dispatchWorkbenchFormNotice($field, __('Field corrected'));
    }

    private function dispatchWorkbenchFormNotice(string $field, string $heading, ?string $message = null, int $duration = 3000): void
    {
        $scope = 'workbench-form:'.$this->getId().':'.$this->workbenchNoticeForm($field);
        $id = $scope.':'.$field;
        $this->dispatch('toast-show',
            slots: ['heading' => $heading, 'text' => $message ?? ''],
            dataset: ['variant' => $message === null ? 'success' : 'danger', 'noticeScope' => $scope, 'noticeId' => $id, 'replaceNoticeId' => $id],
            duration: $duration,
        );
    }
}
