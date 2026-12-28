<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Generation\InitialTranslationDrafts;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;

trait HasWorkflowReasons
{
    public bool $workflowReasonOpen = false;

    public string $newWorkflowReason = '';

    public string $newWorkflowReasonLocale = 'en';

    public string $newWorkflowReasonCategory = '';

    #[Locked]
    public string $workflowReasonField = '';

    #[Locked]
    public array $createdWorkflowReasons = [];

    abstract protected function workflowReasonFields(): array;

    abstract protected function savedWorkflowReasons(string $field, string $kind): array;

    protected function workflowReasonLocale(string $field, string $kind, string $search): string
    {
        return 'en';
    }

    protected function rememberWorkflowReasonLocale(string $kind): void {}

    protected function workflowReasonCreated(string $field): void {}

    private function workflowReasonKind(string $field): string
    {
        $fields = $this->workflowReasonFields();
        abort_unless(isset($fields[$field]), 422);

        return $fields[$field];
    }

    public function workflowReasonTitle(): string
    {
        if ($this->workflowReasonField === '') {
            return __('translation-workbench.reason.create_a_reason');
        }

        return match ($this->workflowReasonKind($this->workflowReasonField)) {
            'review' => __('Create a review reason'),
            'publication' => __('Create a publication reason'),
            'source' => __('Create a source replacement reason'),
            'source_position', 'source_position_moved', 'source_position_removed', 'source_position_duplicate' => __('Create a source finding decision reason'),
            'closure' => __('Create a publication closure reason'),
            'source_closure' => __('Create a source replacement closure reason'),
            'usage', 'scan_usage' => __('Create a source usage decision reason'),
            default => __('translation-workbench.reason.create_a_reason'),
        };
    }

    public function workflowReasonHasLanguage(): bool
    {
        return $this->workflowReasonField !== ''
            && in_array($this->workflowReasonKind($this->workflowReasonField), ['review', 'publication'], true);
    }

    public function workflowReasonCategoryOptions(): array
    {
        return $this->workflowReasonField === 'sourcePositionReason' ? [
            'source_position_moved' => __('translation-workbench.moved.moved'),
            'source_position_removed' => __('Archived as removed'),
            'source_position_duplicate' => __('Archived as duplicate'),
        ] : [];
    }

    private function manualReason(?string $reason): string
    {
        $reason = trim($reason ?? '');

        return str_starts_with($reason, 'Codex repair requested after scan ')
            || str_ends_with($reason, '(Automatic workflow shared candidates)')
            || $reason === InitialTranslationDrafts::REASON ? '' : $reason;
    }

    private function manualReasonOptions(array $options): array
    {
        $options = array_map($this->manualReason(...), $options);

        return array_values(array_unique(array_filter($options, fn ($value) => $value !== '')));
    }

    public function workflowReasonOptions(string $field): array
    {
        $kind = $this->workflowReasonKind($field);
        if ($kind === 'source_position') {
            return [];
        }
        $sourcePositionDefaults = [
            'source_position_moved' => 'Confirmed the same occurrence at its new position.',
            'source_position_removed' => 'Confirmed that the occurrence was removed, not moved or renamed.',
            'source_position_duplicate' => 'Duplicate finding, archived.',
        ];
        $defaults = match ($kind) {
            'review' => [__('Translation checked for meaning and placeholders.'), __('Return for corrections.'), __('Revoke approval because further changes are required.')],
            'publication' => [__('Publish the reviewed translation.'), __('Publish the corrected translation.')],
            'source' => [__('Replace the captured literal with its approved translation key.')],
            'source_position_moved' => [__('Confirmed the same occurrence at its new position.')],
            'source_position_removed' => [__('Confirmed that the occurrence was removed, not moved or renamed.')],
            'source_position_duplicate' => [__('Duplicate finding, archived.')],
            'closure', 'source_closure' => [__('Cancel this operation without writing files.'), __('The prepared operation is no longer required.')],
            'usage' => [__('translation-workbench.value.value_comes_from_the_database_and_is_displayed_unchanged'), __('translation-workbench.literal.runtime_value_contains_text_that_requires_translation')],
            default => [],
        };
        $options = array_map('trim', [...$defaults, ...$this->savedWorkflowReasons($field, $kind),
            ...($this->createdWorkflowReasons[$kind] ?? []), $this->{$field}]);

        if (isset($sourcePositionDefaults[$kind])) {
            unset($sourcePositionDefaults[$kind]);
            $options = array_diff($options, $sourcePositionDefaults, array_map(fn ($reason) => __($reason), $sourcePositionDefaults));
        }

        return $this->manualReasonOptions($options);
    }

    public function openWorkflowReason(string $field, string $search = ''): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        $kind = $this->workflowReasonKind($field);
        $this->workflowReasonField = $field;
        $categories = $this->workflowReasonCategoryOptions();
        $this->newWorkflowReasonCategory = isset($categories[$kind]) ? $kind : '';
        $this->newWorkflowReason = trim($search);
        if ($this->workflowReasonHasLanguage()) {
            $this->newWorkflowReasonLocale = $this->workflowReasonLocale($field, $kind, $search);
        }
        $this->resetValidation(['newWorkflowReason', 'newWorkflowReasonCategory']);
        $this->workflowReasonOpen = true;
    }

    public function createWorkflowReason(): void
    {
        app(TranslationWorkbenchEditorAccess::class)->authorize();
        abort_unless($this->workflowReasonOpen, 422);
        $activeKind = $this->workflowReasonKind($this->workflowReasonField);
        $categories = $this->workflowReasonCategoryOptions();
        $this->newWorkflowReason = trim($this->newWorkflowReason);
        $rules = ['newWorkflowReason' => 'required|string|min:3|max:2000'];
        if ($categories !== []) {
            $rules['newWorkflowReasonCategory'] = ['required', Rule::in(array_keys($categories))];
        }
        $this->validate($rules);
        $kind = $categories === [] ? $activeKind : $this->newWorkflowReasonCategory;
        if ($this->workflowReasonHasLanguage()) {
            $this->rememberWorkflowReasonLocale($kind);
        }
        $this->createdWorkflowReasons[$kind] = array_values(array_unique([
            ...($this->createdWorkflowReasons[$kind] ?? []), $this->newWorkflowReason,
        ]));
        if ($kind === $activeKind) {
            $this->{$this->workflowReasonField} = $this->newWorkflowReason;
            $this->workflowReasonCreated($this->workflowReasonField);
            $this->resetValidation($this->workflowReasonField);
        }
        $this->newWorkflowReason = '';
        $this->workflowReasonOpen = false;
    }
}
