<?php

use App\Models\User;
use Carbon\CarbonImmutable;
use Dom\HTMLDocument;
use Gunreip\TranslationWorkbench\Foundation\PackageTranslationSources;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorLocales;
use Gunreip\TranslationWorkbench\Generation\AutomaticWorkflow;
use Gunreip\TranslationWorkbench\Generation\FindingPage;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\GenerationPublisher;
use Gunreip\TranslationWorkbench\Generation\InitialTranslationDrafts;
use Gunreip\TranslationWorkbench\Generation\InvalidPublicationKey;
use Gunreip\TranslationWorkbench\Generation\LanguageFileArchive;
use Gunreip\TranslationWorkbench\Generation\PublicationFileReserved;
use Gunreip\TranslationWorkbench\Generation\ScanResultFreshness;
use Gunreip\TranslationWorkbench\Generation\ScanRunCoordinator;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementPage;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementPreview;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementWriter;
use Gunreip\TranslationWorkbench\Generation\TranslationFileInventory;
use Gunreip\TranslationWorkbench\Generation\WorkflowProgress;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Gunreip\TranslationWorkbench\Jobs\RunWorkbenchScan;
use Gunreip\TranslationWorkbench\Livewire\PackageTranslations;
use Gunreip\TranslationWorkbench\Livewire\ScanProgress;
use Gunreip\TranslationWorkbench\Livewire\ScanStatus;
use Gunreip\TranslationWorkbench\Livewire\SourceReplacementTable;
use Gunreip\TranslationWorkbench\Livewire\TabCounters;
use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbench;
use Gunreip\TranslationWorkbench\Support\WorkbenchTestEnvironment;
use Gunreip\TranslationWorkbench\Support\WorkbenchUserSummary;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Js;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

function translationWorkbenchFixture(): array
{
    $userSummary = Mockery::mock(WorkbenchUserSummary::class);
    $userSummary->shouldReceive('find')->andReturn(null)->byDefault();
    app()->instance(WorkbenchUserSummary::class, $userSummary);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize');
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $locales = Mockery::mock(TranslationWorkbenchEditorLocales::class);
    $locales->shouldReceive('resolve')->andReturn(['source' => 'en', 'active' => 'de', 'sub' => ['de-AT']]);
    app()->instance(TranslationWorkbenchEditorLocales::class, $locales);
    $publisher = Mockery::mock(GenerationPublisher::class);
    $publisher->shouldReceive('recent')->andReturn([]);
    app()->instance(GenerationPublisher::class, $publisher);
    $sourceWriter = Mockery::mock(SourceReplacementWriter::class);
    $sourceWriter->shouldReceive('recent')->andReturn([]);
    app()->instance(SourceReplacementWriter::class, $sourceWriter);
    $editor = Mockery::mock(GenerationEditor::class);
    $editor->shouldReceive('shortTrackCandidates')->andReturn(new LengthAwarePaginator([], 0, 25))->byDefault();
    $editor->shouldReceive('shortTrackFindingSelection')->with(11, [])->andReturn([])->byDefault();
    $editor->shouldReceive('sharedSummaries')->andReturn([])->byDefault();
    $editor->shouldReceive('sharedAssignmentReason')->andReturn(null)->byDefault();
    $editor->shouldReceive('workflowStates')->andReturn([])->byDefault();
    $editor->shouldReceive('reasonLocales')->andReturn([])->byDefault();
    $editor->shouldReceive('changeReasons')->andReturn(['Previously saved change reason'])->byDefault();
    $editor->shouldReceive('workflowReasons')->andReturn([])->byDefault();
    $editor->shouldReceive('savedLanguageVariants')->andReturn([])->byDefault();
    $editor->shouldReceive('translationFiles')->andReturn([])->byDefault();
    $editor->shouldReceive('assignmentReasons')->andReturn(['Previously saved reason'])->byDefault();
    $editor->shouldReceive('recentScans')->andReturn([])->byDefault();
    $editor->shouldReceive('recentWork')->andReturn([])->byDefault();
    $editor->shouldReceive('workTasks')->andReturn(new LengthAwarePaginator([], 0, 25))->byDefault();
    $editor->shouldReceive('inProgressFindingIds')->andReturn([])->byDefault();
    $editor->shouldReceive('scanCategoryCounts')->andReturn([])->byDefault();
    $editor->shouldReceive('scanRequirementSummary')->andReturn(['required' => false, 'findings' => 0, 'files' => 0, 'examples' => []])->byDefault();
    $editor->shouldReceive('scanUsageReasons')->andReturn([])->byDefault();
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([], 0, 25))->byDefault();
    $editor->shouldReceive('totals')->andReturn(['database' => 'fixture', 'active' => 1, 'archived' => 0, 'keys' => 1, 'revisions' => 0]);
    $editor->shouldReceive('keys')->andReturn([['key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save']]);
    app()->instance(GenerationEditor::class, $editor);
    $row = ['id' => 11, 'path' => 'example.blade.php', 'source_line' => 2, 'source_column' => 3, 'raw_expression' => "__('<script>test</script>')", 'status' => 'active', 'predecessor_id' => null, 'key_id' => 8, 'link_id' => 4, 'full_name' => 'ui.button.save', 'raw_source_code_literal' => 'ui.button.save', 'raw_literal' => null, 'suggested_literal' => 'Save', 'suggested_key' => 'fixture.original.save'];
    $context = ['finding' => $row, 'revision' => null, 'published' => [['value' => '0', 'path' => 'lang/en/ui.php', 'current' => true]], 'usages' => [], 'usageCount' => 1, 'successor' => null, 'history' => null];

    return [$editor, $context];
}

it('preserves finding dialogs only for an acknowledged single page or search update', function () {
    translationWorkbenchFixture();
    $component = Livewire::test(TranslationWorkbench::class);
    $component->assertSeeHtml('data-workbench-dialogs="render"')->assertSeeHtml('generation-finding-editor');
    $metadata = ['preserveWorkbenchDialogs' => 'v1'];
    $page = ['method' => 'gotoPage', 'params' => [2, 'findingsPage'], 'path' => '', 'metadata' => $metadata];
    $search = ['method' => '$commit', 'params' => [], 'path' => '', 'metadata' => $metadata];

    $component->update([$page])->assertSet('paginators.findingsPage', 2);
    expect($component->effects['html'])->toContain('data-workbench-dialogs="keep"')->not->toContain('<ui-modal ');
    $component->update([$search], ['search' => 'Save'])->assertSet('search', 'Save')->assertSet('paginators.findingsPage', 1);
    expect($component->effects['html'])->toContain('data-workbench-dialogs="keep"')->not->toContain('<ui-modal ');

    foreach ([
        [[$page], ['search' => 'Other']],
        [[$page, $page], []],
        [[$search], ['search' => 'Save', 'findingId' => '11']],
        [[array_replace($page, ['params' => [2, 'linkedFindingsPage']])], []],
        [[array_replace($search, ['metadata' => ['preserveWorkbenchDialogs' => 'v0']])], ['search' => 'Next']],
        [[array_diff_key($page, ['metadata' => true])], []],
    ] as [$calls, $updates]) {
        $component->update($calls, $updates);
        expect($component->effects['html'])->toContain('data-workbench-dialogs="render"', 'generation-finding-editor');
    }
});

it('preserves closed dialogs only for acknowledged pure switches between findings and completed', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceReplacementPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('latestWorkingEventId')->andReturn(42);
    $component = Livewire::test(TranslationWorkbench::class);
    $commit = ['method' => '$commit', 'params' => [], 'path' => '', 'metadata' => ['preserveWorkbenchDialogs' => 'v1']];

    foreach (['completed', 'findings'] as $tab) {
        $component->update([$commit], ['tab' => $tab])->assertSet('tab', $tab);
        expect($component->effects['html'])->toContain('data-workbench-dialogs="keep"')->not->toContain('<ui-modal ');
    }

    $component->update([$commit], ['tab' => 'completed', 'search' => 'Save']);
    expect($component->effects['html'])->toContain('data-workbench-dialogs="render"', 'generation-finding-editor');
    $component->set('tab', 'findings');
    expect($component->effects['html'])->toContain('data-workbench-dialogs="render"', 'generation-finding-editor');
});

it('preserves dialogs only on a pure acknowledged return from translation files to findings', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('translationFileInventory')->andReturn([]);
    $component = Livewire::test(TranslationWorkbench::class);
    $commit = ['method' => '$commit', 'params' => [], 'path' => '', 'metadata' => ['preserveWorkbenchDialogs' => 'v1']];

    $component->update([$commit], ['tab' => 'translation-files']);
    expect($component->effects['html'])->toContain('data-workbench-dialogs="render"', 'generation-finding-editor');
    $component->update([$commit], ['tab' => 'findings'])->assertSet('tab', 'findings');
    expect($component->effects['html'])->toContain('data-workbench-dialogs="keep"')->not->toContain('<ui-modal ');

    foreach ([
        [[array_replace($commit, ['metadata' => []])], []],
        [[$commit], ['search' => 'Save']],
        [[$commit, ['method' => 'gotoPage', 'params' => [2, 'findingsPage'], 'path' => '']], []],
    ] as [$calls, $updates]) {
        $component->set('tab', 'translation-files')->update($calls, ['tab' => 'findings'] + $updates);
        expect($component->effects['html'])->toContain('data-workbench-dialogs="render"', 'generation-finding-editor');
    }
});

it('allows only an empty commit from the completed table belonging to this workbench', function () {
    $workbench = new TranslationWorkbench;
    $workbench->setId('workbench');
    $workbench->tab = 'findings';
    $rootFor = fn (string $tab) => ['snapshot' => json_encode([
        'data' => ['tab' => $tab],
        'memo' => ['id' => 'workbench', 'children' => [['div', 'table']]],
    ])];
    $root = $rootFor('completed');
    $snapshot = fn (string $id, string $name) => json_encode(['memo' => compact('id', 'name')]);
    $commit = ['method' => '$commit', 'params' => [], 'metadata' => []];
    $table = [
        'snapshot' => $snapshot('table', 'translation-workbench.source-replacement-table'),
        'updates' => [],
        'calls' => [$commit],
    ];
    $check = new ReflectionMethod($workbench, 'isIsolatedFindingTabSwitch');
    expect($check->invoke($workbench, [$root, $table]))->toBeTrue();
    foreach ([
        ['snapshot' => $snapshot('other', 'translation-workbench.source-replacement-table')],
        ['snapshot' => $snapshot('table', 'other')],
        ['updates' => ['search' => 'Save']],
        ['calls' => [$commit, $commit]],
        ['calls' => [['method' => 'open']]],
        ['calls' => [['params' => [1]] + $commit]],
        ['calls' => [['metadata' => ['extra' => true]] + $commit]],
    ] as $change) {
        expect($check->invoke($workbench, [$root, $change + $table]))->toBeFalse();
    }
    expect($check->invoke($workbench, [$root, $table, $table]))->toBeFalse();

    expect($check->invoke($workbench, [$rootFor('translation-files'), $table]))->toBeFalse();
    expect($check->invoke($workbench, [$rootFor('translations')]))->toBeFalse();
});

it('keeps rendering an open editor even with a dialog preservation hint', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11, true);
    $component->update([[
        'method' => '$commit', 'params' => [], 'path' => '', 'metadata' => ['preserveWorkbenchDialogs' => 'v1'],
    ]], ['search' => 'Save'])->assertSet('editorOpen', true);
    expect($component->effects['html'])->toContain('data-workbench-dialogs="render"', 'generation-finding-editor', 'ui.button.save');
});

it('marks the finding editor and workflow status headings for initial focus outside the tab order', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('workflowOverview')->with(11, 'de')->andReturn(['finding' => $context['finding'], 'steps' => []]);

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->call('openWorkflowStatus', 11);
    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

    foreach (['generation-finding-editor', 'workbench-workflow-status'] as $name) {
        $heading = $document->querySelector('dialog[data-modal="'.$name.'"] [data-flux-heading]');
        expect($heading->hasAttribute('autofocus'))->toBeTrue()
            ->and($heading->getAttribute('tabindex'))->toBe('-1');
    }
});

it('renders only the editor for a direct findings table click', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('page')->once()->andReturn(new LengthAwarePaginator([$context['finding']], 1, 25));
    $editor->shouldReceive('workflowStates')->once()->with([11])->andReturn([]);
    $editor->shouldReceive('inspectForEditor')->twice()->with(11, 'de')->andReturn($context);

    $component = Livewire::test(TranslationWorkbench::class);
    expect(substr_count($component->html(), 'wire:click="open(11, true)"'))->toBe(1);

    $component->call('open', 11, true)->assertSet('editorOpen', true);

    expect($component->effects)->not->toHaveKey('html')
        ->and($component->effects['islandFragments'])->toHaveCount(1)
        ->and($component->effects['islandFragments'][0])->toContain('generation-finding-editor', 'ui.button.save');

    $component->update([['method' => 'open', 'params' => [11, true], 'path' => '']], ['editorOpen' => false])
        ->assertSet('editorOpen', true);
    expect($component->effects)->not->toHaveKey('html')->toHaveKey('islandFragments');
});

it('refreshes the list when a table click shares a request with another change', function (bool $changeFilter) {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->once()->with(11, 'de')->andReturn($context);
    $calls = [['method' => 'open', 'params' => [11, true], 'path' => '']];
    if (! $changeFilter) {
        $calls[] = ['method' => 'setPage', 'params' => [2, 'findingsPage'], 'path' => ''];
    }
    $component = Livewire::test(TranslationWorkbench::class)
        ->update($calls, $changeFilter ? ['findingId' => '42'] : [])
        ->assertSet('editorOpen', true)->assertSet('selected', 11)
        ->assertSeeHtml('generation-finding-editor');
    expect($component->effects)->toHaveKey('html')->not->toHaveKey('islandFragments');
    $component->assertSet($changeFilter ? 'findingId' : 'paginators.findingsPage', $changeFilter ? '42' : 2);
})->with([true, false]);

it('offers short track only for an open finding', function (bool $alreadyAssigned) {
    [$editor, $context] = translationWorkbenchFixture();
    if (! $alreadyAssigned) {
        $context['finding'] = array_replace($context['finding'], ['key_id' => null, 'link_id' => null, 'raw_literal' => 'Save']);
        $editor->shouldReceive('shortTrackFindingIsOpen')->once()->with(11)->andReturnTrue();
    } else {
        $editor->shouldNotReceive('shortTrackFindingIsOpen');
    }
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11);
    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)
        ->querySelector('dialog[data-modal="generation-finding-editor"]');
    expect($dialog->querySelectorAll('button[wire\\:click="openWorkflowStatus(11)"]')->length)->toBe(1)
        ->and($dialog->querySelectorAll('button[wire\\:click="openShortTrack"]')->length)->toBe($alreadyAssigned ? 0 : 1);

    if ($alreadyAssigned) {
        $component->assertDontSeeHtml('wire:click="openShortTrack"')->call('openShortTrack')->assertForbidden();
    } else {
        $component->assertSeeHtml('wire:click="openShortTrack"')->call('openShortTrack')->assertSet('shortTrackOpen', true);
    }
})->with([false, true]);

it('appends the suggested segment to the selected short track prefix', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding'] = array_replace($context['finding'], [
        'key_id' => null, 'link_id' => null, 'raw_literal' => 'Store',
        'suggested_key' => 'fixture.original.store_2',
    ]);
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('shortTrackFindingIsOpen')->once()->with(11)->andReturnTrue();
    $editor->shouldReceive('shortTrackPreview')->once()->with(11, null, 'ui.button.store', 'de')
        ->andReturn(['source' => 'Store', 'target' => null, 'otherFindings' => 0]);
    $editor->shouldReceive('shortTrackPreview')->once()->with(11, null, 'ui.button.other', 'de')
        ->andReturn(['source' => 'Store', 'target' => 'Ablegen', 'otherFindings' => 0]);
    $editor->shouldReceive('shortTrackPreview')->once()->with(11, null, 'ui.button.created', 'de')
        ->andReturn(['source' => 'Store', 'target' => null, 'otherFindings' => 0]);
    $editor->shouldNotReceive('saveShortTrack');

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->call('openShortTrack');
    $noticeId = 'short-track:'.$component->instance()->getId().':prefix';
    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"]');
    expect($dialog->querySelectorAll('button[type="button"][wire\\:click="closeShortTrack"]')->length)->toBe(1)
        ->and($dialog->querySelector('ui-select[data-direct-assignment-pattern]'))->not->toBeNull()
        ->and(trim($dialog->querySelector('ui-option-create')->textContent))->toBe('Create a translation key');

    $copy = $dialog->querySelectorAll('button[wire\\:click="appendShortTrackSuggestedSegment"]');
    expect($copy)->toHaveCount(1)
        ->and($copy[0]->getAttribute('type'))->toBe('button')
        ->and($copy[0]->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($copy[0]->getAttribute('wire:target'))->toBe('appendShortTrackSuggestedSegment');

    $component
        ->assertSee('Select or create a translation key to see the assignment reason.')
        ->call('appendShortTrackSuggestedSegment')
        ->assertSet('assignmentKey', '')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger'
            && $params['duration'] === 0 && $params['dataset']['replaceNoticeId'] === $noticeId)
        ->set('assignmentKey', 'ui.')
        ->assertNotDispatched('buergerfrs:remove-notice', id: $noticeId)
        ->set('assignmentKey', 'ui.button.')
        ->assertHasNoErrors('shortTrackPrefix')
        ->assertDispatched('buergerfrs:remove-notice', id: $noticeId)
        ->assertSee('Choose a configured first key segment')
        ->assertDontSee('Initial creating of translation key. (Short track)')
        ->call('appendShortTrackSuggestedSegment')
        ->assertSet('assignmentKey', 'ui.button.store')
        ->assertSee('Initial creating of translation key. (Short track)')
        ->assertHasNoErrors()
        ->call('appendShortTrackSuggestedSegment')
        ->assertSet('assignmentKey', 'ui.button.store')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['noticeId'] === $noticeId)
        ->assertSet('shortTrackPlan.selection.name', 'ui.button.store')
        ->set('shortTrackValue', 'Speichern')
        ->set('assignmentKey', 'ui.button.other')
        ->assertSet('translationKeyOpen', false)
        ->assertSet('shortTrackPlan.selection.name', 'ui.button.other')
        ->assertSet('shortTrackValue', 'Ablegen')
        ->assertDispatched('buergerfrs:remove-notice', id: $noticeId)
        ->call('openTranslationKey', 'ui.button.')
        ->assertSet('translationKeyOpen', true)
        ->assertSet('newTranslationKey', 'ui.button.')
        ->set('newTranslationKey', 'ui.button.created')
        ->call('createTranslationKey')
        ->assertSet('translationKeyOpen', false)
        ->assertSet('shortTrackOpen', true)
        ->assertSet('shortTrackPlan.selection.name', 'ui.button.created')
        ->call('closeShortTrack')
        ->assertDispatched('buergerfrs:remove-notice', id: $noticeId);
});

it('records the short track assignment reason automatically and reports errors by toast', function (string $keyName, ?int $key, string $reason, ?string $existingTarget) {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding'] = array_replace($context['finding'], ['key_id' => null, 'link_id' => null, 'raw_literal' => 'Save']);
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('shortTrackFindingIsOpen')->once()->with(11)->andReturnTrue();
    $candidate = ['id' => 12, 'path' => 'matching.blade.php', 'source_line' => 4, 'source_column' => 2];
    $candidateRows = array_map(fn (int $id) => array_replace($candidate, ['id' => $id, 'raw_expression' => "__('Save')"]), range(12, 14));
    $candidateIds = array_map('strval', array_column($candidateRows, 'id'));
    $editor->shouldReceive('shortTrackCandidates')->with(11, 1)
        ->andReturn(new LengthAwarePaginator(array_slice($candidateRows, 0, 2), 3, 2, 1, ['pageName' => 'shortTrackCandidatesPage']));
    $editor->shouldReceive('shortTrackCandidates')->with(11, 2)
        ->andReturn(new LengthAwarePaginator(array_slice($candidateRows, 2), 3, 2, 2, ['pageName' => 'shortTrackCandidatesPage']));
    $editor->shouldReceive('shortTrackCandidateIds')->with(11)->andReturn($candidateIds);
    $editor->shouldReceive('shortTrackFindingSelection')->twice()->with(11, ['12'])->andReturn([$candidate]);
    $editor->shouldReceive('shortTrackPreview')->twice()->with(11, $key, $keyName, 'de')
        ->andReturn(['source' => 'Save', 'target' => $existingTarget, 'otherFindings' => $key === null ? 0 : 1]);
    if ($key !== null) {
        $editor->shouldReceive('linkedFindings')->with($key, 1, 25, 'shortTrackLinkedPage', true)
            ->andReturn(new LengthAwarePaginator([['id' => 17, 'path' => 'linked.blade.php', 'source_line' => 5]], 1, 25));
    }

    $translationReason = 'Add an initial translation. (Short track)';
    $additionalReason = 'Initial assigning of shared / ui translations translation key for shared / ui candidates.';
    $reasonHint = 'The reason will appear once a target translation has been entered.';
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->call('openShortTrack')
        ->assertSee($reasonHint)
        ->assertDontSee($translationReason)
        ->call('reviewShortTrack')
        ->assertHasErrors('shortTrack')
        ->assertHasNoErrors('assignmentReason')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger'
            && str_contains($params['slots']['text'], 'valid translation key'));
    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"]');
    expect($dialog->querySelector('[wire\:model\.live="assignmentReason"]'))->toBeNull()
        ->and($dialog->querySelector('[data-flux-error]'))->toBeNull();
    $form = $dialog->querySelector('form[wire\:submit="reviewShortTrack"]');
    expect($form->querySelectorAll('button[type="submit"]'))->toHaveCount(1)
        ->and($form->querySelector('button[type="submit"]')->hasAttribute('disabled'))->toBeTrue()
        ->and($form->querySelector('textarea[wire\:model\.live\.debounce\.400ms="shortTrackValue"]')->hasAttribute('disabled'))->toBeTrue()
        ->and(trim($dialog->querySelector('dl[role="status"] dd:nth-of-type(1)')->textContent))->toBe('No valid translation key selected.')
        ->and(trim($dialog->querySelector('dl[role="status"] dd:nth-of-type(2)')->textContent))->toBe('Select or create a translation key to see the assignment reason.');

    $component->set('assignmentKey', $keyName);
    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"]');
    expect(trim($dialog->querySelector('dl[role="status"] dd:nth-of-type(1)')->textContent))->toBe($keyName)
        ->and(trim($dialog->querySelector('dl[role="status"] dd:nth-of-type(2)')->textContent))->toBe($reason);
    $component
        ->set('assignmentKey', '')
        ->assertDontSee($reason)
        ->assertSet('shortTrackValue', '')
        ->set('assignmentKey', $keyName)
        ->assertSet('shortTrackPlan.selection.reason', $reason)
        ->assertSet('shortTrackPlan.selection.reason_locale', 'en')
        ->assertSet('shortTrackValue', $existingTarget ?? ($key === null ? 'Save' : ''));
    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"]');
    $candidateTable = $dialog->querySelector('table');
    $pathCell = $candidateTable->querySelector('tbody tr td:nth-of-type(3)');
    expect(trim($candidateTable->querySelector('thead th:nth-of-type(2)')->textContent))->toBe('Captured source expression')
        ->and($candidateTable->querySelector('tbody tr td:nth-of-type(2)')->textContent)->toContain("__('Save')")
        ->and($pathCell->querySelector('a')->getAttribute('href'))->toEndWith('/matching.blade.php:4:2')
        ->and(trim($pathCell->querySelector('a')->textContent))->toBe('')
        ->and(trim($candidateTable->querySelector('thead th:nth-of-type(4)')->textContent))->toBe('(3)');

    $component->set('shortTrackFindingIds', ['12']);
    $partialSelection = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"] table thead ui-checkbox');
    expect($partialSelection->getAttribute('data-mixed'))->toBe('true');
    $component->call('toggleAllShortTrackCandidates')
        ->assertSet('shortTrackFindingIds', $candidateIds)
        ->call('setPage', 2, 'shortTrackCandidatesPage')
        ->assertSet('shortTrackFindingIds', $candidateIds);
    $pageTwo = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"] table');
    expect($pageTwo->querySelector('tbody tr td')->textContent)->toContain('#14')
        ->and($pageTwo->querySelector('thead ui-checkbox')->hasAttribute('checked'))->toBeTrue();
    $component->call('toggleAllShortTrackCandidates')->assertSet('shortTrackFindingIds', []);

    $target = $dialog->querySelector('textarea[data-flux-textarea]');
    $translation = $target->closest('[data-flux-callout]');
    expect(trim($translation->querySelector('[data-slot="heading"]')->textContent))->toBe('Translation')
        ->and($translation->querySelector('dd .whitespace-pre-wrap')->textContent)->toBe('Save')
        ->and($translation->querySelector('dt [data-flux-flag]')->getAttribute('data-country'))->toBe('GB')
        ->and($translation->querySelector('[data-flux-label] [data-flux-flag]')->getAttribute('data-country'))->toBe('DE')
        ->and($target->getAttribute('lang'))->toBe('de')
        ->and($target->hasAttribute('data-prefilled'))->toBe($key === null)
        ->and($target->hasAttribute('disabled'))->toBeFalse()
        ->and($target->hasAttribute('readonly'))->toBe($key !== null);
    if ($key !== null) {
        expect(trim($target->textContent))->toBe($existingTarget ?? '');
        $component->assertSee('Findings already linked to this key')->assertSee('linked.blade.php:5');
    }

    expect($translation->querySelector('dl.items-baseline dd .whitespace-pre-wrap')->textContent)->toBe('Save')
        ->and($translation->textContent)->toContain($key === null ? $reasonHint : ($existingTarget === null ? 'Add the missing translation in the regular workflow.' : 'The existing translation will be reused.'))
        ->and($dialog->querySelector('[wire\:model\.live="reason"]'))->toBeNull()
        ->and($dialog->querySelector('[data-flux-error]'))->toBeNull()
        ->and($dialog->querySelector('form[wire\:submit="reviewShortTrack"] button[type="submit"]')->hasAttribute('disabled'))->toBeFalse();

    $editor->shouldReceive('saveShortTrack')->once()
        ->withArgs(fn ($operation, $finding, $selection, $locale, $preview, $value, $actor, $changeReason, $reasonLocale, $additionalFindings) => $finding === 11 && $selection['reason'] === $reason && $additionalFindings === [$candidate]
            && $value === ($key === null ? 'Jetzt speichern' : null)
            && $changeReason === ($key === null ? $translationReason : null)
            && $reasonLocale === ($key === null ? 'en' : null))
        ->andThrow(new RuntimeException('The key assignment changed.'));

    if ($key === null) {
        $component->set('shortTrackValue', '0')
            ->assertSee($translationReason)
            ->assertDontSee($reasonHint)
            ->set('shortTrackValue', '')
            ->assertSee($reasonHint)
            ->assertDontSee($translationReason);
    }

    $component->set('shortTrackValue', 'Jetzt speichern')
        ->set('shortTrackFindingIds', ['12'])
        ->assertSee($additionalReason)
        ->call('reviewShortTrack')
        ->assertSee('Reason for additional findings')
        ->assertSee($additionalReason)
        ->assertSet('shortTrackConfirmation.reason', $key === null ? $translationReason : null)
        ->assertSet('shortTrackConfirmation.additionalFindings', [$candidate])
        ->assertDontSeeHtml('wire:click="closeShortTrack"');

    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    expect($document->querySelectorAll('button[type="button"][wire\\:click="backShortTrack"]')->length)->toBe(1);

    $component->call('backShortTrack')
        ->assertDontSeeHtml('wire:click="backShortTrack"')
        ->assertSeeHtml('wire:click="closeShortTrack"')
        ->assertSet('shortTrackFindingIds', ['12'])
        ->assertSet('shortTrackPlan.selection.name', $keyName)
        ->call('reviewShortTrack')
        ->assertSee('Findings to link')
        ->assertSee('matching.blade.php:4:2')
        ->assertSee($keyName)
        ->assertSee($reason);
    if ($key === null) {
        $component->assertSee('Jetzt speichern')->assertSee($translationReason);
    } else {
        $component->assertDontSee('Jetzt speichern')->assertDontSee($translationReason)
            ->assertSee($existingTarget ?? 'Missing translation');
    }

    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"]');
    expect($dialog->querySelectorAll('form[wire\:submit="saveShortTrack"] button[type="submit"]'))->toHaveCount(1);

    $component->call('saveShortTrack')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger'
            && $params['slots']['text'] === 'The key assignment changed.');
    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-short-track"]');
    expect($dialog->textContent)->not->toContain('The key assignment changed.');
})->with([
    ['ui.button.short_track', null, 'Initial creating of translation key. (Short track)', null],
    ['ui.button.save', 8, 'Initial assignment of translation key. (Short track)', 'Speichern'],
    ['ui.button.save', 8, 'Initial assignment of translation key. (Short track)', null],
]);

it('renders and filters the workbench without calculating its tab counts', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldNotReceive('tabCounts');

    Livewire::test(TranslationWorkbench::class)
        ->assertSeeHtml('data-workbench-tab-counters')
        ->assertSeeHtml('wire:key="tab-count-translation-files-default"')
        ->assertSeeHtml('wire:key="tab-count-translation-files-amber"')
        ->assertSeeHtml('wire:key="tab-count-translation-files-red"')
        ->assertSeeHtml('data-highlight-counter="translation-files"')
        ->assertDontSeeHtml('tabCount(@js(')
        ->assertDontSeeHtml('tabCountsReady(@js(')
        ->set('search', 'Save')
        ->set('tab', 'in-progress')
        ->assertSetStrict('workOnlyMine', '1')
        ->assertSeeHtml('wire:model.live="workOnlyMine"')
        ->set('workOnlyMine', '0')
        ->assertSetStrict('workOnlyMine', '0')
        ->assertHasNoErrors();
});

it('refreshes tab counts in a separate request using the chosen work scope', function (?int $actor) {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $counts = ['in-progress' => 3, 'source-issues' => 0, 'translation-files' => 2, 'translation-files-warning' => 2, 'translation-files-discrepancy' => 1];
    $editor->shouldReceive('tabCounts')->once()->with('de', $actor, '')->andReturn($counts);

    $component = Livewire::test(TabCounters::class, ['target' => 'de', 'onlyMine' => $actor !== null, 'testToken' => ''])
        ->assertSeeHtml('wire:init="refreshCounts"');
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $snapshot = json_decode($dom->querySelector('[data-workbench-tab-counters]')->getAttribute('wire:snapshot'), true, flags: JSON_THROW_ON_ERROR);
    expect($snapshot['memo']['isolate'])->toBeTrue();

    $component->call('refreshCounts')
        ->assertDispatched('workbench-tab-counts-updated', counts: $counts, onlyMine: $actor !== null, testToken: '');
})->with([[7], [null]]);

it('counts allowed project language files and flags files requiring attention', function () {
    config(['translation-workbench.allowed_first_translation_key_segments' => ['ui']]);
    $filesystem = new Filesystem;
    $root = sys_get_temp_dir().'/tw-language-files-'.Str::uuid();
    $inventory = new TranslationFileInventory;

    try {
        $filesystem->ensureDirectoryExists($root.'/de');
        $filesystem->ensureDirectoryExists($root.'/en');
        $filesystem->put($root.'/de/ui.php', "<?php return ['save' => 'Speichern'];");
        $filesystem->put($root.'/en/ui.php', "<?php return ['save' => 'Save'];");
        expect($inventory->statusCounts($root))->toBe(['allowed' => 2, 'warning' => 0, 'discrepancy' => 0]);

        $filesystem->put($root.'/de/legacy.php', "<?php return ['save' => 'Speichern'];");
        $filesystem->put($root.'/en/ui.php', '<?php return ');
        $filesystem->put($root.'/de.json', '{"Save":"Speichern"}');
        expect($inventory->statusCounts($root))->toBe(['allowed' => 1, 'warning' => 3, 'discrepancy' => 0]);
    } finally {
        $filesystem->deleteDirectory($root);
    }
});

it('shows the publication issue beside the currently assigned key', function () {
    [$editor, $context] = translationWorkbenchFixture();
    config(['translation-workbench.allowed_first_translation_key_segments' => ['ui']]);
    $context['finding']['full_name'] = 'packages.example.save';
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSee('First key segment “packages” is not allowed')->assertSee('Allowed translation groups: ui.')
        ->set('assignmentKey', 'ui.button.save')->assertSee('First key segment “packages” is not allowed');
});

it('opens the new editor and saves a draft without publishing or conflating evidence and revisions', function () {
    [$editor,$context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturnUsing(function () use (&$context) {
        return $context;
    });
    $editor->shouldReceive('saveDrafts')->once()->with(11, 8, 4, ['en' => ['value' => 'Save', 'revision' => null], 'de' => ['value' => '0', 'revision' => null]], 7, 'Explicit draft')->andReturnUsing(function () use (&$context) {
        $context['revision'] = ['id' => 19, 'value' => '0'];

        return ['revision' => 19];
    });
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $component = Livewire::test(TranslationWorkbench::class)->set('overviewOpen', true)->assertSee('current_generation_v2')
        ->call('open', 11)->assertSet('editorOpen', true)->assertSet('value', '')->assertDontSeeHtml('<script>test</script>');
    $revisionBadge = function (string $label) use ($component) {
        $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
        foreach ($dom->querySelectorAll('dialog[data-modal="generation-finding-editor"] [data-flux-badge]') as $badge) {
            if (trim($badge->textContent) === $label) {
                return $badge;
            }
        }

        return null;
    };
    expect(substr_count($component->html(), 'wire:click="saveDraft"'))->toBe(1);
    $unsaved = $revisionBadge(__('No saved revision'));
    expect($unsaved?->getAttribute('class'))->toContain('bg-zinc-400/15')
        ->and($unsaved?->querySelector('path[d="m2 2 20 20"]'))->not->toBeNull();

    $component->call('copyPublished')->assertSet('value', '0')->set('reason', 'Explicit draft')->call('saveDraft')
        ->assertHasNoErrors()->assertSet('context.revision.id', 19)
        ->assertDispatched('workbench-tab-counts-invalidated')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['heading'] === 'Translation drafts saved'
            && str_contains($params['slots']['text'], 'Key record #8 · Languages: en, de'));
    $saved = $revisionBadge(__('Saved revision #:id', ['id' => 19]));
    expect($saved?->getAttribute('class'))->toContain('bg-green-400/20')
        ->and($saved?->querySelector('path[d="m16 19 2 2 4-4"]'))->not->toBeNull();
});

it('requires a confirmed valid assignment context and displays a stale assignment error', function () {
    [$editor,$context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('assign')->once()->with(11, 8, 4, 7, 'Reviewed assignment', null)->andThrow(new RuntimeException('The key assignment changed.'));
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('assignmentReason', 'Reviewed assignment')->call('confirmAssignment')->assertSet('confirmOpen', true);
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $overlay = $dom->querySelector('dialog[data-modal="generation-assignment-confirmation"] > [data-workbench-modal-loading]');
    expect($overlay->getAttribute('wire:target'))->toBe('assign')
        ->and(json_decode($overlay->getAttribute('data-loading-labels'), true))->toBe(['assign' => __('Saving translation key assignment …')])
        ->and($overlay->querySelector('[x-text="loadingText"]'))->not->toBeNull();
    $component->call('assign')->assertHasErrors('assignment')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger' && $params['slots']['text'] === 'The key assignment changed.')
        ->assertNotDispatched('toast-show', fn ($event, $params) => ($params['dataset']['variant'] ?? '') === 'success');
});

it('denies the editor to users without editing permission', function () {
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->andThrow(new AuthorizationException);
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    Livewire::test(TranslationWorkbench::class)->assertForbidden();
});

it('routes the normal workbench to the new generation editor', function () {
    $route = app('router')->getRoutes()->getByName('admin.translation-workbench');
    expect($route->getActionName())->toBe(TranslationWorkbench::class);
});

function generationReviewFixture(): array
{
    [$editor, $context] = translationWorkbenchFixture();
    $context['revision'] = ['id' => 19, 'value' => '0'];
    $context['review'] = ['fingerprint' => str_repeat('a', 64), 'approved' => false, 'latest' => null, 'context' => ['usages' => [['finding' => 11, 'link' => 4]]]];
    $user = new User;
    $user->id = 7;
    auth()->setUser($user);

    return [$editor, $context];
}

it('enables one review decision button only with selected languages', function (bool $approve) {
    [$editor, $context] = generationReviewFixture();
    $context['review']['approved'] = ! $approve;
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->call('confirmReview', $approve)->assertSet('reviewOpen', true);

    foreach ([[], ['de']] as $locales) {
        $component->set('reviewLocales', $locales);
        $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('dialog[data-modal="generation-revision-confirmation"] button[wire\\:click="review"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect(trim($button->textContent))->toBe(__('Confirm decision'))
            ->and($button->hasAttribute('disabled'))->toBe($locales === [])
            ->and($button->parentElement->hasAttribute('tabindex'))->toBeFalse()
            ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
            ->and($button->getAttribute('wire:target'))->toBe('review');
    }
})->with(['approval' => true, 'revocation' => false]);

it('confirms the saved revision through its own modal and records an approval', function () {
    [$editor, $context] = generationReviewFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('review')->once()->with(19, str_repeat('a', 64), true, 7, 'Checked English wording')->andReturn(['review' => 1]);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11);
    expect(substr_count($component->html(), 'wire:click="confirmReview(true)"'))->toBe(1)
        ->and(substr_count($component->html(), 'wire:click="confirmReview(false)"'))->toBe(0);

    $component->call('confirmReview', true)
        ->assertSet('reviewOpen', true)->assertSee('Confirm revision approval')->assertSee('Active linked findings')
        ->set('reviewReason', 'Checked English wording')->call('review')->assertHasNoErrors()
        ->assertSet('reviewOpen', false)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['heading'] === 'Revisions approved'
            && $params['slots']['text'] === 'Key record #8 · Revision IDs: #19');
});

it('blocks unsaved values and missing review confirmation', function () {
    [$editor, $context] = generationReviewFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('review');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)->set('value', 'Unsaved')
        ->call('confirmReview', true)->assertHasErrors('review')->assertSet('reviewOpen', false)
        ->set('reviewReason', 'No confirmation')->call('review')->assertHasErrors('review');
});

it('keeps a stale confirmation open with an error and permits explicit revocation', function () {
    [$editor, $context] = generationReviewFixture();
    $context['review']['approved'] = true;
    $context['review']['latest'] = ['decision' => 'approved', 'actor_id' => 7, 'occurred_at' => '2026-10-21', 'reason' => 'Initial review'];
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('review')->once()->with(19, str_repeat('a', 64), false, 7, 'Recheck this value')->andThrow(new RuntimeException('Review context changed'));
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11);
    expect(substr_count($component->html(), 'wire:click="confirmReview(true)"'))->toBe(1)
        ->and(substr_count($component->html(), 'wire:click="confirmReview(false)"'))->toBe(1);

    $component->assertSee('Revoke approval')->call('confirmReview', false)
        ->set('reviewReason', 'Recheck this value')->call('review')->assertHasErrors('review')->assertSet('reviewOpen', true)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger' && $params['slots']['text'] === 'Review context changed');
});

function generationPublicationFixture(): array
{
    [$editor, $context] = generationReviewFixture();
    $context['review']['approved'] = true;
    $publisher = app(GenerationPublisher::class);
    $plan = ['run' => '11111111-1111-4111-8111-111111111111', 'fingerprint' => str_repeat('b', 64), 'state' => 'prepared', 'actor' => 7, 'reason' => 'Publish reviewed English', 'error' => null,
        'changes' => [['path' => 'en/ui.php', 'key_id' => $context['finding']['key_id'], 'key' => 'ui.button.save', 'locale' => 'en', 'revision' => 19, 'before' => 'Old', 'after' => '0']],
        'files' => ['en/ui.php' => ['before' => 'old', 'after' => 'new', 'current' => 'old']]];
    $editor->shouldReceive('inspectForEditor')->andReturn($context);

    return [$publisher, $plan];
}

it('offers one publication language picker for an active finding with an approved revision', function () {
    generationPublicationFixture();
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11);

    expect(substr_count($component->html(), 'wire:click="openPublicationSelection"'))->toBe(1);
    $component->update([findingEditorIslandCall('openPublicationSelection')])->assertHasNoErrors()
        ->assertSet('publicationSelectionOpen', true)->assertSet('publicationLocales', ['de']);
    assertFindingEditorDialog($component, 'workbench-publication-languages');

    foreach ([['de'], [], ['de']] as $locales) {
        $component->set('publicationLocales', $locales);
        $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('dialog[data-modal="workbench-publication-languages"] button[wire\\:click="preparePublication"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect($button->hasAttribute('disabled'))->toBe($locales === [])
            ->and($button->parentElement->hasAttribute('tabindex'))->toBeFalse()
            ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
            ->and($button->getAttribute('wire:target'))->toBe('preparePublication');
    }
});

it('offers confirmation when approved values already exist in language files', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $plan['changes'][0]['before'] = $plan['changes'][0]['after'];
    $plan['files']['en/ui.php']['before'] = 'new';
    $plan['files']['en/ui.php']['current'] = 'new';
    $publisher->shouldReceive('prepare')->once()->andReturn(['run' => $plan['run'], 'fingerprint' => $plan['fingerprint']]);
    $publisher->shouldReceive('inspect')->with($plan['run'])->andReturn($plan);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('publicationReason', 'Confirm existing translations')->call('preparePublication')
        ->assertHasNoErrors()->assertSet('publicationOpen', true)
        ->assertSee('Already present in file. Confirm to record agreement');
});

it('protects publication state against client updates', function (string $property, mixed $value) {
    translationWorkbenchFixture();
    Livewire::test('translation-workbench.entries')->set($property, $value);
})->with([
    ['publication', ['run' => 'other-run']],
    ['closure', ['fingerprint' => 'other-preview']],
    ['publicationBatch', [11]],
    ['publicationTask', ['revision' => 11]],
    ['publicationSort', 'key'],
    ['publicationDirection', 'desc'],
])->throws(CannotUpdateLockedPropertyException::class);

it('offers the reserving publication in a toast before opening it for inspection', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $publisher->shouldReceive('prepare')->once()->andThrow(
        new PublicationFileReserved($plan['run'], 'en/ui.php')
    );
    $publisher->shouldReceive('inspect')->once()->with($plan['run'])->andReturn($plan);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('publicationReason', 'Publish reviewed English')->call('preparePublication')
        ->assertHasNoErrors()->assertSet('publicationOpen', false)
        ->assertDispatched('toast-show', fn ($event, $notice) => $notice['dataset']['variant'] === 'danger' && str_contains($notice['slots']['text'], 'lang/en/ui.php')
            && $notice['action']['params']['run'] === $plan['run'])
        ->call('openPublication', $plan['run'])->assertSet('publicationOpen', true)
        ->assertSee('Review closure without further writes');
});

it('prepares a preview before explicitly writing and shows the completed receipt', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $publisher->shouldReceive('prepare')->once()->withArgs(fn ($run, $revisions, $actor, $reason, $fingerprints) => $revisions === [19] && $actor === 7 && $reason === 'Publish reviewed English' && $fingerprints === [str_repeat('a', 64)])
        ->andReturn(['run' => $plan['run'], 'fingerprint' => $plan['fingerprint']]);
    $publisher->shouldReceive('inspect')->with($plan['run'])->andReturnUsing(function () use (&$plan) {
        return $plan;
    });
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('publicationReason', 'Publish reviewed English')->call('preparePublication')
        ->assertHasNoErrors()->assertSet('publicationOpen', true)->assertSee('lang/en/ui.php')->assertSee('Confirm / resume publication');
    $dom = new DOMDocument;
    @$dom->loadHTML($component->html());
    $xpath = new DOMXPath($dom);
    $dialog = $xpath->query('//dialog[@data-modal="generation-publication-confirmation"]')->item(0);
    $overlays = $xpath->query('./div[@data-workbench-modal-loading and @*[name()="wire:loading.class.remove"]="hidden"]', $dialog);
    expect($overlays->length)->toBe(1)
        ->and($overlays->item(0)->getAttribute('wire:target'))->toBe('publish, previewClosure, closePublication, openWorkflowReason')
        ->and(json_decode($overlays->item(0)->getAttribute('data-loading-labels'), true))->toBe([
            'publish' => __('translation-workbench.modals.publishing_language_files'),
            'previewClosure' => __('Preparing publication closure preview …'),
            'closePublication' => __('Closing publication …'),
            'openWorkflowReason' => __('Loading workflow reasons …'),
        ])
        ->and($xpath->query('./div[@*[name()="x-bind:inert"]="publishing"]//button[@*[name()="wire:click"]="previewClosure"]', $dialog)->length)->toBe(1);
    $taskOverlay = $xpath->query('//dialog[@data-modal="workbench-publication-task"]/div[@data-workbench-modal-loading]')->item(0);
    expect(json_decode($taskOverlay->getAttribute('data-loading-labels'), true))->toBe([
        'preparePublicationTask' => __('Preparing publication preview …'),
        'openWorkflowReason' => __('Loading workflow reasons …'),
    ]);
    $editorPath = str_replace('%2F', '/', rawurlencode(str_replace('\\', '/', lang_path('en/ui.php'))));
    $component->assertSeeHtml('href="vscode://vscode-remote/wsl+'.rawurlencode((string) config('translation-workbench.editor.vscode_wsl_distro')).$editorPath.':1:1"');
    $publisher->shouldReceive('publish')->once()->with($plan['run'], $plan['fingerprint'])->andReturnUsing(function () use (&$plan) {
        $plan['state'] = 'complete';
        $plan['files']['en/ui.php']['current'] = 'new';

        return ['kind' => 'completed'];
    });
    $component->call('publish')->assertHasNoErrors()->assertSet('publication.state', 'complete')->assertSee('File matches the publication result.')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['heading'] === 'Publication completed');
});

it('reports a failed publication through a contextual error toast', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $publisher->shouldReceive('inspect')->with($plan['run'])->andReturn($plan);
    $publisher->shouldReceive('publish')->once()->andThrow(new RuntimeException('Language file is not writable.'));

    Livewire::test(TranslationWorkbench::class)->call('openPublication', $plan['run'])
        ->call('publish')->assertHasErrors('publication')->assertSet('publicationOpen', true)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger'
            && $params['slots']['heading'] === 'Publication failed'
            && $params['slots']['text'] === 'Language file is not writable.');
});

it('links publication files to the active test workspace in VS Code', function () {
    [, $plan] = generationPublicationFixture();
    $environment = Mockery::mock(WorkbenchTestEnvironment::class);
    $environment->shouldReceive('root')->andReturn('/tmp/Workbench #1');
    app()->instance(WorkbenchTestEnvironment::class, $environment);
    config(['translation-workbench.editor.vscode_wsl_distro' => 'Test WSL']);

    $html = view('translation-workbench::livewire.translation-workbench.modals.publication', [
        'publication' => $plan, 'publicationActor' => null, 'closure' => null,
        'testToken' => 'test', 'translationFlagCountries' => ['en' => 'GB'],
    ])->render();

    $link = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelector('ui-tooltip > a[aria-label="Open language file in VS Code"]');
    expect($link->getAttribute('href'))->toBe('vscode://vscode-remote/wsl+Test%20WSL/tmp/Workbench%20%231/lang/en/ui.php:1:1');
});

it('renders a distinct VSC tooltip for the first and subsequent publication entries after reopening', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $plan['changes'][] = array_replace($plan['changes'][0], ['path' => 'de/ui.php', 'locale' => 'de', 'revision' => 20]);
    $plan['files']['de/ui.php'] = $plan['files']['en/ui.php'];
    $publisher->shouldReceive('inspect')->with($plan['run'])->andReturn($plan);
    $component = Livewire::test(TranslationWorkbench::class);
    for ($open = 0; $open < 2; $open++) {
        $component->call('openPublication', $plan['run'])->assertHasNoErrors();
        $dom = new DOMDocument;
        @$dom->loadHTML($component->html());
        $xpath = new DOMXPath($dom);
        $tooltips = $xpath->query('//ui-tooltip[a[@aria-label="Open language file in VS Code"]]');
        expect($tooltips->length)->toBe(2);
        foreach ($tooltips as $index => $tooltip) {
            expect($tooltip->getAttribute('wire:key'))->toBe('publication-vsc-'.$plan['run'].'-'.(19 + $index));
            $content = $xpath->query('./div[@data-flux-tooltip-content]', $tooltip);
            expect($content->length)->toBe(1)
                ->and($content->item(0)->textContent)->toContain($index === 0 ? '/en/ui.php' : '/de/ui.php');
        }
        $component->set('publicationOpen', false);
    }
});

it('shows the preparing account rather than the viewer and retains a missing account ID', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $plan['actor'] = 9;
    $publisher->shouldReceive('inspect')->with($plan['run'])->andReturn($plan);
    $summary = app(WorkbenchUserSummary::class);
    $summary->shouldReceive('find')->with(9)->andReturn(
        ['id' => 9, 'name' => 'Preparing Person', 'email' => 'preparer@example.test', 'roles' => ['Admin']],
        null,
    );
    $component = Livewire::test(TranslationWorkbench::class)
        ->call('openPublication', $plan['run'])->assertSee('Preparing Person')->assertSee('preparer@example.test')
        ->assertSee('Current roles')->assertSee('Admin')->assertSee('#9');
    $component->call('openPublication', $plan['run'])->assertSee('Account no longer available')->assertSee('#9');
});

it('blocks publication of unsaved changes and another users prepared run', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $publisher->shouldNotReceive('prepare');
    $publisher->shouldNotReceive('publish');
    $plan['actor'] = 9;
    $publisher->shouldReceive('inspect')->andReturn($plan);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)->set('value', 'Unsaved')
        ->set('publicationReason', 'Publish reviewed English')->call('preparePublication')->assertHasErrors('publication')
        ->call('openPublication', $plan['run'])->call('publish')->assertHasErrors('publication');
});

it('requires a fresh closure preview before releasing a publication', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $publisher->shouldReceive('inspect')->andReturn($plan);
    $publisher->shouldReceive('closurePreview')->once()->with($plan['run'])->andReturn(['fingerprint' => 'closure-hash', 'snapshot' => []]);
    $publisher->shouldReceive('close')->once()->with($plan['run'], 'closure-hash', 7, 'Cancel this plan')->andReturn(['kind' => 'closed_without_writing']);
    $component = Livewire::test(TranslationWorkbench::class)->call('openPublication', $plan['run'])
        ->set('closureReason', 'Cancel this plan')->call('closePublication')->assertHasErrors('publication')
        ->assertDontSeeHtml('wire:click="closePublication"')->call('previewClosure');

    expect(substr_count($component->html(), 'wire:click="closePublication"'))->toBe(1);

    $component->call('closePublication')->assertHasNoErrors();
});

function assertSourceWorkflowButton(string $html, string $modal, string $action): void
{
    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $dialog = $document->querySelector('dialog[data-modal="'.$modal.'"]');
    $buttons = $dialog->querySelectorAll('button[wire\\:click^="openWorkflowStatus("], button[wire\\:click^="openKeyWorkflowStatus("]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('translation-workbench.workflow.workflow_status'))
        ->and($button->getAttribute('wire:click'))->toBe($action)
        ->and($button->getAttribute('wire:target'))->toBe($action)
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->parentElement->localName)->toBe('ui-tooltip')
        ->and($button->parentElement->querySelector('[data-flux-tooltip-content]'))->not->toBeNull();
}

it('shows a read-only exact source preview using the configured source locale', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('translationFiles')->once()->with(8, 'ui.button.save', ['en', 'de', 'de-AT'])->andReturn([
        ['locale' => 'en', 'path' => 'en/ui.php', 'actual' => true, 'state' => 'published', 'detail' => 'Matches the published revision.'],
        ['locale' => 'de-AT', 'path' => 'de-at/ui.php', 'actual' => false, 'state' => 'unavailable', 'detail' => 'Missing file.'],
    ]);
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('sourcePreview')->once()->with(11, 8, 4, 'en')->andReturn([
        'finding' => 11, 'key_id' => 8, 'key' => 'ui.button.save', 'path' => 'example.blade.php', 'line' => 2, 'column' => 3,
        'before' => "__('Save')", 'after' => "__('ui.button.save')", 'already_set' => false, 'blocker' => null,
        'language_path' => 'en/ui.php', 'source_locale' => 'en', 'published_value' => 'Save', 'ready' => true,
    ]);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->set('locale', 'de')->update([findingEditorIslandCall('previewSource')])
        ->assertHasNoErrors()->assertSet('sourcePreviewOpen', true)->assertSee('Source replacement preview')
        ->assertSee('Translation files')->assertSee('lang/de-at/ui.php')->assertSee('Expected')
        ->assertDontSee('Published source-language value')->assertSee('Exact source preview')->assertSee('Preparation records a plan without writing the file.');

    assertFindingEditorDialog($component, 'generation-source-preview');
    assertSourceWorkflowButton($component->html(), 'generation-source-preview', 'openWorkflowStatus(11)');
});

it('shows a stale source error without leaving an earlier preview visible', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('sourcePreview')->once()->andThrow(new RuntimeException('Source occurrence changed or moved.'));
    Livewire::test(TranslationWorkbench::class)->call('open', 11)->call('previewSource')
        ->assertHasErrors('sourcePreview')->assertSet('sourcePreviewOpen', false)->assertSet('sourcePreview', []);
});

it('distinguishes source preview states and displays their next steps', function () {
    foreach ([
        [['already_set' => true, 'ready' => false, 'blocker' => 'The selected source occurrence already uses its assigned key.'], 'Assigned key already present', 'No source replacement is needed'],
        [['already_set' => false, 'ready' => true, 'blocker' => null], 'Ready for source replacement', 'Choose a reason'],
        [['ready' => false, 'blocker' => 'Save and approve a revision in the source language before replacing the literal.'], 'Source replacement blocked', 'Save and approve the source-language text'],
        [['ready' => false, 'blocker' => SourceReplacementPreview::REVIEW_REQUIRED], 'Source replacement blocked', 'Approve the existing source-language revision once for this key'],
        [['ready' => false, 'blocker' => 'Publish the approved source-language revision first. The file does not contain that value.'], 'Source replacement blocked', 'Publish the approved source-language revision'],
        [['ready' => false, 'blocker' => 'Source or language file is missing or unreadable.'], 'Source replacement blocked', 'Check the source-language file'],
    ] as [$previewStatus, $heading, $nextStep]) {
        $html = view('translation-workbench::livewire.translation-workbench.shared.source-preview-status', compact('previewStatus'))->render();
        expect($html)->toContain($heading, $nextStep)->not->toContain('wire:click');
    }
});

it('prepares a durable source plan without applying it and opens a separate confirmation', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $preview = ['finding' => 11, 'key_id' => 8, 'key' => 'ui.button.save', 'path' => 'example.blade.php', 'line' => 2, 'column' => 3,
        'before' => "__('Save')", 'after' => "__('ui.button.save')", 'already_set' => false, 'blocker' => null,
        'language_path' => 'en/ui.php', 'source_locale' => 'en', 'published_value' => 'Save', 'ready' => true, 'fingerprint' => 'source-hash'];
    $editor->shouldReceive('sourcePreview')->andReturn($preview);
    $writer = app(SourceReplacementWriter::class);
    $writer->shouldReceive('prepare')->once()->with(11, 'en', 'source-hash', 7, 'Use approved key')->andReturn('plan-id');
    $writer->shouldReceive('inspect')->with('plan-id')->andReturn(['run' => 'plan-id', 'actor' => 7, 'reason' => 'Use approved key', 'preview' => $preview, 'state' => 'pending', 'file_state' => 'original', 'result' => null, 'impacts' => [[
        'finding' => 91, 'kind' => 'Position changed', 'key_id' => 37, 'key' => 'ui.independent.label',
        'before_line' => 4, 'before_column' => 12, 'after_line' => 4, 'after_column' => 23,
    ]]]);
    $writer->shouldNotReceive('apply');
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->call('previewSource');
    expect(substr_count($component->html(), 'wire:click="prepareSource"'))->toBe(1)
        ->and(substr_count($component->html(), 'This records a plan without writing source files.'))->toBe(1);

    $component->set('sourceReason', 'Use approved key')->call('prepareSource')
        ->assertHasNoErrors()->assertSet('sourcePreviewOpen', false)->assertSet('sourceRunOpen', true)->assertSee('Confirm source replacement / resume')->assertSee('Affected findings')->assertSee('ui.independent.label')->assertSee('4:12')->assertSee('4:23');

    expect(substr_count($component->html(), 'wire:click="applySource"'))->toBe(1)
        ->and(substr_count($component->html(), 'wire:click="closeSource"'))->toBe(1);
});

it('opens the successor after source confirmation without losing the recorded plan', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->with(12, 'de')->andReturn($context);
    $writer = app(SourceReplacementWriter::class);
    $plan = ['run' => 'plan-id', 'actor' => 7, 'reason' => 'Use approved key', 'preview' => ['finding' => 11, 'key_id' => 8, 'path' => 'example.blade.php', 'key' => 'ui.button.save', 'before' => "__('Save')", 'after' => "__('ui.button.save')"], 'state' => 'pending', 'file_state' => 'written', 'result' => null];
    $writer->shouldReceive('inspect')->with('plan-id')->andReturnUsing(function () use (&$plan) {
        return $plan;
    });
    $writer->shouldReceive('apply')->once()->with('plan-id', 7)->andReturnUsing(function () use (&$plan) {
        $plan['state'] = 'complete';
        $plan['result'] = ['successors' => [['predecessor' => 11, 'successor' => 12]]];

        return $plan['result'];
    });
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    Livewire::test(TranslationWorkbench::class)->call('openSourceRun', 'plan-id')->set('editorOpen', true)->call('applySource')
        ->assertHasNoErrors()->assertSet('selected', 12)->assertSet('sourceRun.state', 'complete');
});

it('loads even an empty history once and discards it when switching findings', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $context['finding']['id'] = 12;
    $editor->shouldReceive('inspectForEditor')->with(12, 'de')->andReturn($context);
    $editor->shouldReceive('recentHistory')->once()->with(11)->andReturn([]);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSeeHtml('wire:model.live.self="findingHistoryOpen"')
        ->assertDontSee('No working events yet.')
        ->set('value', 'Unsaved input')
        ->set('findingHistoryOpen', true)->assertSee('No working events yet.')
        ->set('findingHistoryOpen', false)->set('findingHistoryOpen', true)
        ->assertSet('value', 'Unsaved input')->assertSet('context.history', [])
        ->call('open', 12)->assertSet('findingHistoryOpen', false)
        ->assertSet('context.history', null)->assertDontSee('No working events yet.');
});

it('shows navigable predecessor and successor findings in source history', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $events = [['id' => 42, 'event_type' => 'source_rewrite_reconciled', 'actor_id' => 7,
        'reason' => 'Confirmed source change', 'occurred_at' => '2026-10-21 12:00:00',
        'successors' => [['predecessor' => 91, 'successor' => 92]]]];
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('recentHistory')->once()->with(11)->andReturn($events);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('context.history', null)
        ->set('findingHistoryOpen', true)
        ->assertSee('Source replacement recorded');

    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    foreach ([91 => true, 92 => false] as $id => $trailing) {
        $buttons = $dom->querySelectorAll('button[wire\\:click="open('.$id.')"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect(trim($button->textContent))->toBe('#'.$id)
            ->and($button->querySelector('.flex-row-reverse') !== null)->toBe($trailing);
    }
});

it('identifies scanner receipts without inventing an actor', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $events = [['id' => 'scan-receipt', 'event_type' => 'scan_finding_removed', 'actor_id' => null,
        'reason' => 'Source occurrence absent from the completed scan scope; finding archived.',
        'occurred_at' => '2026-10-21 12:00:00', 'successors' => []]];
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('recentHistory')->once()->with(11)->andReturn($events);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('context.history', null)
        ->set('findingHistoryOpen', true)
        ->assertSee('Scanner: finding archived')->assertSee('scan-receipt')
        ->assertSee('Source occurrence absent from the completed scan scope; finding archived.');
});

it('opens saved scan results with independent pagination and finding navigation', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1)->andReturn(new LengthAwarePaginator([
        ['id' => 11, 'predecessor' => null, 'path' => 'example.blade.php', 'source_line' => 2],
    ], 1, 25, 1, ['pageName' => 'scanResultsPage']));
    $editor->shouldReceive('scanPage')->with('scan-id', 'removed', 1)->andReturn(new LengthAwarePaginator([], 0, 25, 1, ['pageName' => 'scanResultsPage']));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')
        ->assertSet('scanOpen', true)->assertSee('example.blade.php:2')
        ->set('scanCategory', 'removed')->assertSee('No results in this category.');
});

it('opens the requested saved scan category from a statistics link', function () {
    [$editor] = translationWorkbenchFixture();
    $run = 'bcc5bbff-cc77-4c37-93ee-e55482eab141';
    $editor->shouldReceive('scanPage')->with($run, 'removed', 1)
        ->andReturn(new LengthAwarePaginator([], 0, 25, 1, ['pageName' => 'scanResultsPage']));

    Livewire::withQueryParams(['scan' => $run, 'scan_category' => 'removed'])->test(TranslationWorkbench::class)
        ->assertSet('scanOpen', true)
        ->assertSet('selectedScan', $run)
        ->assertSet('scanCategory', 'removed');
});

it('shows when a statistics link refers to an unavailable scan', function () {
    [$editor] = translationWorkbenchFixture();
    $run = 'bcc5bbff-cc77-4c37-93ee-e55482eab141';
    $editor->shouldReceive('scanPage')->once()->with($run, 'moved', 1)->andThrow(new RuntimeException('Scan not found.'));

    Livewire::withQueryParams(['scan' => $run, 'scan_category' => 'moved'])->test(TranslationWorkbench::class)
        ->assertSet('scanOpen', false)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger' && $params['slots']['text'] === 'Scan not found.');
});

it('shows current shared and in-progress statuses for new scan results', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1)->andReturn(new LengthAwarePaginator([
        ['id' => 999, 'predecessor' => null, 'path' => 'new.blade.php', 'source_line' => 2],
        ['id' => 1000, 'predecessor' => null, 'path' => 'other.blade.php', 'source_line' => 3],
    ], 2, 25, 1, ['pageName' => 'scanResultsPage']));
    $editor->shouldReceive('sharedSummaries')->withArgs(fn ($ids) => in_array(999, $ids, true))
        ->andReturn([999 => ['candidates' => 3, 'shared' => 0]]);
    $editor->shouldReceive('inProgressFindingIds')->once()->with([999, 1000], 'de')->andReturn([999]);

    $component = Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')
        ->assertSee('Current shared status')->assertSee('Shared candidate')
        ->assertSeeHtml('wire:click="open(999)"');

    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $findingRow = fn (int $id) => $dom->querySelector('[wire\\:click="open('.$id.')"]')->closest('tr');
    expect($findingRow(999)->textContent)->toContain(__('In progress'))
        ->and($findingRow(1000)->textContent)->not->toContain(__('In progress'));
});

it('changes the scan page size independently and resets its page', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1)->andReturn(new LengthAwarePaginator([], 60, 25));
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 2)->andReturn(new LengthAwarePaginator([], 60, 25, 2));
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1, '', 10)->andReturn(new LengthAwarePaginator([], 60, 10));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')
        ->call('setPage', 2, 'scanResultsPage')->set('scanPerPage', 10)
        ->assertSet('paginators.scanResultsPage', 1)->assertSet('scanPerPage', 10)
        ->set('scanPerPage', 99999)->assertSet('scanPerPage', 25);
});

it('filters scan results and resets pagination while retaining category context', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1)->andReturn(new LengthAwarePaginator([], 60, 25));
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 2)->andReturn(new LengthAwarePaginator([], 60, 25, 2));
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1, '#42')->andReturn(new LengthAwarePaginator([
        ['id' => 42, 'predecessor' => null, 'path' => 'target.php', 'source_line' => 3],
    ], 1, 25));
    $editor->shouldReceive('scanPage')->with('scan-id', 'review_files', 1, '#42')->andReturn(new LengthAwarePaginator([], 0, 25));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')
        ->assertSee('Files and usage decisions')->assertSee('Finding ID, source path or translation key')
        ->call('setPage', 2, 'scanResultsPage')
        ->set('scanSearch', '#42')->assertSet('paginators.scanResultsPage', 1)->assertSee('target.php:3')
        ->set('scanCategory', 'review_files')->assertSet('paginators.scanResultsPage', 1)
        ->assertSee('No results match this search in the selected category.')
        ->call('openScan', 'scan-id')->assertSet('scanSearch', '');
});

it('offers missing immutable scan information without conflating ordinary scan results', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1)->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanPage')->with('scan-id', 'missing_immutable', 1)->andReturn(new LengthAwarePaginator([
        ['id' => 11, 'predecessor' => null, 'path' => 'legacy.php', 'source_line' => 7, 'captured_key' => 'ui.states.all'],
    ], 1, 25, 1, ['pageName' => 'scanResultsPage']));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')
        ->set('scanCategory', 'missing_immutable')->assertSet('scanCategory', 'missing_immutable')
        ->assertSee('Missing immutable information')->assertSee('Reconstructed source text missing')
        ->assertSee('legacy.php:7')->assertSee('ui.states.all')
        ->set('scanCategory', 'created')->assertDontSee('Reconstructed source text missing');
});

it('explains why a scan file was preserved without inventing a finding', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1)->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanPage')->with('scan-id', 'review_files', 1)->andReturn(new LengthAwarePaginator([
        ['id' => null, 'predecessor' => null, 'path' => 'pending.blade.php', 'source_line' => null, 'preserved_count' => 3,
            'issues' => [['line' => 17, 'column' => 9, 'reason' => 'key_like_argument_without_lang_evidence']]],
    ], 1, 25, 1, ['pageName' => 'scanResultsPage']));
    $component = Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->set('scanCategory', 'review_files')
        ->assertSee('pending.blade.php')->assertSee('17:9')
        ->assertSee('Translation key found, but no verified source-language value is available for this scan.');
    expect(preg_replace('/\s+/u', ' ', strip_tags($component->html())))->toContain('Existing findings preserved: 3');
});

it('opens preserved findings from a scan review and returns to its result category', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('preservedFindingsPage')->with('scan-id', 'pending.blade.php', 1)->andReturn(new LengthAwarePaginator([
        ['id' => 31, 'status' => 'active', 'source_line' => 9, 'source_column' => 4, 'raw_source_code_literal' => 'Save', 'full_name' => 'ui.button.save'],
    ], 1, 25, 1, ['pageName' => 'preservedFindingsPage']));
    $component = Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->set('scanCategory', 'review_files')
        ->call('openPreservedFindings', 'pending.blade.php')->assertSet('scanReviewPath', 'pending.blade.php')
        ->assertSee('ui.button.save');

    expect(substr_count($component->html(), 'wire:click="open(31)"'))->toBe(1)
        ->and(substr_count($component->html(), 'wire:click="closePreservedFindings"'))->toBe(1);

    $component->call('closePreservedFindings')->assertSet('scanReviewPath', '')->assertSet('scanCategory', 'review_files');
});

it('shows escaped scan captures separately from finding records', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanCapturesPage')->with('scan-id', 'pending.blade.php', 1)->andReturn(new LengthAwarePaginator([
        ['capture_index' => 0, 'source_line' => 7, 'source_column' => 3, 'raw_expression' => "__('</textarea><script>alert(1)</script>')", 'raw_literal' => null,
            'found_translation_key' => null, 'reason' => 'dynamic_or_nonliteral_argument', 'source_sha256' => str_repeat('a', 64)],
    ], 1, 25, 1, ['pageName' => 'scanCapturesPage']));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->set('scanCategory', 'review_files')
        ->call('openScanCaptures', 'pending.blade.php')->assertSet('scanCaptureView', true)
        ->assertSee('Captured source occurrences')->assertSee('Line 7, column 3')
        ->assertDontSeeHtml('<script>alert(1)</script>')
        ->assertDontSeeHtml('wire:click="openScanUsage(')
        ->call('closePreservedFindings')->assertSet('scanReviewPath', '')->assertSet('scanCategory', 'review_files');
});

it('saves an explicit usage decision for the selected scan capture', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanCapturesPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $context = ['run' => 'scan-id', 'path' => 'pending.php', 'index' => 2,
        'capture' => ['raw_expression' => '__($databaseValue)', 'source_line' => 87, 'source_column' => 38], 'decision' => null];
    $editor->shouldReceive('scanUsage')->with('scan-id', 'pending.php', 2)->andReturnUsing(fn () => $context);
    $editor->shouldReceive('decideScanUsage')->once()->with('scan-id', 'pending.php', 2, 'database_value', 'Database output', 7, 0)->andReturn([]);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $component = Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->call('openScanCaptures', 'pending.php')
        ->call('openScanUsage', 2)->assertSet('scanUsageOpen', true)->assertSet('scanOpen', false)
        ->assertSee('Line 87, column 38')
        ->set('scanUsageOpen', false)->assertSet('scanUsageContext', [])->assertSet('scanOpen', true)
        ->assertSet('scanReviewPath', 'pending.php')
        ->call('openScanUsage', 2)->assertSee('Classify source usage')->assertSee('__($databaseValue)');

    expect(substr_count($component->html(), 'wire:click="saveScanUsage"'))->toBe(1);

    $component->set('scanUsageChoice', 'database_value')->set('scanUsageReason', 'Database output')->call('saveScanUsage')
        ->assertHasNoErrors()->assertSet('scanUsageOpen', false)->assertSet('scanOpen', true)->assertSee('Usage decision saved. The next scan checks the unchanged source before applying it. No translation or source file was changed.');
});

it('keeps a stale scan decision open and shows its error', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanCapturesPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanUsage')->andReturn(['run' => 'scan-id', 'path' => 'pending.php', 'index' => 2,
        'capture' => ['raw_expression' => '__($databaseValue)'], 'decision' => null]);
    $editor->shouldReceive('decideScanUsage')->once()->andThrow(new RuntimeException('Source changed. Run a fresh scan before deciding.'));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->call('openScanCaptures', 'pending.php')
        ->call('openScanUsage', 2)->set('scanUsageChoice', 'translate')->set('scanUsageReason', 'Review usage')->call('saveScanUsage')
        ->assertHasErrors('scanUsage')->assertSet('scanUsageOpen', true)->assertSet('scanUsageContext.index', 2)->assertSet('scanUsageNotice', '');
});

it('offers saved reasons and presets while preserving custom text when classification changes', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanCapturesPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanUsage')->andReturn(['run' => 'scan-id', 'path' => 'pending.php', 'index' => 2,
        'capture' => ['raw_expression' => '__($databaseValue)'], 'decision' => null]);
    $editor->shouldReceive('scanUsageReasons')->with('database_value')->andReturn(['Saved database reason']);
    $editor->shouldReceive('scanUsageReasons')->with('translate')->andReturn(['Saved translation reason']);
    $test = Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->call('openScanCaptures', 'pending.php')
        ->call('openScanUsage', 2)->set('scanUsageChoice', 'database_value')
        ->assertSee('Saved database reason')->assertSee('Value comes from the database and is displayed unchanged.')
        ->set('scanUsageReason', 'Saved database reason')
        ->assertSet('scanUsageReason', 'Saved database reason')
        ->set('scanUsageReason', 'My adjusted reason')->set('scanUsageChoice', 'translate')
        ->assertSet('scanUsageReason', 'My adjusted reason')
        ->assertSee('Saved translation reason')->assertDontSee('Saved database reason')
        ->assertSet('scanUsageReason', 'My adjusted reason');
});

it('shows saved usage decisions beside their captured source without marking the scan complete', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    app(WorkbenchUserSummary::class)->shouldReceive('find')->once()->with(7)
        ->andReturn(['name' => 'Alex Weber', 'avatar_url' => '/storage/avatars/test.png']);
    $base = ['source_line' => 4, 'source_column' => 1, 'raw_expression' => '__($value)',
        'raw_literal' => null, 'found_translation_key' => null, 'reason' => 'dynamic_or_nonliteral_argument',
        'source_sha256' => 'hash', 'can_classify' => true];
    $editor->shouldReceive('scanCapturesPage')->andReturn(new LengthAwarePaginator([
        [...$base, 'capture_index' => 0, 'usage_decision' => ['decision' => 'database_value',
            'reason' => '<script>Stored reason</script>', 'actor_id' => 7, 'occurred_at' => '2026-10-21 10:00:00']],
        [...$base, 'capture_index' => 1, 'usage_decision' => null],
        [...$base, 'capture_index' => 2, 'usage_decision' => ['decision' => 'translate',
            'reason' => 'Still needs translation', 'actor_id' => 8, 'occurred_at' => '2026-10-21 11:00:00']],
    ], 3, 25));
    $component = Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->call('openScanCaptures', 'pending.php')
        ->assertSee('DatabaseValue · decision saved')->assertSee('Translate · work remains open')
        ->assertSee('Alex Weber')->assertSeeHtml('/storage/avatars/test.png')->assertSee('#8')
        ->assertSee('No usage decision saved')->assertSee('Review usage decision')
        ->assertSee('It does not change this historical scan result.', false)
        ->assertDontSeeHtml('<script>Stored reason</script>');

    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $dom->querySelectorAll('button[wire\\:click^="openScanUsage("]');
    expect(collect($buttons)->map(fn ($button) => $button->getAttribute('wire:click'))->all())
        ->toBe(['openScanUsage(0)', 'openScanUsage(1)', 'openScanUsage(2)']);
});

it('opens the source behind a considered decision and returns to the original scan', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanCapturesPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('consideredScanUsage')->once()->with('result-scan', 42)->andReturn([
        'run' => 'origin-scan', 'path' => 'pending.php', 'index' => 28,
        'capture' => ['raw_expression' => '__($value)'],
        'decision' => ['id' => 43, 'decision' => 'translate', 'reason' => 'Updated reason',
            'actor_id' => 7, 'occurred_at' => '2026-10-21 12:00:00'],
    ]);
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'result-scan')->set('scanCategory', 'usage_decisions')
        ->call('openConsideredScanUsage', 42)->assertHasNoErrors()
        ->assertSet('selectedScan', 'origin-scan')->assertSet('scanUsageContext.decision.id', 43)
        ->assertSet('paginators.scanCapturesPage', 2)->assertSet('scanUsageReason', 'Updated reason')
        ->assertSet('scanUsageOpen', true)->assertSet('scanOpen', false)
        ->set('scanUsageOpen', false)->assertSet('scanOpen', true)
        ->assertSee('You are viewing the original captured source')
        ->call('closePreservedFindings')->assertSet('selectedScan', 'result-scan')
        ->assertSet('scanDecisionReturnRun', '')->assertSet('scanCategory', 'usage_decisions');
});

it('rejects a decision outside the selected scan without navigating away', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('consideredScanUsage')->andThrow(new RuntimeException('This decision was not considered by the selected scan.'));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'result-scan')->call('openConsideredScanUsage', 42)
        ->assertHasErrors('scanReview')->assertSet('selectedScan', 'result-scan')->assertSet('scanReviewPath', '');
});

it('refreshes saved scans and opens considered decisions directly from their count', function () {
    [$editor] = translationWorkbenchFixture();
    $scans = [];
    $editor->shouldReceive('recentScans')->andReturnUsing(function () use (&$scans) {
        return $scans;
    });
    $editor->shouldReceive('scanPage')->once()->with('saved-scan', 'usage_decisions', 1)
        ->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanPage')->with('saved-scan', 'usage_decisions', 1)
        ->andReturn(new LengthAwarePaginator([], 0, 25));
    $test = Livewire::test(TranslationWorkbench::class)->assertDontSeeHtml('id="workbench-scan-results"')
        ->set('overviewOpen', true)->assertSee('No saved scans yet.')
        ->assertSee('php artisan translation-workbench:generation-scan --apply');

    $html = HTMLDocument::createFromString($test->html(), LIBXML_NOERROR);
    $results = $html->querySelector('#workbench-scan-results');
    foreach (['md:hidden', 'md:block'] as $layout) {
        $buttons = $results->querySelectorAll('[class~="'.$layout.'"] button[wire\\:click="$refresh"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect(trim($button->textContent))->toBe(__('Refresh results'))
            ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
            ->and($button->getAttribute('wire:target'))->toBe('$refresh');
    }

    $scans = [['id' => 'saved-scan', 'completed_at' => '2026-10-21 12:00:00',
        'confirmed' => 2, 'created' => 0, 'moved' => 0, 'removed' => 0, 'review_files' => 0, 'usage_decisions' => 1]];
    $test->call('$refresh')->assertDontSee('No saved scans yet.')
        ->assertSee('Open considered usage decisions')
        ->call('openScan', 'saved-scan', 'usage_decisions')->assertHasNoErrors()
        ->assertSet('scanCategory', 'usage_decisions')->assertSet('scanOpen', true);
});

it('does not open a scan with an invalid result category', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('saved-scan', 'invalid', 1)
        ->andThrow(new RuntimeException('Invalid scan or result category.'));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'saved-scan', 'invalid')
        ->assertHasErrors('scan')->assertSet('scanOpen', false);
});

it('applies finding search options together and resets the findings page', function () {
    [$editor] = translationWorkbenchFixture();
    $component = Livewire::test(TranslationWorkbench::class)
        ->set('search', 'Finding')
        ->set('paginators.findingsPage', 3)
        ->call('toggleSearchCaseSensitive')
        ->assertSet('searchCaseSensitive', true)
        ->assertSet('paginators.findingsPage', 1)
        ->call('toggleSearchWholeWord')
        ->assertSet('searchWholeWord', true)
        ->call('toggleSearchWholeLiteral')->assertSet('searchWholeLiteral', true)
        ->assertSet('search', 'Finding');
    $editor->shouldHaveReceived('page')->withArgs(fn (...$args) => $args[0] === 'Finding' && $args[9] === true && $args[10] === true && $args[12] === true);
    $component->set('search', 'Other')
        ->assertSet('searchCaseSensitive', true)
        ->assertSet('searchWholeWord', true)
        ->set('search', '')
        ->assertSet('searchCaseSensitive', false)
        ->assertSet('searchWholeWord', false)
        ->assertSet('searchWholeLiteral', false)
        ->assertSet('paginators.findingsPage', 1);
});

it('keeps text search options separate and clears them only with their own search', function ($field, $page) {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->set($field, 'Finding')->call('setPage', 3, $page)
        ->call('toggleTextSearchOption', $field, 'case')
        ->call('toggleTextSearchOption', $field, 'word')
        ->assertSet('paginators.'.$page, 1)
        ->set($field, 'Other')
        ->assertSet('textSearchOptions.'.$field, ['case' => true, 'word' => true])
        ->set('search', '')
        ->assertSet('textSearchOptions.'.$field, ['case' => true, 'word' => true])
        ->set($field, '')->assertSet('textSearchOptions', []);
})->with([
    ['workSearch', 'workPage'], ['translationSearch', 'translationsPage'],
    ['reviewSearch', 'reviewPage'], ['publicationSearch', 'publicationPage'],
    ['publishedSearch', 'publishedPage'], ['sourceReplacementSearch', 'sourceReplacementPage'],
]);

it('resets independent ID filter pages without clearing text or matching options', function ($field, $page, $search) {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->set($search, 'button')->call('toggleTextSearchOption', $search, 'case')
        ->call('setPage', 3, $page)->set($field, '42')
        ->assertSet('paginators.'.$page, 1)->assertSet($field, '42')
        ->assertSet($search, 'button')->assertSet('textSearchOptions.'.$search.'.case', true)
        ->set($field, '')->assertSet($search, 'button');
})->with([
    ['workFindingId', 'workPage', 'workSearch'], ['workKeyId', 'workPage', 'workSearch'],
    ['sourceReplacementFindingId', 'sourceReplacementPage', 'sourceReplacementSearch'],
    ['sourceReplacementKeyId', 'sourceReplacementPage', 'sourceReplacementSearch'],
]);

it('toggles finding sorts, preserves filters and resets only the findings page', function () {
    translationWorkbenchFixture();
    $component = Livewire::test(TranslationWorkbench::class);
    foreach (['id', 'source', 'expression', 'suggested_key', 'key'] as $column) {
        $html = html_entity_decode($component->html(), ENT_QUOTES | ENT_HTML5);
        expect($html)->toContain('wire:click="sortFindings(\''.$column.'\')"');
    }
    $component->set('search', 'Save')->set('status', 'all')
        ->call('setPage', 3, 'findingsPage')->call('sortFindings', 'source')
        ->assertSet('findingsSort', 'source')->assertSet('findingsDirection', 'asc')
        ->assertSet('paginators.findingsPage', 1)->assertSet('search', 'Save')->assertSet('status', 'all')
        ->call('sortFindings', 'source')->assertSet('findingsDirection', 'desc')
        ->call('sortFindings', 'expression')->assertSet('findingsDirection', 'asc')
        ->call('sortFindings', 'suggested_key')->assertSet('findingsSort', 'suggested_key')->assertSet('findingsDirection', 'asc')
        ->call('sortFindings', 'suggested_key')->assertSet('findingsDirection', 'desc')
        ->call('sortFindings', 'key')->assertSet('findingsSort', 'key')
        ->call('sortFindings', 'id; DROP TABLE')->assertSet('findingsSort', 'key')
        ->call('sortFindings', 'id')->assertSet('findingsDirection', 'asc');
});

it('links findings to their source position in the configured VS Code WSL workspace', function (?int $line, ?int $column, string $suffix) {
    [$editor, $context] = translationWorkbenchFixture();
    config(['translation-workbench.editor.vscode_wsl_distro' => 'Ubuntu-24.04']);
    $row = [...$context['finding'], 'path' => 'resources/views/example #1.blade.php', 'source_line' => $line, 'source_column' => $column];
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([$row], 1, 25));
    $path = str_replace('%2F', '/', rawurlencode(str_replace('\\', '/', base_path($row['path']))));
    Livewire::test(TranslationWorkbench::class)
        ->assertSeeHtml('href="vscode://vscode-remote/wsl+Ubuntu-24.04'.$path.$suffix.'"')
        ->assertSee('Open source in VS Code');
})->with([
    'file' => [null, null, ''],
    'line' => [2, null, ':2'],
    'line and column' => [2, 3, ':2:3'],
]);

it('changes the findings page size without losing filters or sorting', function () {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)->set('search', 'Save')->call('sortFindings', 'key')
        ->call('setPage', 3, 'findingsPage')->set('perPage', 50)
        ->assertSet('paginators.findingsPage', 1)->assertSet('search', 'Save')
        ->assertSet('findingsSort', 'key')->assertSet('perPage', 50)
        ->set('perPage', 0)->assertSet('perPage', 25);
});

it('selects new assignment reasons without assigning a key and reuses saved reasons', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    Livewire::test(TranslationWorkbench::class)
        ->call('open', 11)
        ->assertSee('Previously saved reason')
        ->call('openAssignmentReason', '  Context-specific meaning  ')
        ->assertSet('newAssignmentReason', 'Context-specific meaning')
        ->assertSet('assignmentReasonOpen', true)
        ->assertSet('assignmentReason', '')
        ->call('createAssignmentReason')
        ->assertHasNoErrors()
        ->assertSet('assignmentReason', 'Context-specific meaning')
        ->assertSet('assignmentReasonOpen', false)
        ->assertSee('Context-specific meaning')
        ->call('openAssignmentReason', '  ')
        ->assertSet('newAssignmentReason', '')
        ->assertSet('assignmentReason', 'Context-specific meaning')
        ->call('createAssignmentReason')
        ->assertHasErrors(['newAssignmentReason']);
});

it('resets all edit context when switching datasets and creates fixtures on every activation', function () {
    translationWorkbenchFixture();
    $environment = Mockery::mock(WorkbenchTestEnvironment::class);
    $environment->shouldReceive('currentToken')->andReturn('');
    $environment->shouldReceive('activate');
    $environment->shouldReceive('start')->twice()->andReturn('first-test-run', 'second-test-run');
    $environment->shouldReceive('stop')->once()->with('first-test-run');
    app()->instance(WorkbenchTestEnvironment::class, $environment);
    Livewire::test(TranslationWorkbench::class)
        ->set('value', 'Unsaved working draft')->set('assignmentReason', 'Unsaved working reason')
        ->call('toggleTestcase')->assertSet('testToken', 'first-test-run')
        ->assertSet('value', '')->assertSet('assignmentReason', '')->assertSet('selected', 0)
        ->assertSee('UI test environment')
        ->set('value', 'Unsaved test draft')->call('toggleTestcase')
        ->assertSet('testToken', '')->assertSet('value', '')->assertSet('editorOpen', false)
        ->call('toggleTestcase')->assertSet('testToken', 'second-test-run');
});

it('starts assignment only from the current key and never preselects the immutable suggestion', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturnUsing(function () use (&$context) {
        return $context;
    });
    $editor->shouldNotReceive('assign');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('assignmentKey', 'ui.button.save');
    $context['finding']['key_id'] = null;
    $context['finding']['link_id'] = null;
    $context['finding']['full_name'] = null;
    $component->call('open', 11)->assertSet('assignmentKey', '')
        ->set('assignmentReason', 'Keep the source-specific key')->call('confirmAssignment')
        ->assertHasErrors('assignmentKey')->assertSet('confirmOpen', false)
        ->assertSet('context.finding.suggested_key', 'fixture.original.save')
        ->set('assignmentKey', 'ui.button.save')->call('confirmAssignment')
        ->assertSet('assignmentSelection.key', 8)
        ->assertSee('Translation key assignment')->assertSee('Key record ID')
        ->assertSet('context.finding.suggested_key', 'fixture.original.save')
        ->set('assignmentKey', 'ui.button.changed')->call('assign')->assertHasErrors('assignment');
});

it('offers segments in the assignment select without extra navigation or writes', function () {
    config(['translation-workbench.allowed_first_translation_key_segments' => ['ui', 'admin', 'reports']]);
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSee('reports.')
        ->assertDontSee('Use this translation key')
        ->assertDontSee('This starting key does not meet the assignment rules.')
        ->assertSet('assignmentKey', 'ui.button.save');
    $component->set('assignmentKey', 'ui.')->assertSee('Incomplete translation key')->assertDontSee('New translation key')
        ->call('searchAssignmentKeyOptions', 'ui.')
        ->call('searchAssignmentKeyOptions', 'ui.b');
    expect($component->effects)->not->toHaveKey('html');
    expect($component->effects['returns'][0])->toBe('');

    $editor->shouldReceive('assignmentKeyChildren')->once()->with('ui.', 'bu', 26)->andReturn(['ui.button.']);
    $component->call('searchAssignmentKeyOptions', 'ui.bu');
    expect($component->effects['returns'][0])->toContain('<ui-option', 'value="ui.button."')->toMatch('/>\s*button\.\s*<\//');

    $editor->shouldReceive('assignmentKeyChildren')->once()->with('ui.', 'button.', 26)->andReturn(['ui.button.']);
    $component->call('searchAssignmentKeyOptions', 'ui.button.');
    expect($component->effects['returns'][0])->toContain('value="ui.button."')->not->toContain('value="ui.button.save"');

    $component->set('assignmentKey', 'ui.button.')->assertSee('Incomplete translation key')->assertDontSee('New translation key')
        ->call('searchAssignmentKeyOptions', 'ui.button.s');
    expect($component->effects['returns'][0])->toBe('');

    $editor->shouldReceive('assignmentKeyChildren')->once()->with('ui.button.', 'sa', 26)->andReturn(['ui.button.save']);
    $component->call('searchAssignmentKeyOptions', 'ui.button.sa');
    expect($component->effects['returns'][0])->toContain('value="ui.button.save"')->toMatch('/>\s*save\s*<\//');

    $editor->shouldReceive('assignmentKeyChildren')->once()->with('ui.button.', 'ke', 26)->andReturn(
        array_map(static fn ($n) => 'ui.button.key'.str_pad((string) $n, 2, '0', STR_PAD_LEFT), range(1, 26)),
    );
    $component->call('searchAssignmentKeyOptions', 'ui.button.ke');
    expect($component->effects['returns'][0])->toContain('ui.button.key25', __('Type more characters to narrow the results.'))
        ->not->toContain('ui.button.key26');

    $component->set('assignmentKey', 'ui.button.save')
        ->assertSee('Assigned key')->assertDontSee('Incomplete translation key')
        ->call('openTranslationKey', 'reports.new.Report')
        ->call('createTranslationKey')->assertHasNoErrors()->assertSet('assignmentKey', 'reports.new.Report')
        ->assertSet('context.finding.suggested_key', 'fixture.original.save');
});

it('appends the suggested leaf to the draft without generated suffixes', function ($suggested, $literal, $prefix, $expected) {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding']['suggested_key'] = $suggested;
    $context['finding']['raw_literal'] = $literal;
    if ($literal === null) {
        $context['finding']['raw_source_code_literal'] = $suggested;
    }
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->call('openTranslationKey')
        ->assertSee('Copy last segment')
        ->assertSee('Copying last key segment')
        ->assertSee('Checking translation key')
        ->set('newTranslationKey', $prefix);

    $html = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $dialog = $html->querySelector('dialog[data-modal="workbench-create-translation-key"]');
    $buttons = $dialog->querySelectorAll('button[wire\\:click="appendSuggestedKeySegment"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('translation-workbench.segment.copy_last_segment'))
        ->and($button->getAttribute('type'))->toBe('button')
        ->and($button->hasAttribute('disabled'))->toBe($expected === $prefix)
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('appendSuggestedKeySegment');

    $component->call('appendSuggestedKeySegment')
        ->assertSet('newTranslationKey', $expected)->assertSet('translationKeyOpen', true);
    if ($expected === $prefix) {
        $component->assertNotDispatched('toast-show');
    } else {
        $component->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['heading'] === __('Last key segment copied')
            && $params['slots']['text'] === $expected);
    }
})->with([
    ['fixture.save_2', 'Save', 'ui.button.', 'ui.button.save'],
    ['fixture.save_12', 'Save', 'ui.button', 'ui.button.save'],
    ['fixture.step_2', 'Step 2', 'ui.step', 'ui.step.step_2'],
    ['', 'Save', 'ui.button', 'ui.button'],
    ['fixture.save', 'Save', '', ''],
    ['fixture.save', 'Save', 'ui', 'ui'],
    ['fixture.save', 'Save', 'ui.', 'ui.'],
    ['fixture.save', 'Save', 'ui..button', 'ui..button'],
    ['fixture.save', 'Save', 'ui.table.header', 'ui.table.header.save'],
    ['fixture.use_run_scan_to_preview_changes_and_then_save_the_checked_scan_results_source_replace_a0989b7a90_2', 'Use Run scan to preview changes and then save the checked scan results. Source replacement remains blocked for affected files until the discrepancy is resolved.', 'ui.help', 'ui.help.use_run_scan_to_preview_changes_and_then_save_the_checked_scan_results_source_replace'],
    ['fixture.color_a0989b7a90', 'Color a0989b7a90', 'ui.help', 'ui.help.color_a0989b7a90'],
    ['fixture.step_2_3', 'Step 2', 'ui.button', 'ui.button.step_2'],
    ['fixture.inspect_and_reset_a06c4c2605', null, 'ui.help', 'ui.help.inspect_and_reset'],
    ['fixture.inspect_and_reset_a06c4c2605fe_2', 'Inspect and reset', 'ui.help', 'ui.help.inspect_and_reset'],
]);

it('stages a new select key without writing and keeps cancelled or invalid proposals out of the assignment', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->call('openTranslationKey')->assertSet('translationKeyOpen', true)
        ->assertSet('newTranslationKey', 'ui.button.save')
        ->assertSee('Valid translation key')
        ->call('openTranslationKey', '  ui.actions.new  ')
        ->assertSet('newTranslationKey', 'ui.actions.new')
        ->assertSet('assignmentKey', 'ui.button.save')
        ->call('openTranslationKey', '   ')
        ->assertSet('newTranslationKey', 'ui.button.save')
        ->set('newTranslationKey', 'ui.cancelled.key')->set('translationKeyOpen', false)
        ->assertSet('assignmentKey', 'ui.button.save')
        ->call('openTranslationKey')->set('newTranslationKey', 'ui.type')
        ->assertSee('Invalid translation key')
        ->call('createTranslationKey')->assertHasErrors('newTranslationKey')
        ->assertSet('assignmentKey', 'ui.button.save')
        ->set('newTranslationKey', '  ui.button.new_key  ')->call('createTranslationKey')
        ->assertHasNoErrors()->assertSet('assignmentKey', 'ui.button.new_key')
        ->assertSet('translationKeyOpen', false)->assertSet('confirmOpen', false)
        ->assertSee('ui.button.new_key')->assertSet('context.finding.suggested_key', 'fixture.original.save')
        ->set('assignmentReason', 'Use a separate key for this context.')->call('confirmAssignment')
        ->assertSet('assignmentSelection.key', null)
        ->call('openTranslationKey')->set('newTranslationKey', 'ui.button.save')->call('createTranslationKey')
        ->assertSet('confirmOpen', false)->call('confirmAssignment')->assertSet('assignmentSelection.key', 8);
});

it('allows uppercase only in the final segment of newly authored translation keys', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11);
    foreach (['UI.button.save', 'ui.Button.save', 'pkg::ui.button.save', 'ui..save', 'ui.button.', 'ui.button.sa ve', 'ui.button.säve', 'ui.save'] as $invalid) {
        $component->call('openTranslationKey')->set('newTranslationKey', $invalid)
            ->call('createTranslationKey')->assertHasErrors('newTranslationKey')
            ->assertSet('assignmentKey', 'ui.button.save');
        $component->set('assignmentKey', $invalid)->set('assignmentReason', 'Test key rules')
            ->call('confirmAssignment')->assertHasErrors('assignmentKey')
            ->set('assignmentKey', 'ui.button.save');
    }
    $component->call('openTranslationKey')->set('newTranslationKey', 'ui.button.Save_2-now')
        ->call('createTranslationKey')->assertHasNoErrors('newTranslationKey')
        ->assertSet('assignmentKey', 'ui.button.Save_2-now')
        ->call('confirmAssignment')->assertHasNoErrors('assignmentKey')
        ->assertSet('context.finding.suggested_key', 'fixture.original.save');
});

it('starts translation in the active target and permits only its configured sublanguages', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('inspectForEditor')->with(11, 'de-AT')->andReturn($context);
    $editor->shouldNotReceive('save');
    $editor->shouldNotReceive('saveDrafts');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('locale', 'de')->assertSet('loadedLocale', 'de')
        ->assertSee('Source language')->assertSee(__('Target language'))
        ->set('locale', 'de-AT')->assertHasNoErrors()->assertSet('loadedLocale', 'de-AT')
        ->set('locale', 'fr')->assertHasErrors('locale')->assertSet('loadedLocale', 'de-AT')
        ->set('locale', 'en')->assertHasErrors('locale')
        ->set('reason', 'Do not allow a foreign target')->call('saveDraft')->assertHasErrors('locale');
});

it('prefers current English source text and only falls back to captured text when missing', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding']['raw_literal'] = 'Captured English';
    $context['sourceText'] = 'Current English';
    $editor->shouldReceive('inspectForEditor')->andReturnUsing(function () use (&$context) {
        return $context;
    });
    $editor->shouldNotReceive('save');
    $editor->shouldNotReceive('saveDrafts');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('sourceLanguageValue', 'Current English')
        ->assertSeeHtml('lang="en"')->assertSeeHtml('lang="de"')
        ->assertDontSeeHtml('wire:click="copyCapturedSource"');
    $context['sourceText'] = '';
    $component->call('open', 11)->assertSet('sourceLanguageValue', '');
    $context['sourceText'] = '0';
    $component->call('open', 11)->assertSet('sourceLanguageValue', '0');
    $context['sourceText'] = null;
    $component->call('open', 11)->assertSet('sourceLanguageValue', 'Captured English');
});

it('copies the edited source text into the selected target draft only on request without saving', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('save');
    $editor->shouldNotReceive('saveDrafts');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('value', 'Existing draft')->set('sourceLanguageValue', "Edited :name\nSecond line")
        ->assertSet('value', 'Existing draft')
        ->call('copySourceToTarget')->assertHasNoErrors()->assertDispatched('workbench-select-translation-draft')
        ->assertSet('value', "Edited :name\nSecond line")
        ->assertSet('context.finding.suggested_literal', 'Save')
        ->set('locale', 'de-AT')->set('sourceLanguageValue', '0')
        ->call('copySourceToTarget')->assertSet('value', '0')
        ->set('sourceLanguageValue', '')->call('copySourceToTarget')->assertSet('value', '');
});

it('selects a change reason from search without saving a translation', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('save');
    $editor->shouldNotReceive('saveDrafts');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSee('Previously saved change reason')
        ->call('openChangeReason', '  Improve clarity  ')->assertSet('newChangeReason', 'Improve clarity')
        ->assertSet('reason', '')->call('createChangeReason')->assertHasNoErrors()
        ->assertSet('reason', 'Improve clarity')->assertSet('changeReasonOpen', false)
        ->assertSee('Improve clarity')->call('openChangeReason', ' ')->call('createChangeReason')
        ->assertHasErrors('newChangeReason')->assertSet('reason', 'Improve clarity');
});

it('selects sublanguages independently without replacing or saving the main language draft', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $locales = Mockery::mock(TranslationWorkbenchEditorLocales::class);
    $locales->shouldReceive('resolve')->andReturn(['source' => 'en', 'active' => 'de', 'sub' => ['de-AT', 'de-CH']]);
    app()->instance(TranslationWorkbenchEditorLocales::class, $locales);
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->twice()->andReturn($context);
    $editor->shouldReceive('inspectForEditor')->with(11, 'de-AT')->once()->andReturn(array_replace($context, ['revision' => ['value' => 'Existing Austrian draft']]));
    $editor->shouldReceive('inspectForEditor')->with(11, 'de-CH')->once()->andReturn($context);
    $editor->shouldNotReceive('save');
    $editor->shouldNotReceive('saveDrafts');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('selectedSubLanguages', [])
        ->assertSeeHtml('wire:model.live="selectedSubLanguages"')
        ->assertDontSeeHtml('wire:model.live="locale"')
        ->set('value', 'Unsaved German draft')->set('sourceLanguageValue', 'Edited English source')
        ->set('selectedSubLanguages', ['de-AT', 'de-CH'])->assertHasNoErrors()
        ->assertSet('subLanguageValues.de-AT', 'Existing Austrian draft')
        ->assertSet('subLanguageValues.de-CH', '')
        ->assertSeeHtml('wire:model="subLanguageValues.de-AT"')->assertSeeHtml('lang="de-CH"')
        ->assertSeeHtml("x-on:click=\"\$wire.\$set('subLanguageValues.de-AT', '', false)\"")
        ->assertDontSeeHtml("@js('subLanguageValues.'")
        ->set('subLanguageValues.de-AT', 'Edited Austrian draft')
        ->set('selectedSubLanguages', ['de-CH'])
        ->assertDontSeeHtml('wire:model="subLanguageValues.de-AT"')
        ->set('selectedSubLanguages', ['de-AT', 'de-CH'])
        ->assertSet('subLanguageValues.de-AT', 'Edited Austrian draft')
        ->assertSet('locale', 'de')->assertSet('loadedLocale', 'de')
        ->assertSet('value', 'Unsaved German draft')->assertSet('sourceLanguageValue', 'Edited English source')
        ->set('selectedSubLanguages', ['de'])->assertHasErrors('selectedSubLanguages.0')
        ->set('selectedSubLanguages', ['fr-CA'])->assertHasErrors('selectedSubLanguages.0')
        ->set('selectedSubLanguages', [])->assertHasNoErrors()
        ->set('selectedSubLanguages', ['de-AT'])
        ->call('open', 11)->assertSet('selectedSubLanguages', [])->assertSet('subLanguageValues', []);
});

it('copies the main language draft only to selected sublanguages without saving', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $locales = Mockery::mock(TranslationWorkbenchEditorLocales::class);
    $locales->shouldReceive('resolve')->andReturn(['source' => 'en', 'active' => 'de', 'sub' => ['de-AT', 'de-CH', 'de-LI']]);
    app()->instance(TranslationWorkbenchEditorLocales::class, $locales);
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('save');
    $editor->shouldNotReceive('saveDrafts');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('subLanguageValues.de-LI', 'Keep this unselected draft')
        ->set('selectedSubLanguages', ['de-AT', 'de-CH'])
        ->set('value', "Main :name\nSecond line")
        ->call('copyTargetLanguageToAllSelectedSubLanguages')->assertHasNoErrors()
        ->assertSet('subLanguageValues.de-AT', "Main :name\nSecond line")
        ->assertSet('subLanguageValues.de-CH', "Main :name\nSecond line")
        ->assertSet('subLanguageValues.de-LI', 'Keep this unselected draft')
        ->set('value', '0')->call('copyTargetLanguageToAllSelectedSubLanguages')
        ->assertHasNoErrors()
        ->assertSet('subLanguageValues.de-AT', '0')
        ->assertSet('subLanguageValues.de-CH', '0')
        ->set('value', '')->call('copyTargetLanguageToAllSelectedSubLanguages')
        ->assertHasErrors(['value' => 'required'])
        ->assertSet('subLanguageValues.de-AT', '0')
        ->assertSet('subLanguageValues.de-CH', '0')
        ->assertSet('subLanguageValues.de-LI', 'Keep this unselected draft')
        ->set('value', 'Main language draft')
        ->set('selectedSubLanguages', [])->call('copyTargetLanguageToAllSelectedSubLanguages')
        ->assertHasErrors('selectedSubLanguages')
        ->set('selectedSubLanguages', ['fr'])->call('copyTargetLanguageToAllSelectedSubLanguages')
        ->assertHasErrors('selectedSubLanguages.0');
    expect($component->get('subLanguageValues'))->not->toHaveKey('fr');
});

it('sorts translations independently while preserving search and page size', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('translationTasks')->andReturn(new LengthAwarePaginator([], 0, 25));
    Livewire::test(TranslationWorkbench::class)->set('tab', 'translations')
        ->set('translationSearch', 'save')->set('translationPerPage', 50)
        ->call('setPage', 2, 'findingsPage')->call('setPage', 3, 'translationsPage')
        ->call('sortTranslations', 'namespace')->assertSet('translationSort', 'namespace')
        ->assertSet('translationDirection', 'asc')->assertSet('paginators.translationsPage', 1)
        ->assertSet('paginators.findingsPage', 2)->assertSet('translationSearch', 'save')
        ->assertSet('translationPerPage', 50)
        ->call('sortTranslations', 'namespace')->assertSet('translationDirection', 'desc')
        ->call('sortTranslations', 'key')->assertSet('translationSort', 'key')->assertSet('translationDirection', 'asc')
        ->call('sortTranslations', 'invalid')->assertSet('translationSort', 'key');
});

it('shows archived finding reasons in Status without stale VS Code links', function ($successor, $kind, $reason, $badge) {
    [$editor, $context] = translationWorkbenchFixture();
    $row = [...$context['finding'], 'status' => 'obsolete', 'successor_id' => $successor,
        'successor_kind' => $kind, 'retired_reason' => $reason];
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([$row], 1, 25));
    $component = Livewire::test(TranslationWorkbench::class);
    $component->assertSee('Status')->assertSee('Archived')->assertDontSeeHtml('href="vscode:');
    if ($badge !== null) {
        $component->assertSee($badge);
    } else {
        $dom = new DOMDocument;
        @$dom->loadHTML($component->html());
        $badges = (new DOMXPath($dom))->query('//*[@data-flux-badge]');
        foreach ($badges as $badgeElement) {
            expect(trim($badgeElement->textContent))->not->toBeIn(['Deleted', 'Moved', 'Replaced']);
        }
    }
    if ($successor !== null) {
        $component->assertSee('Successor finding: #'.$successor)
            ->assertSee($kind === 'nested_updated'
                ? 'A nested replacement updated the recorded expression of this enclosing call.'
                : 'The successor finding replaces this archived finding.');
    }
})->with([
    'deleted' => [null, null, 'Absent from completed scan inventory', 'Deleted'],
    'moved' => [42, 'moved', 'Unique same-file movement', 'Moved'],
    'replaced' => [43, 'replaced', 'Published source rewrite', 'Replaced'],
    'nested update' => [44, 'nested_updated', 'Updated enclosing call', 'Enclosing call updated'],
    'unknown reason' => [null, null, 'Old archival reason', null],
]);

it('renders shortened source paths with optional source positions', function ($path, $side, $length, $expected) {
    $html = Blade::render(
        '<x-translation-workbench::ui.common.path-preview :path="$path" :side="$side" :length="$length" :line="12" :column="3" />',
        compact('path', 'side', 'length')
    );
    expect($html)->toContain($expected.':12:3', e($path.':12:3'))
        ->not->toContain('Line:', 'Column:');
})->with([
    ['abcdefghij', 'left', 4, 'abcd...'],
    ['abcdefghij', 'right', 4, '...ghij'],
    ['abcdefghij', 'center', 5, 'abc...ij'],
    ['äöüabcdef', 'right', 7, '...üabcdef'],
    ['a\\b.php', 'right', 40, 'a/b.php'],
]);

it('omits absent path positions and escapes path text', function () {
    $html = Blade::render(
        '<x-translation-workbench::ui.common.path-preview path="&lt;file&gt;.php" />'
    );
    expect($html)->not->toContain('Line:', 'Column:', '<file>');
});

it('sorts review independently while preserving search and page size', function () {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->set('reviewSearch', 'save')->set('reviewPerPage', 50)
        ->call('setPage', 2, 'findingsPage')->call('setPage', 3, 'reviewPage')
        ->call('sortReview', 'key')->assertSet('reviewSort', 'key')->assertSet('reviewDirection', 'asc')
        ->assertSet('paginators.reviewPage', 1)->assertSet('paginators.findingsPage', 2)
        ->assertSet('reviewSearch', 'save')->assertSet('reviewPerPage', 50)
        ->call('sortReview', 'key')->assertSet('reviewDirection', 'desc')
        ->call('sortReview', 'language')->assertSet('reviewSort', 'language')->assertSet('reviewDirection', 'asc')
        ->call('sortReview', 'submitted')->assertSet('reviewSort', 'submitted')->assertSet('reviewDirection', 'asc')
        ->call('sortReview', 'invalid')->assertSet('reviewSort', 'submitted');
});

it('resets only the corresponding page when separate task filters change', function ($property, $page) {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->call('setPage', 2, 'findingsPage')->call('setPage', 3, $page)
        ->set($property, '12')
        ->assertSet('paginators.'.$page, 1)->assertSet('paginators.findingsPage', 2)
        ->assertSet($property, '12');
})->with([
    ['translationKeyId', 'translationsPage'],
    ['reviewKeyId', 'reviewPage'],
    ['reviewLanguage', 'reviewPage'],
    ['publicationKeyId', 'publicationPage'],
    ['publicationLanguage', 'publicationPage'],
    ['publishedKeyId', 'publishedPage'],
    ['publishedLanguage', 'publishedPage'],
]);

it('sorts publication worklists without losing their filters', function ($stem, $column) {
    translationWorkbenchFixture();
    $action = 'sort'.ucfirst($stem);
    Livewire::test(TranslationWorkbench::class)
        ->set($stem.'Search', 'save')->set($stem.'Language', 'de')->set($stem.'KeyId', '12')
        ->set($stem.'PerPage', 50)->call('setPage', 2, 'findingsPage')->call('setPage', 3, $stem.'Page')
        ->call($action, $column)->assertSet($stem.'Sort', $column)->assertSet($stem.'Direction', 'asc')
        ->assertSet('paginators.'.$stem.'Page', 1)->assertSet('paginators.findingsPage', 2)
        ->assertSet($stem.'Search', 'save')->assertSet($stem.'Language', 'de')
        ->assertSet($stem.'KeyId', '12')->assertSet($stem.'PerPage', 50)
        ->call($action, $column)->assertSet($stem.'Direction', 'desc')
        ->call($action, 'invalid')->assertSet($stem.'Sort', $column);
})->with([
    ['publication', 'key'], ['publication', 'language'],
    ['published', 'key'], ['published', 'language'], ['published', 'working'], ['published', 'published'],
]);

it('shows the immutable suggested key separately from an assigned translation key', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([$context['finding']], 1, 25));
    $editor->shouldNotReceive('workingFindingHistory');
    $panel = Livewire::test(TranslationWorkbench::class)
        ->assertSee('Suggested key')->assertSee('fixture.original.save')->assertSee('ui.button.save')
        ->assertDontSee('Missing suggested key');
    $dom = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);

    expect($dom->querySelector('a[href$="workingFinding=11&locale=de"][target="_blank"]'))->not->toBeNull();
});

it('shows an unassigned finding suggestion without presenting it as an assignment', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $row = [...$context['finding'], 'key_id' => null, 'full_name' => null];
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([$row], 1, 25));
    Livewire::test(TranslationWorkbench::class)->assertSee('fixture.original.save')->assertSee('Not assigned')
        ->assertDontSeeHtml('workingFinding=11');
});

it('shows candidate status without a badge counter in the individual All view', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([$context['finding']], 1, 25));
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => ['candidates' => 6, 'shared' => 0]]);
    $component = Livewire::test(TranslationWorkbench::class)->set('status', 'all')->assertSee('All compact');
    $dom = new DOMDocument;
    @$dom->loadHTML($component->html());
    $badges = (new DOMXPath($dom))->query('//*[@data-flux-badge]');
    $texts = [];
    foreach ($badges as $badge) {
        $texts[] = trim($badge->textContent);
    }
    expect($texts)->toContain('Shared candidate')->not->toContain('Shared candidate · 6');
});

it('keeps the archived preference while Archived selection overrides it and resets pagination', function () {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->assertSet('includeArchived', false)
        ->assertSee('Active compact')
        ->call('setPage', 3, 'findingsPage')
        ->call('toggleArchived')
        ->assertSet('includeArchived', true)
        ->assertSet('paginators.findingsPage', 1)
        ->call('toggleArchived')
        ->set('status', 'obsolete')
        ->call('toggleArchived')
        ->assertSet('includeArchived', false)
        ->set('status', 'all')
        ->assertSet('includeArchived', false);
});

it('protects the reviewed shared assignment plan against client updates', function () {
    translationWorkbenchFixture();
    Livewire::test('translation-workbench.entries')->set('sharedAssignmentPlan', ['findings' => [['id' => 12]]]);
})->throws(CannotUpdateLockedPropertyException::class);

it('invalidates a reviewed shared assignment when its reason changes', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $reference = [...$context['finding'], 'literal' => 'Save', 'namespace' => ''];
    $candidate = [...$reference, 'id' => 12, 'key_id' => null];
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => $reference]);
    $editor->shouldReceive('sharedFindings')->andReturn(new LengthAwarePaginator([$reference, $candidate], 2, 25));
    $editor->shouldReceive('previewSharedAssignment')->once()->with(11, ['12'])->andReturn([
        'reference' => $reference, 'findings' => [$candidate],
    ]);
    $editor->shouldNotReceive('assignShared');

    Livewire::test('translation-workbench.entries')->call('openShared', 11)
        ->set('sharedSelection', ['12'])->set('sharedReason', 'Same meaning')
        ->call('reviewSharedAssignment')->assertSet('sharedConfirmOpen', true)
        ->set('sharedReason', 'Updated explanation')
        ->assertSet('sharedConfirmOpen', false)->assertSet('sharedAssignmentPlan', [])
        ->assertSet('sharedSelection', ['12'])
        ->call('assignSharedFindings')->assertHasErrors('sharedAssignment');
});

it('requires a reviewed shared assignment before writing any links', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldNotReceive('assignShared');
    Livewire::test(TranslationWorkbench::class)
        ->call('assignSharedFindings')
        ->assertHasErrors('sharedAssignment')
        ->assertNotDispatched('buergerfrs:remove-notice');
});

it('returns to the finding editor after confirming shared assignment and preserves unsaved drafts', function (bool $visible) {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('recentHistory')->with(11)->times($visible ? 2 : 1)->andReturn([]);
    $editor->shouldReceive('inspectForEditor')->once()->with(11, 'de')->andReturn($context);
    $reference = [...$context['finding'], 'literal' => 'Save', 'namespace' => ''];
    $plan = ['reference' => $reference, 'findings' => [$reference]];
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => $reference]);
    $editor->shouldReceive('sharedFindings')->andReturn(new LengthAwarePaginator([$reference], 1, 25));
    $editor->shouldReceive('previewSharedAssignment')->with(11, ['11'])->once()->andReturn($plan);
    $editor->shouldReceive('assignShared')->with($plan, 7, 'Same meaning')->once()->andReturn(['key' => 8]);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('findingHistoryOpen', true)->set('findingHistoryOpen', $visible)
        ->set('value', 'Unsaved translation')->set('sourceLanguageValue', 'Unsaved source')
        ->call('openShared', 11)->set('sharedSelection', ['11'])->set('sharedReason', 'Same meaning')
        ->assertSee('Preparing shared key assignment preview')
        ->call('reviewSharedAssignment')->assertSet('sharedConfirmOpen', true);
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $dom->querySelectorAll('button[wire\\:click="assignSharedFindings"]');
    expect($buttons)->toHaveCount(1)
        ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($buttons[0]->getAttribute('wire:target'))->toBe('assignSharedFindings');
    $overlay = $dom->querySelector('dialog[data-modal="workbench-shared-assignment-confirmation"] > [data-workbench-modal-loading]');
    expect($overlay->getAttribute('wire:target'))->toBe('assignSharedFindings')
        ->and(json_decode($overlay->getAttribute('data-loading-labels'), true))->toBe(['assignSharedFindings' => __('Saving shared key assignment …')])
        ->and($overlay->querySelector('[x-text="loadingText"]'))->not->toBeNull();
    $component->call('assignSharedFindings')->assertHasNoErrors()
        ->assertSet('sharedConfirmOpen', false)->assertSet('sharedOpen', false)
        ->assertSet('editorOpen', true)->assertSet('selected', 11)
        ->assertSet('context.history', $visible ? [] : null)
        ->assertSet('value', 'Unsaved translation')->assertSet('sourceLanguageValue', 'Unsaved source')
        ->assertSet('sharedSelection', [])->assertSet('sharedAssignmentPlan', [])
        ->assertNotDispatched('workbench-select-translation-draft')
        ->assertDispatched('buergerfrs:remove-notice', id: 'workbench-response:'.$component->id().':assignSharedFindings')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['text'] === 'Findings linked: 1 · Key record #8.');
})->with([true, false]);

it('groups shared checkboxes without replacing selections from other pages or changing assignments', function () {
    [$editor] = translationWorkbenchFixture();
    $literal = "\n<Save>\nNext line\n";
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => ['status' => 'active', 'key_id' => 8, 'literal' => $literal]]);
    $row = ['path' => 'example.blade.php', 'source_line' => 1, 'source_column' => 1, 'suggested_key' => 'example.save', 'full_name' => 'ui.button.save', 'literal' => $literal];
    $editor->shouldReceive('sharedFindings')->with(11, 1, 25, '', 'asc')->andReturn(new LengthAwarePaginator([
        [...$row, 'id' => 11, 'key_id' => 8],
        [...$row, 'id' => 12, 'key_id' => null],
        [...$row, 'id' => 13, 'key_id' => 9],
        [...$row, 'id' => 14, 'key_id' => 8],
        [...$row, 'id' => 15, 'key_id' => 9, 'literal' => 'Different'],
    ], 5, 25));
    $editor->shouldReceive('sharedFindings')->with(11, 1, 10, '', 'asc')->andReturn(new LengthAwarePaginator([], 0, 10));
    foreach (['asc', 'desc'] as $direction) {
        $editor->shouldReceive('sharedFindings')->with(11, 1, 25, 'source', $direction)->andReturn(new LengthAwarePaginator([], 0, 25));
    }
    $editor->shouldNotReceive('assignShared');
    $component = Livewire::test(TranslationWorkbench::class)
        ->call('openShared', 11)
        ->assertSeeHtml('data-flux-checkbox-group')
        ->assertDontSeeHtml('wire:click="toggleSharedPageSelection"')
        ->assertSeeHtml('&lt;Save&gt;<br />')
        ->assertDontSeeHtml('whitespace-pre-line');

    $reasonDisabled = function () use ($component): bool {
        $dom = new DOMDocument;
        @$dom->loadHTML($component->html());

        return (new DOMXPath($dom))->query('//ui-select[@*[name()="wire:model.live"]="sharedReason"]')->item(0)->hasAttribute('disabled');
    };
    expect($reasonDisabled())->toBeTrue();
    $component->set('sharedSelection', ['12']);
    expect($reasonDisabled())->toBeFalse();
    $component->set('sharedSelection', []);
    expect($reasonDisabled())->toBeTrue();

    $component->set('sharedSelection', ['99', '12'])
        ->set('sharedConfirmOpen', true)
        ->set('sharedSelection', ['99', '12', '13'])
        ->assertSet('sharedConfirmOpen', false)
        ->assertSet('sharedSelection', ['99', '12', '13'])
        ->set('sharedSelection', ['99'])
        ->assertSet('sharedSelection', ['99']);

    $component->set('sharedPerPage', 10)->assertSet('sharedSelection', ['99'])
        ->assertSet('paginators.sharedFindingsPage', 1)
        ->set('sharedPerPage', 25);

    $component->call('sortSharedFindings', 'source')->assertSet('sharedDirection', 'asc')
        ->call('sortSharedFindings', 'source')->assertSet('sharedDirection', 'desc')
        ->assertSet('sharedSelection', ['99']);

    $isDisabled = function () use ($component): bool {
        $buttons = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)
            ->querySelectorAll('button[wire\\:click="reviewSharedAssignment"]');
        expect($buttons)->toHaveCount(1)
            ->and($buttons[0]->getAttribute('wire:target'))->toBe('sharedReason, sharedSelection, reviewSharedAssignment')
            ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled');

        return $buttons[0]->hasAttribute('disabled');
    };
    expect($isDisabled())->toBeTrue();
    $component->set('sharedReason', '   ')->call('reviewSharedAssignment')->assertHasErrors('sharedReason')
        ->set('sharedReason', 'Same meaning')->assertHasNoErrors('sharedReason');
    expect($isDisabled())->toBeFalse();
    $component->set('sharedReason', '');
    expect($isDisabled())->toBeTrue();
});

it('returns to shared candidates with selection and review enabled after assigning the reference key', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $assigned = $context['finding'];
    $context['finding'] = [...$assigned, 'key_id' => null, 'link_id' => null, 'full_name' => null];
    $context['published'] = [];
    $candidate = [...$context['finding'], 'id' => 12, 'literal' => 'Save'];
    $editor->shouldReceive('inspectForEditor')->andReturnUsing(function () use (&$context) {
        return $context;
    });
    $editor->shouldReceive('sharedSummaries')->andReturnUsing(function () use (&$context) {
        $finding = $context['finding'];

        return [11 => [...$finding, 'literal' => 'Save', 'candidates' => 2, 'shared' => $finding['key_id'] ? 1 : 0, 'namespace' => '']];
    });
    $editor->shouldReceive('sharedFindings')->andReturnUsing(function () use (&$context, $candidate) {
        return new LengthAwarePaginator([[...$context['finding'], 'literal' => 'Save'], $candidate], 2, 25);
    });
    $editor->shouldReceive('assign')->once()->with(11, 8, null, 7, 'Same meaning', null)
        ->andReturnUsing(function () use (&$context, $assigned) {
            $context['finding'] = $assigned;

            return ['key' => 8];
        });
    $editor->shouldReceive('selectableSharedFindingIds')->with(11, 8)->andReturn([12]);
    $plan = ['reference' => [...$assigned, 'literal' => 'Save', 'namespace' => ''], 'findings' => [$candidate]];
    $editor->shouldReceive('previewSharedAssignment')->with(11, ['12'])->once()->andReturn($plan);
    $editor->shouldReceive('assignShared')->with($plan, 7, 'Same meaning')->once()->andReturn(['key' => 8]);
    $editor->shouldNotReceive('saveDrafts');
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);

    Livewire::test(TranslationWorkbench::class)->call('openShared', 11)
        ->assertSee(__('Assign a key to the active reference finding first.'))
        ->assertSeeHtml('wire:click="assignSharedReferenceKey"')
        ->call('assignSharedReferenceKey')->assertSet('sharedOpen', false)->assertSet('editorOpen', true)
        ->assertDispatched('workflow-focus', target: 'workbench-key-assignment')
        ->set('assignmentKey', 'ui.button.save')->set('assignmentReason', 'Same meaning')
        ->call('confirmAssignment')->call('assign')->assertHasNoErrors()
        ->assertDispatched('workbench-tab-counts-invalidated')
        ->assertSet('sharedOpen', true)->assertSet('sharedReference.key_id', 8)
        ->assertSet('value', 'Save')->assertNotDispatched('workbench-select-translation-draft')
        ->assertSeeHtml('wire:click="reviewSharedAssignment"')
        ->call('toggleAllSharedSelection')->assertSet('sharedSelection', ['12'])
        ->set('sharedReason', 'Same meaning')->call('reviewSharedAssignment')
        ->assertHasNoErrors()->assertSet('sharedConfirmOpen', true)
        ->call('assignSharedFindings')->assertHasNoErrors()
        ->assertSet('sharedConfirmOpen', false)->assertSet('sharedOpen', false)
        ->assertSet('editorOpen', true)->assertSet('value', 'Save')
        ->assertDispatched('workbench-select-translation-draft');
});

it('selects and clears eligible shared findings across every page before review', function () {
    [$editor] = translationWorkbenchFixture();
    $reference = ['id' => 11, 'status' => 'active', 'key_id' => 8, 'literal' => 'Save', 'full_name' => 'ui.button.save'];
    $eligible = range(12, 116);
    $selected = array_map('strval', $eligible);
    $row = ['path' => 'example.blade.php', 'source_line' => 1, 'source_column' => 1, 'suggested_key' => 'example.save', 'full_name' => null, 'literal' => 'Save'];
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => $reference]);
    $editor->shouldReceive('selectableSharedFindingIds')->with(11, 8)->twice()->andReturn($eligible);
    $editor->shouldReceive('selectableSharedFindingCounts')->with(11, 8, Mockery::type('array'))
        ->andReturnUsing(fn ($finding, $key, $selection) => [
            'total' => count($selected),
            'selected' => count(array_intersect($selected, $selection)),
        ]);
    $rows = [$row + ['id' => 11, 'key_id' => 8], ...array_map(fn ($id) => $row + ['id' => $id, 'key_id' => null], $eligible)];
    $editor->shouldReceive('sharedFindings')->andReturnUsing(fn ($finding, $page, $size) => new LengthAwarePaginator(array_slice($rows, ($page - 1) * $size, $size), count($rows), $size, $page,
        ['pageName' => 'sharedFindingsPage']));
    $editor->shouldReceive('previewSharedAssignment')->once()->with(11, $selected)->andReturn([
        'reference' => $reference, 'findings' => array_map(fn ($id) => $row + ['id' => $id, 'key_id' => null], $eligible),
    ]);
    $editor->shouldNotReceive('assignShared');

    Livewire::test(TranslationWorkbench::class)->call('openShared', 11)
        ->assertSee('(24)')->assertSee('(105)')->assertSeeHtml('aria-label="All pages (105)"')
        ->set('sharedSelection', ['12'])
        ->assertSeeHtml('data-mixed="true"')->assertDontSeeHtml('@js($allPagesMixed)')
        ->call('toggleAllSharedSelection')->assertSet('sharedSelection', $selected)->assertSeeHtml('data-mixed="false"')
        ->call('setPage', 2, 'sharedFindingsPage')->assertSet('sharedSelection', $selected)->assertSee('#37')->assertSee('(25)')
        ->set('sharedReason', 'Same meaning')->call('reviewSharedAssignment')->assertHasNoErrors()
        ->assertSet('sharedConfirmOpen', true)
        ->call('toggleAllSharedSelection')->assertSet('sharedSelection', [])->assertSet('sharedConfirmOpen', false);
});

it('loads only the requested page of linked findings when expanded', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('linkedFindings')->once()->with(8, 1, 25)->andReturn(new LengthAwarePaginator(
        [['id' => 501, 'path' => 'first-linked.php', 'source_line' => 4]], 26, 25, 1, ['pageName' => 'linkedFindingsPage']
    ));
    $editor->shouldReceive('linkedFindings')->once()->with(8, 2, 25)->andReturn(new LengthAwarePaginator(
        [['id' => 502, 'path' => 'next-linked.php', 'source_line' => 8]], 26, 25, 2, ['pageName' => 'linkedFindingsPage']
    ));

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->assertSet('linkedFindingsOpen', false)
        ->assertDontSee('first-linked.php')
        ->set('linkedFindingsOpen', true)->assertSee('first-linked.php')->assertDontSee('next-linked.php');

    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $dom->querySelectorAll('button[wire\\:click="open(501)"]');
    expect($buttons->length)->toBe(1)
        ->and($buttons->item(0)->querySelectorAll('svg[data-flux-icon]:not(.animate-spin)')->length)->toBe(1);

    $component->call('setPage', 2, 'linkedFindingsPage')->assertSee('next-linked.php')->assertDontSee('first-linked.php')
        ->assertSeeHtml('wire:click="open(502)"')->assertDontSeeHtml('wire:click="open(501)"')
        ->set('linkedFindingsOpen', false)->assertDontSee('next-linked.php');
});

it('keeps already assigned shared checkboxes visible and disables select all when none remain', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $reference = [...$context['finding'], 'literal' => 'Save', 'candidates' => 2, 'shared' => 2, 'assignment_reason' => 'Use the same meaning.'];
    $rows = [$reference, [...$reference, 'id' => 12]];
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => $reference]);
    $editor->shouldReceive('sharedFindings')->andReturn(new LengthAwarePaginator($rows, 2, 25));
    $editor->shouldReceive('sharedAssignmentReason')->twice()->with(11)->andReturn('Saved shared assignment reason.');
    $editor->shouldNotReceive('assignShared');
    $component = Livewire::test(TranslationWorkbench::class)->call('openShared', 11)
        ->assertSet('sharedReason', 'Saved shared assignment reason.')
        ->set('sharedReason', 'Temporary choice')
        ->call('openShared', 11)
        ->assertSet('sharedReason', 'Saved shared assignment reason.');
    $dom = new DOMDocument;
    @$dom->loadHTML($component->html());
    $xpath = new DOMXPath($dom);
    $checkboxes = $xpath->query('//ui-checkbox[@disabled and @checked]');
    expect($checkboxes->length)->toBe(2);
    foreach ($checkboxes as $checkbox) {
        expect($checkbox->hasAttribute('disabled'))->toBeTrue()
            ->and($checkbox->hasAttribute('checked'))->toBeTrue()
            ->and($checkbox->hasAttribute('wire:model.live'))->toBeFalse();
    }
    $buttons = $xpath->query('//ui-checkbox[@all]');
    expect($buttons->length)->toBe(1)
        ->and($buttons->item(0)->hasAttribute('disabled'))->toBeTrue();
    $component->assertSet('sharedSelection', [])->assertSee('Use the same meaning.')->assertSee('Already assigned');
    $reason = $xpath->query('//ui-select[@*[name()="wire:model.live"]="sharedReason"]')->item(0);
    expect($reason->hasAttribute('disabled'))->toBeTrue();
    expect($xpath->query('.//ui-option[@value="Saved shared assignment reason."]', $reason)->length)->toBe(1);
});

it('uses a language toggle only when source and target differ', function () {
    $render = fn ($target) => Blade::render(
        '<x-translation-workbench::ui.common.input-language-selector wire:model.live="inputLocale" :target="$target" :countries="$countries" focus="reason-text" />',
        ['target' => $target, 'countries' => ['en' => 'GB', 'de' => 'DE']]);
    expect($render('de'))->toContain('data-flux-toggle')->not->toContain('data-flux-radio');
    expect($render('en'))->not->toContain('data-flux-toggle')->not->toContain('data-flux-radio');
});

it('keeps the reason input language separate from source and target translation languages', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('saveDrafts')->once()->with(11, 8, 4,
        ['en' => ['value' => 'Save', 'revision' => null], 'de' => ['value' => 'Speichern', 'revision' => null]],
        7, 'Formulierung verbessert', 'de')->andReturn([]);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('value', 'Speichern')->call('openChangeReason', 'Formulierung verbessert')
        ->assertSet('newChangeReasonLocale', 'de')->assertSeeHtml('lang="de"')
        ->assertSeeHtml('wire:key="change-reason-input-de"')
        ->set('newChangeReasonLocale', 'en')->assertSeeHtml('lang="en"')
        ->assertSeeHtml('wire:key="change-reason-input-en"')
        ->assertSet('newChangeReason', 'Formulierung verbessert')->assertSet('value', 'Speichern')
        ->set('newChangeReasonLocale', 'fr')->call('createChangeReason')->assertHasErrors('newChangeReasonLocale')
        ->set('newChangeReasonLocale', 'de')->call('createChangeReason')->assertHasNoErrors('newChangeReasonLocale')
        ->call('saveDraft')->assertHasNoErrors();
});

it('restores a known reason language and does not guess a historical reason language', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('reasonLocales')->with('assignment')->andReturn(['Known reason' => 'en', 'Historical reason' => null]);
    $editor->shouldReceive('assign')->once()->with(11, 8, 4, 7, 'Historical reason', null)->andReturn(['key' => 8, 'link' => 4]);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->call('openAssignmentReason', 'Known reason')->assertSet('newAssignmentReasonLocale', 'en')
        ->set('assignmentReasonOpen', false)
        ->set('assignmentReason', 'Historical reason')->call('confirmAssignment')->call('assign')->assertHasNoErrors();
});

it('keeps a newly created shared assignment reason separate from the individual reason', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('assignmentReason', 'Individual reason')
        ->call('openAssignmentReason', 'Shared meaning across contexts', true)
        ->call('createAssignmentReason')
        ->assertSet('sharedReason', 'Shared meaning across contexts')
        ->assertSet('assignmentReason', 'Individual reason');
});

it('shows Shared key instead of Shared candidate once the finding shares its assigned key', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([$context['finding']], 1, 25));
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => ['candidates' => 6, 'shared' => 3]]);
    $component = Livewire::test(TranslationWorkbench::class)->set('status', 'all');
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $labels = array_map(fn ($badge) => trim($badge->textContent),
        iterator_to_array($dom->querySelectorAll('table [data-flux-badge]')));
    expect($labels)->toContain(__('Shared key').' · 3')
        ->not->toContain(__('Shared candidate'), __('Shared key in use'));
});

it('shows the shared assignment count on the matching findings button when the key is shared', function (int $shared, int $candidates, ?string $color, string $suffix) {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => ['candidates' => $candidates, 'shared' => $shared]]);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11);
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $dom->querySelectorAll('#workbench-key-assignment button[wire\\:click="openShared(11)"]');
    if ($color === null) {
        expect($buttons)->toHaveCount(0);

        return;
    }

    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect($button->getAttribute('class'))->toContain('var(--color-'.$color.'-50)')
        ->and(trim(preg_replace('/\s+/', ' ', $button->textContent)))->toBe(__('View matching findings').$suffix);
})->with([
    'no other finding' => [1, 1, null, ''],
    'matching candidates only' => [1, 2, 'sky', ''],
    'shared assignment' => [2, 1, 'green', ' · 2'],
    'shared assignment with candidates' => [3, 6, 'green', ' · 3'],
]);

it('keeps the assignment filter independent from status and resets the findings page', function () {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->assertSet('status', 'open')->assertSet('unassignedOnly', false)
        ->call('setPage', 3, 'findingsPage')->call('toggleUnassigned')
        ->assertSet('unassignedOnly', true)->assertSet('paginators.findingsPage', 1)
        ->set('status', 'all')->assertSet('unassignedOnly', true)
        ->call('toggleUnassigned')->assertSet('unassignedOnly', false);
});

it('creates workflow reasons from the search text only in the intended field', function (string $field) {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldNotReceive('assign');
    $editor->shouldNotReceive('saveDrafts');
    Livewire::test(TranslationWorkbench::class)
        ->set('assignmentReason', 'Keep this assignment reason')
        ->call('openWorkflowReason', $field, '  Context-specific reason  ')
        ->assertSet('newWorkflowReason', 'Context-specific reason')
        ->call('createWorkflowReason')->assertHasNoErrors()
        ->assertSet($field, 'Context-specific reason')
        ->assertSet('assignmentReason', 'Keep this assignment reason')
        ->assertSet('workflowReasonOpen', false);
})->with(['reviewReason', 'reviewBatchReason', 'publicationReason', 'closureReason', 'sourceReason', 'sourceCloseReason', 'scanUsageReason']);

it('rejects empty workflow reasons and arbitrary property targets', function () {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->call('openWorkflowReason', 'publicationReason', '  ')
        ->call('createWorkflowReason')->assertHasErrors('newWorkflowReason')
        ->assertSet('publicationReason', '');
    Livewire::test(TranslationWorkbench::class)
        ->call('openWorkflowReason', 'testToken', 'must not be assigned')
        ->assertStatus(422);
});

it('offers review reasons in both review forms without mixing publication reasons', function () {
    translationWorkbenchFixture();
    $component = Livewire::test(TranslationWorkbench::class)
        ->call('openWorkflowReason', 'reviewReason', 'New review explanation')
        ->call('createWorkflowReason');
    expect($component->instance()->workflowReasonOptions('reviewBatchReason'))->toContain('New review explanation');
    expect($component->instance()->workflowReasonOptions('publicationReason'))->not->toContain('New review explanation');
});

it('uses workflow states supplied with the finding page without querying again', function (array $states) {
    [$editor, $context] = translationWorkbenchFixture();
    $page = new FindingPage([$context['finding']], 1, 25);
    $page->workflowStates = $states;
    $editor->shouldReceive('page')->andReturn($page);
    $editor->shouldNotReceive('workflowStates');

    Livewire::test(TranslationWorkbench::class)->assertViewHas('findingWorkflowStates', $states);
})->with([
    'no revisions' => [[]],
    'published' => [[11 => [['locale' => 'de', 'revision' => 2, 'state' => 'published', 'published_revision' => 2]]]],
]);

it('loads workflow states only for active assigned rows and keeps all shared summaries', function (array $kinds, array $workflowIds) {
    [$editor, $context] = translationWorkbenchFixture();
    $rows = [];
    foreach ($kinds as $id => $kind) {
        $rows[] = array_replace($context['finding'], ['id' => $id], match ($kind) {
            'free' => ['key_id' => null, 'link_id' => null, 'full_name' => null],
            'archived' => ['status' => 'obsolete', 'retired_reason' => 'Moved'],
            default => [],
        });
    }
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator($rows, count($rows), 25));
    if ($workflowIds) {
        $editor->shouldReceive('workflowStates')->once()->with($workflowIds)->andReturn([]);
    } else {
        $editor->shouldNotReceive('workflowStates');
    }
    if ($rows) {
        $editor->shouldReceive('sharedSummaries')->once()->with(array_keys($kinds))->andReturn([]);
    } else {
        $editor->shouldNotReceive('sharedSummaries');
    }
    Livewire::test(TranslationWorkbench::class)->assertViewHas('rows', fn ($page) => $page->items() === $rows && $page->total() === count($rows));
})->with([
    'empty' => [[], []],
    'unassigned' => [[11 => 'free', 12 => 'free'], []],
    'mixed' => [[11 => 'assigned', 12 => 'free', 13 => 'archived', 14 => 'assigned'], [11, 14]],
    'assigned' => [[11 => 'assigned', 12 => 'assigned'], [11, 12]],
]);

it('renders per-language workflow badges rather than marking the whole finding published', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('page')->andReturn(new LengthAwarePaginator([$context['finding']], 1, 25));
    $editor->shouldReceive('workflowStates')->andReturn([11 => [
        ['locale' => 'en', 'revision' => 1, 'state' => 'draft', 'published_revision' => null],
        ['locale' => 'de', 'revision' => 2, 'state' => 'published', 'published_revision' => 2],
    ]]);
    Livewire::test(TranslationWorkbench::class)->assertSee('Draft · en')->assertSee('Published · de');
});

it('offers English together with the main language for one explicit review', function () {
    [$editor, $context] = generationReviewFixture();
    $context['sourceRevision'] = 18;
    $context['sourceText'] = 'English source';
    $source = $context;
    $source['revision'] = ['id' => 18, 'value' => 'English source'];
    $source['review']['fingerprint'] = str_repeat('b', 64);
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('inspectForEditor')->with(11, 'en')->andReturn($source);
    $editor->shouldReceive('reviewMany')->once()
        ->with([18 => str_repeat('b', 64), 19 => str_repeat('a', 64)], true, 7, 'Reviewed both languages')->andReturn([]);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->call('confirmReview', true)->assertSet('reviewLocales', ['en', 'de'])
        ->set('reviewReason', 'Reviewed both languages')->call('review')->assertHasNoErrors();
});

it('does not discard unsaved English when approving only the target language', function () {
    [$editor, $context] = generationReviewFixture();
    $context['sourceRevision'] = 18;
    $context['sourceText'] = 'English source';
    $source = $context;
    $source['revision'] = ['id' => 18, 'value' => 'English source'];
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('inspectForEditor')->with(11, 'en')->andReturn($source);
    $editor->shouldNotReceive('review');
    $editor->shouldNotReceive('reviewMany');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('sourceLanguageValue', 'Unsaved English')->call('confirmReview', true)
        ->set('reviewLocales', ['de'])->set('reviewReason', 'Review target')
        ->call('review')->assertHasErrors('review')->assertSet('sourceLanguageValue', 'Unsaved English');
});

it('groups only variants with the same workflow status and retains the exact languages in the tooltip', function () {
    $states = [];
    foreach (['de' => 'published', 'de-AT' => 'published', 'de-CH' => 'published', 'de-IT' => 'draft'] as $locale => $state) {
        $states[] = ['locale' => $locale, 'state' => $state, 'revision' => count($states) + 1, 'published_revision' => null];
    }
    $html = view('translation-workbench::livewire.translation-workbench.shared.finding-workflow-status', [
        'workflowFinding' => ['id' => 11, 'key_id' => 8],
        'findingWorkflowStates' => [11 => $states],
        'translationFlagCountries' => ['de' => 'DE', 'de-IT' => 'IT'],
    ])->render();
    expect($html)->toContain('aria-label="Published · de (+2)"', 'aria-label="Draft · de-IT"', 'de-AT', 'de-CH')
        ->not->toContain('(+3)');
});

it('renders an executable create-reason action and opens the workflow reason modal', function () {
    [$editor, $context] = generationReviewFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)->call('confirmReview', true);
    $dom = new DOMDocument;
    @$dom->loadHTML($component->html());
    $xpath = new DOMXPath($dom);
    $actions = [];
    foreach ($xpath->query('//*[@*[name()="wire:click"]]') as $node) {
        $action = $node->getAttribute('wire:click');
        if (str_contains($action, 'openWorkflowReason')) {
            $actions[] = $action;
        }
    }
    expect($actions)->toContain("openWorkflowReason('reviewReason', reasonSearch)");
    foreach ($actions as $action) {
        expect($action)->not->toContain('@js', '$reasonField');
    }
    $component->call('openWorkflowReason', 'reviewReason', 'Check terminology')
        ->assertSet('workflowReasonOpen', true)->assertSet('reviewOpen', true)
        ->assertSee('Create a review reason')->assertSeeHtml('data-flux-toggle')
        ->assertSet('newWorkflowReasonLocale', 'de')
        ->set('newWorkflowReasonLocale', 'en')->assertSeeHtml('lang="en"')
        ->assertSet('newWorkflowReason', 'Check terminology')
        ->call('createWorkflowReason')->assertHasNoErrors()
        ->assertSet('workflowReasonOpen', false)->assertSet('reviewOpen', true)
        ->assertSet('reviewReason', 'Check terminology')
        ->assertSeeHtml('reviewReasonLocale')
        ->set('reviewReasonLocale', 'en')
        ->call('openWorkflowReason', 'reviewReason', 'Checked wording')
        ->assertSet('newWorkflowReasonLocale', 'en')
        ->set('reviewReasonLocale', 'fr')->assertHasErrors('reviewReasonLocale');
});

it('reports an empty or stale review selection with a danger toast', function () {
    [$editor] = translationWorkbenchFixture();
    $message = 'This revision is no longer waiting for review.';
    $editor->shouldReceive('reviewWorklist')->once()->andThrow(new RuntimeException($message));
    Livewire::test(TranslationWorkbench::class)
        ->call('openReviewBatch')->assertHasErrors('selectedReviewRevisions')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['text'] === 'Select at least one revision to review.')
        ->set('selectedReviewRevisions', ['19'])->call('openReviewBatch')->assertSet('reviewBatchOpen', false)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger' && $params['slots']['text'] === $message);
});

it('offers one return and one approval action for the selected revisions', function (int $count, string $approval) {
    translationWorkbenchFixture();
    $batch = [];
    foreach (range(1, $count) as $id) {
        $batch[] = ['context' => ['revision_id' => $id, 'full_name' => 'ui.button.save', 'locale' => 'de', 'value' => 'Speichern']];
    }
    $component = Livewire::test(TranslationWorkbench::class, ['reviewBatch' => $batch, 'reviewBatchOpen' => true]);
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $dialog = $dom->querySelector('dialog[data-modal="workbench-review-batch"]');
    foreach (['false' => __('Return for correction'), 'true' => __($approval)] as $argument => $label) {
        $buttons = $dialog->querySelectorAll('button[wire\\:click="decideReviewBatch('.$argument.')"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect(trim($button->textContent))->toBe($label)
            ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
            ->and($button->getAttribute('wire:target'))->toBe('decideReviewBatch');
    }
})->with([[1, 'Approve revision'], [2, 'Approve revisions']]);

it('marks shared review revisions and keeps batch and individual review controls available', function () {
    view()->share('errors', new ViewErrorBag);
    $tasks = new LengthAwarePaginator([
        ['submission' => 1, 'key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'locale' => 'de', 'revision' => 19, 'occurred_at' => null, 'actor_id' => 7, 'active_findings_count' => 3],
        ['submission' => 2, 'key_id' => 9, 'namespace' => '', 'full_name' => 'ui.button.cancel', 'locale' => 'en', 'revision' => 20, 'occurred_at' => null, 'actor_id' => 7, 'active_findings_count' => 1],
    ], 2, 25);
    $html = view('translation-workbench::livewire.translation-workbench.tabs.review.table', [
        'reviewSearch' => '', 'textSearchOptions' => [],
        'reviewTasks' => $tasks, 'reviewSort' => 'key', 'reviewDirection' => 'asc', 'selectedReviewRevisions' => [],
    ])->render();
    expect($html)->toContain('Shared key', '3 active findings', 'ui-checkbox-group', 'openReviewBatch', 'openReviewBatch(19)', 'selectedReviewRevisions');
    expect(preg_match_all('/>\s*Shared key\s*</', $html))->toBe(1);
    expect($html)->toMatch('/<ui-checkbox\b[^>]*\ball(?:\s|>)/')
        ->not->toContain('toggleVisibleReviewRevisions');
});

it('carries the batch review input language into a new reason without relabeling known reasons', function () {
    [$editor] = generationReviewFixture();
    $editor->shouldReceive('reasonLocales')->with('review')->andReturn(['Bekannter Grund' => 'de']);
    Livewire::test(TranslationWorkbench::class)
        ->set('reviewBatchReasonLocale', 'en')
        ->assertSee('Saving decision for selected revisions')
        ->call('openWorkflowReason', 'reviewBatchReason', 'Checked together')
        ->assertSet('newWorkflowReasonLocale', 'en')
        ->call('createWorkflowReason')->assertHasNoErrors()
        ->assertSet('reviewBatchReason', 'Checked together')
        ->call('openWorkflowReason', 'reviewBatchReason', 'Bekannter Grund')
        ->assertSet('newWorkflowReasonLocale', 'de')
        ->set('reviewBatchReasonLocale', 'fr')->assertHasErrors('reviewBatchReasonLocale');
});

it('offers the language selector for publication reasons and retains the chosen language', function () {
    generationReviewFixture();
    $component = Livewire::test(TranslationWorkbench::class)
        ->set('publicationReasonLocale', 'de')
        ->call('openWorkflowReason', 'publicationReason', 'Veröffentlichung geprüft')
        ->assertSee('Create a publication reason')->assertSeeHtml('data-flux-toggle')
        ->assertSet('newWorkflowReasonLocale', 'de')->assertSeeHtml('lang="de"')
        ->set('newWorkflowReasonLocale', 'en')->assertSeeHtml('lang="en"')
        ->set('newWorkflowReason', 'Checked for publication')->call('createWorkflowReason')
        ->assertHasNoErrors()->assertSet('publicationReason', 'Checked for publication');
    expect($component->get('createdReasonLocales')['publication'][hash('sha256', 'Checked for publication')])->toBe('en');
    $component->set('publicationReasonLocale', 'en')
        ->call('openWorkflowReason', 'publicationReason', 'New publication reason')
        ->assertSet('newWorkflowReasonLocale', 'en')
        ->set('publicationReasonLocale', 'fr')->assertHasErrors('publicationReasonLocale');
});

it('shows and clears assignment errors independently for the key and reason selects', function (string $firstField) {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding']['key_id'] = null;
    $context['finding']['link_id'] = null;
    $context['finding']['full_name'] = null;
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    $values = ['assignmentKey' => 'ui.button.save', 'assignmentReason' => 'Previously saved reason'];
    $secondField = array_key_first(array_diff_key($values, [$firstField => true]));
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->call('confirmAssignment')
        ->assertHasErrors(['assignmentKey' => 'required', 'assignmentReason' => 'required'])
        ->assertSet('confirmOpen', false);
    $scope = 'finding-editor:'.$component->instance()->getId();
    $triggerIsInvalid = function (string $field) use ($component): bool {
        $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

        return $dom->querySelector('[data-editor-error-target="'.$field.'"] [data-flux-select-button]')->hasAttribute('data-invalid');
    };

    foreach (array_keys($values) as $field) {
        expect($triggerIsInvalid($field))->toBeTrue();
        $message = $component->instance()->getErrorBag()->first($field);
        $component->assertDontSee($message)->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger'
            && $params['dataset']['noticeScope'] === $scope
            && $params['dataset']['noticeId'] === $scope.':'.$field
            && $params['dataset']['replaceNoticeId'] === $scope.':'.$field
            && $params['duration'] === 0
            && $params['slots']['text'] === $message
            && $params['action']['event'] === 'workbench-editor-error-focus'
            && $params['action']['dismiss'] === false
            && $params['action']['params']['target'] === $field
            && $params['action']['params']['finding'] === 11);
    }

    $component->set($firstField, $firstField === 'assignmentKey' ? 'ui.' : '  ')
        ->assertHasErrors(array_keys($values))->assertNotDispatched('buergerfrs:remove-notice');
    $component->set($firstField, $values[$firstField])
        ->assertHasNoErrors($firstField)->assertHasErrors($secondField)
        ->assertDispatched('buergerfrs:remove-notice', id: $scope.':'.$firstField)
        ->assertNotDispatched('buergerfrs:remove-notice', id: $scope.':'.$secondField);
    expect($triggerIsInvalid($firstField))->toBeFalse()->and($triggerIsInvalid($secondField))->toBeTrue();

    $component->call('confirmAssignment')->assertHasErrors($secondField)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['action']['params']['target'] === $secondField)
        ->assertNotDispatched('toast-show', fn ($event, $params) => $params['action']['params']['target'] === $firstField);
    $component->set($secondField, $values[$secondField])->assertHasNoErrors()
        ->assertDispatched('buergerfrs:remove-notice', id: $scope.':'.$secondField);
    expect($triggerIsInvalid($secondField))->toBeFalse();
    $component->call('confirmAssignment')->assertHasNoErrors()->assertSet('confirmOpen', true);
})->with(['assignmentKey', 'assignmentReason']);

it('clears only the field corrected through assignment creation', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('assignmentKey', '')->call('confirmAssignment')
        ->assertHasErrors(['assignmentKey', 'assignmentReason']);
    $scope = 'finding-editor:'.$component->instance()->getId();

    $component->call('openAssignmentReason')->call('createAssignmentReason')
        ->assertHasErrors(['assignmentKey', 'assignmentReason', 'newAssignmentReason'])
        ->set('newAssignmentReason', 'Reviewed meaning')->call('createAssignmentReason')
        ->assertHasNoErrors(['assignmentReason', 'newAssignmentReason'])->assertHasErrors('assignmentKey')
        ->assertDispatched('buergerfrs:remove-notice', id: $scope.':assignmentReason')
        ->assertNotDispatched('buergerfrs:remove-notice', id: $scope.':assignmentKey');

    $component->call('openTranslationKey', 'unconfigured.button.save')->call('createTranslationKey')
        ->assertHasErrors(['assignmentKey', 'newTranslationKey'])
        ->set('newTranslationKey', 'ui.button.save_new')->call('createTranslationKey')
        ->assertHasNoErrors()->assertDispatched('buergerfrs:remove-notice', id: $scope.':assignmentKey');
});

it('reports a draft conflict without moving the editor layout or losing entered text', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('saveDrafts')->once()->andThrow(new RuntimeException('The saved revision changed.'));
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('value', 'Keep my translation')->set('reason', 'Reviewing the text')
        ->call('saveDraft')->assertHasErrors('value')
        ->assertSet('value', 'Keep my translation')->assertSet('editorOpen', true)
        ->assertDontSee('The saved revision changed.')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['text'] === 'The saved revision changed.'
            && $params['action']['params']['target'] === 'value');
});

it('keeps reason-modal validation in its own modal rather than directing to the finding editor', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->call('openChangeReason')->set('newChangeReason', '')
        ->call('createChangeReason')->assertHasErrors('newChangeReason')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger'
            && str_ends_with($params['dataset']['noticeId'], ':change-reason:newChangeReason')
            && ! isset($params['action']))
        ->set('newChangeReason', 'x')->assertHasErrors('newChangeReason')->assertNotDispatched('toast-show')
        ->set('newChangeReason', 'Corrected text')->assertHasNoErrors('newChangeReason')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && str_ends_with($params['dataset']['replaceNoticeId'], ':change-reason:newChangeReason'));
});

it('distinguishes a missing change reason from an invalid reason and marks the select', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('saveDrafts');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('reason', '')->call('saveDraft')
        ->assertHasErrors(['reason' => 'required'])
        ->assertSet('editorOpen', true)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['heading'] === 'Required reason is missing'
            && $params['slots']['text'] === 'Select a reason for translation change.'
            && $params['action']['params']['target'] === 'reason');
    $noticeId = 'finding-editor:'.$component->instance()->getId().':reason';
    $component->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['noticeId'] === $noticeId && $params['dataset']['replaceNoticeId'] === $noticeId);
    $triggerIsInvalid = function () use ($component): bool {
        $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);

        return $dom->querySelector('[data-editor-error-target="reason"] [data-flux-select-button]')->hasAttribute('data-invalid');
    };
    $select = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)
        ->querySelector('[data-editor-error-target="reason"]');
    $prefix = $select->previousElementSibling;
    expect($prefix->hasAttribute('data-flux-input-group-prefix'))->toBeTrue()
        ->and($prefix->getAttribute('aria-hidden'))->toBe('true')
        ->and($prefix->querySelector('button, [tabindex]'))->toBeNull();

    expect($triggerIsInvalid())->toBeTrue();
    $component->set('reason', 'x')->assertHasErrors('reason')->assertNotDispatched('buergerfrs:remove-notice')
        ->call('saveDraft')
        ->assertHasErrors(['reason' => 'min'])
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['heading'] === 'Check the field value'
            && $params['action']['params']['target'] === 'reason');
    $component->set('reason', 'Previously saved change reason')->assertHasNoErrors('reason')
        ->assertDispatched('buergerfrs:remove-notice', id: $noticeId);
    expect($triggerIsInvalid())->toBeFalse();

    $component->set('reason', '')->call('saveDraft')->assertHasErrors('reason')
        ->call('openChangeReason')->call('createChangeReason')
        ->assertHasErrors(['reason', 'newChangeReason'])->assertNotDispatched('buergerfrs:remove-notice')
        ->set('newChangeReason', 'Clarify the wording')->call('createChangeReason')
        ->assertHasNoErrors()->assertSet('reason', 'Clarify the wording')
        ->assertDispatched('buergerfrs:remove-notice', id: $noticeId);
    expect($triggerIsInvalid())->toBeFalse();
});

it('reports unsaved drafts as a workflow prerequisite without marking the reason field', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('reviewWorklist');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)->set('value', 'Speichern')
        ->call('submitForReview')->assertHasErrors('submission')->assertHasNoErrors('reason')
        ->assertSet('editorOpen', true)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['heading'] === 'Submission for review blocked'
            && $params['action']['label'] === 'Go to translation drafts'
            && $params['action']['params']['target'] === 'translationValues');
});

it('shows a persisted assignment and only enables assignment actions for a changed selection', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSee('Assigned key')->assertDontSee('New translation key');
    $isDisabled = function () use ($component): bool {
        $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('button[wire\\:click="confirmAssignment"]');
        expect($buttons)->toHaveCount(1);

        return $buttons[0]->hasAttribute('disabled');
    };
    $preview = function () use ($component) {
        $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('button[wire\:click="previewSource"]');
        expect($buttons)->toHaveCount(1);

        return $buttons[0];
    };
    expect($preview()->getAttribute('data-editor-error-target'))->toBe('sourcePreview')
        ->and($preview()->hasAttribute('disabled'))->toBeFalse()
        ->and($preview()->closest('ui-tooltip')->textContent)->toContain('leaves the source file unchanged');
    expect($isDisabled())->toBeTrue();
    $component->set('assignmentKey', 'ui.button.changed')->assertSee('New translation key');
    expect($isDisabled())->toBeFalse();
    expect($preview()->hasAttribute('disabled'))->toBeTrue()
        ->and($preview()->closest('[role="group"]')->getAttribute('tabindex'))->toBe('0')
        ->and($preview()->closest('ui-tooltip')->textContent)->toContain('select the saved key again');
    $component->set('assignmentKey', 'ui.button.save')->assertSee('Assigned key');
    expect($isDisabled())->toBeTrue();
    expect($preview()->hasAttribute('disabled'))->toBeFalse();
    $component->call('open', 11)->assertSee('Assigned key');
    expect($isDisabled())->toBeTrue();
});

it('rejects source preview without an active saved assignment', function (array $changes) {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding'] = $changes + $context['finding'];
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('sourcePreview');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertDontSeeHtml('wire:click="previewSource"')
        ->call('previewSource')->assertHasErrors('sourcePreview')->assertSet('sourcePreviewOpen', false);
})->with([
    'archived' => [['status' => 'obsolete', 'retired_reason' => 'Source removed']],
    'unassigned' => [['key_id' => null, 'link_id' => null]],
    'missing link' => [['link_id' => null]],
]);

it('rejects a pending key change sent with the source preview request', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding']['namespace'] = 'package';
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('sourcePreview');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('assignmentKey', 'package::ui.button.save')
        ->update([findingEditorIslandCall('previewSource')], ['assignmentKey' => 'ui.button.save'])
        ->assertHasErrors('sourcePreview')->assertSet('sourcePreviewOpen', false)->assertSet('sourcePreview', []);
});

it('keeps source-only drafts saveable but blocks empty target text from review', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('saveDrafts')->once()->withArgs(fn ($finding, $key, $link, $drafts) => $drafts['en']['value'] === 'Save' && $drafts['de']['value'] === '')->andReturn([]);
    $editor->shouldNotReceive('reviewWorklist');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('reason', 'Continue this draft later')->call('saveDraft')->assertHasNoErrors();
    $component->set('value', '   ')->call('submitForReview')->assertHasErrors(['value' => 'required'])
        ->assertSet('editorOpen', true);
});

it('requires selected variant text for review without deleting other variant drafts', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $locales = Mockery::mock(TranslationWorkbenchEditorLocales::class);
    $locales->shouldReceive('resolve')->andReturn(['source' => 'en', 'active' => 'de', 'sub' => ['de-AT', 'de-CH']]);
    app()->instance(TranslationWorkbenchEditorLocales::class, $locales);
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('reviewWorklist');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('value', 'Speichern')->set('selectedSubLanguages', ['de-AT', 'de-CH'])
        ->set('subLanguageValues.de-AT', 'Speichern in Österreich')->set('subLanguageValues.de-CH', ' ')
        ->call('submitForReview')->assertHasErrors(['subLanguageValues.de-CH' => 'required'])
        ->assertSet('subLanguageValues.de-AT', 'Speichern in Österreich')
        ->set('value', '')->call('submitForReview')->assertHasErrors(['value' => 'required'])
        ->assertSet('subLanguageValues.de-AT', 'Speichern in Österreich');
});

it('rejects an empty publication selection without opening a preview', function () {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->set('selectedPublicationRevisions', [])->call('openPublicationTask')
        ->assertHasErrors('selectedPublicationRevisions')->assertSet('publicationTaskOpen', false)
        ->assertSet('publicationBatch', []);
});

it('opens the completed tab with workflow history for each finding', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldNotReceive('workingFindingHistory');
    $editor->shouldReceive('latestWorkingEventId')->andReturn(42);
    $editor->shouldReceive('sourceReplacementPage')->with('', 1, 25, 'finding', 'asc', false, false, '', '', true, 'de', false, '', false, false)
        ->andReturn(new LengthAwarePaginator([['id' => 101, 'key_id' => 8, 'full_name' => 'ui.button.save',
            'path' => 'example.blade.php', 'source_line' => 2, 'source_column' => 3,
            'published_translations' => [['locale' => 'de', 'value' => 'Speichern']]]], 1, 25));
    $panel = Livewire::test(TranslationWorkbench::class)->set('tab', 'completed')
        ->assertSee('Published translation text')->assertSeeHtml('wire:model.live.debounce.300ms="completedTranslationSearch"')
        ->assertSee('Speichern')->assertSeeHtml('lang="de"')->assertSeeHtml('data-country="DE"')->assertSeeHtml('alt="de"')
        ->assertSee('#101')->assertSee('ui.button.save')->assertSeeHtml('$parent.openWorkflowStatus(101)')
        ->assertSeeHtml('workingFinding=101&amp;locale=de')
        ->assertSee(__('translation-workbench.finding.edit_finding'))
        ->assertDontSeeHtml('$parent.previewSelectedSource(101)');
    expect(substr_count($panel->html(), 'wire:click="$parent.open(101)"'))->toBe(1);
    // A real parent refresh hydrates reactive props on the already mounted child.
    $dom = HTMLDocument::createFromString($panel->effects['html'], LIBXML_NOERROR);
    $table = $dom->querySelector('[wire\\:name="translation-workbench.source-replacement-table"]');
    $this->withoutMiddleware()->postJson(Livewire::getUpdateUri(), ['components' => [
        ['snapshot' => json_encode($panel->snapshot), 'updates' => [], 'calls' => [['method' => '$refresh', 'params' => []]]],
        ['snapshot' => $table->getAttribute('wire:snapshot'), 'updates' => [], 'calls' => []],
    ]], ['X-Livewire' => 'true'])->assertOk()->assertJsonPath('components.1.skip', true);
});

it('shows source replacement inspection with disabled actions and separate findings', function () {
    [$editor] = translationWorkbenchFixture();
    $rows = [];
    foreach ([101 => 'ready', 102 => 'blocked', 103 => 'already_set', 104 => 'scan_move'] as $id => $state) {
        $rows[] = ['id' => $id, 'key_id' => 8, 'path' => 'example.blade.php', 'source_line' => 2,
            'source_column' => 3, 'full_name' => 'ui.button.save', 'raw_expression' => "__('Save')",
            'check_state' => $state, 'check_detail' => $state === 'blocked'
                ? SourceReplacementPreview::REVIEW_REQUIRED : 'Inspection detail',
            'planned_position' => $state === 'scan_move' ? '12:16' : null];
    }
    $editor->shouldReceive('latestWorkingEventId')->andReturn(42);
    $page = new SourceReplacementPage($rows, 4, 25, 1, ['pageName' => 'sourceReplacementPage']);
    $page->awaitingScan = 1;
    $editor->shouldReceive('sourceReplacementPage')->once()->with('', 1, 25, 'finding', 'asc', false, false, '', '', false, 'de', false)
        ->andReturn($page);
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn(['database' => 'fixture', 'schema' => 'fixture', 'paths' => []]);
    app()->instance(WorkingScanService::class, $service);
    $panel = Livewire::test(TranslationWorkbench::class)->set('tab', 'source-replacement')
        ->assertSee('Source occurrence matches')->assertDontSee('Needs attention')->assertSee('Approve source-language revision')
        ->assertSeeHtml('example.blade.php:2:3"')
        ->assertSee('Open the captured file, line and column. If the occurrence has moved, this scan position may be outdated.')
        ->assertSee('Move detected — save scan')->assertSee('12:16')->assertDontSee('Ambiguous matches')
        ->assertSee('Assigned key already in source')->assertSee('#101')->assertSee('#102')
        ->assertDontSeeHtml('wire:click="previewSource"')->assertSeeHtml('wire:click="$parent.previewSelectedSource(101)"');
    // The browser bundles reactive children with the parent, unlike a simple test call().
    $dom = HTMLDocument::createFromString($panel->effects['html'], LIBXML_NOERROR);
    $table = $dom->querySelector('[wire\\:name="translation-workbench.source-replacement-table"]');
    $scan = $table->querySelectorAll('button[wire\\:click="$parent.openNewSourceScan"]');
    expect($scan)->toHaveCount(1)
        ->and($scan[0]->getAttribute('x-bind:disabled'))->toBe('followUpScanRunning');
    foreach ($rows as $row) {
        foreach (['openSourceComparison', 'previewSelectedSource'] as $method) {
            $action = '$parent.'.$method.'('.$row['id'].')';
            $buttons = $table->querySelectorAll('button[wire\\:click="'.$action.'"]');
            $locked = $method === 'previewSelectedSource' && $row['check_state'] === 'scan_move';
            expect($buttons)->toHaveCount(1)
                ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled')
                ->and($buttons[0]->getAttribute('x-bind:disabled'))->toBe($locked ? 'true' : '!selected')
                ->and($buttons[0]->parentElement->hasAttribute('x-bind:tabindex'))->toBeTrue();
        }
    }
    $editor->shouldReceive('sourceReplacementGroup')->once()->with(101)->andReturn([
        'key_id' => 8, 'full_name' => 'ui.button.save', 'finding_ids' => [101, 102, 103],
    ]);
    $response = $this->withoutMiddleware()->postJson(Livewire::getUpdateUri(), ['components' => [
        ['snapshot' => json_encode($panel->snapshot), 'updates' => [], 'calls' => [['method' => 'selectSourceReplacementGroup', 'params' => [101]]]],
        ['snapshot' => $table->getAttribute('wire:snapshot'), 'updates' => [], 'calls' => []],
    ]], ['X-Livewire' => 'true']);
    $response->assertOk()->assertJsonPath('components.1.skip', true);
    $html = $response->json('components.0.effects.html');
    $group = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    foreach (['previewSelectedSourceGroup', 'checkSelectedSourceFindings', 'releaseSourceReplacementGroup'] as $action) {
        $buttons = $group->querySelectorAll('button[wire\\:click="'.$action.'"]');
        expect($buttons)->toHaveCount(1)
            ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled');
    }
    expect($html)->toContain('Preview selected findings (3)');
    $response = $this->withoutMiddleware()->postJson(Livewire::getUpdateUri(), ['components' => [
        ['snapshot' => json_encode($panel->snapshot), 'updates' => [], 'calls' => [['method' => 'openScanWorkflow', 'params' => []]]],
        ['snapshot' => $table->getAttribute('wire:snapshot'), 'updates' => [], 'calls' => []],
    ]], ['X-Livewire' => 'true']);
    $response->assertOk()->assertJsonPath('components.1.skip', true);
    expect($response->json('components.0.effects.html'))->toContain('Scan scope');

});

it('protects source replacement state against client updates', function (string $property, mixed $value) {
    translationWorkbenchFixture();
    Livewire::test('translation-workbench.entries')->set($property, $value);
})->with([
    ['sourceReplacementGroup', ['key_id' => 8, 'finding_ids' => [11]]],
    ['sourceGroupCheck', ['state' => 'ready']],
    ['sourceReplacementCheckVersion', 42],
    ['sourcePreview', ['state' => 'ready']],
    ['sourceRun', ['run' => 'other-run']],
])->throws(CannotUpdateLockedPropertyException::class);

it('keeps one complete source replacement key group selected across filters until released', function () {
    [$editor] = translationWorkbenchFixture();
    $group = ['key_id' => 8, 'full_name' => 'ui.button.save', 'finding_ids' => [11, 12, 99]];
    $editor->shouldReceive('sourceReplacementGroup')->once()->with(11)->andReturn($group);
    $editor->shouldReceive('sourceReplacementGroup')->once()->with(25)->andReturn([
        'key_id' => 9, 'full_name' => 'ui.button.close', 'finding_ids' => [25],
    ]);
    Livewire::test(TranslationWorkbench::class)
        ->call('selectSourceReplacementGroup', 11)->assertSet('sourceReplacementGroup', $group)
        ->set('sourceReplacementSearch', 'different')->set('sourceReplacementPerPage', 10)
        ->call('selectSourceReplacementGroup', 25)->assertSet('sourceReplacementGroup', $group)
        ->call('releaseSourceReplacementGroup')->assertSet('sourceReplacementGroup', [])
        ->call('selectSourceReplacementGroup', 25)->assertSet('sourceReplacementGroup.key_id', 9);
});

it('uses the cached scan result in the replacement table without running reconciliation', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    config(['cache.default' => 'array']);
    $run = (string) Str::uuid();
    session(['workbench.scan_workflow' => $run]);
    $coordinator = new ScanRunCoordinator;
    $coordinator->store($run, ['actor' => 7, 'state' => 'preview_ready', 'preview' => ['request' => ['plan' => [
        'inventory' => ['hashes' => ['example.blade.php' => 'scan-hash']],
        'files' => ['example.blade.php' => ['moved' => [['predecessor' => 104]],
            'position_preview' => [104 => ['from' => '2:3', 'to' => '12:16', 'state' => 'unique_move']]]],
    ]]]]);
    $row = ['id' => 104, 'key_id' => 8, 'path' => 'example.blade.php', 'source_line' => 2, 'source_column' => 3,
        'full_name' => 'ui.button.save', 'raw_expression' => "__('ui.button.save')",
        'raw_source_code_literal' => 'ui.button.save', 'check_state' => 'scan_required',
        'check_detail' => 'Run a scan to match the current occurrences with the active findings.'];
    $editor->shouldReceive('sourceReplacementPage')->twice()->andReturnUsing(
        fn (...$arguments) => new LengthAwarePaginator([$row + ['source_check_sha256' => $arguments[8] === '104' ? 'current-hash' : 'scan-hash']], 1, 25),
    );

    Livewire::test(SourceReplacementTable::class)
        ->assertSeeHtml('example.blade.php:2:3"')
        ->assertSee('Open the captured file, line and column. If the occurrence has moved, this scan position may be outdated.')
        ->assertSee('Move detected — save scan')->assertSee('12:16')->assertDontSee('Source position changed');
    Livewire::test(SourceReplacementTable::class, ['keyId' => '104'])
        ->assertSee('Source position changed')->assertSee('Run new scan')
        ->assertSee('This finding was already captured with its assigned translation key.')
        ->assertDontSee('Move detected — save scan');
});

it('leaves source replacement selection empty when the finding is no longer eligible', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceReplacementGroup')->with(11)->andThrow(new RuntimeException('Finding changed.'));
    Livewire::test(TranslationWorkbench::class)->call('selectSourceReplacementGroup', 11)
        ->assertSet('sourceReplacementGroup', [])->assertHasErrors('sourceReplacementGroup');
});

it('sorts source replacement findings while retaining search and selection', function ($column) {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceReplacementPage')->with('ui.button', 1, 25, 'finding', 'asc', false, false, '', '', false, 'de', false)
        ->andReturn(new LengthAwarePaginator([], 0, 25));
    $first = $column === 'finding' ? 'desc' : 'asc';
    $second = $first === 'asc' ? 'desc' : 'asc';
    foreach ([$first, $second] as $direction) {
        $editor->shouldReceive('sourceReplacementPage')->with('ui.button', 1, 25, $column, $direction, false, false, '', '', false, 'de', false)
            ->andReturn(new LengthAwarePaginator([], 0, 25));
    }
    $component = Livewire::test(SourceReplacementTable::class,
        ['search' => 'ui.button']);
    $component->instance()->setPage(3, 'sourceReplacementPage');
    $component->call('sortBy', $column)->assertSet('sortColumn', $column)->assertSet('sortDirection', $first)
        ->assertSet('paginators.sourceReplacementPage', 1)
        ->assertSet('search', 'ui.button')
        ->call('sortBy', $column)->assertSet('sortDirection', $second)
        ->call('sortBy', 'invalid')->assertSet('sortColumn', $column)->assertSet('sortDirection', $second);
})->with(['finding', 'key_id', 'key', 'source', 'expression']);

it('opens the unresolved finding from source issues without selecting the affected key group', function () {
    [$editor] = translationWorkbenchFixture();
    $finding = ['id' => 24227, 'key_id' => null, 'full_name' => null, 'path' => 'example.php',
        'source_line' => 308, 'source_column' => 43, 'raw_expression' => "__('Compare source')"];
    $editor->shouldReceive('sourceIssues')->andReturn([
        $finding + ['reason' => 'ambiguous', 'affected' => [24729 => 1555], 'pending_run' => 'run-7'],
    ]);
    $editor->shouldReceive('describeSourceIssueRows')->andReturnUsing(static fn ($rows) => array_map(static fn ($row) => $row + ['observations' => ['ambiguous' => 2]], $rows));
    $editor->shouldReceive('sourceReplacementComparison')->once()->with(24227, null)->andReturn([
        'finding' => $finding, 'decision' => [],
        'check' => ['state' => 'ambiguous_matches', 'detail' => 'Several matches.', 'positions' => [], 'contexts' => []],
    ]);
    $component = Livewire::test(TranslationWorkbench::class)->set('tab', 'source-issues');
    expect(substr_count($component->html(), 'wire:click="openSourceRun(\'run-7\')"'))->toBe(1);

    $component->assertSee('Manual review required')
        ->assertSee('All observations (1)')->assertSee('Multiple candidates (1)')->assertSee('Duplicate finding (0)')
        ->assertSeeInOrder([__('Finding ID'), '#24729', __('Key ID'), '#1555'])
        ->set('sourceIssueFilters.finding', '24729')->set('sourceIssueFilters.key', '1555')
        ->set('sourceIssueSearch', 'compare')->call('toggleTextSearchOption', 'sourceIssueSearch', 'word')
        ->set('sourceIssueFilters.observation', 'ambiguous')->assertSee('#24729')
        ->call('toggleTextSearchOption', 'sourceIssueSearch', 'case')->assertSee('No source issues match these filters.')
        ->assertSee('All observations (0)')->assertSee('Multiple candidates (0)')
        ->set('sourceIssueSearch', '')->assertSee('#24729')
        ->set('sourceIssueFilters.observation', 'duplicate')->assertSee('No source issues match these filters.')
        ->assertSee('Multiple candidates (1)')
        ->set('sourceIssueFilters.observation', '')
        ->call('openSourceIssue', 24227)->assertSet('sourceComparisonOpen', true)
        ->assertDontSeeHtml('wire:click="returnToScanPositions"')
        ->assertSet('sourceComparison.finding.id', 24227)->assertSet('sourceReplacementGroup', []);
});

it('shows resolved source issues separately and finds them by successor or key', function () {
    [$editor] = translationWorkbenchFixture();
    $issue = ['id' => 11, 'path' => 'example.php', 'source_line' => 2, 'source_column' => 3,
        'raw_expression' => "__('Save')", 'reason' => 'ambiguous', 'affected' => [15 => 8]];
    $editor->shouldReceive('sourceIssues')->andReturn([$issue]);
    $editor->shouldReceive('describeSourceIssueRows')->andReturnUsing(static fn ($rows) => array_map(
        static fn ($row) => $row + ['observations' => ['moved' => 2], 'source_hash' => 'fixture'],
        $rows,
    ));
    $editor->shouldReceive('describeSourceIssueScanMoves')->andReturnUsing(static fn ($rows) => array_map(
        static fn ($row) => $row + ['scan_move' => '8:3'],
        $rows,
    ));
    $decision = [
        'resolution' => 'source_movement_reconciled', 'resolved_at' => '2026-12-10 08:15:00+01',
        'successor' => 20, 'key_id' => 8,
    ];
    $editor->shouldReceive('resolvedSourceIssues')->withNoArgs()->andReturn([$issue + $decision]);
    $editor->shouldReceive('resolvedSourceIssues')->with(true)->andReturn([
        array_replace($issue, ['id' => 12], $decision),
    ]);

    $component = Livewire::test(TranslationWorkbench::class)->set('tab', 'source-issues')
        ->assertSee('Move detected · New scan required')->assertSee('8:3')->assertDontSee('Moved manually')
        ->assertViewHas('sourceIssueTotal', 1)->assertViewHas('openSourceIssueTotal', 1)
        ->set('sourceIssueFilters.status', 'open-with-manual-decisions')
        ->assertViewHas('sourceIssueTotal', 2)->assertViewHas('openSourceIssueTotal', 1)
        ->assertSee('Move detected · New scan required')
        ->assertSee('Manually decided (1)');
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $badge = $dom->querySelector('td:nth-child(4) [data-flux-badge][class*="green"]');
    expect(trim($badge->textContent))->toBe('Moved manually')
        ->and($badge->closest('tr')->querySelector('ui-checkbox'))->toBeNull();
    $component->set('sourceIssueFilters.observation', 'manually_decided')
        ->assertSee('Moved manually')->assertDontSee('Move detected · New scan required')
        ->set('sourceIssueFilters.finding', '20')->set('sourceIssueFilters.key', '8')->assertSee('Moved manually')
        ->set('sourceIssueFilters.finding', '')->set('sourceIssueFilters.key', '')
        ->set('sourceIssueFilters.status', 'open')
        ->assertSet('sourceIssueFilters.observation', '')->assertDontSee('Moved manually')
        ->set('sourceIssueFilters.observation', 'moved')
        ->set('sourceIssueFilters.status', 'resolved')
        ->assertViewHas('openSourceIssueTotal', 0)
        ->call('toggleAllSourceIssues')->assertSet('selectedSourceIssues', [])
        ->assertSee('Moved manually')->assertSee('#20')->assertDontSee('Move detected · New scan required')
        ->assertDontSeeHtml('wire:click="prepareSourceIssueArchive"')
        ->set('sourceIssueFilters.finding', '20')->set('sourceIssueFilters.key', '8')->assertSee('Moved manually')
        ->set('sourceIssueFilters.key', '99')->assertSee('No source issues match these filters.');
});

it('protects source issue state against client updates', function (string $property) {
    translationWorkbenchFixture();
    Livewire::test('translation-workbench.entries')->set($property, ['11']);
})->with(['selectedSourceIssues', 'sourceIssueArchivePreview'])->throws(CannotUpdateLockedPropertyException::class);

it('selects eligible source issues across pages and archives only still valid findings after confirmation', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $cases = array_map(function ($id) use ($context) {
        $finding = ['id' => $id, 'reason' => 'missing', 'key_id' => $id === 1 ? 8 : null] + $context['finding'];
        $finding['observations'] = [$id === 12 ? 'moved' : 'expression_missing' => 1];

        return $finding;
    }, range(1, 12));
    $editor->shouldReceive('sourceIssues')->andReturnUsing(fn () => $cases);
    $editor->shouldReceive('describeSourceIssueRows')->andReturnUsing(fn ($rows) => $rows);
    foreach ([1, 11] as $id) {
        $editor->shouldReceive('sourceReplacementComparison')->once()->with($id, null)->andReturn([
            'finding' => $cases[$id - 1],
            'decision' => ['can_remove' => true, 'evidence' => ['state' => 'expression_missing'], 'fingerprint' => 'capture-'.$id],
        ]);
    }
    $editor->shouldReceive('applySourcePositionDecision')->once()
        ->with(Mockery::type('string'), 1, 8, 'capture-1', 'removed', 7, 'Confirmed removal')->andReturn(['removed' => [1]]);
    $editor->shouldReceive('applySourcePositionDecision')->once()
        ->with(Mockery::type('string'), 11, null, 'capture-11', 'removed', 7, 'Confirmed removal')->andThrow(new RuntimeException('Source changed'));

    $component = Livewire::test(TranslationWorkbench::class)->set('tab', 'source-issues')->set('sourceIssueFilters.perPage', 10);
    $empty = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="prepareSourceIssueArchive"]');
    expect($empty)->toHaveCount(1)
        ->and($empty[0]->hasAttribute('disabled'))->toBeTrue();
    $component
        ->call('gotoPage', 2, 'sourceIssuesPage')
        ->assertViewHas('sourceIssues', fn (LengthAwarePaginator $rows) => $rows->currentPage() === 2 && $rows->count() === 2)
        ->assertViewHas('archivableSourceIssueIds', array_map('strval', range(1, 11)))
        ->call('toggleAllSourceIssues')->assertSet('selectedSourceIssues', array_map('strval', range(1, 11)))
        ->call('toggleAllSourceIssues')->assertSet('selectedSourceIssues', [])
        ->call('toggleSourceIssue', 1)->call('toggleSourceIssue', 11)
        ->call('prepareSourceIssueArchive')->assertSet('sourceIssueArchiveOpen', true)->assertSee('Archive selected findings (2)');

    $html = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $archive = $html->querySelectorAll('button[wire\\:click="prepareSourceIssueArchive"]');
    expect($archive)->toHaveCount(1)
        ->and($archive[0]->hasAttribute('disabled'))->toBeFalse()
        ->and(trim($archive[0]->textContent))->toEndWith('· 2');
    $dialog = $html->querySelector('dialog[data-modal="source-issue-archive"]');
    $buttons = $dialog->querySelectorAll('button[wire\\:click="applySourceIssueArchive"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('translation-workbench.findings.archive_selected_findings'))
        ->and($button->getAttribute('x-bind:disabled'))->toBe('!hasArchiveReason || !$wire.sourceIssueArchiveConfirmed')
        ->and($button->getAttribute('wire:target'))->toBe('applySourceIssueArchive')
        ->and($button->parentElement->hasAttribute('x-bind:tabindex'))->toBeFalse();

    $component->set('sourceIssueArchiveReason', 'Confirmed removal')
        ->call('applySourceIssueArchive')->assertHasErrors('sourceIssueArchiveConfirmed')
        ->set('sourceIssueArchiveConfirmed', true)->call('applySourceIssueArchive')->assertHasNoErrors()
        ->assertSet('sourceIssueArchiveOpen', false)->assertSet('selectedSourceIssues', ['11'])
        ->assertDispatched('toast-show', fn ($event, $params) => str_contains($params['slots']['text'], '#11'));
});

it('opens a read-only source comparison only for findings in the selected key group', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceReplacementGroup')->with(609)->andReturn([
        'key_id' => 1538, 'full_name' => 'ui.table.header.reason', 'finding_ids' => [609],
    ]);
    $editor->shouldReceive('sourceReplacementComparison')->once()->with(609, 1538)->andReturn([
        'finding' => ['id' => 609, 'key_id' => 1538, 'full_name' => 'ui.table.header.reason', 'path' => 'example.php',
            'source_line' => 683, 'source_column' => 130, 'raw_expression' => "__('Reason')"],
        'decision' => ['occupied' => ['705:130' => [['id' => 710, 'expression' => 'Other', 'captured_at' => '2026-10-10T11:21:00+02:00']]]],
        'check' => ['state' => 'possible_move', 'detail' => 'Possible move.', 'positions' => [['line' => 705, 'column' => 130]],
            'contexts' => [['line' => 683, 'column' => 130, 'captured' => true], ['line' => 705, 'column' => 130, 'text' => '<script>not executable</script>',
                'lines' => [['number' => 705, 'focus' => true, 'before' => '', 'match' => '<script>not executable</script>', 'after' => '']]]]],
    ]);
    Livewire::test(TranslationWorkbench::class)->call('openSourceComparison', 609)
        ->assertHasErrors('sourceReplacementGroup')->assertSet('sourceComparisonOpen', false)
        ->call('selectSourceReplacementGroup', 609)->call('openSourceComparison', 609)
        ->assertSet('sourceComparisonOpen', true)->assertSee('Proposed handling — not applied')
        ->assertSee('Position comparison')->assertSee('Lines')->assertSee('+22')->assertSee('Columns')->assertSee('+0')
        ->assertSee('Finding #609 first captured at')->assertSee('Finding #710 first captured at')
        ->assertSeeHtml('datetime="2026-10-10T11:21:00+02:00"')
        ->assertDontSee('Refresh comparison to record the observation time')
        ->assertDontSeeHtml('<script>not executable</script>')
        ->call('releaseSourceReplacementGroup')->assertSet('sourceComparisonOpen', false)->assertSet('sourceComparison', []);
});

it('locks the scan position finding against client updates', function () {
    translationWorkbenchFixture();
    Livewire::test('translation-workbench.entries')->set('scanPositionFinding', 642);
})->throws(CannotUpdateLockedPropertyException::class);

it('shows how to resolve occupied positions instead of offering a move with no available target', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceReplacementGroup')->with(642)->andReturn([
        'key_id' => 1538, 'full_name' => 'ui.table.header.reason', 'finding_ids' => [642],
    ]);
    $positions = [['line' => 113, 'column' => 51], ['line' => 291, 'column' => 36]];
    $editor->shouldReceive('sourceReplacementComparison')->with(642, 1538)->andReturn([
        'finding' => ['id' => 642, 'key_id' => 1538, 'full_name' => 'ui.table.header.reason', 'path' => 'example.php',
            'source_line' => 116, 'source_column' => 51, 'raw_expression' => "__('Reason')"],
        'check' => ['state' => 'ambiguous_matches', 'detail' => 'Several matches.', 'positions' => $positions, 'contexts' => $positions],
        'decision' => ['can_move' => true, 'can_remove' => false, 'occupied' => [
            '113:51' => [['id' => 639, 'expression' => "__('Lang key')"]],
            '291:36' => [['id' => 21312, 'expression' => "__('Reason')"]],
        ]],
    ]);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $run = (string) Str::uuid();
    session(['workbench.scan_workflow' => $run]);
    $coordinator = Mockery::mock(ScanRunCoordinator::class);
    $coordinator->shouldReceive('status')->once()->with($run, 7)->andReturn([
        'state' => 'preview_ready', 'preview' => ['position_files' => ['example.php'], 'counts' => array_fill_keys(
            ['confirmed', 'created', 'moved', 'removed', 'review_files', 'outside_scope_files', 'suggested_keys_initialized', 'usage_decisions'], 0)],
    ]);
    $positionsById = array_fill_keys(range(600, 642), ['from' => '116:51', 'state' => 'unchanged']);
    $positionsById[642] = ['from' => '116:51', 'state' => 'unique_move', 'to' => '113:51'];
    $coordinator->shouldReceive('positionPreview')->with($run, 7, 'example.php')->andReturn($positionsById);
    app()->instance(ScanRunCoordinator::class, $coordinator);
    $component = Livewire::test(TranslationWorkbench::class)->call('selectSourceReplacementGroup', 642)->call('openSourceComparison', 642)
        ->assertSee('Every matching position is occupied')->assertSee('Refresh comparison')
        ->assertSee('Inspect finding #639')->assertSee('Inspect finding #21312')
        ->assertDontSee('Choose a decision')->assertDontSee('Choose the matching occurrence');

    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $dialog = $document->querySelector('dialog[data-modal="source-comparison"]');
    $buttons = $dialog->querySelectorAll('button[wire\\:click="previewComparisonPositions"]');
    expect($dialog->querySelector('button[wire\\:click^="previewSelectedSource("]'))->toBeNull();
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('Open scan position preview for finding #:id', ['id' => 642]))
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('previewComparisonPositions');

    $component->call('previewComparisonPositions')->assertHasNoErrors()->assertSet('sourceComparisonOpen', false)
        ->assertSet('scanPositionPath', 'example.php')->assertSet('scanPositionFinding', 642)->assertSee('Unique move')
        ->assertViewHas('scanPositionRows', fn (LengthAwarePaginator $rows) => $rows->keys()->first() === 642 && $rows->count() === 25)
        ->call('gotoPage', 2, 'scanPositionPage')
        ->assertViewHas('scanPositionRows', fn (LengthAwarePaginator $rows) => $rows->currentPage() === 2 && $rows->count() === 18)
        ->set('scanPositionPath', '')->assertSet('scanPositionFinding', null)
        ->assertSet('paginators.scanPositionPage', 1)->assertViewHas('scanPositionRows', null);
});

it('leaves the source comparison when continuing the source workflow step', function () {
    [$editor] = translationWorkbenchFixture();
    $overview = ['finding' => ['id' => 609, 'key_id' => 1538],
        'steps' => [['id' => 'source', 'status' => 'current']]];
    $editor->shouldReceive('workflowOverview')->once()->with(609, 'de')->andReturn($overview);
    $component = Livewire::test(TranslationWorkbench::class);
    $instance = $component->instance();
    $instance->workflowStatusOpen = true;
    $instance->workflowStatus = $overview;
    $instance->sourceComparisonOpen = true;
    $instance->sourcePreviewOpen = true;
    $instance->continueWorkflow();

    expect($instance->sourceComparisonOpen)->toBeFalse()
        ->and($instance->sourcePreviewOpen)->toBeFalse()
        ->and($instance->workflowStatusOpen)->toBeFalse()
        ->and($instance->tab)->toBe('source-replacement')
        ->and($instance->sourceReplacementSearch)->toBe('609');
});

it('opens the grouped source comparison from an ambiguous row in the scan preview', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $run = (string) Str::uuid();
    session(['workbench.scan_workflow' => $run]);
    $coordinator = Mockery::mock(ScanRunCoordinator::class);
    $coordinator->shouldReceive('status')->with($run, 7)->andReturn([
        'state' => 'preview_ready', 'preview' => ['position_files' => ['example.blade.php'], 'counts' => array_fill_keys(
            ['confirmed', 'created', 'moved', 'removed', 'review_files', 'outside_scope_files', 'suggested_keys_initialized', 'usage_decisions'], 0)],
    ]);
    $coordinator->shouldReceive('positionPreview')->with($run, 7, 'example.blade.php')->andReturn([
        609 => ['from' => '10:8', 'state' => 'review', 'reason' => 'ambiguous'],
        710 => ['from' => '12:19', 'to' => '12:19', 'state' => 'unchanged'],
    ]);
    app()->instance(ScanRunCoordinator::class, $coordinator);
    $expression = "__('Search term')";
    $editor->shouldReceive('sourceReplacementComparison')->twice()->with(609, null)->andReturn([
        'finding' => ['id' => 609, 'key_id' => null, 'path' => 'example.blade.php', 'source_line' => 10, 'source_column' => 8, 'raw_expression' => $expression],
        'check' => ['state' => 'ambiguous_matches', 'detail' => 'Several matches.', 'positions' => [
            ['line' => 8, 'column' => 15], ['line' => 12, 'column' => 19],
        ]],
        'decision' => ['fingerprint' => 'reviewed-group', 'can_move' => true, 'can_remove' => false, 'occupied' => ['12:19' => [['id' => 710, 'expression' => $expression]]], 'group' => [
            'stored' => [
                ['id' => 609, 'key_id' => null, 'source_line' => 10, 'source_column' => 8, 'confirmed' => false,
                    'lines' => [['number' => 10, 'focus' => true, 'before' => '<h2>{{ ', 'match' => $expression, 'after' => ' }}</h2>']]],
                ['id' => 710, 'key_id' => 32, 'source_line' => 12, 'source_column' => 19, 'confirmed' => true,
                    'captured_at' => '2026-11-12T18:56:00+01:00'],
                ['id' => 711, 'key_id' => null, 'source_line' => 16, 'source_column' => 8, 'confirmed' => false],
            ],
            'current' => [
                '8:15' => ['line' => 8, 'column' => 15, 'context' => 'blade_bound_attribute',
                    'lines' => [['number' => 8, 'focus' => true, 'before' => ':heading="', 'match' => $expression, 'after' => '"']],
                    'occupants' => [], 'confirmed' => []],
                '12:19' => ['line' => 12, 'column' => 19, 'context' => 'blade_bound_attribute', 'snippet' => "12 │ :placeholder=\"$expression\"", 'occupants' => [710], 'confirmed' => [710]],
            ],
        ]],
    ]);
    $editor->shouldReceive('applySourcePositionDecision')->once()
        ->with(Mockery::type('string'), 609, null, 'reviewed-group', 'moved', 7, 'Checked the former heading', '8:15')
        ->andReturn(['successors' => [['successor' => 712]]]);
    $editor->shouldReceive('sourceReplacementComparison')->once()->with(711, null)->andReturn([
        'finding' => ['id' => 711, 'key_id' => null, 'path' => 'example.blade.php', 'source_line' => 16, 'source_column' => 8, 'raw_expression' => $expression],
        'check' => ['state' => 'ambiguous_matches', 'detail' => 'Several matches.', 'positions' => [
            ['line' => 8, 'column' => 15], ['line' => 12, 'column' => 19],
        ]],
        'decision' => ['can_move' => true, 'can_remove' => true, 'occupied' => ['8:15' => [['id' => 712]], '12:19' => [['id' => 710]]], 'group' => [
            'fully_covered' => true,
            'stored' => [
                ['id' => 711, 'key_id' => null, 'source_line' => 16, 'source_column' => 8, 'confirmed' => false],
            ],
            'current' => [
                '8:15' => ['line' => 8, 'column' => 15, 'context' => 'blade_bound_attribute', 'snippet' => $expression, 'occupants' => [712], 'confirmed' => [712]],
                '12:19' => ['line' => 12, 'column' => 19, 'context' => 'blade_bound_attribute', 'snippet' => $expression, 'occupants' => [710], 'confirmed' => [710]],
            ],
        ]],
    ]);
    $comparison = Livewire::test(TranslationWorkbench::class)
        ->call('openScanWorkflow')->set('scanPositionPath', 'example.blade.php')
        ->assertSee('Compare occurrences')
        ->call('openScanPositionComparison', 710)->assertSet('sourceComparisonOpen', false)
        ->call('openScanPositionComparison', 609)->assertSet('sourceComparisonOpen', true)->assertSet('scanWorkflowOpen', false)
        ->assertSee('Active findings (3)')->assertSee('Current occurrences (2)')->assertSee('Finding #710 matches here')
        ->assertSee('Selected finding')->assertSee('16:8')
        ->assertSeeHtml('bg-green-500/15')
        ->assertSeeHtml('text-green-950">'.e($expression).'</mark>')
        ->assertDontSeeHtml('<h2>{{')->assertSeeHtml('selectSourcePosition(8, 15)');
    assertSourceWorkflowButton($comparison->html(), 'source-comparison', 'openWorkflowStatus(609)');
    $modal = HTMLDocument::createFromString($comparison->html(), LIBXML_NOERROR);
    $dialog = $modal->querySelector('dialog[data-modal="source-comparison"]');
    $inspectButtons = $dialog->querySelectorAll('button[wire\\:click^="inspectCompetingSourceFinding("]');
    expect($dialog->querySelectorAll('button[wire\\:click="returnToScanPositions"]')->length)->toBe(1)
        ->and($dialog->querySelector('button[wire\\:click="previewComparisonPositions"]'))->toBeNull()
        ->and($inspectButtons->length)->toBe(1)
        ->and($inspectButtons->item(0)->getAttribute('wire:click'))->toBe('inspectCompetingSourceFinding(711)')
        ->and($dialog->querySelectorAll('mark')->length)->toBe(4)
        ->and($dialog->textContent)->toContain('Only the captured expression is available.')
        ->and($dialog->querySelectorAll('mark')->item(2)->parentElement->textContent)->toBe('16'.$expression);
    $pathLabels = array_filter(iterator_to_array($dialog->querySelectorAll('code')),
        fn ($code) => trim($code->textContent) === 'example.blade.php');
    expect($pathLabels)->toHaveCount(2);
    $cards = [];
    foreach (['10:8', '8:15', '12:19'] as $position) {
        $links = $dialog->querySelectorAll('dd a[href$="/example.blade.php:'.$position.'"]');
        $coordinateLinks = array_values(array_filter(iterator_to_array($links),
            fn ($link) => trim($link->closest('dd')->firstElementChild->textContent) === $position));
        expect($coordinateLinks)->toHaveCount($position === '12:19' ? 2 : 1);
        $cards[$position] = $coordinateLinks[array_key_last($coordinateLinks)]->closest('dl');
    }
    $labels = fn ($card) => array_map(fn ($label) => trim($label->textContent), iterator_to_array($card->querySelectorAll('dt')));
    $storedLabels = $labels($cards['10:8']);
    $currentLabels = $labels($cards['8:15']);
    expect($storedLabels)->toContain(__('Position captured by scan at').':')
        ->and($currentLabels)->toContain(__('Occurrence captured at').':')
        ->and(array_values(array_diff($storedLabels, [__('Position captured by scan at').':'])))
        ->toBe(array_values(array_diff($currentLabels, [__('Occurrence captured at').':'])))
        ->and($cards['12:19']->textContent)->toContain('#32');
    $observedAt = $comparison->get('sourceComparison')['observed_at'];
    expect($observedAt)->not->toBeEmpty()
        ->and($cards['8:15']->querySelector('time[datetime]')->getAttribute('datetime'))
        ->toBe(CarbonImmutable::parse($observedAt)->timezone(config('buergerfrs_formats.date_time.timezone', config('app.timezone')))->toIso8601String())
        ->and($cards['12:19']->querySelector('time[datetime]')->getAttribute('datetime'))
        ->toBe($cards['8:15']->querySelector('time[datetime]')->getAttribute('datetime'));

    $comparison
        ->call('returnToScanPositions')->assertSet('sourceComparisonOpen', false)->assertSet('scanWorkflowOpen', true)
        ->call('openScanPositionComparison', 609)
        ->call('selectSourcePosition', 8, 15)->assertSet('sourcePositionTarget', '8:15')->assertSet('sourcePositionConfirmed', false);
    $selectedDialog = HTMLDocument::createFromString($comparison->html(), LIBXML_NOERROR)
        ->querySelector('dialog[data-modal="source-comparison"]');
    $highlightedRows = array_map(fn ($mark) => $mark->parentElement->textContent,
        iterator_to_array($selectedDialog->querySelectorAll('mark')));
    expect($highlightedRows)->toContain('16'.$expression, '8:heading="'.$expression.'"');

    $comparison
        ->set('sourcePositionReason', 'Checked the former heading')->set('sourcePositionConfirmed', true)
        ->call('applySourcePositionDecision')->assertHasNoErrors()
        ->assertSet('sourceComparisonOpen', true)->assertSet('sourceComparison.finding.id', 711)
        ->assertSee('Surplus finding')->assertSee('archive when saving the scan')
        ->assertDontSee('Ambiguous matches')->assertDontSee('Choose a decision');
    assertSourceWorkflowButton($comparison->html(), 'source-comparison', 'openWorkflowStatus(711)');
});

it('shows planned moves instead of manual choices in the source comparison', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceIssues')->andReturn([['id' => 609]]);
    $editor->shouldReceive('sourceReplacementComparison')->once()->with(609, null)->andReturn([
        'finding' => ['id' => 609, 'key_id' => null, 'path' => 'example.blade.php', 'source_line' => 10,
            'source_column' => 8, 'raw_expression' => "__('Search term')"],
        'check' => ['state' => 'ambiguous_matches', 'detail' => 'Several matches.', 'positions' => [
            ['line' => 8, 'column' => 15], ['line' => 12, 'column' => 19],
        ]],
        'decision' => ['planned_moves' => [
            609 => ['from' => '10:8', 'to' => '8:15'],
            710 => ['from' => '14:19', 'to' => '12:19'],
        ], 'planned_new' => ['15:10' => true], 'group' => [
            'stored' => [],
            'current' => [
                '8:15' => ['line' => 8, 'column' => 15, 'context' => 'blade_echo', 'snippet' => 'Current label', 'occupants' => [], 'confirmed' => []],
                '15:10' => ['line' => 15, 'column' => 10, 'context' => 'blade_bound_attribute', 'snippet' => 'Added tooltip', 'occupants' => [], 'confirmed' => []],
            ],
        ]],
    ]);
    Livewire::test(TranslationWorkbench::class)->call('openSourceIssue', 609)
        ->assertSee('Moves detected (2)')
        ->assertSeeInOrder(['#609', '10:8', '8:15', '#710', '14:19', '12:19'])
        ->assertSee('No active finding here')->assertSee('Move finding #609 here on save')
        ->assertSee('New occurrence — create finding on save')->assertDontSee('Select this occurrence')
        ->assertDontSee('Ambiguous matches')->assertDontSee('Choose a decision')
        ->assertDontSee('Historical source excerpt unavailable');
});

it('checks the complete source replacement selection and clears stale results', function () {
    [$editor] = translationWorkbenchFixture();
    $group = ['key_id' => 8, 'full_name' => 'ui.button.save', 'finding_ids' => [11, 12, 99]];
    $editor->shouldReceive('sourceReplacementGroup')->with(11)->andReturn($group);
    $report = ['checked_at' => '2026-11-02T10:00:00+00:00', 'total' => 3, 'confirmed' => 2,
        'attention' => [['id' => 99, 'detail' => 'Source file cannot be read.']]];
    $editor->shouldReceive('checkSourceReplacementGroup')->once()->with(8, [11, 12, 99])->andReturn($report);
    $editor->shouldReceive('checkSourceReplacementGroup')->once()->with(8, [11, 12, 99])
        ->andThrow(new RuntimeException('Assignments changed.'));
    Livewire::test(TranslationWorkbench::class)
        ->call('checkSelectedSourceFindings')->assertHasErrors('sourceReplacementGroup')
        ->call('selectSourceReplacementGroup', 11)->set('sourceReplacementSearch', 'something else')
        ->call('checkSelectedSourceFindings')->assertSet('sourceGroupCheck', $report)
        ->call('checkSelectedSourceFindings')->assertHasErrors('sourceReplacementGroup')->assertSet('sourceGroupCheck', [])
        ->call('releaseSourceReplacementGroup')->assertSet('sourceGroupCheck', []);
    $html = view('translation-workbench::livewire.translation-workbench.tabs.source-replacement.group-check',
        ['sourceGroupCheck' => $report])->render();
    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="openSourceComparison(99)"]');
    expect($buttons)->toHaveCount(1)
        ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled');
    expect($html)->toContain('3 findings checked', 'openSourceComparison(99)');
});

it('requires an explicit confirmed source position decision and releases the group after applying it', function (bool $multipleMatches) {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $editor->shouldReceive('sourceReplacementGroup')->with(609)->andReturn([
        'key_id' => 1538, 'full_name' => 'ui.table.header.reason', 'finding_ids' => [609, 20483],
    ]);
    $positions = [['line' => 705, 'column' => 130]];
    if ($multipleMatches) {
        $positions[] = ['line' => 710, 'column' => 12];
    }
    $editor->shouldReceive('sourceReplacementComparison')->with(609, 1538)->andReturn([
        'finding' => ['id' => 609, 'key_id' => 1538, 'full_name' => 'ui.table.header.reason', 'path' => 'example.php',
            'source_line' => 683, 'source_column' => 130, 'raw_expression' => "__('Reason')"],
        'check' => ['state' => 'possible_move', 'detail' => 'Possible move.', 'positions' => $positions,
            'contexts' => [['line' => 705, 'column' => 130]]],
        'decision' => ['fingerprint' => 'reviewed-fingerprint', 'can_move' => true, 'can_remove' => true],
    ]);
    $editor->shouldReceive('applySourcePositionDecision')->once()
        ->withArgs(fn ($operation, $finding, $key, $expected, $decision, $actor, $reason) => Str::isUuid($operation) && $finding === 609 && $key === 1538
            && $expected === 'reviewed-fingerprint' && $decision === 'moved' && $actor > 0 && $reason === 'Confirmed the moved call.')
        ->andReturn(['key' => 1538, 'successors' => [['predecessor' => 609, 'successor' => 22000]]]);
    $removalReason = __('Confirmed that the occurrence was removed, not moved or renamed.');
    $editor->shouldReceive('workflowReasons')->with('source_position_moved')->andReturn(['Earlier move reason', $removalReason]);
    $editor->shouldReceive('workflowReasons')->with('source_position_removed')->andReturn(['Earlier removal reason']);
    $comparison = Livewire::test(TranslationWorkbench::class)
        ->call('selectSourceReplacementGroup', 609)->call('openSourceComparison', 609)
        ->assertSee('Reason for source finding decision')->assertSee('Confirmed move');
    $assertApplyButton = static function (bool $disabled) use ($comparison): void {
        $html = HTMLDocument::createFromString($comparison->html(), LIBXML_NOERROR);
        $buttons = $html->querySelectorAll('dialog[data-modal="source-comparison"] button[wire\\:click="applySourcePositionDecision"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect(trim($button->textContent))->toBe(__('Apply decision'))
            ->and($button->hasAttribute('disabled'))->toBe($disabled)
            ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
            ->and($button->getAttribute('wire:target'))->toBe('applySourcePositionDecision');
    };
    $isConfirmationDisabled = static function () use ($comparison): bool {
        $html = HTMLDocument::createFromString($comparison->html(), LIBXML_NOERROR);

        return $html->querySelector('[wire\\:model\\.live="sourcePositionConfirmed"]')->hasAttribute('disabled');
    };
    expect($isConfirmationDisabled())->toBeTrue();
    $comparison->set('sourcePositionConfirmed', true)->assertSet('sourcePositionConfirmed', false)
        ->call('applySourcePositionDecision')->assertHasErrors(['sourcePositionChoice', 'sourcePositionReason', 'sourcePositionConfirmed'])
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger')
        ->assertDispatched('toast-show', fn ($event, $params) => str_ends_with($params['dataset']['noticeId'], ':sourcePositionConfirmed'))
        ->call('$refresh')->assertHasErrors(['sourcePositionChoice', 'sourcePositionReason', 'sourcePositionConfirmed'])
        ->set('sourcePositionChoice', 'moved');
    expect($isConfirmationDisabled())->toBeTrue();
    if ($multipleMatches) {
        $comparison->set('sourcePositionReason', 'Checked the code');
        expect($isConfirmationDisabled())->toBeTrue();
        $comparison->assertSeeHtml('selectSourcePosition(705, 130)')->assertDontSee('683:130 → 705:130')
            ->call('selectSourcePosition', 705, 130)->assertSet('sourcePositionTarget', '705:130')
            ->assertSet('sourcePositionChoice', 'moved')->assertSet('sourcePositionConfirmed', false)
            ->assertSee('Selected position')->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['heading'] === 'Position selected' && str_contains($params['slots']['text'], '705:130'));
    } else {
        $comparison->assertDontSeeHtml('selectSourcePosition(705, 130)')->assertSet('sourcePositionTarget', '');
    }
    $comparison->assertSee('Position change')->assertSee('683:130 → 705:130')
        ->assertSee('Earlier move reason')->assertDontSee($removalReason)
        ->call('openWorkflowReason', 'sourcePositionReason', 'Confirmed the moved call.')
        ->assertSet('newWorkflowReasonCategory', 'source_position_moved')
        ->assertSee('Archived as removed')->assertSee('Archived as duplicate')
        ->call('createWorkflowReason')->assertSet('sourcePositionReason', 'Confirmed the moved call.')
        ->call('openWorkflowReason', 'sourcePositionReason', 'Source occurrence no longer exists.')
        ->set('newWorkflowReasonCategory', 'publication')
        ->call('createWorkflowReason')->assertHasErrors('newWorkflowReasonCategory')
        ->set('newWorkflowReasonCategory', 'source_position_removed')
        ->call('createWorkflowReason')->assertHasNoErrors()
        ->assertSet('sourcePositionChoice', 'moved')->assertSet('sourcePositionReason', 'Confirmed the moved call.')
        ->assertDontSee('Source occurrence no longer exists.')
        ->set('sourcePositionChoice', 'removed')->assertSet('sourcePositionReason', '')
        ->assertSee($removalReason)->assertSee('Earlier removal reason')->assertSee('Source occurrence no longer exists.')
        ->assertDontSee('Earlier move reason')->assertDontSee('Confirmed the moved call.')
        ->set('sourcePositionChoice', 'moved')->assertSee('Confirmed the moved call.')
        ->set('sourcePositionReason', 'Confirmed the moved call.');
    expect($isConfirmationDisabled())->toBeFalse();
    $assertApplyButton(true);
    $comparison->set('sourcePositionConfirmed', true)->assertSet('sourcePositionConfirmed', true);
    $assertApplyButton(false);
    $comparison->set('sourcePositionReason', '')->assertSet('sourcePositionConfirmed', false);
    $assertApplyButton(true);
    expect($isConfirmationDisabled())->toBeTrue();
    $comparison->set('sourcePositionReason', 'Confirmed the moved call.');
    if ($multipleMatches) {
        $comparison->set('sourcePositionConfirmed', true)->set('sourcePositionTarget', '710:12')
            ->assertSet('sourcePositionConfirmed', false)->set('sourcePositionTarget', '705:130');
    }
    $assertApplyButton(true);
    $comparison->set('sourcePositionConfirmed', true);
    $assertApplyButton(false);
    $comparison->call('applySourcePositionDecision')
        ->assertHasNoErrors()->assertSet('sourceComparisonOpen', false)->assertSet('sourceReplacementGroup', [])
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['text'] === 'Finding #609 archived; successor #22000 created with the same suggested key and translation key assignment.');
})->with(['one matching position' => [false], 'multiple matching positions' => [true]]);

it('offers one source replacement preview for a confirmed group finding outside source issues', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceIssues')->andReturn([['id' => 99]]);
    $editor->shouldReceive('sourceReplacementGroup')->with(11)->andReturn([
        'key_id' => 8, 'full_name' => 'ui.button.save', 'finding_ids' => [11, 99],
    ]);
    $comparison = [
        'finding' => ['id' => 99, 'key_id' => 8, 'full_name' => 'ui.button.save', 'path' => 'example.php',
            'source_line' => 2, 'source_column' => 3, 'raw_expression' => "__('Save')"],
        'check' => ['state' => 'position_confirmed', 'detail' => 'Confirmed.', 'positions' => [['line' => 2, 'column' => 3]]],
    ];
    $editor->shouldReceive('sourceReplacementComparison')->once()->with(99, null)->andReturn($comparison);
    $editor->shouldReceive('sourceReplacementComparison')->once()->with(99, 8)->andReturn($comparison);

    $component = Livewire::test(TranslationWorkbench::class)
        ->call('openSourceIssue', 99)->assertSet('sourceComparisonOpen', true)
        ->assertDontSeeHtml('wire:click="previewSelectedSource(99)"')
        ->call('selectSourceReplacementGroup', 11)->call('openSourceComparison', 99)->assertHasNoErrors();

    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $dialog = $document->querySelector('dialog[data-modal="source-comparison"]');
    $buttons = $dialog->querySelectorAll('button[wire\\:click^="previewSelectedSource("]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('translation-workbench.literal.source_replacement_preview'))
        ->and($button->getAttribute('wire:click'))->toBe('previewSelectedSource(99)')
        ->and($button->getAttribute('wire:target'))->toBe('previewSelectedSource(99)')
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->closest('ui-tooltip')->querySelector('[data-flux-tooltip-content]'))->not->toBeNull();
});

it('opens a source replacement preview directly for a selected group and clears it on release', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceReplacementGroup')->with(11)->andReturn([
        'key_id' => 8, 'full_name' => 'ui.button.save', 'finding_ids' => [11, 12, 99],
    ]);
    $preview = ['finding' => 99, 'key_id' => 8, 'key' => 'ui.button.save', 'path' => 'example.blade.php', 'line' => 2, 'column' => 3,
        'before' => "__('Save')", 'after' => "__('ui.button.save')", 'already_set' => false, 'blocker' => null,
        'language_path' => 'en/ui.php', 'source_locale' => 'en', 'published_value' => 'Save', 'ready' => true, 'fingerprint' => 'source-hash'];
    $editor->shouldReceive('sourceReplacementPreviewForGroup')->once()->with(99, 8, [11, 12, 99])->andReturn($preview);
    app(SourceReplacementWriter::class)->shouldNotReceive('prepare');
    app(SourceReplacementWriter::class)->shouldNotReceive('apply');
    Livewire::test(TranslationWorkbench::class)
        ->call('previewSelectedSource', 99)->assertHasErrors('sourcePreview')->assertSet('sourcePreviewOpen', false)
        ->call('selectSourceReplacementGroup', 11)->call('previewSelectedSource', 25)->assertHasErrors('sourcePreview')
        ->set('sourceReason', 'Previous reason')->call('previewSelectedSource', 99)->assertHasNoErrors()
        ->assertSet('sourcePreview.finding', 99)->assertSet('sourceReason', '')->assertSet('editorOpen', false)
        ->assertSet('sourcePreviewOpen', true)->assertSee('Prepare source replacement')
        ->call('releaseSourceReplacementGroup')->assertSet('sourcePreviewOpen', false)->assertSet('sourcePreview', []);
});

it('rejects a stale selected source preview without keeping its old content', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('sourceReplacementGroup')->with(11)->andReturn([
        'key_id' => 8, 'full_name' => 'ui.button.save', 'finding_ids' => [11],
    ]);
    $editor->shouldReceive('sourceReplacementPreviewForGroup')->with(11, 8, [11])
        ->andThrow(new RuntimeException('The selected findings changed.'));
    Livewire::test(TranslationWorkbench::class)->call('selectSourceReplacementGroup', 11)
        ->call('previewSelectedSource', 11)->assertHasErrors('sourcePreview')
        ->assertSet('sourcePreview', [])->assertSet('sourcePreviewOpen', false);
});

it('restores saved active sublanguage drafts when opening a finding without saving or leaking another key values', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $locales = Mockery::mock(TranslationWorkbenchEditorLocales::class);
    $locales->shouldReceive('resolve')->andReturn(['source' => 'en', 'active' => 'de', 'sub' => ['de-AT', 'de-CH', 'de-LI']]);
    app()->instance(TranslationWorkbenchEditorLocales::class, $locales);
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    $editor->shouldReceive('savedLanguageVariants')->with(8, ['de-AT', 'de-CH', 'de-LI'])->andReturn([
        'de-AT' => ['id' => 31, 'value' => 'Gespeicherter Text'],
        'de-CH' => ['id' => 32, 'value' => '0'],
    ]);
    $other = $context;
    $other['finding']['id'] = 12;
    $other['finding']['key_id'] = 9;
    $editor->shouldReceive('inspectForEditor')->with(12, 'de')->andReturn($other);
    $editor->shouldReceive('savedLanguageVariants')->with(9, ['de-AT', 'de-CH', 'de-LI'])->andReturn([]);
    $editor->shouldNotReceive('saveDrafts');
    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('selectedSubLanguages', ['de-AT', 'de-CH'])
        ->assertSet('subLanguageValues.de-AT', 'Gespeicherter Text')->assertSet('subLanguageValues.de-CH', '0')
        ->assertSet('subLanguageRevisions.de-AT', 31)->assertSet('subLanguageSavedValues.de-CH', '0')
        ->assertSeeHtml('wire:model="subLanguageValues.de-AT"')->assertDontSeeHtml('wire:model="subLanguageValues.de-LI"')
        ->set('selectedSubLanguages', [])->call('open', 11)->assertSet('selectedSubLanguages', ['de-AT', 'de-CH'])
        ->call('open', 12)->assertSet('selectedSubLanguages', [])->assertSet('subLanguageValues', []);
});

it('previews and prepares the complete selected source group without applying files', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $editor->shouldReceive('sourceReplacementGroup')->with(11)->andReturn([
        'key_id' => 8, 'full_name' => 'ui.button.save', 'finding_ids' => [11, 99],
    ]);
    $preview = ['batch' => true, 'key_id' => 8, 'key' => 'ui.button.save', 'finding' => 11, 'finding_ids' => [11, 99], 'source_locale' => 'en',
        'fingerprint' => 'batch-hash', 'ready' => true, 'blocked' => 0, 'items' => [
            ['finding' => 11, 'path' => 'a.php', 'line' => 3, 'column' => 9, 'before' => "__('Save')", 'after' => "__('ui.button.save')", 'already_set' => false, 'ready' => true, 'blocker' => null],
            ['finding' => 99, 'path' => 'b.php', 'before' => "__('Save')", 'after' => "__('ui.button.save')", 'already_set' => false, 'ready' => true, 'blocker' => null],
        ]];
    $writer = app(SourceReplacementWriter::class);
    $writer->shouldReceive('pendingBatchForKey')->once()->with(8)->andReturn(null);
    $writer->shouldReceive('previewBatch')->once()->with(8, [11, 99])->andReturn($preview);
    $writer->shouldReceive('prepareBatch')->once()->with(8, [11, 99], 'batch-hash', 7, 'Shared reason')->andReturn('batch-run');
    $writer->shouldReceive('inspect')->with('batch-run')->andReturn([
        'batch' => true, 'run' => 'batch-run', 'actor' => 7, 'reason' => 'Shared reason', 'preview' => $preview,
        'state' => 'pending', 'files' => [['run' => 'file-run', 'path' => 'a.php', 'state' => 'pending', 'file_state' => 'original', 'impacts' => []]],
    ]);
    $writer->shouldNotReceive('apply');
    $component = Livewire::test(TranslationWorkbench::class)->call('previewSelectedSourceGroup')->assertHasErrors('sourcePreview')
        ->call('selectSourceReplacementGroup', 11)->call('previewSelectedSourceGroup')
        ->assertHasNoErrors()->assertSet('sourcePreviewOpen', true)->assertSeeInOrder(['Key #8', '2 findings', 'a.php:3:9'])->assertSee('b.php');

    assertSourceWorkflowButton($component->html(), 'generation-source-preview', 'openKeyWorkflowStatus(8)');

    $component->set('sourceReason', 'Shared reason')->call('prepareSource')
        ->assertHasNoErrors()->assertSet('sourcePreviewOpen', false)->assertSet('sourceRunOpen', true)
        ->assertSee('Confirm selected replacements / resume')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['heading'] === 'Selected source replacements prepared');
});

it('closes a pending source batch only after a reason is provided', function () {
    translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $writer = app(SourceReplacementWriter::class);
    $plan = ['batch' => true, 'actor' => 7, 'run' => 'batch-run', 'reason' => 'Shared reason', 'state' => 'pending',
        'preview' => ['key_id' => 8, 'items' => [['finding' => 11]]],
        'files' => [['run' => 'file-run', 'path' => 'a.php', 'state' => 'pending', 'file_state' => 'original', 'impacts' => []]]];
    $closed = $plan;
    $closed['state'] = 'closed';
    $closed['files'][0]['state'] = 'closed';
    $writer->shouldReceive('inspect')->twice()->with('batch-run')->andReturn($plan, $closed);
    $writer->shouldReceive('close')->once()->with('batch-run', 7, 'No longer needed')->andReturn($closed);
    $writer->shouldNotReceive('apply');

    $component = Livewire::test(TranslationWorkbench::class)->call('openSourceRun', 'batch-run');
    $html = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $html->querySelectorAll('dialog[data-modal="generation-source-run"] button[wire\\:click="closeSource"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('translation-workbench.closure.confirm_closure'))
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('closeSource');

    $component->call('closeSource')->assertHasErrors('sourceCloseReason')->assertSet('sourceRun.state', 'pending')
        ->set('sourceCloseReason', 'No longer needed')->call('closeSource')->assertHasNoErrors()
        ->assertSet('sourceRun.state', 'closed')->assertDontSeeHtml('wire:click="closeSource"');
});

it('confirms a completed source replacement batch with a scan reminder', function () {
    translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $writer = app(SourceReplacementWriter::class);
    $plan = ['batch' => true, 'actor' => 7, 'run' => 'batch-run', 'reason' => 'Shared reason', 'state' => 'pending',
        'preview' => ['key_id' => 8, 'items' => [['finding' => 11]]],
        'files' => [['run' => 'file-run', 'path' => 'a.php', 'state' => 'pending', 'file_state' => 'original', 'impacts' => []]]];
    $writer->shouldReceive('inspect')->with('batch-run')->andReturn($plan, array_merge($plan, ['state' => 'complete']));
    $writer->shouldReceive('apply')->once()->with('batch-run', 7)->andReturn(['key' => 8, 'successors' => [['successor' => 12]]]);

    $writer->shouldReceive('acknowledgeBatch')->once()->with('batch-run', 7);
    $component = Livewire::test(TranslationWorkbench::class)->call('openSourceRun', 'batch-run')
        ->assertSee('Applying selected source replacements…')->assertDontSeeHtml('wire:click="acknowledgeSourceBatch"')
        ->call('applySource')
        ->assertSet('sourceRunOpen', true)->assertSet('sourceRun.state', 'complete')
        ->assertDontSeeHtml('wire:click="closeSource"')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['duration'] === 5000 && $params['dataset']['variant'] === 'success' && $params['slots']['heading'] === 'Selected source replacements completed'
            && str_contains($params['slots']['text'], 'Run a new scan'));

    $html = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $html->querySelectorAll('dialog[data-modal="generation-source-run"] button[wire\\:click="acknowledgeSourceBatch"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('ui.button.confirm.confirm'))
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('acknowledgeSourceBatch');

    $component->call('acknowledgeSourceBatch')
        ->assertSet('sourceRunOpen', false)->assertSet('sourceRun', []);
});

it('hides confirmation for a completed source replacement batch owned by another user', function () {
    translationWorkbenchFixture();
    $user = new User;
    $user->id = 9;
    $this->actingAs($user);
    app(SourceReplacementWriter::class)->shouldReceive('inspect')->once()->with('batch-run')->andReturn([
        'batch' => true, 'actor' => 7, 'run' => 'batch-run', 'reason' => 'Shared reason', 'state' => 'complete',
        'preview' => ['key_id' => 8, 'items' => []], 'files' => [],
    ]);

    Livewire::test(TranslationWorkbench::class)->call('openSourceRun', 'batch-run')
        ->assertSee('All selected source replacements completed')
        ->assertDontSeeHtml('wire:click="acknowledgeSourceBatch"');
});

it('keeps a blocked source replacement batch open and reports the reason', function () {
    translationWorkbenchFixture();
    $plan = ['batch' => true, 'actor' => 7, 'run' => 'batch-run', 'reason' => 'Shared reason', 'state' => 'pending',
        'preview' => ['key_id' => 8, 'items' => []], 'files' => []];
    $writer = app(SourceReplacementWriter::class);
    $writer->shouldReceive('inspect')->with('batch-run')->andReturn($plan);
    $writer->shouldReceive('apply')->once()->andThrow(new RuntimeException('Source file changed.'));
    Livewire::test(TranslationWorkbench::class)->call('openSourceRun', 'batch-run')->call('applySource')
        ->assertSet('sourceRunOpen', true)->assertSet('sourceRun.state', 'pending')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'danger'
            && $params['slots']['text'] === 'Source file changed.' && $params['duration'] === 0);
});

it('distinguishes a nested source call from another finding blocked in the same file', function () {
    app()->setLocale('en');
    $item = ['finding' => 13, 'path' => 'example.blade.php', 'line' => 148, 'column' => 34,
        'before' => "__('Example')", 'after' => "__('ui.example')", 'ready' => false, 'already_set' => false,
        'nested_replacement' => ['inner_finding' => 13, 'outer_finding' => 12, 'outer_line' => 146, 'outer_column' => 16]];
    $html = view('translation-workbench::livewire.translation-workbench.shared.source-batch-preview', ['sourcePreview' => [
        'key_id' => 8, 'key' => 'ui.example', 'items' => [$item, array_replace($item, ['finding' => 11, 'line' => 33])],
        'ready' => false, 'blocked' => 2,
    ]])->render();
    expect($html)->toContain('Nested call member', 'File blocked by nested call', 'Finding #13 is inside finding #12 at 146:16.', 'save a new scan');
});

it('shows which enclosing findings will be refreshed for a ready nested replacement', function () {
    app()->setLocale('en');
    $item = ['finding' => 13, 'path' => 'example.blade.php', 'line' => 148, 'column' => 34,
        'before' => "__('Example')", 'after' => "__('ui.example')", 'ready' => true, 'already_set' => false,
        'nested_parents' => [12]];
    $html = view('translation-workbench::livewire.translation-workbench.shared.source-batch-preview', ['sourcePreview' => [
        'key_id' => 8, 'key' => 'ui.example', 'items' => [$item], 'ready' => true, 'blocked' => 0,
    ]])->render();
    expect($html)->toContain('Nested call member', 'The replacement also updates the recorded expressions of enclosing findings #12.')
        ->not->toContain('File blocked by nested call');
});

it('shows the regular scan workflow for a stale finding elsewhere in the source file', function () {
    app()->setLocale('en');
    $item = ['finding' => 20486, 'path' => 'example.blade.php', 'line' => 22, 'column' => 16, 'before' => "__('Reason')", 'after' => "__('ui.table.reason')", 'ready' => false, 'already_set' => false,
        'blocker' => 'Stored source position is stale', 'scan_required' => ['finding' => 522, 'path' => 'example.blade.php', 'line' => 58, 'column' => 24]];
    $html = view('translation-workbench::livewire.translation-workbench.shared.source-batch-preview', ['sourcePreview' => [
        'key_id' => 1538, 'key' => 'ui.table.reason', 'items' => [$item, array_replace($item, ['finding' => 20488, 'line' => 44])], 'ready' => false, 'blocked' => 2,
    ]])->render();
    expect($html)->toContain('New scan required', '#522', 'example.blade.php:58:24', 'example.blade.php:22:16', 'example.blade.php:44:16', 'php artisan translation-workbench:generation-scan --apply')
        ->not->toContain('Open prepared operation');
    expect(substr_count($html, 'Finding to check'))->toBe(1);
});

it('renders each source batch action once with the correct target', function () {
    $item = ['finding' => 42, 'path' => 'example.php', 'line' => 12, 'column' => 5,
        'before' => "__('Save')", 'after' => '', 'ready' => false, 'already_set' => false,
        'scan_position' => ['from' => '12:5', 'to' => '13:5', 'state' => 'unique_move']];
    $blocked = ['finding' => 43, 'pending_run' => 'run-7', 'blocking_finding' => [
        'finding' => 91, 'path' => 'example.php', 'line' => 18, 'column' => 5,
        'expression' => "__('Cancel')", 'to' => null,
    ]] + $item;

    $html = view('translation-workbench::livewire.translation-workbench.shared.source-batch-preview', ['sourcePreview' => [
        'key_id' => 8, 'key' => 'ui.button.save', 'items' => [$item, $blocked], 'ready' => false, 'blocked' => 2,
    ]])->render();
    expect(substr_count($html, 'wire:click="openSourceComparison(42)"'))->toBe(1)
        ->and(substr_count($html, 'wire:click="openSourceIssue(91)"'))->toBe(1)
        ->and(substr_count($html, 'wire:click="openSourceRun(\'run-7\')"'))->toBe(1)
        ->and($html)->not->toContain('openSourceComparison(43)');
});

it('distinguishes a detected move from a confirmed position with a revision blocker', function () {
    $item = ['finding' => 642, 'path' => 'example.php', 'line' => 116, 'column' => 51, 'before' => "__('Reason')",
        'after' => '', 'ready' => false, 'already_set' => false, 'blocker' => 'Review the stored position.',
        'scan_position' => ['from' => '116:51', 'to' => '113:51', 'state' => 'unique_move']];
    $confirmed = array_replace($item, ['finding' => 21312, 'line' => 291, 'column' => 36,
        'scan_position' => ['from' => '291:36', 'to' => '291:36', 'state' => 'unchanged'],
        'blocker' => 'Save and approve a revision in the source language before replacing the literal.']);
    $html = view('translation-workbench::livewire.translation-workbench.shared.source-batch-preview', ['sourcePreview' => [
        'key_id' => 1538, 'key' => 'ui.table.header.reason', 'items' => [$item, $confirmed], 'ready' => false, 'blocked' => 2,
    ]])->render();
    expect($html)->toContain('Move detected', '113:51', 'openSourceComparison(642)', 'Scan confirmed #21312 at 291:36', $confirmed['blocker']);
});

it('shows scan requirements in the overview before opening a source preview', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $cleared = ['required' => false, 'findings' => 0, 'files' => 0, 'examples' => []];
    $editor->shouldReceive('scanRequirementSummary')->once()->with(true)->andReturn($cleared);
    $editor->shouldReceive('scanRequirementSummary')->withNoArgs()->andReturn([
        'required' => true, 'findings' => 1, 'files' => 1,
        'examples' => [['finding' => 522, 'path' => 'example.php', 'line' => 58, 'column' => 24]],
    ], $cleared);
    $component = Livewire::test(TranslationWorkbench::class)->assertSee('New scan required')
        ->assertSee('Stored positions for findings in source files')
        ->assertSee('Refresh source check')->assertSet('sourcePreviewOpen', false);

    $html = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $html->querySelectorAll('[data-workbench-scan-required] button[wire\\:click="refreshScanRequirement"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('translation-workbench.source.refresh_source_check'))
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('refreshScanRequirement')
        ->and($button->closest('ui-tooltip')->querySelector('[data-flux-tooltip-content]')->textContent)
        ->toContain('bypassing the cached result');

    $component->call('refreshScanRequirement')->assertHasNoErrors()
        ->assertDontSeeHtml('data-workbench-scan-required')
        ->assertDontSeeHtml('wire:click="refreshScanRequirement"');
});

it('shows manual source review and the last saved scan in the collapsed overview', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanRequirementSummary')->andReturn([
        'required' => false, 'findings' => 0, 'files' => 0, 'examples' => [], 'review_findings' => 2,
        'last_scan_at' => '2026-12-01 09:00:00+00',
    ]);
    Livewire::test(TranslationWorkbench::class)->assertSet('overviewOpen', false)
        ->assertSee('Source review pending')->assertSee('Last saved regular scan')->assertSeeHtml('2026-12-01T')
        ->assertDontSee('New scan required')->assertSeeHtml("\$set('tab', 'source-issues')");
});

it('protects scan state against client updates', function (string $property, mixed $value) {
    translationWorkbenchFixture();
    Livewire::test('translation-workbench.entries')->set($property, $value);
})->with([
    ['scanWorkflowId', 'other-run'],
    ['scanWorkflow', ['state' => 'complete']],
])->throws(CannotUpdateLockedPropertyException::class);

it('renders one scan storage refresh action and locks it for test fixtures', function () {
    translationWorkbenchFixture();
    $environment = Mockery::mock(WorkbenchTestEnvironment::class);
    $environment->shouldReceive('currentToken')->andReturn('');
    $environment->shouldReceive('activate');
    $environment->shouldReceive('start')->once()->andReturn('test-run');
    app()->instance(WorkbenchTestEnvironment::class, $environment);

    $component = Livewire::test(TranslationWorkbench::class);
    foreach ([false, true] as $disabled) {
        if ($disabled) {
            $component->call('toggleTestcase')->assertSet('testToken', 'test-run');
        }
        $component->call('openScanWorkflow');
        $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
        $buttons = $document->querySelectorAll('button[wire\\:click="refreshScanStorage"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect($button->hasAttribute('disabled'))->toBe($disabled)
            ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
            ->and($button->getAttribute('wire:target'))->toBe('refreshScanStorage')
            ->and(trim($button->textContent))->toBe(__('Refresh storage summary'));
    }
});

it('opens the scan workflow and confirms only a completed server preview', function (string $previewState) {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->with('saved-run', 'created', 1)->andReturn(new LengthAwarePaginator([], 0, 25));
    $freshness = Mockery::mock(ScanResultFreshness::class);
    $freshness->shouldReceive('inspect')->twice()->andReturn(
        ['reusable' => false, 'reason' => 'No completed scan is available.'],
        ['reusable' => true, 'run' => 'saved-run'],
    );
    app()->instance(ScanResultFreshness::class, $freshness);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    session()->forget('workbench.scan_workflow');
    $target = ['database' => 'fixture', 'schema' => 'current_generation_v2', 'paths' => ['resources/views']];
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn($target);
    app()->instance(WorkingScanService::class, $service);
    $coordinator = Mockery::mock(ScanRunCoordinator::class);
    $id = (string) Str::uuid();
    $coordinator->shouldReceive('start')->once()->with(7, false)->andReturn($id);
    $coordinator->shouldReceive('confirm')->once()->with($id, 7);
    $counts = array_fill_keys(['confirmed', 'created', 'moved', 'removed', 'review_files', 'outside_scope_files', 'suggested_keys_initialized', 'usage_decisions'], 0);
    $coordinator->shouldReceive('status')->with($id, 7)->andReturn(
        ['state' => $previewState, 'target' => $target, 'preview' => ['counts' => $counts]],
        ['state' => 'queued_apply', 'target' => $target, 'preview' => ['counts' => $counts]],
        ['state' => 'complete', 'target' => $target, 'result' => ['scan' => 'saved-run']],
    );
    app()->instance(ScanRunCoordinator::class, $coordinator);
    $component = Livewire::test('translation-workbench.entries')->call('openScanWorkflow')->assertHasNoErrors()
        ->assertSee('No completed scan is available.')
        ->assertSee('Scan scope')->assertDontSeeHtml('wire:click="confirmScan"');

    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $document->querySelectorAll('button[wire\\:click="startScanPreview"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect(trim($button->textContent))->toBe(__('Preview scan'))
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('startScanPreview');

    $assertSaveAction = function (string $action) use ($component) {
        $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
        $buttons = $document->querySelectorAll('button[wire\\:click="startScanAndSave"], button[wire\\:click="confirmScan"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons->item(0);
        expect(trim($button->textContent))->toBe(__('Save scan results to database'))
            ->and($button->getAttribute('wire:click'))->toBe($action)
            ->and($button->getAttribute('wire:target'))->toBe($action)
            ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled');
    };

    $assertSaveAction('startScanAndSave');
    $component->set('scanPositionPath', 'previous.php')->call('gotoPage', 2, 'scanPositionPage')
        ->call('startScanPreview')->assertHasNoErrors()->assertSee('Save scan results to database')
        ->assertSet('scanPositionPath', '')->assertSet('paginators.scanPositionPage', 1)
        ->assertSet('sourceReplacementCheckVersion', 1)
        ->assertSeeHtml('wire:click="startScanPreview"')
        ->assertSet('scanWorkflow.state', $previewState);
    $assertSaveAction('confirmScan');

    $component->call('confirmScan')->assertHasNoErrors()->assertSee('Checking and saving scan results')
        ->assertDontSeeHtml('wire:click="startScanPreview"')
        ->assertDontSeeHtml('wire:click="confirmScan"')
        ->call('pollScanWorkflow')->assertSet('scanWorkflow.state', 'complete')
        ->assertDontSee('No completed scan is available.')
        ->assertSet('sourceReplacementCheckVersion', 2)->assertDispatched('workbench-tab-counts-invalidated');

    expect(substr_count($component->html(), 'wire:click="showWorkflowScanResult"'))->toBe(1);

    $component->call('showWorkflowScanResult')->assertHasNoErrors()->assertSet('sourceReplacementCheckVersion', 2)
        ->assertSet('scanWorkflowOpen', false)->assertSet('scanOpen', true)->assertSet('selectedScan', 'saved-run');
})->with(['preview_ready', 'changed']);

it('starts a saved scan directly from the idle scan modal', function () {
    translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $target = ['database' => 'fixture', 'schema' => 'workbench', 'paths' => ['resources/views']];
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->andReturn($target);
    app()->instance(WorkingScanService::class, $service);
    $coordinator = Mockery::mock(ScanRunCoordinator::class);
    $id = (string) Str::uuid();
    $coordinator->shouldReceive('start')->once()->with(7, true)->andReturn($id);
    $coordinator->shouldReceive('status')->with($id, 7)->andReturn(['state' => 'queued_apply', 'target' => $target]);
    app()->instance(ScanRunCoordinator::class, $coordinator);
    Livewire::test(TranslationWorkbench::class)->call('openScanWorkflow')
        ->assertSeeHtml('wire:click="startScanAndSave"')->call('startScanAndSave')->assertHasNoErrors()
        ->assertSet('scanWorkflow.state', 'queued_apply')->assertDontSeeHtml('wire:click="startScanAndSave"');
});

it('polls scan progress independently until the workbench needs the phase result', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldNotReceive('recentScans');
    $id = (string) Str::uuid();
    $progress = ['state' => 'scanning', 'progress' => ['steps' => [
        ['phase' => 'scanning', 'status' => 'running', 'percent' => 40],
    ]]];
    $coordinator = Mockery::mock(ScanRunCoordinator::class);
    $coordinator->shouldReceive('status')->with($id, 7)->andReturn($progress, $progress, ['state' => 'preview_ready']);
    app()->instance(ScanRunCoordinator::class, $coordinator);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);

    $panel = Livewire::test(ScanProgress::class, [
        'scanWorkflowId' => $id, 'scanWorkflow' => ['state' => 'queued_preview', 'progress' => ['steps' => []]],
    ])->assertSee(__('Waiting for the scanner'))
        ->assertSeeHtml('animate-spin')
        ->call('refreshProgress')
        ->assertDontSee(__('Waiting for the scanner'))
        ->assertDontSeeHtml('animate-spin')
        ->assertSee('40%')->assertNotDispatched('scan-phase-ended');
    $panel->call('refreshProgress');
    expect($panel->effects)->not->toHaveKey('html');
    $panel->call('refreshProgress')->assertDispatched('scan-phase-ended')->assertDontSeeHtml('wire:poll.500ms');
});

it('offers separate actions for the last saved scan and a new scan', function () {
    [$editor] = translationWorkbenchFixture();
    config(['translation-workbench.scan_result_max_age_minutes' => 120]);
    $this->freezeSecond();
    $editor->shouldReceive('scanRequirementSummary')->andReturn([
        'required' => false, 'last_scan_id' => 'recent-run', 'last_scan_at' => now()->subMinutes(119)->toIso8601String(),
    ]);
    $editor->shouldReceive('scanPage')->with('recent-run', 'created', 1)->andReturn(new LengthAwarePaginator([], 0, 25));
    $component = Livewire::test(TranslationWorkbench::class)
        ->assertSee(__('Open last scan'))
        ->assertSee(__('Run new scan'))->assertSeeHtml('wire:click="openNewSourceScan"');
    $document = new DOMDocument;
    @$document->loadHTML('<?xml encoding="UTF-8">'.$component->html());
    $xpath = new DOMXPath($document);
    expect($xpath->query('//button[@*[name()="wire:click" and .="openLastScan"] and not(@disabled)]')->length)->toBe(2);
    $component->call('openLastScan')->assertHasNoErrors()
        ->assertSet('selectedScan', 'recent-run')->assertSet('scanOpen', true)->assertSet('scanWorkflowOpen', false);
});

it('disables the last scan shortcuts at the configured age limit', function () {
    [$editor] = translationWorkbenchFixture();
    config(['translation-workbench.scan_result_max_age_minutes' => 90]);
    $this->freezeSecond();
    $editor->shouldReceive('scanRequirementSummary')->andReturn([
        'required' => false, 'last_scan_id' => 'old-run', 'last_scan_at' => now()->subMinutes(89)->toIso8601String(),
    ]);
    $component = Livewire::test(TranslationWorkbench::class);
    $this->travel(1)->minute();

    $component->call('openLastScan')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['text'] ===
            __('The last scan has reached the configured age limit.'))
        ->assertSet('scanOpen', false)
        ->assertSet('scanWorkflowOpen', false);

    $document = new DOMDocument;
    @$document->loadHTML('<?xml encoding="UTF-8">'.$component->html());
    $xpath = new DOMXPath($document);
    expect($xpath->query('//button[@*[name()="wire:click" and .="openLastScan"] and @disabled]')->length)->toBe(2)
        ->and($xpath->query('//button[@*[name()="wire:click" and .="openNewSourceScan"] and not(@disabled)]')->length)->toBe(2);

    $editor->shouldReceive('scanPage')->with('old-run', 'created', 1)->andReturn(new LengthAwarePaginator([], 0, 25));
    $component->call('openScan', 'old-run')->assertSet('scanOpen', true)->assertSet('selectedScan', 'old-run');
});

it('refreshes the workbench only when the scan summary changes', function () {
    [$editor] = translationWorkbenchFixture();
    $summary = ['required' => false, 'last_scan_id' => 'first'];
    $editor->shouldReceive('scanRequirementSummary')->twice()->andReturn($summary, ['required' => false, 'last_scan_id' => 'second']);
    $status = Livewire::test(ScanStatus::class, [
        'fingerprint' => ScanStatus::fingerprint($summary), 'testToken' => '',
    ])->call('refreshScanFreshness')->assertNotDispatched('scan-status-changed');
    expect($status->effects)->not->toHaveKey('html');
    $status->call('refreshScanFreshness')->assertDispatched('scan-status-changed');
    expect($status->effects)->not->toHaveKey('html');
});

it('opens a new scan when finding positions need checking despite a reusable file inventory', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanRequirementSummary')->andReturn(['required' => true, 'examples' => [], 'last_scan_id' => 'recent-run']);
    $freshness = Mockery::mock(ScanResultFreshness::class);
    $freshness->shouldReceive('inspect')->once()->andReturn(['reusable' => true, 'run' => 'recent-run', 'expires' => time() + 60]);
    app()->instance(ScanResultFreshness::class, $freshness);
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn(['database' => 'fixture', 'schema' => 'fixture', 'paths' => []]);
    app()->instance(WorkingScanService::class, $service);

    Livewire::test(TranslationWorkbench::class)->assertSeeLivewire(ScanStatus::class)
        ->assertDontSeeHtml('wire:init="refreshScanFreshness"')
        ->assertSee('New scan required')->assertSee(__('Run new scan'))
        ->assertSee(__('Open last scan'))
        ->assertSeeHtml('wire:click="openNewSourceScan"')
        ->call('openNewSourceScan')->assertHasNoErrors()->assertSet('scanOpen', false)
        ->assertSet('scanWorkflowOpen', true)->assertSet('scanWorkflow.state', 'idle');
});

it('rechecks scan freshness on click instead of trusting the previous button state', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanRequirementSummary')->andReturn(['required' => false, 'last_scan_id' => 'recent-run']);
    session()->forget('workbench.scan_workflow');
    $freshness = Mockery::mock(ScanResultFreshness::class);
    $freshness->shouldReceive('inspect')->twice()->andReturn(
        ['reusable' => true, 'run' => 'recent-run', 'expires' => time() + 60],
        ['reusable' => false, 'reason' => 'Source files changed.'],
    );
    app()->instance(ScanResultFreshness::class, $freshness);
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->twice()->andReturn(['database' => 'fixture', 'schema' => 'fixture', 'paths' => []]);
    app()->instance(WorkingScanService::class, $service);
    Livewire::test(TranslationWorkbench::class)->call('openNewSourceScan')->assertSee(__('Open last scan'))->set('scanWorkflowOpen', false)
        ->call('openCurrentScan')->assertHasNoErrors()->assertSet('scanOpen', false)->assertSet('scanWorkflowOpen', true)
        ->assertSee(__('Run new scan'))->assertSee('Source files changed.');
});

it('lists confirmed scan findings and displays counts for every result category', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanCategoryCounts')->with('scan-id')->andReturn([
        'created' => 0, 'confirmed' => 9004, 'moved' => 0, 'removed' => 0,
        'review_files' => 367, 'usage_decisions' => 0, 'missing_immutable' => 0,
    ]);
    $editor->shouldReceive('scanPage')->with('scan-id', 'created', 1)->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanPage')->with('scan-id', 'confirmed', 1)->andReturn(new LengthAwarePaginator([
        ['id' => 11, 'path' => 'confirmed.php', 'source_line' => 12, 'predecessor' => null],
    ], 9004, 25));
    Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')
        ->assertSee('New findings')->assertSee('Unchanged confirmed findings')->assertSee('367')
        ->set('scanCategory', 'confirmed')->assertHasNoErrors()->assertSee('confirmed.php:12');
});

it('keeps a native close control in captured scan results', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('scanCapturesPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $component = Livewire::test(TranslationWorkbench::class)->call('openScan', 'scan-id')->call('openScanCaptures', 'example.php');
    $html = $component->html();
    $dom = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $modal = $dom->querySelector('dialog[data-modal="workbench-scan-results"]');
    expect($modal)->not->toBeNull();
    expect($modal->querySelectorAll('[data-flux-modal-close]')->length)->toBe(1);
    expect($modal->hasAttribute('data-flux-modal-overflow'))->toBeFalse();
    expect($modal->querySelector('[data-flux-modal-content]'))->toBeNull();
    expect($modal->getAttribute('class'))->toContain('relative');
    expect($modal->querySelector('[data-flux-modal-close]')->parentElement->parentElement->isSameNode($modal))->toBeTrue();
    expect(strpos($modal->textContent, 'Back to scan results'))->toBeLessThan(strpos($modal->textContent, 'Scan context'));
});

it('keeps targeted loading overlays inside the workbench dialogs', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11);
    $document = new DOMDocument;
    @$document->loadHTML($component->html());
    $xpath = new DOMXPath($document);
    $loaders = $xpath->query('//*[@data-workbench-modal-loading]');
    expect($loaders->length)->toBeGreaterThanOrEqual(20);
    foreach ($loaders as $loader) {
        expect($xpath->query('ancestor::dialog', $loader)->length)->toBe(1);
        $targets = $loader->getAttribute('wire:target');
        expect($targets)->not->toBe('')->not->toContain('refreshScanFreshness')->not->toContain('pollScanWorkflow');
    }
});

it('prefills and selects the target after a first key assignment only when the target is missing', function (array $target, string $value, bool $select) {
    [$editor, $context] = translationWorkbenchFixture();
    $assigned = $target + ['published' => []] + $context;
    $context['finding'] = [...$context['finding'], 'key_id' => null, 'link_id' => null, 'full_name' => null];
    $editor->shouldReceive('inspectForEditor')->twice()->with(11, 'de')->andReturn($context, $assigned);
    $editor->shouldReceive('assign')->once()->with(11, 8, null, 7, 'Initial assignment', null)
        ->andReturn(['key' => 8, 'link' => 4]);
    $editor->shouldNotReceive('saveDrafts');
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('value', '')->assertNotDispatched('workbench-select-translation-draft')
        ->set('assignmentKey', 'ui.button.save')->set('assignmentReason', 'Initial assignment')
        ->call('confirmAssignment')->call('assign')->assertHasNoErrors()
        ->assertSet('sourceLanguageValue', 'Save')->assertSet('value', $value);

    if ($select) {
        $component->assertDispatched('workbench-select-translation-draft');
    } else {
        $component->assertNotDispatched('workbench-select-translation-draft');
    }
})->with([
    'missing target' => [[], 'Save', true],
    'intentional empty draft' => [['revision' => ['value' => '']], '', false],
    'zero in the language file' => [['fileValue' => ['value' => '0', 'path' => 'lang/de/ui.php', 'detail' => 'Current file value.']], '0', false],
    'current published evidence' => [['published' => [['value' => 'Speichern', 'current' => true, 'path' => 'lang/de/ui.php']]], '', false],
]);

it('confirms the persisted key id in a toast for new and existing assignments', function ($name, $key, $newName) {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('assign')->once()
        ->with(11, $newName === null ? 8 : 0, 4, 7, 'Reviewed assignment', $newName)
        ->andReturn(['key' => $key, 'link' => 99]);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);

    Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('assignmentKey', $name)->set('assignmentReason', 'Reviewed assignment')
        ->call('confirmAssignment')->call('assign')->assertHasNoErrors()
        ->assertSet('confirmOpen', false)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['heading'] === 'Translation key assignment confirmed'
            && $params['slots']['text'] === "Finding #11 → Key record #{$key}\nTranslation key: {$name}");
})->with([
    'existing key' => ['ui.button.save', 8, null],
    'new key' => ['ui.button.new_key', 123, 'ui.button.new_key'],
]);

it('disables assignment confirmation only for the already linked key', function ($assigned, $selectedKey, $disabled, $badge) {
    [$editor, $context] = translationWorkbenchFixture();
    if (! $assigned) {
        $context['finding']['key_id'] = null;
        $context['finding']['link_id'] = null;
        $context['finding']['full_name'] = null;
    }
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldNotReceive('assign');
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->set('assignmentKey', $selectedKey)
        ->set('assignmentReason', 'Review this assignment')
        ->call('confirmAssignment')->assertSet('confirmOpen', true)->assertHasNoErrors();

    $document = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $dialog = $document->querySelector('dialog[data-modal="generation-assignment-confirmation"]');
    $buttons = $dialog->querySelectorAll('button[wire\\:click="assign"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect($button->hasAttribute('disabled'))->toBe($disabled)
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('assign')
        ->and($button->parentElement->hasAttribute('tabindex'))->toBeFalse()
        ->and(trim($button->textContent))->toBe(__('translation-workbench.assignment.confirm_assignment'));

    if ($badge !== null) {
        $component->assertSee($badge);
    }
    if ($disabled) {
        $component->assertSee('Finding #11 already uses this translation key. No further confirmation is needed.');
    }
})->with([
    'unchanged assignment' => [true, 'ui.button.save', true, 'Already assigned'],
    'different key selected' => [true, 'ui.button.new_key', false, 'Different key selected'],
    'first assignment' => [false, 'ui.button.save', false, null],
]);

it('watches only existing Livewire properties when initializing the finding editor', function () {
    $source = file_get_contents(resource_path('../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/finding-editor.blade.php'));
    preg_match('/x-init="([^"]+)"/', $source, $init);
    preg_match_all('/\$watch\(\x27\$wire\.([a-zA-Z_]+)\x27/', $init[1], $direct);
    preg_match_all('/\[([^\]]+)\]\s*\.forEach/', $init[1], $lists);
    $properties = $direct[1];
    foreach ($lists[1] as $list) {
        preg_match_all('/\x27([a-zA-Z_]+)\x27/', $list, $names);
        array_push($properties, ...$names[1]);
    }
    expect($properties)->not->toBeEmpty();
    $component = new ReflectionClass(TranslationWorkbench::class);
    foreach ($properties as $property) {
        expect($component->hasProperty($property), 'Unknown watched property: '.$property)->toBeTrue()
            ->and($component->getProperty($property)->isPublic())->toBeTrue();
    }
});

it('skips hidden overview and findings queries when opening the translations tab', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldNotReceive('recentWork', 'totals', 'recentScans', 'page', 'workflowStates', 'sharedSummaries');
    $editor->shouldReceive('translationTasks')->andReturn(new LengthAwarePaginator([], 0, 25));
    Livewire::withQueryParams(['tab' => 'translations'])->test(TranslationWorkbench::class)
        ->assertSet('tab', 'translations')->assertDontSee('Recently edited');
});

it('shares the work page query only with an open overview for the same actor', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $empty = new LengthAwarePaginator([], 0, 25);
    $editor->shouldReceive('workTasks')->with('de', 7, '', 1, 25, false, false, '', '')->once()->andReturn($empty);
    $editor->shouldReceive('workTasksWithRecent')->with('de', 7, '', 1, 25, false, false, '', '')->once()
        ->andReturn(['page' => $empty, 'recent' => []]);
    $editor->shouldReceive('workTasks')->with('de', null, '', 1, 25, false, false, '', '')->once()->andReturn($empty);
    $editor->shouldReceive('recentWork')->with('de', 7)->once()->andReturn([]);

    Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->set('overviewOpen', true)->set('workOnlyMine', '0');
});

it('lists manually started shared work and resets its filters independently', function () {
    app()->setLocale('en');
    [$editor, $context] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $row = ['key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'finding_count' => 22,
        'finding_id' => 505, 'locales' => 'de, de-AT, en', 'step' => 'translations',
        'source_pending' => 20, 'occurred_at' => '2026-11-08 10:00:00+00', 'actor_id' => 7];
    $editor->shouldReceive('workTasksWithRecent')->with('de', 7, '', 1, 25, false, false, '', '')->once()
        ->andReturn(['page' => new LengthAwarePaginator([$row], 1, 25), 'recent' => [$row]]);
    $editor->shouldReceive('workTasksWithRecent')->andReturn(['page' => new LengthAwarePaginator([], 0, 25), 'recent' => [$row]]);
    $editor->shouldReceive('recentWork')->with('de', 7)->andReturn([$row]);
    $editor->shouldReceive('workTasks')->with('de', 7, '', 1, 25, false, false, '', '')
        ->andReturn(new LengthAwarePaginator([$row], 1, 25));
    $component = Livewire::test(TranslationWorkbench::class)->set('tab', 'in-progress')
        ->assertSee('In progress')->set('overviewOpen', true)->assertSee('Recently edited')->assertSee('Shared key')
        ->assertSee('22 active')->assertSee('Continue with finding #505')
        ->assertSee('View finding #505')->assertSeeHtml('wire:click="openFindingInList(505)"')
        ->assertSeeHtml('wire:click="resumeWork(8)"');
    $editor->shouldReceive('workTasks')->with('de', null, 'old/path.php', 1, 25, false, false, '', '')
        ->andReturn(new LengthAwarePaginator([], 0, 25));
    $component->set('paginators.workPage', 3)->set('workSearch', 'old/path.php')
        ->assertSet('paginators.workPage', 1)->set('workOnlyMine', '0')
        ->set('workPerPage', 999)->assertSet('workPerPage', 25);

    $finding = array_replace($context['finding'], ['id' => 505]);
    $editor->shouldReceive('page')->once()->with('', '505', 'active', 1, 'id', 'desc', 25, false, false, false, false, 'de', false, false, 'all')
        ->andReturn(new LengthAwarePaginator([$finding], 1, 25));
    $component->set('sourceArea', 'examples')->call('openFileKeyFindings', 'another key')->assertSet('sourceArea', 'all')->set('sourceArea', 'graph')->set('tab', 'in-progress')->set('findingId', '999')
        ->set('status', 'obsolete')->set('unassignedOnly', true)->set('searchCaseSensitive', true)
        ->set('paginators.findingsPage', 3)->call('openFindingInList', 505)
        ->assertSet('tab', 'findings')->assertSet('sourceArea', 'all')->assertSet('findingId', '505')
        ->assertSet('paginators.findingsPage', 1)->assertSee('#505')
        ->assertSet('workSearch', 'old/path.php')->assertSet('editorOpen', false);
});

it('counts only checked keys from the current work page and clears selection when leaving it', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $row = ['key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'finding_count' => 1,
        'finding_id' => 505, 'locales' => 'de, en', 'step' => 'translations',
        'source_pending' => 1, 'occurred_at' => '2026-11-08 10:00:00+00', 'actor_id' => 7];
    $editor->shouldReceive('workTasks')->andReturnUsing(
        static fn ($target, $actor, $search, $page) => new LengthAwarePaginator(
            $page === 1 ? [$row] : [array_replace($row, ['key_id' => 9])], 26, 25, $page, ['pageName' => 'workPage'],
        ),
    );
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    $automatic->shouldNotReceive('selection');
    app()->instance(AutomaticWorkflow::class, $automatic);

    $component = Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->set('automaticWorkflowKeys', ['7', '8', '99'])->assertSet('automaticWorkflowKeys', ['8'])
        ->set('paginators.workPage', 2)->assertSet('automaticWorkflowKeys', [])
        ->call('prepareAutomaticWorkflow')->assertHasErrors('automaticWorkflowKeys')
        ->set('automaticWorkflowKeys', ['9'])->assertSet('automaticWorkflowKeys', ['9'])
        ->set('tab', 'findings')->assertSet('automaticWorkflowKeys', [])
        ->set('tab', 'in-progress')->assertSet('automaticWorkflowKeys', []);

    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $dialog->querySelectorAll('button[wire\\:click="prepareAutomaticWorkflow"]');
    expect($buttons)->toHaveCount(1)
        ->and($buttons[0]->hasAttribute('disabled'))->toBeTrue()
        ->and(trim($buttons[0]->textContent))->toBe(__('translation-workbench.selection.check_selection'));
});

it('labels verified initial drafts in the automatic workflow preview without saving them', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $row = ['key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'finding_count' => 1,
        'finding_id' => 11, 'locales' => 'de', 'step' => 'translations',
        'source_pending' => 1, 'occurred_at' => '2026-11-08 10:00:00+00', 'actor_id' => 7];
    $editor->shouldReceive('workTasks')->andReturn(new LengthAwarePaginator([$row], 1, 25));
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    $automatic->shouldReceive('selection')->once()->andReturn([[
        'key' => 8, 'name' => 'ui.button.save', 'finding_count' => 1,
        'revisions' => ['de' => ['id' => 12]], 'initial' => ['locales' => ['en']], 'error' => null,
    ]]);
    $automatic->shouldNotReceive('start');
    app()->instance(AutomaticWorkflow::class, $automatic);

    Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->set('automaticWorkflowKeys', ['8'])->call('prepareAutomaticWorkflow')
        ->assertSee('Create a draft from the verified language file on confirmation')
        ->assertSee('#12')->assertDontSeeHtml('openAutomaticDraftFinding(8)');
});

it('opens the finding editor from a missing draft in the automatic workflow preview', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $row = ['key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'finding_count' => 1,
        'finding_id' => 11, 'locales' => 'de', 'step' => 'translations',
        'source_pending' => 1, 'occurred_at' => '2026-11-08 10:00:00+00', 'actor_id' => 7];
    $editor->shouldReceive('workTasks')->andReturn(new LengthAwarePaginator([$row], 1, 25));
    $editor->shouldReceive('inspectForEditor')->once()->with(11, 'de')->andReturn($context);
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    $automatic->shouldReceive('selection')->once()->with([8], 'de', ['de-AT'])->andReturn([[
        'key' => 8, 'name' => 'ui.button.save', 'finding_count' => 1, 'revisions' => [],
        'error' => 'Save a translation draft for en first.', 'missing_draft_finding_id' => 11,
    ]]);
    $automatic->shouldNotReceive('start');
    app()->instance(AutomaticWorkflow::class, $automatic);

    $component = Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->set('automaticWorkflowKeys', ['8'])->call('prepareAutomaticWorkflow');
    $modal = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-automatic-workflow"]');
    $badge = $modal->querySelector('button[data-flux-badge][wire\:click="openAutomaticDraftFinding(8)"]');
    expect(trim($badge->textContent))->toBe('Save a translation draft for en first.')
        ->and($badge->getAttribute('aria-label'))->toContain('Open finding #11');
    $component->call('openAutomaticDraftFinding', 8)
        ->assertSet('automaticWorkflowOpen', false)->assertSet('editorOpen', true)
        ->assertSet('selected', 11)->assertSet('automaticWorkflowKeys', ['8']);
});

it('confirms selected work before starting an automatic run and restores its results', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $row = ['key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'finding_count' => 1,
        'finding_id' => 505, 'locales' => 'de, en', 'step' => 'translations',
        'source_pending' => 1, 'occurred_at' => '2026-11-08 10:00:00+00', 'actor_id' => 7];
    $editor->shouldReceive('workTasks')->andReturn(new LengthAwarePaginator([$row], 1, 25));
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    $items = [['key' => 8, 'name' => 'ui.button.save', 'finding_count' => 3, 'error' => null,
        'source_pending' => 1, 'scan_pending' => 2,
        'revisions' => ['en' => ['id' => 11], 'de' => ['id' => 12], 'de-AT' => ['id' => 13]]]];
    $result = ['selection' => $items, 'outcomes' => [8 => ['state' => 'complete', 'message' => 'Preview ready', 'preview' => true]]];
    $automatic->shouldReceive('selection')->with([8], 'de', ['de-AT'])->once()->andReturn($items);
    app()->instance(AutomaticWorkflow::class, $automatic);

    $component = Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->assertSeeHtml('wire:model.live.self="automaticWorkflowKeys"')
        ->call('startAutomaticWorkflow')->assertHasErrors('automaticWorkflow')
        ->set('automaticWorkflowKeys', ['8'])->call('prepareAutomaticWorkflow')
        ->assertHasNoErrors()->assertSet('automaticWorkflowOpen', true)
        ->assertSet('automaticWorkflowApplySource', true)->assertSee('Also replace source code');

    $dom = new DOMDocument;
    @$dom->loadHTML($component->html());
    $modal = (new DOMXPath($dom))->query('//dialog[@data-modal="workbench-automatic-workflow"]')->item(0);
    $xpath = new DOMXPath($dom);
    expect($xpath->query('.//ui-checkbox[@*[name()="wire:model"]="automaticWorkflowApplySource" and not(ancestor::ui-checkbox-group)]', $modal))
        ->toHaveCount(1);
    expect($xpath->evaluate('normalize-space(.//*[@data-flux-callout]//*[@data-slot="heading"]//*[@data-flux-badge][1])', $modal))
        ->toBe('Findings: 3')
        ->and($modal->textContent)->toContain('Keys: 1', 'Source replacement pending: 1', 'Scan confirmation pending: 2')
        ->and($xpath->evaluate('normalize-space(.//dl/dt)', $modal))->toBe('#8:');
    $languageRows = $xpath->query('.//dd//div[./*[@data-flux-flag]]', $modal);
    expect($languageRows)->toHaveCount(3);
    expect(array_map(fn ($row) => $xpath->evaluate('normalize-space(.)', $row), iterator_to_array($languageRows)))
        ->toBe(['en #11', 'de #12', 'de-AT #13'])
        ->and($xpath->evaluate('string(./*[@data-flux-flag]/@data-country)', $languageRows->item(2)))->toBe('AT');

    $id = $component->get('automaticWorkflowDraft');
    $automatic->shouldReceive('start')->with($id, $items, 7, true)->once();
    $automatic->shouldReceive('run')->with($id, 7)->once()->andReturn($result);
    $automatic->shouldReceive('status')->with($id, 7)->twice()->andReturn($result);
    $component->call('startAutomaticWorkflow')
        ->assertHasNoErrors()->assertSet('automaticWorkflowOpen', false)
        ->assertSet('automaticWorkflowKeys', [])->assertSee('Preview ready');

    expect(substr_count($component->html(), 'wire:click="openAutomaticSourcePreview(8)"'))->toBe(1);

    Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->assertSet('automaticWorkflowRun', $id)->assertSee('Preview ready');

    session()->forget('workbench.automatic-run');
    session()->put('workbench.automatic-draft', ['id' => $id, 'items' => $items]);
    Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->assertSet('automaticWorkflowRun', $id)->assertSee('Preview ready');
});

it('saves one background follow-up scan when automatic source processing leaves a scan required', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $id = (string) Str::uuid();
    session()->put('workbench.automatic-run', $id);
    session()->put('workbench.scan_workflow', 'manual-preview');

    $required = false;
    $editor->shouldReceive('scanRequirementSummary')->andReturnUsing(function () use (&$required) {
        return ['required' => $required, 'examples' => [], 'review_findings' => $required ? 0 : 1];
    });
    $run = [
        'applySource' => true,
        'selection' => [['key' => 8, 'name' => 'ui.button.save', 'error' => null, 'revisions' => []]],
        'outcomes' => [8 => ['state' => 'complete', 'message' => 'Source replaced']],
    ];
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    $automatic->shouldReceive('status')->with($id, 7)->twice()->andReturn($run);
    $automatic->shouldReceive('run')->with($id, 7)->times(3)->andReturn($run);
    app()->instance(AutomaticWorkflow::class, $automatic);

    // The test cache is shared by this simulated worker and component.
    config(['cache.default' => 'follow-up-fixture', 'cache.stores.follow-up-fixture' => ['driver' => 'array']]);
    $target = ['database' => 'fixture'];
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn($target);
    app()->instance(WorkingScanService::class, $service);
    $freshness = Mockery::mock(ScanResultFreshness::class);
    $freshness->shouldReceive('inspect')->once()->andReturn(['reusable' => false]);
    app()->instance(ScanResultFreshness::class, $freshness);
    $saved = false;
    $editor->shouldReceive('hasSavedRegularScan')->andReturnUsing(function () use (&$saved) {
        return $saved;
    });
    Queue::fake();

    $component = Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->call('resumeAutomaticWorkflow')->assertSet('automaticWorkflowFollowUp', []);
    Queue::assertNothingPushed();
    $required = true;
    $component->call('resumeAutomaticWorkflow')->assertHasNoErrors()
        ->assertSet('automaticWorkflowFollowUp.state', 'queued_apply')
        ->assertSeeHtml('data-automatic-follow-up-status')
        ->assertSee('The regular scan is queued.')->assertDontSeeHtml('data-workbench-scan-required')
        ->assertNotDispatched('toast-show')
        ->call('openNewSourceScan')->assertSet('scanWorkflowOpen', false)
        ->call('resumeAutomaticWorkflow')->assertSet('automaticWorkflowFollowUp.state', 'queued_apply');
    Queue::assertPushed(RunWorkbenchScan::class, 1);
    $job = Queue::pushed(RunWorkbenchScan::class)->sole();
    expect($job->apply)->toBeTrue()->and($job->connection)->toBe('background')
        ->and(session('workbench.scan_workflow'))->toBe('manual-preview');

    $coordinator = app(ScanRunCoordinator::class);
    $coordinator->store($job->run, ['actor' => 7, 'state' => 'applying']);
    $component->call('pollAutomaticWorkflowFollowUp')->assertSet('automaticWorkflowFollowUp.state', 'applying')
        ->assertSee('Checking source positions and saving scan results …')
        ->assertNotDispatched('toast-show');
    $component->set('scanWorkflowOpen', true)->call('startScanAndSave')->call('confirmScan')
        ->assertSet('scanWorkflowId', '');
    Queue::assertPushed(RunWorkbenchScan::class, 1);
    $component->set('scanWorkflowOpen', false);

    $coordinator->store($job->run, ['actor' => 7, 'state' => 'complete', 'result' => ['scan' => $job->run]]);
    $required = false;
    $component->call('pollAutomaticWorkflowFollowUp')->assertSet('automaticWorkflowFollowUp.state', 'complete')
        ->assertDispatched('workbench-tab-counts-invalidated')->assertSee('The regular scan results have been saved.')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['heading'] === 'Automatic follow-up scan completed')
        ->assertDontSeeHtml('data-automatic-follow-up-status')
        ->assertDontSee('New scan required')->assertSee('Source review pending')
        ->call('pollAutomaticWorkflowFollowUp')->assertNotDispatched('toast-show');
    $editor->shouldReceive('scanPage')->andReturn(new LengthAwarePaginator([], 0, 25));
    $component->call('openAutomaticWorkflowScanResults')->assertHasNoErrors()
        ->assertSet('scanOpen', true)->assertSet('selectedScan', $job->run);

    Cache::forget($coordinator->key($job->run));
    $saved = true;
    Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->assertSet('automaticWorkflowFollowUp.result.scan', $job->run);
});

it('links the automatic workflow warning to the blocked publication results', function () {
    app()->setLocale('en');
    translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $id = (string) Str::uuid();
    session()->put('workbench.automatic-run', $id);
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    $items = [['key' => 8, 'name' => 'ui.button.save', 'error' => null, 'revisions' => []]];
    $automatic->shouldReceive('status')->with($id, 7)->once()->andReturn(['selection' => $items]);
    $automatic->shouldReceive('run')->with($id, 7)->once()->andReturn([
        'selection' => $items,
        'outcomes' => [8 => ['state' => 'blocked', 'stage' => 'publication', 'message' => 'Publication fixture error']],
    ]);
    app()->instance(AutomaticWorkflow::class, $automatic);

    Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->call('resumeAutomaticWorkflow')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'warning'
            && str_contains($params['slots']['text'], 'Blocked entries: 1')
            && $params['action']['event'] === 'workbench-open-automatic-workflow-results')
        ->assertSeeInOrder(['Last workflow results', 'Blocked', 'Publication', 'Publication fixture error'])
        ->assertDontSeeHtml('wire:click="openAutomaticSourcePreview(');
});

it('shows the last automatic run and current scan confirmation even when there is no work left', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('scanRequirementSummary')->andReturn(['required' => true, 'examples' => []]);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $id = (string) Str::uuid();
    $executedAt = '2026-11-27 05:52:00+00';
    session()->put('workbench.automatic-run', $id);
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    $automatic->shouldReceive('status')->with($id, 7)->once()->andReturn([
        'selection' => [['key' => 8, 'name' => 'ui.button.save', 'error' => null, 'revisions' => []]],
        'last_executed_at' => $executedAt,
        'outcomes' => [8 => ['state' => 'complete', 'source_replaced' => true, 'message' => 'Old scan reminder']],
        'source_scan' => ['pending' => false, 'files' => [
            'blocked.php' => ['state' => 'blocked', 'reason' => 'Scoped scan fixture reason'],
            'confirmed.php' => ['state' => 'confirmed'],
        ]],
    ]);
    app()->instance(AutomaticWorkflow::class, $automatic);
    $sourceStatus = 'awaiting_scan';
    $editor->shouldReceive('sourceScanStatusForKeys')->with([8])->andReturnUsing(function () use (&$sourceStatus) {
        return [8 => $sourceStatus];
    });

    $component = Livewire::withQueryParams(['tab' => 'in-progress'])->test(TranslationWorkbench::class)
        ->assertSet('automaticWorkflowLastExecutedAt', $executedAt)
        ->assertSeeHtmlInOrder(['Last workflow results', 'data-modal="workbench-automatic-workflow-results"', 'Last automatic workflow run'])
        ->assertSee('No manually edited work items match this selection.')
        ->assertSeeInOrder([
            'Targeted source scan confirmed', 'confirmed.php',
            'Targeted source scan blocked', 'blocked.php', 'Scoped scan fixture reason',
        ])
        ->assertDontSee('Targeted source scan pending')
        ->assertSee('Scan required')->assertSeeHtml('wire:key="automatic-workflow-new-scan"')
        ->assertSee('The updated positions are awaiting scan confirmation.')->assertDontSee('Old scan reminder');

    $sourceStatus = 'source_changed';
    $component->call('$refresh')->assertSee('Source moved or changed')
        ->assertSeeHtml('wire:key="automatic-workflow-new-scan"');

    $sourceStatus = 'confirmed';
    $component->call('$refresh')->assertSet('automaticWorkflowLastExecutedAt', $executedAt)
        ->assertSee('Source okay')->assertSee('The updated positions are confirmed by a saved scan.')
        ->assertDontSeeHtml('wire:key="automatic-workflow-new-scan"')
        ->assertDontSee('The updated positions are awaiting scan confirmation.');
});

it('resumes through the current active finding instead of a previously edited predecessor', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding']['id'] = 22000;
    $editor->shouldReceive('workItem')->with(8, 'de')->once()->andReturn([
        'finding_id' => 22000, 'step' => 'translations', 'full_name' => 'ui.button.save', 'open_publication' => null,
    ]);
    $editor->shouldReceive('workflowOverview')->with(22000, 'de')->andReturn([
        'finding' => $context['finding'], 'languages' => [], 'shared' => [], 'successor' => null,
        'steps' => (new WorkflowProgress)->steps(
            $context['finding'], [['locale' => 'de', 'state' => 'missing', 'revision' => null]], false, false
        ),
    ]);
    $editor->shouldReceive('inspectForEditor')->with(22000, 'de')->andReturn($context);
    Livewire::test(TranslationWorkbench::class)->call('resumeWork', 8)
        ->assertHasNoErrors()->assertSet('selected', 22000)->assertSet('editorOpen', true)
        ->assertSet('workflowStatusOpen', false)
        ->assertDispatched('workflow-focus', target: 'workbench-translation-values');
});

it('resumes an open publication without preparing a second run', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $editor = app(GenerationEditor::class);
    $editor->shouldReceive('workItem')->with(8, 'de')->once()->andReturn([
        'finding_id' => 11, 'step' => 'publication', 'full_name' => 'ui.button.save', 'open_publication' => $plan['run'],
    ]);
    $publisher->shouldReceive('inspect')->with($plan['run'])->andReturn($plan);
    $publisher->shouldNotReceive('prepare');
    Livewire::test(TranslationWorkbench::class)->call('resumeWork', 8)
        ->assertHasNoErrors()->assertSet('publicationOpen', true)->assertSet('publication.run', $plan['run']);
});

it('offers the current work item finding in the invalid publication key toast', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $publisher = app(GenerationPublisher::class);
    $run = (string) Str::uuid();
    $editor->shouldReceive('workItem')->with(8, 'de')->andReturn([
        'finding_id' => 11, 'step' => 'publication', 'open_publication' => $run,
    ]);
    $publisher->shouldReceive('inspect')->with($run)->andThrow(
        new InvalidPublicationKey('Invalid translation key format', 'Update the key assignment.', 8)
    );
    $editor->shouldReceive('inspectForEditor')->with(11, 'de')->andReturn($context);
    Livewire::test(TranslationWorkbench::class)->call('resumeWork', 8)
        ->assertDispatched('toast-show', fn ($event, $params) => $params['action']['label'] === 'Edit finding #11'
            && $params['action']['event'] === 'workbench-edit-key-finding'
            && $params['action']['params']['finding'] === 11)
        ->call('editKeyFinding', 11)->assertSet('editorOpen', true)->assertSet('selected', 11)
        ->assertDispatched('workflow-focus', target: 'workbench-key-assignment');
});

it('reports a missing batch review reason by toast and keeps the field invalid', function () {
    translationWorkbenchFixture();
    Livewire::test(TranslationWorkbench::class)
        ->call('decideReviewBatch', true)
        ->assertHasErrors(['reviewBatchReason' => 'required'])
        ->assertDispatched('toast-show', fn ($event, $params) => $params['slots']['heading'] === __('Required reason is missing')
            && $params['slots']['text'] === __('Choose a reason for the review decision.')
        );
});

it('reviews only the selected language file and opens its active key findings', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $file = static fn ($locale, $keys) => [
        'path' => lang_path("$locale/legacy.php"), 'relative' => "$locale/legacy.php", 'group' => 'legacy',
        'namespace' => '', 'locale' => $locale, 'status' => 'migration', 'error' => null,
        'used' => count(array_filter($keys, fn ($key) => $key['findings'] > 0)), 'keys' => $keys,
    ];
    $entry = static fn ($key, $value, $findings = 0, $archived_findings = 0) => compact('key', 'value', 'findings', 'archived_findings');
    $editor->shouldReceive('translationFileInventory')->andReturn([
        $file('en', [
            $entry('legacy.button.save', 'Save the entry', 2, 1),
            $entry('legacy.only_en', '', 0, 3),
        ]),
        $file('de-at', [
            $entry('legacy.button.save', 'Eintrag speichern', 2, 1),
            $entry('legacy.only_de_at', 'Zusatz', 3),
            $entry('legacy.other_de_at', 'Weiterer Zusatz', 1),
        ]),
        $file('de', [
            $entry('legacy.only_de', 'Ohne Fundstelle'),
        ]),
    ]);
    $editor->shouldReceive('page')->withArgs(fn (...$args) => $args[0] === 'legacy.button.save'
        && $args[2] === 'active' && $args[13] === true)
        ->once()->andReturn(new LengthAwarePaginator([], 0, 25));
    $editor->shouldReceive('migratingSourceKeys')->with(['legacy.button.save'], 'de')
        ->andReturn(['legacy.button.save']);
    $editor->shouldReceive('migratingSourceKeys')->with(['legacy.button.save', 'legacy.only_de_at', 'legacy.other_de_at'], 'de')
        ->andReturn(['legacy.button.save']);

    $component = Livewire::test(TranslationWorkbench::class)
        ->set('tab', 'translation-files')
        ->set('fileFilters.locale', 'en')
        ->assertSee('Review migration')
        ->assertDontSeeHtml('data-modal="translation-file-migration"')
        ->assertDontSeeHtml('wire:click="reviewTranslationFileRemoval(');

    $path = Js::from('en/legacy.php');
    expect(substr_count($component->html(), "wire:click=\"showTranslationFile($path)\""))->toBe(1)
        ->and(substr_count($component->html(), "wire:click=\"showTranslationFileMigration($path)\""))->toBe(1);

    $component->call('showTranslationFileMigration', 'en/legacy.php')
        ->assertSeeHtml('data-modal="translation-file-migration"')
        ->assertSee('lang/en/legacy.php')
        ->assertSee('legacy.only_en')
        ->assertDontSee('legacy.only_de_at')
        ->assertDontSee('Save the entry')
        ->assertViewHas('translationFileData', fn ($data) => $data['migration']['keys']->total() === 2
            && $data['migration']['active_findings'] === 2)
        ->assertSeeHtml('>In progress</')
        ->assertViewHas('translationFileData', fn ($data) => $data['migration']['in_progress'] === ['legacy.button.save' => true])
        ->assertSee('The full translation key stored in the selected language file.')
        ->assertSee('Click the count to open those findings.');

    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $dialog = $dom->querySelector('dialog[data-modal="translation-file-migration"]');
    $buttons = $dialog->querySelectorAll('button[wire\\:click^="openFileKeyFindings("]');
    expect($buttons->length)->toBe(1)
        ->and($buttons->item(0)->getAttribute('wire:click'))->toBe("openFileKeyFindings('legacy.button.save')")
        ->and($buttons->item(0)->getAttribute('aria-label'))->toBe('Open active findings for legacy.button.save')
        ->and(trim($buttons->item(0)->textContent))->toBe('2');
    $unused = collect($dialog->querySelectorAll('tbody tr'))->first(fn ($row) => str_contains($row->textContent, 'legacy.only_en'));
    expect(trim($unused->querySelector('td:last-child')->textContent))->toBe('0')
        ->and($unused->querySelector('button'))->toBeNull();

    $component->call('sortTranslationFileMigration', 'findings')
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'findings') === [0, 2])
        ->call('sortTranslationFileMigration', 'findings')
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'findings') === [0, 2])
        ->call('sortTranslationFileMigration', 'key')
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'key') === ['legacy.button.save', 'legacy.only_en'])
        ->call('sortTranslationFileMigration', 'key')
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'key') === ['legacy.only_en', 'legacy.button.save'])
        ->assertSeeHtml('wire:model.live="translationFileMigrationOnlyActive"')
        ->call('setPage', 2, 'translationFileMigrationPage')
        ->set('translationFileMigrationOnlyActive', true)
        ->assertSet('paginators.translationFileMigrationPage', 1)
        ->assertDontSee('legacy.only_en')
        ->assertViewHas('translationFileData', fn ($data) => $data['migration']['total_keys'] === 2
            && $data['migration']['active_findings'] === 2
            && $data['migration']['keys']->total() === 1
            && array_column($data['migration']['keys']->items(), 'key') === ['legacy.button.save'])
        ->set('translationFileMigrationOnlyActive', false)
        ->assertSee('legacy.only_en')
        ->assertViewHas('translationFileData', fn ($data) => $data['migration']['keys']->total() === 2)
        ->call('showTranslationFileMigration', 'de/legacy.php')
        ->set('translationFileMigrationOnlyActive', true)
        ->assertSee('No translation keys with active findings in this file.')
        ->assertViewHas('translationFileData', fn ($data) => $data['migration']['total_keys'] === 1
            && $data['migration']['keys']->total() === 0)
        ->set('translationFileMigrationOpen', false)
        ->assertDontSeeHtml('data-modal="translation-file-migration"')
        ->call('showTranslationFileMigration', 'de-at/legacy.php')
        ->assertSet('translationFileMigrationSort', null)
        ->assertSet('translationFileMigrationOnlyActive', false)
        ->assertSee('lang/de-at/legacy.php')
        ->assertSee('legacy.only_de_at')
        ->assertDontSee('legacy.only_en')
        ->assertViewHas('translationFileData', fn ($data) => $data['migration']['active_findings'] === 6)
        ->set('translationFileMigrationOnlyActive', true)
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'key')
            === ['legacy.only_de_at', 'legacy.other_de_at', 'legacy.button.save'])
        ->call('sortTranslationFileMigration', 'key')
        ->call('sortTranslationFileMigration', 'key')
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'key')
            === ['legacy.other_de_at', 'legacy.only_de_at', 'legacy.button.save'])
        ->set('translationFileMigrationOnlyActive', false)
        ->call('sortTranslationFileMigration', 'findings')
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'findings') === [1, 3, 2])
        ->call('sortTranslationFileMigration', 'findings')
        ->assertViewHas('translationFileData', fn ($data) => array_column($data['migration']['keys']->items(), 'findings') === [3, 1, 2])
        ->call('openFileKeyFindings', 'legacy.button.save')
        ->assertSet('tab', 'findings')
        ->assertSet('status', 'active')
        ->assertSet('translationFileMigrationOpen', false);
});

it('requires confirmation and a reason before removing the reviewed language file', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $editor->shouldReceive('translationFileInventory')->andReturn([[
        'path' => lang_path('de/legacy.php'), 'relative' => 'de/legacy.php', 'group' => 'legacy',
        'namespace' => '', 'locale' => 'de', 'status' => 'migration', 'error' => null, 'used' => 0,
        'keys' => [['key' => 'legacy.example', 'value' => 'Beispiel', 'findings' => 0]],
    ]]);
    $publisher = app(GenerationPublisher::class);
    $publisher->shouldReceive('reviewLanguageFileRemoval')->with('de/legacy.php')->once()->andReturn([
        'ready' => true, 'keys' => ['legacy.example'], 'completed_at' => '2026-12-05 06:15:00+00',
        'scan' => 'scan-fixture', 'sha256' => str_repeat('a', 64),
    ]);
    $component = Livewire::test(TranslationWorkbench::class)->set('tab', 'translation-files')
        ->assertSee('Review file removal')
        ->assertDontSeeHtml('wire:click="showTranslationFileMigration(');

    $path = Js::from('de/legacy.php');
    expect(substr_count($component->html(), "wire:click=\"reviewTranslationFileRemoval($path)\""))->toBe(1);

    $component->call('reviewTranslationFileRemoval', 'de/legacy.php')
        ->assertSee('legacy.example')
        ->assertSee('Last saved regular scan')
        ->assertSet('translationFileRemovalReasonLocale', 'de')
        ->assertSeeHtml('data-flux-toggle')
        ->assertSeeHtml('lang="de"')
        ->call('removeTranslationFile')->assertSet('translationFileRemovalOpen', true)
        ->set('translationFileRemovalConfirmed', true)
        ->call('removeTranslationFile')->assertSet('translationFileRemovalOpen', true);
    $publisher->shouldReceive('removeLanguageFile')->with(
        $component->get('translationFileRemoval.operation'), 'de/legacy.php', str_repeat('a', 64), 'scan-fixture', 7, 'Migration verified', 'en',
    )->once()->andReturn(['archive' => 'de/.workbench-removed-test.bak']);
    $component->set('translationFileRemovalReason', 'Migration verified')
        ->set('translationFileRemovalReasonLocale', 'en')
        ->assertSet('translationFileRemovalReason', 'Migration verified')
        ->assertSeeHtml('lang="en"')
        ->call('removeTranslationFile')
        ->assertSet('translationFileRemovalOpen', false)
        ->assertDispatched('workbench-tab-counts-invalidated')
        ->assertDispatched('toast-show');
});

it('reviews selected unused entries in one language file before applying their removal', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $entries = [
        ['key' => 'ui.button.old', 'value' => 'Unused entry', 'findings' => 0],
        ['key' => 'ui.button.active', 'value' => 'Active entry', 'findings' => 1],
    ];
    $editor->shouldReceive('translationFileInventory')->andReturnUsing(function () use (&$entries) {
        return [['path' => lang_path('de/ui.php'), 'relative' => 'de/ui.php', 'group' => 'ui',
            'namespace' => '', 'locale' => 'de', 'status' => 'allowed', 'error' => null, 'used' => 1, 'keys' => $entries]];
    });
    $publisher = app(GenerationPublisher::class);
    $publisher->shouldReceive('reviewLanguageEntryRemoval')->once()->with('de/ui.php', ['ui.button.old'])->andReturn([
        'entries' => [['key' => 'ui.button.old', 'value' => 'Unused entry']], 'locale' => 'de',
        'ready' => true, 'sha256' => 'fixture-hash', 'scan' => 'fixture-scan', 'completed_at' => null, 'bytes' => 'internal',
    ]);

    $component = Livewire::test(TranslationWorkbench::class)->set('tab', 'translation-files')
        ->call('showTranslationFile', 'de/ui.php')
        ->assertSeeHtml('data-flux-toggle')
        ->assertSeeHtml('wire:model.live="translationFileKeysOnlyUnused"')
        ->assertSee('Unused entry')->assertSee('Active entry')
        ->set('translationFileKeysOnlyUnused', true)
        ->assertSee('Unused entry')->assertDontSee('Active entry')
        ->assertSeeHtml('data-flux-checkbox-group')
        ->set('selectedTranslationFileKeys', ['ui.button.old'])
        ->call('reviewTranslationFileEntryRemoval')
        ->assertSet('translationFileRemovalOpen', true)
        ->assertSet('translationFileRemoval.bytes', null)
        ->assertSee('Review translation entry removal')
        ->call('removeTranslationFile')->assertSet('translationFileRemovalOpen', true);
    $publisher->shouldReceive('removeLanguageEntries')->once()->with(
        $component->get('translationFileRemoval.operation'), 'de/ui.php', ['ui.button.old'],
        'fixture-hash', 'fixture-scan', 7, 'Unused entry verified', 'de',
    )->andReturnUsing(function () use (&$entries) {
        array_shift($entries);

        return ['archive' => '.removed/test.bak'];
    });
    $component->set('translationFileRemovalConfirmed', true)
        ->set('translationFileRemovalReason', 'Unused entry verified')
        ->call('removeTranslationFile')
        ->assertSet('translationFileRemovalOpen', false)
        ->assertSet('translationFileDetail', 'de/ui.php')
        ->assertSet('selectedTranslationFileKeys', [])
        ->assertDontSee('Unused entry');
});

it('loads package translation files only in their subtab and displays local overrides', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('translationFileInventory')->twice()->andReturn([]);
    $archiveDb = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $archiveDb->exec('CREATE TABLE translation_workbench_operations (id TEXT, kind TEXT, completed_at TEXT, result TEXT)');
    $root = sys_get_temp_dir().'/tw-package-translations-'.Str::uuid();
    $filesystem = app(Filesystem::class);
    $filesystem->ensureDirectoryExists($root.'/package/de');
    $filesystem->ensureDirectoryExists($root.'/lang/vendor/a-workbench-package/de');
    $editor->shouldReceive('languageFileArchive')->once()
        ->andReturn(new LanguageFileArchive($archiveDb, $root.'/lang'));
    try {
        $values = ['greeting' => 'Original package text', 'another' => 'Another package value'];
        foreach (range(1, 25) as $index) {
            $values['message_'.$index] = 'Additional value '.$index;
        }
        file_put_contents($root.'/package/de/messages.php', '<?php return '.var_export($values, true).';');
        $filesystem->ensureDirectoryExists($root.'/package/de-at');
        foreach (range(1, 11) as $index) {
            file_put_contents($root.'/package/de-at/messages'.$index.'.php', "<?php return ['greeting' => 'Regional package text'];");
        }
        file_put_contents($root.'/lang/vendor/a-workbench-package/de/messages.php', "<?php return ['greeting' => 'Local override text'];");
        $loader = app('translator')->getLoader();
        $loader->addNamespace('a-workbench-package', $root.'/package');
        $loader->addPath($root.'/lang');
        $groups = app(PackageTranslationSources::class)->groups();
        $sections = array_flip(array_map(fn ($group) => $group['name'], $groups));
        expect($sections)->toHaveKeys(['spatie/laravel-backup', 'a-workbench-package']);

        Livewire::test(TranslationWorkbench::class)
            ->set('tab', 'translation-files')
            ->assertSee('spatie/laravel-backup')
            ->assertSee('Browse the project language files and check their translation keys and source usage.')
            ->assertSee('Inspect removed language files and translation keys, and compare verified backups with the current files.')
            ->assertSee('Browse the language files registered by this package and inspect their local overrides.')
            ->assertDontSee('backup::notifications')
            ->assertDontSee('a-workbench-package::messages')
            ->set('translationFilesSection', $sections['spatie/laravel-backup'])
            ->assertSee('backup::notifications')
            ->assertDontSee('a-workbench-package::messages')
            ->set('translationFilesSection', $sections['a-workbench-package'])
            ->assertSee('a-workbench-package::messages')
            ->assertDontSee('backup::notifications')
            ->assertViewHas('translationFileData', fn ($data) => $data === null)
            ->set('translationFilesSection', 'project')
            ->assertDontSee('a-workbench-package::messages')
            ->assertDontSee('No archived language files found.')
            ->set('translationFilesSection', 'archive')
            ->assertViewHas('translationFileData', fn ($data) => $data === null)
            ->assertSee('No archived language files found.');

        $panel = Livewire::test(PackageTranslations::class, ['section' => $sections['a-workbench-package']])
            ->assertDontSee('Original package text')
            ->assertSeeHtml('wire:model.live="filterLocale"')
            ->assertSeeHtml('wire:model.live="filesPerPage"')
            ->assertViewHas('localeOptions', fn ($locales) => $locales === ['de', 'de-at'])
            ->assertViewHas('files', fn ($files) => $files->total() === 12)
            ->set('filesPerPage', '10')
            ->call('setPage', 2, 'packageTranslationFilesPage')
            ->assertViewHas('files', fn ($files) => $files->currentPage() === 2 && $files->count() === 2)
            ->set('filterLocale', 'de-at')
            ->assertViewHas('files', fn ($files) => $files->currentPage() === 1 && $files->total() === 11 && $files->count() === 10)
            ->set('filterLocale', 'de')
            ->assertViewHas('files', fn ($files) => $files->total() === 1 && $files->items()[0]['count'] === 27);

        $dom = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('button[wire\\:click^="openDetails("]');
        $fileId = hash('sha256', 'a-workbench-package/de/messages.php');
        expect($buttons->length)->toBe(1)
            ->and($buttons->item(0)->getAttribute('wire:click'))->toBe("openDetails('$fileId')");

        $panel->set('filterLocale', '')
            ->call('openDetails', '../messages.php')
            ->assertSet('detailsOpen', false)
            ->call('openDetails', hash('sha256', 'backup/de/notifications.php'))
            ->assertSet('detailsOpen', false)
            ->call('openDetails', $fileId)
            ->assertSee('Original package text')
            ->assertSee('Local override text')
            ->assertSee('Another package value')
            ->assertViewHas('entries', fn ($entries) => $entries->count() === 25 && $entries->total() === 27)
            ->call('setPage', 2, 'packageTranslationKeysPage')
            ->assertViewHas('entries', fn ($entries) => $entries->currentPage() === 2)
            ->call('setPage', 2, 'packageTranslationFilesPage')
            ->set('filesPerPage', 50)
            ->assertViewHas('files', fn ($files) => $files->currentPage() === 1 && $files->perPage() === 50)
            ->assertViewHas('entries', fn ($entries) => $entries->currentPage() === 2)
            ->set('filesPerPage', 0)->assertSet('filesPerPage', 25)
            ->set('keysPerPage', 10)
            ->assertViewHas('entries', fn ($entries) => $entries->currentPage() === 1 && $entries->count() === 10)
            ->assertViewHas('files', fn ($files) => $files->perPage() === 25)
            ->set('search', 'LOCAL OVERRIDE')
            ->assertSee('a-workbench-package::messages.greeting')
            ->assertDontSee('Another package value')
            ->set('keysPerPage', 0)
            ->assertSet('keysPerPage', 25);
    } finally {
        $filesystem->deleteDirectory($root);
    }
});

it('browses language files and opens findings from a filtered file detail', function () {
    app()->setLocale('en');
    [$editor] = translationWorkbenchFixture();
    $files = [
        ['path' => lang_path('en/legacy.php'), 'relative' => 'en/legacy.php', 'group' => 'legacy', 'namespace' => '', 'locale' => 'en', 'status' => 'migration', 'error' => null, 'used' => 1,
            'keys' => [['key' => 'legacy.button.save', 'value' => 'Save', 'findings' => 2]]],
        ['path' => lang_path('de/legacy.php'), 'relative' => 'de/legacy.php', 'group' => 'legacy', 'namespace' => '', 'locale' => 'de', 'status' => 'migration', 'error' => null, 'used' => 1,
            'keys' => [['key' => 'legacy.button.save', 'value' => 'Speichern', 'findings' => 2]]],
        ['path' => lang_path('en/ui.php'), 'relative' => 'en/ui.php', 'group' => 'ui', 'namespace' => '', 'locale' => 'en', 'status' => 'allowed', 'error' => null, 'used' => 0, 'sorted_at' => '2026-11-23 12:00:00+00', 'keys' => [['key' => 'ui.archived', 'value' => 'Old label', 'findings' => 0, 'archived_findings' => 2]]],
        ['path' => lang_path('en.json'), 'relative' => 'en.json', 'group' => 'JSON', 'namespace' => '', 'locale' => 'en', 'status' => 'separate', 'error' => null, 'used' => 0, 'keys' => []],
        ['path' => lang_path('de-at/ui.php'), 'relative' => 'de-at/ui.php', 'group' => 'ui', 'namespace' => '', 'locale' => 'de-at', 'status' => 'allowed', 'error' => null, 'used' => 0, 'keys' => []],
        ['path' => lang_path('fr/ui.php'), 'relative' => 'fr/ui.php', 'group' => 'ui', 'namespace' => '', 'locale' => 'fr', 'status' => 'allowed', 'error' => null, 'used' => 0, 'keys' => []],
    ];
    $editor->shouldReceive('translationFileInventory')->andReturn($files);
    $publisher = app(GenerationPublisher::class);
    $publisher->shouldReceive('sortLanguageFile')->with('en/ui.php', (int) auth()->id())->once()->andReturn(['changed' => true]);
    $component = Livewire::test(TranslationWorkbench::class)->set('tab', 'translation-files')
        ->assertSee('Migration required')
        ->assertSee('Translation files summary')
        ->assertSee('Sort language file')->assertSee('Sorted')->assertSee('Last sort')
        ->assertDontSeeHtml('wire:confirm')
        ->call('confirmTranslationFileSort', 'de-at/ui.php')
        ->assertSet('translationFileSortOpen', true)
        ->assertViewHas('translationFileData', fn ($data) => $data['sortLocale'] === 'de-at')
        ->assertSeeHtmlInOrder([__('Sort translation language file'), 'data-country="AT"', 'lang/de-at/ui.php'])
        ->assertSee('lang/de-at/ui.php')
        ->call('cancelTranslationFileSort')
        ->assertSet('translationFileSortOpen', false)
        ->assertSet('translationFileToSort', '')
        ->call('sortTranslationFile')
        ->call('confirmTranslationFileSort', 'en/ui.php')
        ->assertSet('translationFileSortOpen', true)
        ->assertSee('lang/en/ui.php')
        ->call('sortTranslationFile')
        ->assertHasNoErrors()
        ->assertSet('translationFileSortOpen', false)
        ->assertSet('translationFileToSort', '')
        ->assertDispatched('toast-show')
        ->set('fileFilters.status', 'migration')
        ->assertDontSee('Sort language file')
        ->assertViewHas('translationFileData', fn ($data) => $data['languageSummary'] === [
            ['locale' => 'en', 'total' => 3, 'allowed' => 1, 'migration' => 1, 'separate' => 1],
            ['locale' => 'de', 'total' => 1, 'allowed' => 0, 'migration' => 1, 'separate' => 0],
            ['locale' => 'de-AT', 'total' => 1, 'allowed' => 1, 'migration' => 0, 'separate' => 0],
        ])
        ->assertViewHas('translationFileData', fn ($data) => $data['rows']->total() === 2 && $data['uniqueKeys'] === 1 && $data['values'] === 2)
        ->call('showTranslationFile', 'de/legacy.php')->assertSee('Speichern')
        ->set('translationFileKeySearch', 'speichern')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 1)
        ->assertSeeHtml('<mark')
        ->call('toggleTextSearchOption', 'translationFileKeySearch', 'case')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 0)
        ->set('translationFileKeySearch', 'Speicher')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 1)
        ->call('toggleTextSearchOption', 'translationFileKeySearch', 'word')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 0)
        ->set('translationFileKeySearch', 'Speichern')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 1)
        ->set('translationFileKeySearch', '')
        ->assertSet('textSearchOptions', [])
        ->set('translationFileKeySearch', 'button')
        ->call('toggleTextSearchOption', 'translationFileKeySearch', 'word')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 1)
        ->set('translationFileKeySearch', 'missing')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 0)
        ->call('openFileKeyFindings', 'legacy.button.save')
        ->assertSet('tab', 'findings')->assertSet('search', 'legacy.button.save')->assertSet('status', 'active')
        ->set('tab', 'translation-files')->call('showTranslationFile', 'en/ui.php')
        ->assertSee('Archived findings')
        ->call('openFileKeyFindings', 'ui.archived', true)
        ->assertSet('tab', 'findings')->assertSet('search', 'ui.archived')
        ->assertSet('status', 'obsolete')->assertSet('includeArchived', true)
        ->call('openFileKeyFindings', 'legacy.button.save')
        ->assertSet('status', 'active')->assertSet('includeArchived', false);
});

it('sorts filtered translation file details before paginating the entries', function () {
    [$editor] = translationWorkbenchFixture();
    $entries = array_map(fn ($index) => [
        'key' => sprintf('ui.label%02d', $index),
        'value' => match ($index) {
            2 => 'Zebra',
            5 => 'Apfel',
            default => sprintf('Text %02d', 13 - $index),
        },
        'findings' => match ($index) {
            1, 3 => 2,
            2 => 10,
            default => 0,
        },
    ], range(12, 1));
    $editor->shouldReceive('translationFileInventory')->andReturn([
        ['path' => lang_path('de/ui.php'), 'relative' => 'de/ui.php', 'group' => 'ui', 'namespace' => '',
            'locale' => 'de', 'status' => 'allowed', 'error' => null, 'used' => 3, 'keys' => $entries],
    ]);
    $firstKeys = fn ($data, $count) => array_slice(array_column($data['keys']->items(), 'key'), 0, $count);

    Livewire::test(TranslationWorkbench::class)->set('tab', 'translation-files')
        ->call('showTranslationFile', 'de/ui.php')->set('translationFileKeysPerPage', 10)
        ->assertViewHas('translationFileData', fn ($data) => $firstKeys($data, 1) === ['ui.label12'])
        ->call('setPage', 2, 'translationFileKeysPage')
        ->call('sortTranslationFileKeys', 'key')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->currentPage() === 1
            && $firstKeys($data, 1) === ['ui.label01'])
        ->assertSeeHtml('aria-sort="ascending"')
        ->call('sortTranslationFileKeys', 'key')
        ->assertViewHas('translationFileData', fn ($data) => $firstKeys($data, 1) === ['ui.label12'])
        ->assertSeeHtml('aria-sort="descending"')
        ->call('sortTranslationFileKeys', 'value')
        ->assertViewHas('translationFileData', fn ($data) => $firstKeys($data, 1) === ['ui.label05'])
        ->call('sortTranslationFileKeys', 'value')
        ->assertViewHas('translationFileData', fn ($data) => $firstKeys($data, 1) === ['ui.label02'])
        ->call('sortTranslationFileKeys', 'findings')
        ->assertViewHas('translationFileData', fn ($data) => $firstKeys($data, 1) === ['ui.label04'])
        ->call('sortTranslationFileKeys', 'findings')
        ->assertViewHas('translationFileData', fn ($data) => $firstKeys($data, 3) === ['ui.label02', 'ui.label01', 'ui.label03'])
        ->call('sortTranslationFileKeys', 'invalid')->assertSet('translationFileKeysSort', 'findings')
        ->set('translationFileKeySearch', 'Text')
        ->assertViewHas('translationFileData', fn ($data) => $data['keys']->total() === 10
            && $firstKeys($data, 2) === ['ui.label01', 'ui.label03'])
        ->call('showTranslationFile', 'de/ui.php')->assertSet('translationFileKeysSort', null);
});

it('excludes automatic shared candidate reasons from manual choices and restored selections', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $automatic = GenerationEditor::linkedCandidateReason();
    $legacy = 'Initial assigning of shared / ui translations translation key for shared / ui candidates. (Automatic workflow shared candidates)';
    $manual = 'Link an additional occurrence with the same meaning to the existing shared translation key.';
    $context['finding']['assignment_reason'] = $automatic;
    $context['revision'] = ['id' => 123, 'value' => 'Speichern', 'reason' => InitialTranslationDrafts::REASON];
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('assignmentReasons')->andReturn([$automatic, $legacy, $manual, GenerationEditor::shortTrackAdditionalAssignmentReason()]);
    $editor->shouldReceive('changeReasons')->andReturn([InitialTranslationDrafts::REASON, 'Manual translation correction.']);
    $reference = [...$context['finding'], 'literal' => 'Save', 'candidates' => 2, 'shared' => 2];
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => $reference]);
    $editor->shouldReceive('sharedFindings')->andReturn(new LengthAwarePaginator([$reference], 1, 25));
    $editor->shouldReceive('sharedAssignmentReason')->with(11)->andReturn($legacy);

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('assignmentReason', '')->assertSet('reason', '')
        ->assertSet('context.finding.assignment_reason', $automatic)
        ->assertSet('context.revision.reason', InitialTranslationDrafts::REASON)
        ->set('assignmentKey', 'ui.other.key')->set('assignmentKey', 'ui.button.save')
        ->assertSet('assignmentReason', '')
        ->call('openShared', 11)->assertSet('sharedReason', '');
    expect($component->get('assignmentReasonOptions'))->toContain($manual, GenerationEditor::shortTrackAdditionalAssignmentReason())
        ->not->toContain($automatic, $legacy);
    expect($component->get('changeReasonOptions'))->toContain('Manual translation correction.')
        ->not->toContain(InitialTranslationDrafts::REASON);
});

it('keeps scan repair notes in history but out of manual reason selections', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $repair = 'Codex repair requested after scan 00000000-0000-4000-8000-000000000001. Restore key from finding #42 after verified cross-file extraction.';
    $manual = 'Correct the assignment after a Codex repair.';
    $context['finding']['assignment_reason'] = $repair;
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('assignmentReasons')->andReturn(["  $repair  ", $manual]);
    $reference = [...$context['finding'], 'literal' => 'Save', 'candidates' => 2, 'shared' => 2];
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => $reference]);
    $editor->shouldReceive('sharedFindings')->andReturn(new LengthAwarePaginator([$reference], 1, 25));
    $editor->shouldReceive('sharedAssignmentReason')->with(11)->andReturn($repair);

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('context.finding.assignment_reason', $repair)
        ->assertSet('assignmentReason', '')
        ->assertDontSeeHtml('value="'.$repair.'"')
        ->call('openShared', 11)->assertSet('sharedReason', '')
        ->assertDontSeeHtml('value="'.$repair.'"');

    expect($component->get('assignmentReasonOptions'))->toContain($manual)->not->toContain($repair);
});

it('restores the recorded assignment reason when reopening a finding', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $context['finding']['assignment_reason'] = 'Previously linked for the same meaning.';
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('assignmentReason', 'Previously linked for the same meaning.')
        ->assertSeeHtml('value="Previously linked for the same meaning."')
        ->assertDontSee('No assignment reason recorded');
    expect($component->get('assignmentReasonOptions'))->toContain('Previously linked for the same meaning.');
    $component->set('assignmentKey', 'ui.other.key')->assertSet('assignmentReason', '')
        ->set('assignmentKey', 'ui.button.save')->assertSet('assignmentReason', 'Previously linked for the same meaning.')
        ->call('open', 11)->assertSet('assignmentReason', 'Previously linked for the same meaning.');
});

it('restores the reason of the saved translation revision', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $context['revision'] = ['id' => 123, 'value' => 'Speichern', 'reason' => 'Correct the wording in this context.'];
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11)
        ->assertSet('reason', 'Correct the wording in this context.')
        ->assertSee('Already established')->assertSee('Already translated')->assertSee('Missing translation');
    expect($component->get('changeReasonOptions'))->toContain('Correct the wording in this context.');
    $component->set('reason', 'Unsaved reason')->call('open', 11)
        ->assertSet('reason', 'Correct the wording in this context.');
});

it('filters the findings page by source area and clears stale candidate selections', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('page')->withArgs(fn (...$args) => end($args) === 'graph' && $args[3] === 1)
        ->atLeast()->once()->andReturn(new LengthAwarePaginator([], 17, 25));
    $editor->shouldReceive('linkedCandidates')->once()->with('de', 'graph')->andReturn([]);

    Livewire::test(TranslationWorkbench::class)
        ->assertSeeHtml('wire:model.live="sourceArea"')->assertSee('Exclude examples')
        ->set('search', 'Save')->set('status', 'shared_candidates')->set('paginators.findingsPage', 3)
        ->set('sourceArea', 'graph')->assertSet('paginators.findingsPage', 1)
        ->assertSeeHtml('wire:key="findings-page-count"')
        ->assertViewHas('rows', fn ($rows) => $rows->total() === 17)
        ->call('openLinkedCandidates')->set('linkedCandidateIds', ['42'])
        ->set('sourceArea', 'examples')->assertSet('linkedCandidatesOpen', false)->assertSet('linkedCandidateIds', [])
        ->assertSet('search', 'Save')->assertSet('status', 'shared_candidates')
        ->set('sourceArea', 'invalid')->assertSet('sourceArea', 'all');
});

it('assigns only checked linked candidates from the reviewed list', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $first = ['id' => 11, 'key_id' => 8, 'literal' => 'Save', 'raw_expression' => "__('Save')", 'full_name' => 'ui.button.save',
        'linked' => 3, 'path' => 'count.blade.php', 'source_line' => 273, 'source_column' => 49];
    $second = ['id' => 12, 'path' => 'lengths.blade.php'] + $first;
    $third = ['id' => 13, 'key_id' => 9, 'literal' => 'Cancel', 'raw_expression' => "__('Cancel')", 'full_name' => 'ui.button.cancel'] + $first;
    $editor->shouldReceive('linkedCandidates')->once()->with('de', 'all')->andReturn([11 => $first, 12 => $second, 13 => $third]);
    $editor->shouldReceive('linkedCandidateDetails')->once()->with(8, 'ui.button.save', 'de', [11, 12])->andReturn([
        'linked' => [['id' => 42, 'path' => 'linked.blade.php'] + $first],
        'source' => 'Save', 'target' => 'Speichern <test>',
    ]);
    $editor->shouldReceive('assignLinkedCandidates')->once()->with([12 => $second], 'de', 7, 'all')->andReturn(1);

    $this->mock(AutomaticWorkflow::class)->shouldReceive('startLinkedSource')->once()
        ->with([12 => $second], 'de', 7)->andThrow(new RuntimeException('Source unavailable'));

    $component = Livewire::test(TranslationWorkbench::class)
        ->assertDontSeeHtml('wire:click="openLinkedCandidates"')
        ->set('status', 'shared_candidates');
    expect(substr_count($component->html(), 'wire:click="openLinkedCandidates"'))->toBe(1);
    $component->set('status', 'active')
        ->assertDontSeeHtml('wire:click="openLinkedCandidates"')
        ->set('status', 'shared_candidates')
        ->assertSeeHtml('wire:click="openLinkedCandidates"')
        ->call('openLinkedCandidates')
        ->assertDontSeeHtml('wire:model="linkedApplySource"')
        ->assertSee('Confirm assignment and replace source code')
        ->assertSee('ui.button.cancel')
        ->assertSee('ui.button.save')
        ->assertSeeInOrder(['Existing keys', '2', 'Assigned findings', '6', 'Unassigned findings', '3',
            'Selected existing keys', 'Selected findings', 'Findings overall'])
        ->assertSee('Link an additional occurrence with the same meaning to the existing translation key. (Automatic workflow shared candidates)')
        ->assertDontSeeHtml('count.blade.php:273:49')
        ->assertDontSeeHtml('lengths.blade.php:273:49')
        ->assertSet('linkedCandidateIds', [])
        ->assertDontSee('linked.blade.php')
        ->call('loadLinkedCandidateDetails', 99)
        ->assertReturned('Review the shared candidates again.')
        ->call('loadLinkedCandidateDetails', 8)
        ->assertReturned(fn ($html) => str_contains($html, 'Speichern &lt;test&gt;')
            && str_contains($html, 'vscode://vscode-remote/')
            && str_contains($html, 'count.blade.php:273:49')
            && str_contains($html, 'linked.blade.php:273:49')
            && str_contains($html, 'lengths.blade.php:273:49')
            && ! str_contains($html, 'Select finding #42'))
        ->set('linkedCandidateIds', ['999'])
        ->call('confirmLinkedCandidates')
        ->assertSet('linkedCandidatesOpen', true)
        ->set('linkedCandidateIds', ['12'])
        ->call('confirmLinkedCandidates')
        ->assertDispatched('workbench-tab-counts-invalidated')
        ->assertSet('linkedCandidateRows', [])
        ->assertSet('linkedCandidatesOpen', false);
});

it('runs linked source replacement only for the confirmed findings', function () {
    [$editor] = translationWorkbenchFixture();
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    $first = ['id' => 11, 'key_id' => 8, 'literal' => 'Save', 'raw_expression' => "__('Save')", 'full_name' => 'ui.button.save',
        'linked' => 3, 'path' => 'count.blade.php', 'source_line' => 273, 'source_column' => 49];
    $second = ['id' => 12] + $first;
    $editor->shouldReceive('linkedCandidates')->once()->with('de', 'app')->andReturn([$first, $second]);
    $editor->shouldReceive('assignLinkedCandidates')->once()->with([12 => $second], 'de', 7, 'app')->andReturn(1);
    $automatic = Mockery::mock(AutomaticWorkflow::class);
    app()->instance(AutomaticWorkflow::class, $automatic);
    $automatic->shouldReceive('startLinkedSource')->once()->with([12 => $second], 'de', 7)->andReturn('run');
    $run = ['selection' => [['key' => 8, 'name' => 'ui.button.save', 'linked_usages' => [], 'error' => null, 'revisions' => []]],
        'outcomes' => [8 => ['state' => 'complete', 'message' => 'Selected source replaced.']], 'applySource' => true];
    $automatic->shouldReceive('run')->once()->with('run', 7)->andReturn(['next_offset' => 1] + $run);
    $automatic->shouldReceive('run')->once()->with('run', 7, 1)->andReturn($run);

    Livewire::test(TranslationWorkbench::class)
        ->set('sourceArea', 'app')
        ->call('openLinkedCandidates')
        ->set('linkedCandidateIds', ['12'])
        ->call('confirmLinkedCandidates')
        ->assertSet('linkedCandidatesOpen', false)
        ->assertSet('automaticWorkflowRun', 'run')
        ->call('resumeAutomaticWorkflow')
        ->assertSee('Selected source replaced.')
        ->assertDispatched('workbench-tab-counts-invalidated');
});

it('renders one action per translation file operation and preserves the findings scope', function () {
    [$editor] = translationWorkbenchFixture();
    $editor->shouldReceive('translationFileInventory')->andReturn([[
        'path' => lang_path('de/ui.php'), 'relative' => 'de/ui.php', 'group' => 'ui',
        'namespace' => '', 'locale' => 'de', 'status' => 'allowed', 'error' => null, 'used' => 1,
        'keys' => [
            ['key' => 'ui.active', 'value' => 'Active', 'findings' => 1],
            ['key' => 'ui.archived', 'value' => 'Archived', 'findings' => 0, 'archived_findings' => 2],
            ['key' => 'ui.unused', 'value' => 'Unused', 'findings' => 0],
        ],
    ]]);
    $panel = Livewire::test(TranslationWorkbench::class)->set('tab', 'translation-files')
        ->call('confirmTranslationFileSort', 'de/ui.php');
    $sort = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);
    $panel->call('cancelTranslationFileSort')->call('showTranslationFile', 'de/ui.php');
    $detail = HTMLDocument::createFromString($panel->html(), LIBXML_NOERROR);

    foreach (['confirmTranslationFileSort' => 'confirmTranslationFileSort, sortTranslationFile', 'sortTranslationFile' => 'sortTranslationFile'] as $action => $target) {
        $buttons = $sort->querySelectorAll('button[wire\\:click^="'.$action.'"]');
        $click = $action === 'sortTranslationFile' ? $action : $action.'('.Js::from('de/ui.php').')';
        expect($buttons)->toHaveCount(1)
            ->and($buttons[0]->getAttribute('wire:click'))->toBe($click)
            ->and($buttons[0]->getAttribute('wire:target'))->toBe($target)
            ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled');
    }

    $review = $detail->querySelectorAll('button[wire\\:click="reviewTranslationFileEntryRemoval"]');
    expect($review)->toHaveCount(1)
        ->and($review[0]->getAttribute('x-bind:disabled'))->toBe('!$wire.translationFileKeysOnlyUnused || $wire.selectedTranslationFileKeys.length === 0');

    foreach (["'ui.active', false" => false, "'ui.archived', true" => false, "'ui.unused', false" => true] as $args => $disabled) {
        $buttons = $detail->querySelectorAll('button[wire\\:click="openFileKeyFindings('.$args.')"]');
        expect($buttons)->toHaveCount(1)
            ->and($buttons[0]->hasAttribute('disabled'))->toBe($disabled);
    }
});

it('renders the shared findings dialog outside the finding editor island', function () {
    [$editor, $context] = translationWorkbenchFixture();
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('sharedSummaries')->andReturn([11 => [
        'status' => 'active', 'key_id' => 8, 'literal' => 'Save', 'shared' => 1, 'candidates' => 2,
        'full_name' => 'ui.button.save',
    ]]);
    $row = ['path' => 'example.blade.php', 'source_line' => 1, 'source_column' => 1, 'suggested_key' => 'example.save', 'literal' => 'Save'];
    $editor->shouldReceive('sharedFindings')->once()->andReturn(new LengthAwarePaginator([
        $row + ['id' => 11, 'key_id' => 8, 'full_name' => 'ui.button.save'],
        $row + ['id' => 12, 'key_id' => null, 'full_name' => null],
    ], 2, 25));

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11, true);
    expect($component->effects['islandFragments'][0])->toContain('openShared(11)');

    $component->update([findingEditorIslandCall('openShared', [11])])->assertSet('sharedOpen', true)->assertSet('editorOpen', true);
    expect($component->effects)->toHaveKey('html');
    $dialog = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR)->querySelector('dialog[data-modal="workbench-shared-findings"]');
    expect($dialog->querySelectorAll('tbody tr'))->toHaveCount(2)
        ->and($dialog->textContent)->toContain('ui.button.save')
        ->and($dialog->querySelector('button[wire\:click="reviewSharedAssignment"]'))->not->toBeNull();
});

it('renders sibling dialogs requested from the finding editor island', function (string $method, array $params, string $state, string $modal) {
    [$editor, $context] = generationReviewFixture();
    if ($method === 'confirmReview' && ! $params[0]) {
        $context['review']['approved'] = true;
        $context['review']['latest'] = ['decision' => 'approved', 'actor_id' => 7, 'occurred_at' => now()->toDateTimeString(), 'reason' => 'Reviewed'];
    }
    if ($method === 'openShortTrack') {
        $context['finding'] = array_replace($context['finding'], ['key_id' => null, 'link_id' => null, 'raw_literal' => 'Save']);
        $context['review'] = $context['revision'] = null;
        $editor->shouldReceive('shortTrackFindingIsOpen')->once()->with(11)->andReturnTrue();
    }
    $editor->shouldReceive('inspectForEditor')->andReturn($context);
    $editor->shouldReceive('workflowOverview')->with(11, 'de')->andReturn(['finding' => $context['finding'], 'steps' => []]);

    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11, true);
    $updates = $method === 'confirmAssignment' ? ['assignmentKey' => 'ui.button.new_key', 'assignmentReason' => 'Separate context'] : [];
    $component->update([findingEditorIslandCall($method, $params)], $updates)
        ->assertHasNoErrors()->assertSet($state, true);
    assertFindingEditorDialog($component, $modal);
})->with([
    ['openWorkflowStatus', [11], 'workflowStatusOpen', 'workbench-workflow-status'],
    ['openShortTrack', [], 'shortTrackOpen', 'workbench-short-track'],
    ['confirmAssignment', [], 'confirmOpen', 'generation-assignment-confirmation'],
    ['confirmReview', [true], 'reviewOpen', 'generation-revision-confirmation'],
    ['confirmReview', [false], 'reviewOpen', 'generation-revision-confirmation'],
    ['openTranslationKey', ['ui.button.new_key'], 'translationKeyOpen', 'workbench-create-translation-key'],
    ['openAssignmentReason', ['Separate context'], 'assignmentReasonOpen', 'workbench-create-assignment-reason'],
    ['openChangeReason', ['Better wording'], 'changeReasonOpen', 'workbench-create-change-reason'],
]);

function findingEditorIslandCall(string $method, array $params = []): array
{
    return [
        'method' => $method, 'params' => $params, 'path' => '',
        'metadata' => ['island' => ['name' => 'findingEditor', 'mode' => 'morph']],
    ];
}

function assertFindingEditorDialog(Testable $component, string $modal): void
{
    expect($component->effects)->toHaveKey('html');
    $dialog = HTMLDocument::createFromString($component->effects['html'], LIBXML_NOERROR)->querySelector('dialog[data-modal="'.$modal.'"]');
    expect($dialog)->not->toBeNull()
        ->and(trim($dialog->textContent))->not->toBeEmpty();
}

it('opens publication details from the finding editor island', function () {
    [$publisher, $plan] = generationPublicationFixture();
    $publisher->shouldReceive('inspect')->once()->with($plan['run'])->andReturn($plan);
    $component = Livewire::test(TranslationWorkbench::class)->call('open', 11, true);
    $component->update([findingEditorIslandCall('openPublication', [$plan['run']])])
        ->assertSet('publicationOpen', true)->assertSee('Review closure without further writes');
    assertFindingEditorDialog($component, 'generation-publication-confirmation');
});
