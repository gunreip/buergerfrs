<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\TranslationKeySegments;

trait BrowsesTranslationKeySegments
{
    public string $assignmentKeySearch = '';

    public function updatedAssignmentKey(): void
    {
        $this->assignmentKeySearch = '';
        $finding = $this->context['finding'] ?? [];
        $storedKey = !empty($finding['key_id'])
            ? (($finding['namespace'] ?? '') !== '' ? $finding['namespace'].'::' : '').($finding['full_name'] ?? '')
            : null;
        $storedReason = (string) ($finding['assignment_reason'] ?? '');
        if ($storedKey === $this->assignmentKey) {
            $this->assignmentReason = $storedReason;
            if ($this->getErrorBag()->has('assignmentReason')) {
                $this->clearFindingEditorFieldError('assignmentReason');
            }
        } elseif ($this->assignmentReason === $storedReason) {
            $this->assignmentReason = '';
        }

        $this->assignmentSelection = [];
        $this->confirmOpen = false;
        $this->clearCorrectedAssignmentKeyError();
    }

    private function clearCorrectedAssignmentKeyError(): void
    {
        $key = trim($this->assignmentKey);
        if ($this->getErrorBag()->has('assignmentKey') && strlen($key) <= 255
            && TranslationKeySegments::configured()->allows($key) && count($this->matchingAssignmentKeys($key)) <= 1) {
            $this->clearFindingEditorFieldError('assignmentKey');
        }
    }

    private function matchingAssignmentKeys(string $key): array
    {
        return array_values(array_filter(app(GenerationEditor::class)->keys(), static function ($record) use ($key) {
            $name = ($record['namespace'] !== '' ? $record['namespace'].'::' : '').$record['full_name'];

            return $name === $key;
        }));
    }

    public function assignmentKeyOptionPrefix(): string
    {
        $search = trim($this->assignmentKeySearch);
        $cursor = $search !== '' ? $search : (str_ends_with($this->assignmentKey, '.') ? $this->assignmentKey : '');
        $dot = strrpos($cursor, '.');
        return $dot === false ? '' : substr($cursor, 0, $dot + 1);
    }

    /** Offer one segment at a time inside the existing assignment select. */
    public function assignmentKeyOptions(): array
    {
        $search = trim($this->assignmentKeySearch);
        $children = app(GenerationEditor::class)->assignmentKeyChildren($this->assignmentKeyOptionPrefix());
        return array_values(array_filter($children, static fn ($value) => str_starts_with($value, $search)));
    }

    #[\Livewire\Attributes\Renderless]
    public function searchAssignmentKeyOptions(string $search): string
    {
        $this->assignmentKeySearch = $search;

        return view('translation-workbench::livewire.translation-workbench.shared.key-segment-options', [
            'optionPrefix' => $this->assignmentKeyOptionPrefix(),
            'segmentOptions' => array_diff($this->assignmentKeyOptions(), [$this->assignmentKey]),
        ])->render();
    }

    private function validateAssignedKey(string $key, string $field): void
    {
        try {
            TranslationKeySegments::configured()->assertAllowed($key);
        } catch (\RuntimeException $error) {
            throw \Illuminate\Validation\ValidationException::withMessages(
                [$field => $error->getMessage()] + $this->errorBagExcept($field)->toArray(),
            );
        }
    }
}
