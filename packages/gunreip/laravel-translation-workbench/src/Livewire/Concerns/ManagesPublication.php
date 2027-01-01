<?php

namespace Gunreip\TranslationWorkbench\Livewire\Concerns;

use Flux\Flux;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Gunreip\TranslationWorkbench\Generation\InvalidPublicationKey;
use Gunreip\TranslationWorkbench\Generation\PublicationFileReserved;
use Gunreip\TranslationWorkbench\Generation\ReviewWorklist;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;

trait ManagesPublication
{
    public bool $publicationOpen = false;

    public string $publicationReason = '';

    public string $publicationReasonLocale = 'en';

    public function updatedPublicationReasonLocale(): void
    {
        $this->validate(['publicationReasonLocale' => ['required', Rule::in(['en', $this->reasonTargetLocale()])]]);
    }

    public string $closureReason = '';

    #[Locked]
    public array $publication = [];

    #[Locked]
    public array $closure = [];

    #[Locked]
    public string $publicationSort = 'revision';

    #[Locked]
    public string $publicationDirection = 'asc';

    public function sortPublication(string $column): void
    {
        if (! isset(ReviewWorklist::PUBLICATION_SORTS[$column])) {
            return;
        }
        $this->publicationDirection = $this->publicationSort === $column && $this->publicationDirection === 'asc' ? 'desc' : 'asc';
        $this->publicationSort = $column;
        $this->resetPage('publicationPage');
    }

    public string $publicationKeyId = '';

    public function updatedPublicationKeyId(): void
    {
        $this->resetPage('publicationPage');
    }

    public string $publicationLanguage = '';

    public function updatedPublicationLanguage(): void
    {
        $this->resetPage('publicationPage');
    }

    public string $publicationSearch = '';

    public int $publicationPerPage = 25;

    public array $selectedPublicationRevisions = [];

    #[Locked]
    public array $publicationBatch = [];

    public bool $publicationTaskOpen = false;

    #[Locked]
    public array $publicationTask = [];

    public function updatedPublicationSearch(): void
    {
        $this->resetEmptyTextSearch('publicationSearch');
        $this->resetPage('publicationPage');
    }

    public function updatedPublicationPerPage(): void
    {
        if (! in_array($this->publicationPerPage, [10, 25, 50, 100], true)) {
            $this->publicationPerPage = 25;
        }
        $this->resetPage('publicationPage');
    }

    public function openPublicationTask(?int $revision = null): void
    {
        $this->resetValidation(['publicationTask', 'publicationReason', 'selectedPublicationRevisions']);
        $this->publicationBatch = [];
        $this->publicationTask = [];
        $this->publicationTaskOpen = false;
        $this->publicationReason = '';
        $this->publicationReasonLocale = $this->reasonTargetLocale();
        try {
            if ($revision === null) {
                $this->validate(['selectedPublicationRevisions' => 'required|array|min:1', 'selectedPublicationRevisions.*' => 'required|integer|min:1']);
            }
            $tasks = [];
            foreach ($revision === null ? array_unique($this->selectedPublicationRevisions) : [$revision] as $id) {
                $tasks[] = app(GenerationEditor::class)->reviewWorklist()->inspectPublication((int) $id);
            }
            $this->publicationBatch = $tasks;
            $this->publicationTask = $tasks[0];
            $this->publicationTaskOpen = true;
        } catch (\RuntimeException $error) {
            $this->publicationPreparationError($error, $revision === null ? $this->selectedPublicationRevisions : [$revision]);
        }
    }

    public function preparePublicationTask(): void
    {
        $this->validate(['publicationReason' => 'required|string|min:3|max:2000']);
        if (! $this->publicationTaskOpen || $this->publicationTask === []) {
            return;
        }
        try {
            $revisions = [];
            foreach ($this->publicationBatch ?: [$this->publicationTask] as $task) {
                $revision = (int) $task['context']['revision_id'];
                app(GenerationEditor::class)->reviewWorklist()->inspectPublication($revision);
                $revisions[$revision] = $task['fingerprint'];
            }
            $run = app(GenerationPublisher::class)->prepare(
                (string) Str::uuid(),
                array_keys($revisions),
                (int) auth()->id(),
                $this->publicationReason,
                array_values($revisions),
                ...$this->reasonLocaleArguments('publication', $this->publicationReason)
            );
            $this->publicationTaskOpen = false;
            $this->selectedPublicationRevisions = array_values(array_diff($this->selectedPublicationRevisions, array_keys($revisions)));
            $this->openPublication($run['run']);
        } catch (PublicationFileReserved $error) {
            $this->notifyPublicationReservation($error);
        } catch (\RuntimeException $error) {
            $this->publicationPreparationError($error, array_column(array_column($this->publicationBatch ?: [$this->publicationTask], 'context'), 'revision_id'));
        }
    }

    public function preparePublication(): void
    {
        $this->validate(['publicationReason' => 'required|string|min:3|max:2000', 'locale' => ['required', Rule::in($this->locales())]]);
        if (
            ! $this->editorOpen || (! $this->publicationSelectionOpen && ! ($this->context['review']['approved'] ?? false))
            || ($this->context['finding']['status'] ?? '') !== 'active' || $this->locale !== $this->loadedLocale
            || (! $this->publicationSelectionOpen && $this->value !== ($this->context['revision']['value'] ?? null))
        ) {
            $this->addError('publication', __('Open an approved saved revision without unsaved changes.'));

            return;
        }
        try {
            $this->ensureLanguageDraftsSaved();
            $revisions = $this->publicationSelectionOpen
                ? $this->selectedLanguageRevisions($this->publicationLocales, $this->publicationChoices, true)
                : [(int) $this->context['revision']['id'] => $this->context['review']['fingerprint']];
            $run = app(GenerationPublisher::class)->prepare(
                (string) Str::uuid(),
                array_keys($revisions),
                (int) auth()->id(),
                $this->publicationReason,
                array_values($revisions),
                ...$this->reasonLocaleArguments('publication', $this->publicationReason)
            );
            $this->publicationSelectionOpen = false;
            $this->openPublication($run['run']);
        } catch (PublicationFileReserved $error) {
            $this->notifyPublicationReservation($error);
        } catch (\RuntimeException $error) {
            $this->publicationPreparationError($error, array_keys($revisions ?? []));
        }
    }

    private function publicationPreparationError(\RuntimeException $error, array $revisions): void
    {
        Log::warning('Workbench publication preparation failed', [
            'actor_id' => auth()->id(),
            'revision_ids' => $revisions,
            'test_mode' => $this->testToken !== '',
            'error' => $error->getMessage(),
        ]);
        if ($error instanceof InvalidPublicationKey) {
            $this->notifyInvalidPublicationKey($error, $this->editorOpen ? (int) ($this->context['finding']['key_id'] ?? 0) : null, $this->selected);

            return;
        }
        Flux::toast(heading: __('Publication preview could not be prepared'), text: $error->getMessage(), variant: 'danger', duration: 0);
    }

    private function notifyInvalidPublicationKey(InvalidPublicationKey $error, ?int $originKey, ?int $originFinding): void
    {
        $finding = $originFinding;
        if (! $finding || $originKey !== $error->keyId) {
            try {
                $finding = app(GenerationEditor::class)->workflowFindingForKey($error->keyId);
            } catch (\RuntimeException $unavailable) {
                Flux::toast(heading: $error->heading, text: $error->detail.' '.$unavailable->getMessage(), variant: 'danger', duration: 0);

                return;
            }
        }
        $this->dispatch(
            'toast-show',
            slots: ['heading' => $error->heading, 'text' => $error->detail],
            dataset: ['variant' => 'danger'],
            duration: 0,
            action: [
                'label' => __('Edit finding #:id', ['id' => $finding]),
                'event' => 'workbench-edit-key-finding',
                'params' => ['component' => $this->getId(), 'finding' => $finding],
            ]
        );
    }

    public function editKeyFinding(int $finding): void
    {
        if (! $this->editorOpen || $this->selected !== $finding) {
            $this->open($finding);
        }
        $this->publicationOpen = $this->publicationTaskOpen = $this->publicationSelectionOpen = $this->workflowStatusOpen = false;
        $this->dispatch('workflow-focus', target: 'workbench-key-assignment');
    }

    private function notifyPublicationReservation(PublicationFileReserved $error): void
    {
        $scope = 'publication-reservation:'.$this->getId();
        $this->dispatch(
            'toast-show',
            slots: [
                'heading' => __('Language file reserved'),
                'text' => __('An open publication reserves lang/:path. Open that run to continue publication or release the file reservation.', ['path' => $error->relativePath]),
            ],
            dataset: ['variant' => 'danger', 'noticeScope' => $scope, 'replaceNoticeScope' => $scope],
            duration: 0,
            action: [
                'label' => __('Open reserving publication'),
                'event' => 'workbench-open-reserving-publication',
                'params' => ['component' => $this->getId(), 'run' => $error->runId],
            ],
        );
    }

    public function openPublication(string $run): void
    {
        $this->inspectPublicationRun($run);
    }

    private function inspectPublicationRun(string $run, ?int $originKey = null, ?int $originFinding = null): void
    {
        $this->resetValidation('publication');
        try {
            $this->publication = app(GenerationPublisher::class)->inspect($run);
            $this->publicationTaskOpen = false;
            $this->publicationSelectionOpen = false;
            $this->closure = [];
            $this->closureReason = '';
            $this->forceRender();
            $this->publicationOpen = true;
        } catch (InvalidPublicationKey $error) {
            $this->notifyInvalidPublicationKey($error, $originKey, $originFinding);
        } catch (\RuntimeException $error) {
            $this->publicationActionError($error->getMessage(), __('Publication could not be opened'));
        }
    }

    public function publish(): void
    {
        if (! $this->publicationOpen || ! $this->publication || (int) $this->publication['actor'] !== (int) auth()->id()) {
            $this->publicationActionError(__('Only the preparing user can confirm or resume this publication.'));

            return;
        }
        $run = $this->publication['run'];
        try {
            app(GenerationPublisher::class)->publish($run, $this->publication['fingerprint']);
            $this->openPublication($run);
            if ($this->editorOpen) {
                $this->reload();
            }
            Flux::toast(
                heading: __('Publication completed'),
                text: __('translation-workbench.literal-blade-value.run_run_language_files_written_and_file_hashes_verified', ['run' => $run]),
                // text: __('Run: :run. Language files written and file hashes verified.', ['run' => $run]),
                variant: 'success',
                duration: 5000
            );
        } catch (\RuntimeException $error) {
            $this->publication = app(GenerationPublisher::class)->inspect($run);
            $this->publicationActionError(
                $error instanceof InvalidPublicationKey ? $error->detail : $error->getMessage(),
                $error instanceof InvalidPublicationKey ? $error->heading : __('Publication failed')
            );
        }
    }

    public function previewClosure(): void
    {
        if (! $this->publicationOpen || ! $this->publication) {
            return;
        }
        try {
            $this->closure = app(GenerationPublisher::class)->closurePreview($this->publication['run']);
        } catch (\RuntimeException $error) {
            $this->publicationActionError($error->getMessage(), __('translation-workbench.publication.publication_closure_could_not_be_checked'));
        }
    }

    public function closePublication(): void
    {
        $this->validate(['closureReason' => 'required|string|min:3|max:2000']);
        if (! $this->publicationOpen || ! $this->publication || ! $this->closure) {
            $this->publicationActionError(__('Inspect the current files before closing this run.'));

            return;
        }
        try {
            app(GenerationPublisher::class)->close($this->publication['run'], $this->closure['fingerprint'], (int) auth()->id(), $this->closureReason);
            $this->openPublication($this->publication['run']);
            $this->successToast(
                __('Publication run closed'),
                __('Run: :run. Closed without further writes.', ['run' => $this->publication['run']])
            );
        } catch (\RuntimeException $error) {
            $this->publicationActionError($error->getMessage(), __('Publication run could not be closed'));
        }
    }

    private function publicationActionError(string $message, ?string $heading = null): void
    {
        parent::addError('publication', $message);
        Flux::toast(heading: $heading ?? __('Publication action could not be completed'), variant: 'danger', text: $message, duration: 8000);
    }
}
