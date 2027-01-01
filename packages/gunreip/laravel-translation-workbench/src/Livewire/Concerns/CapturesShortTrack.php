<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\TranslationKeyInput;
use Gunreip\TranslationWorkbench\Generation\TranslationKeySegments;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use RuntimeException;

trait CapturesShortTrack
{
    public bool $shortTrackOpen = false;

    #[Locked]
    public array $shortTrackEditorFields = [];

    #[Locked]
    public array $shortTrackPlan = [];

    #[Locked]
    public array $shortTrackConfirmation = [];

    public string $shortTrackValue = '';

    public array $shortTrackFindingIds = [];

    #[Locked]
    public bool $shortTrackTargetEdited = false;

    public function updatedShortTrackValue(): void
    {
        $this->shortTrackTargetEdited = $this->shortTrackOpen && $this->shortTrackPlan !== [];
    }

    public function canOpenShortTrack(): bool
    {
        $finding = $this->context['finding'] ?? [];

        return $this->editorOpen && ($finding['status'] ?? null) === 'active'
            && ($finding['key_id'] ?? null) === null
            && ($finding['raw_literal'] ?? $finding['suggested_literal'] ?? null) !== null;
    }

    public function openShortTrack(): void
    {
        abort_unless($this->canOpenShortTrack() && app(GenerationEditor::class)->shortTrackFindingIsOpen($this->selected), 403);
        if ($this->shortTrackEditorFields !== []) {
            return;
        }

        $this->shortTrackEditorFields = [
            'assignmentKey' => $this->assignmentKey,
            'assignmentReason' => $this->assignmentReason,
        ];
        $this->forceRender();
        $this->shortTrackOpen = true;
        $this->resetPage('shortTrackCandidatesPage');
        $this->resetPage('shortTrackLinkedPage');
        $this->resetValidation(['assignmentKey', 'assignmentReason']);
        $this->refreshShortTrackTranslation();
    }

    public function updatedShortTrackOpen(): void
    {
        if (! $this->shortTrackOpen) {
            $this->closeShortTrack();
        }
    }

    public function closeShortTrack(): void
    {
        if ($this->shortTrackEditorFields !== []) {
            foreach ($this->shortTrackEditorFields as $field => $value) {
                $this->{$field} = $value;
            }
            $this->resetValidation(['assignmentKey', 'assignmentReason', 'shortTrackValue', 'shortTrack', 'shortTrackFindingIds', 'shortTrackFindingIds.*']);
            $this->clearShortTrackPrefixError();
        }

        $this->reset('shortTrackOpen', 'shortTrackEditorFields', 'shortTrackPlan', 'shortTrackConfirmation', 'shortTrackValue', 'shortTrackTargetEdited', 'shortTrackFindingIds');
    }

    private function guardShortTrack(): void
    {
        abort_unless($this->shortTrackOpen && $this->shortTrackEditorFields !== [] && $this->canOpenShortTrack(), 403);
    }

    #[Computed]
    public function shortTrackCandidates(): LengthAwarePaginator
    {
        $this->guardShortTrack();

        return app(GenerationEditor::class)->shortTrackCandidates($this->selected, (int) $this->getPage('shortTrackCandidatesPage'));
    }

    public function shortTrackSelectedCandidateCount(): int
    {
        $this->guardShortTrack();
        if ($this->shortTrackFindingIds === []) {
            return 0;
        }

        return $this->countSelectedShortTrackCandidates(app(GenerationEditor::class)->shortTrackCandidateIds($this->selected));
    }

    private function countSelectedShortTrackCandidates(array $eligible): int
    {
        $selected = array_filter($this->shortTrackFindingIds, fn ($id) => is_string($id) || is_int($id));

        return count(array_intersect($eligible, $selected));
    }

    public function toggleAllShortTrackCandidates(): void
    {
        $this->guardShortTrack();
        abort_if($this->shortTrackPlan === [] || $this->shortTrackConfirmation !== [], 403);

        $eligible = app(GenerationEditor::class)->shortTrackCandidateIds($this->selected);
        $this->shortTrackFindingIds = $this->countSelectedShortTrackCandidates($eligible) === count($eligible) ? [] : $eligible;
    }

    #[Computed]
    public function shortTrackLinkedFindings(): LengthAwarePaginator
    {
        $this->guardShortTrack();
        $key = $this->shortTrackPlan['selection']['key'] ?? null;
        abort_if($key === null, 403);

        return app(GenerationEditor::class)->linkedFindings($key, (int) $this->getPage('shortTrackLinkedPage'), 25, 'shortTrackLinkedPage', activeOnly: true);
    }

    public function shortTrackAssignmentFeedback(): array
    {
        $key = trim($this->assignmentKey);
        if ($key === ($this->shortTrackPlan['selection']['name'] ?? null)) {
            return $this->shortTrackPlan['selection'] + ['hint' => null];
        }
        if ($key === '') {
            return ['reason' => null, 'hint' => __('Select or create a translation key to see the assignment reason.')];
        }
        if (strlen($key) > 255) {
            return ['reason' => null, 'hint' => __('A translation key can contain up to 255 characters.')];
        }

        try {
            TranslationKeySegments::configured()->assertAllowed($key);
        } catch (RuntimeException $error) {
            return ['reason' => null, 'hint' => $error->getMessage()];
        }

        $matches = $this->matchingAssignmentKeys($key);
        if (count($matches) > 1) {
            return ['reason' => null, 'hint' => __('translation-workbench.literal.more_than_one_current_key_matches_review_the_key_records_first')];
        }

        return [
            'key' => $matches === [] ? null : (int) $matches[0]['key_id'],
            'name' => $key,
            'reason' => $this->shortTrackAssignmentReason($matches === []),
            'reason_locale' => 'en',
            'hint' => null,
        ];
    }

    private function shortTrackAssignmentReason(bool $newKey): string
    {
        return $newKey
            ? __('Initial creating of translation key. (Short track)', locale: 'en')
            : __('Initial assignment of translation key. (Short track)', locale: 'en');
    }

    public function shortTrackTranslationReason(): string
    {
        return __('Add an initial translation. (Short track)', locale: 'en');
    }

    public function appendShortTrackSuggestedSegment(): void
    {
        $this->guardShortTrack();
        abort_if($this->shortTrackConfirmation !== [], 403);

        $prefix = trim($this->assignmentKey);
        if (! $this->isShortTrackPrefix($prefix)) {
            $this->addError('shortTrackPrefix', __('Choose a translation key prefix with at least two segments.'));

            return;
        }

        $segment = TranslationKeyInput::suggestedLeaf($this->context['finding']);
        $key = $prefix.$segment;
        if (strlen($key) > 255 || ! preg_match(TranslationKeyInput::PATTERN, $key)) {
            $this->addError('shortTrack', __('The suggested segment does not form a valid translation key with this prefix.'));

            return;
        }
        $this->validateAssignedKey($key, 'assignmentKey');

        $this->assignmentKey = $key;
        $this->resetValidation(['assignmentKey', 'shortTrack']);
        $this->updatedAssignmentKey();
    }

    private function isShortTrackPrefix(string $key): bool
    {
        return str_ends_with($key, '.') && TranslationKeyInput::canAppendSegment($key);
    }

    private function shortTrackPrefixNoticeId(): string
    {
        return 'short-track:'.$this->getId().':prefix';
    }

    private function clearShortTrackPrefixError(): void
    {
        $this->resetValidation('shortTrackPrefix');
        $this->dispatch('buergerfrs:remove-notice', id: $this->shortTrackPrefixNoticeId());
    }

    private function refreshShortTrackTranslation(): void
    {
        if (! $this->shortTrackOpen || $this->shortTrackEditorFields === [] || ! $this->canOpenShortTrack()) {
            return;
        }

        $key = trim($this->assignmentKey);
        $locale = $this->reasonTargetLocale();
        if ($key === ($this->shortTrackPlan['selection']['name'] ?? null)
            && $locale === $this->shortTrackPlan['locale']) {
            return;
        }

        $this->reset('shortTrackPlan', 'shortTrackConfirmation', 'shortTrackValue', 'shortTrackTargetEdited', 'shortTrackFindingIds');
        $this->resetPage('shortTrackCandidatesPage');
        $this->resetPage('shortTrackLinkedPage');
        $this->resetValidation(['shortTrack', 'shortTrackValue']);

        $selection = $this->shortTrackAssignmentFeedback();
        if ($selection['reason'] !== null || (
            $this->isShortTrackPrefix($key)
            && TranslationKeySegments::configured()->allows($key.TranslationKeyInput::suggestedLeaf($this->context['finding']))
        )) {
            $this->clearShortTrackPrefixError();
        }
        if ($selection['reason'] === null) {
            return;
        }
        unset($selection['hint']);

        try {
            $preview = app(GenerationEditor::class)->shortTrackPreview($this->selected, $selection['key'], $selection['name'], $locale);
        } catch (RuntimeException $error) {
            $this->addError('shortTrack', $error->getMessage());

            return;
        }

        $this->shortTrackPlan = compact('selection', 'locale', 'preview');
        $this->shortTrackValue = $preview['target'] ?? ($selection['key'] === null ? $preview['source'] : '');
    }

    public function reviewShortTrack(): void
    {
        $this->guardShortTrack();
        if ($this->shortTrackPlan === []) {
            $this->addError('shortTrack', __('Select a valid translation key before confirming.'));

            return;
        }
        if ($this->shortTrackPlan['locale'] !== $this->reasonTargetLocale()) {
            $this->refreshShortTrackTranslation();
            $this->addError('shortTrack', __('translation-workbench.language.the_target_language_changed_review_the_translation_for_the_current_language'));

            return;
        }
        $createKey = $this->shortTrackPlan['selection']['key'] === null;
        $this->validate([
            'shortTrackFindingIds' => 'array',
            'shortTrackFindingIds.*' => 'required|integer|min:1|distinct',
            ...($createKey ? ['shortTrackValue' => 'present|string|max:100000'] : []),
        ]);
        try {
            $additionalFindings = app(GenerationEditor::class)->shortTrackFindingSelection($this->selected, $this->shortTrackFindingIds);
        } catch (RuntimeException $error) {
            $this->addError('shortTrack', $error->getMessage());

            return;
        }

        $this->shortTrackConfirmation = [
            'operation' => (string) Str::uuid(),
            'value' => $createKey ? $this->shortTrackValue : null,
            'reason' => $createKey ? $this->shortTrackTranslationReason() : null,
            'reasonLocale' => $createKey ? 'en' : null,
            'additionalFindings' => $additionalFindings,
        ];
        $this->resetValidation('shortTrack');
    }

    public function backShortTrack(): void
    {
        $this->guardShortTrack();
        $this->shortTrackConfirmation = [];
        $this->resetValidation(['shortTrack', 'shortTrackValue']);
    }

    public function saveShortTrack(): void
    {
        $this->guardShortTrack();
        abort_if($this->shortTrackConfirmation === [] || $this->shortTrackPlan === [], 403);
        $confirmation = $this->shortTrackConfirmation;
        ['selection' => $selection, 'locale' => $locale, 'preview' => $preview] = $this->shortTrackPlan;
        if ($locale !== $this->reasonTargetLocale()) {
            $this->refreshShortTrackTranslation();
            $this->addError('shortTrack', __('translation-workbench.language.the_target_language_changed_review_the_translation_for_the_current_language'));

            return;
        }

        try {
            app(GenerationEditor::class)->saveShortTrack(
                $confirmation['operation'],
                $this->selected,
                $selection,
                $locale,
                $preview,
                $confirmation['value'],
                (int) auth()->id(),
                $confirmation['reason'],
                $confirmation['reasonLocale'],
                $confirmation['additionalFindings'],
            );
        } catch (RuntimeException $error) {
            $this->addError('shortTrack', $error->getMessage());

            return;
        }

        $this->closeShortTrack();
        $this->reload();
        $this->dispatch('workbench-tab-counts-invalidated');
        $this->successToast(
            __('translation-workbench.short-track.short_track_saved'),
            $selection['key'] === null
                ? __('translation-workbench.translation.the_translation_draft_is_available_in_in_progress')
                : __('The selected findings were linked to the existing translation key.'),
        );
    }
}
