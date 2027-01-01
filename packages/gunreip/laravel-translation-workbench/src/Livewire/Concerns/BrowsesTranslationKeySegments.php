<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\TranslationKeySegments;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Renderless;

trait BrowsesTranslationKeySegments
{
    private function storedAssignmentKey(): ?string
    {
        $finding = $this->context['finding'] ?? [];

        return ! empty($finding['key_id'])
            ? (($finding['namespace'] ?? '') !== '' ? $finding['namespace'].'::' : '').($finding['full_name'] ?? '')
            : null;
    }

    public function updatedAssignmentKey(): void
    {
        $finding = $this->context['finding'] ?? [];
        $storedKey = $this->storedAssignmentKey();
        $storedReason = $this->manualReason($finding['assignment_reason'] ?? null);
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
        $this->refreshShortTrackTranslation();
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

    #[Renderless]
    public function searchAssignmentKeyOptions(string $search): string
    {
        $search = trim($search);
        if (strlen($search) > 255 || ! preg_match('/^([a-z0-9_-]+(?:\.[a-z0-9_-]+)*\.)([a-zA-Z0-9_-]{2,}|[a-z0-9_-]+\.)$/D', $search, $segments)) {
            return '';
        }

        [, $prefix, $fragment] = $segments;
        $limit = 25;
        $options = app(GenerationEditor::class)->assignmentKeyChildren($prefix, $fragment, $limit + 1);

        return view('translation-workbench::livewire.translation-workbench.shared.key-segment-options', [
            'optionPrefix' => $prefix,
            'segmentOptions' => str_ends_with($fragment, '.') ? $options : array_diff(array_slice($options, 0, $limit), [$this->assignmentKey]),
            'hasMoreOptions' => count($options) > $limit,
        ])->render();
    }

    private function validateAssignedKey(string $key, string $field): void
    {
        try {
            TranslationKeySegments::configured()->assertAllowed($key);
        } catch (\RuntimeException $error) {
            throw ValidationException::withMessages(
                [$field => $error->getMessage()] + $this->errorBagExcept($field)->toArray(),
            );
        }
    }
}
