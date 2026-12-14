<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Flux\Flux;
use Illuminate\Validation\ValidationException;

trait NotifiesFindingEditorErrors
{
    public function addError($name, $message)
    {
        $result = parent::addError($name, $message);
        $this->notifyWorkbenchFormErrors([$name => [$message]], validation: false);
        $this->notifyFindingEditorErrors([$name => [$message]]);

        return $result;
    }

    public function exceptionNotifiesFindingEditorErrors($e, $stopPropagation): void
    {
        if ($e instanceof ValidationException) {
            // Livewire still handles the exception and retains the validation error bag.
            $this->notifyFindingEditorErrors($e->errors(), $e->validator->failed());
        }
    }

    private function notifyFindingEditorErrors(array $errors, array $failedRules = []): void
    {
        if ($this->shortTrackOpen) {
            if (isset($errors['shortTrackPrefix'])) {
                $id = $this->shortTrackPrefixNoticeId();
                $this->dispatch('toast-show',
                    slots: [
                        'heading' => __('Short track could not continue'),
                        'text' => implode("\n", $errors['shortTrackPrefix']),
                    ],
                    dataset: ['variant' => 'danger', 'noticeScope' => $id, 'noticeId' => $id, 'replaceNoticeId' => $id],
                    duration: 0,
                );
            }

            $messages = array_filter($errors, static fn (string $field) => in_array(
                explode('.', $field, 2)[0],
                ['assignmentKey', 'shortTrackValue', 'shortTrackFindingIds', 'reason', 'shortTrack', 'newChangeReasonLocale'],
                true,
            ), ARRAY_FILTER_USE_KEY);
            if ($messages !== []) {
                Flux::toast(
                    heading: __('Short track could not continue'),
                    text: implode("\n", array_unique(array_merge(...array_values($messages)))),
                    variant: 'danger',
                );
            }

            return;
        }

        if (! $this->editorOpen || $this->publicationOpen || $this->sourcePreviewOpen
            || $this->reviewOpen || $this->publicationSelectionOpen || $this->sharedOpen
            || $this->changeReasonOpen || $this->assignmentReasonOpen || $this->translationKeyOpen
            || $this->workflowReasonOpen || $this->confirmOpen || $this->sourceComparisonOpen) {
            return;
        }

        foreach (['assignmentKey', 'assignmentReason', 'reason'] as $field) {
            if (! isset($errors[$field])) {
                continue;
            }

            $heading = __('translation-workbench.value.check_the_field_value');
            if (isset($failedRules[$field]['Required'])) {
                $heading = $field === 'assignmentKey' ? __('translation-workbench.information.required_information_is_missing') : __('translation-workbench.reason.required_reason_is_missing');
            }
            $this->dispatchFindingEditorError($field, $heading, $errors[$field], __('translation-workbench.buttons.go_to_field'), noticeField: $field);
            unset($errors[$field], $failedRules[$field]);
        }

        $targets = [
            'assignment' => 'assignmentKey', 'sourceLanguageValue' => 'sourceLanguageValue',
            'value' => 'value', 'locale' => 'value',
            'selectedSubLanguages' => 'selectedSubLanguages',
            'submission' => 'translationValues', 'review' => 'translationValues',
            'publication' => 'translationValues', 'sourcePreview' => 'sourcePreview',
        ];
        $messages = [];
        $target = null;
        foreach ($errors as $field => $fieldMessages) {
            $fieldTarget = str_starts_with($field, 'subLanguageValues.')
                ? $field : ($targets[explode('.', $field)[0]] ?? null);
            if ($fieldTarget === null) {
                continue;
            }
            $target ??= $fieldTarget;
            array_push($messages, ...array_values((array) $fieldMessages));
        }
        if ($messages === []) {
            return;
        }

        $workflow = [
            'assignment' => [__('Key assignment blocked'), __('Go to translation key')],
            'submission' => [__('Submission for review blocked'), __('Go to translation drafts')],
            'review' => [__('Review blocked'), __('Go to translation drafts')],
            'publication' => [__('Publication blocked'), __('Go to translation drafts')],
            'sourcePreview' => [__('Source replacement blocked'), __('Go to source preview')],
        ];
        $firstField = array_key_first($errors);
        $workflowMessage = $workflow[$firstField] ?? null;
        $missing = collect($failedRules)->contains(fn ($rules) => count(array_intersect(
            array_keys($rules), ['Required', 'Present', 'RequiredIf', 'RequiredWith']
        )) > 0);
        $heading = $workflowMessage[0] ?? ($missing ? __('translation-workbench.information.required_information_is_missing') : __('translation-workbench.value.check_the_field_value'));
        $this->dispatchFindingEditorError($target, $heading, $messages, $workflowMessage[1] ?? __('translation-workbench.buttons.go_to_field'));
    }

    private function dispatchFindingEditorError(string $target, string $heading, array $messages, string $actionLabel, ?string $noticeField = null): void
    {
        $scope = 'finding-editor:'.$this->getId();
        $id = $scope.':'.($noticeField ?? 'summary');

        $this->dispatch('toast-show',
            slots: ['heading' => $heading, 'text' => implode("\n", array_unique($messages))],
            dataset: ['variant' => 'danger', 'noticeScope' => $scope, 'noticeId' => $id, 'replaceNoticeId' => $id],
            duration: 0,
            action: [
                'label' => $actionLabel,
                'event' => 'workbench-editor-error-focus',
                'dismiss' => $noticeField === null,
                'params' => ['component' => $this->getId(), 'finding' => $this->selected, 'target' => $target],
            ],
        );
    }

    private function clearFindingEditorFieldError(string $field): void
    {
        $wasInvalid = $this->getErrorBag()->has($field);
        $this->resetValidation($field);
        $scope = 'finding-editor:'.$this->getId();
        $id = $scope.':'.$field;
        $this->dispatch('buergerfrs:remove-notice', id: $id);
        if ($wasInvalid) {
            $this->dispatch('toast-show',
                slots: ['heading' => __('Field corrected'), 'text' => ''],
                dataset: ['variant' => 'success', 'noticeScope' => $scope, 'noticeId' => $id, 'replaceNoticeId' => $id],
                duration: 3000,
            );
        }
    }
}
