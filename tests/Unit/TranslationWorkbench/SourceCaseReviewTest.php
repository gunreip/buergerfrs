<?php

use App\Models\User;
use Dom\HTMLDocument;
use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Livewire\SourceCaseReview;
use Gunreip\TranslationWorkbench\Support\GenerationCaseDecisions;
use Illuminate\Auth\Access\AuthorizationException;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

it('saves a source decision and shows it again after reload without claiming a translation is completed', function () {
    $id = str_repeat('a', 64);
    $case = ['capture_id' => $id, 'source_path' => 'composer.json', 'source_sha256' => hash_file('sha256', base_path('composer.json')), 'source_line' => 4, 'raw_expression' => '<script>unsafe()</script>'];
    $snapshot = ['cases' => [$id => $case]];
    $db = new PDO('sqlite::memory:');
    $saved = [];
    $service = Mockery::mock(GenerationCaseDecisions::class);
    $service->shouldReceive('snapshot')->andReturn($snapshot);
    $service->shouldReceive('connection')->with($snapshot)->andReturn($db);
    // Capture by reference so fresh component renders observe the persisted result.
    $service->shouldReceive('decisions')->with($db)->andReturnUsing(function () use (&$saved) {
        return $saved;
    });
    $service->shouldReceive('save')->once()->with($db, $case, 'database_value', 'User selected unchanged output', 7, 0)
        ->andReturnUsing(function () use (&$saved, $id) {
            return $saved[$id] = ['id' => 1, 'decision' => 'database_value', 'reason' => 'User selected unchanged output', 'actor_id' => 7, 'occurred_at' => '2026-10-21'];
        });
    app()->instance(GenerationCaseDecisions::class, $service);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->times(5);
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);
    Livewire::test(SourceCaseReview::class)->assertSee('Review source usage')->assertDontSeeHtml('<script>unsafe()</script>')
        ->call('open', $id)->assertSet('modalOpen', true)->assertDontSee('This source file has changed since capture.')
        ->set('decision', 'database_value')
        ->call('save')->assertHasErrors(['reason' => 'required'])
        ->call('openWorkflowReason', 'reason', 'User selected unchanged output')
        ->call('createWorkflowReason')->assertSet('reason', 'User selected unchanged output')
        ->assertHasNoErrors('reason')
        ->assertDispatched('toast-show', fn ($event, $params) => $params['dataset']['variant'] === 'success'
            && $params['slots']['heading'] === __('Reason selected'))
        ->call('save')
        ->assertHasNoErrors()->assertSet('modalOpen', false)->set('filter', 'all')->assertSee('DatabaseValue — review complete');
    Livewire::test(SourceCaseReview::class)->set('filter', 'all')->assertSee('DatabaseValue — review complete');
});

it('shows separate source decision validation toasts and a save failure toast', function () {
    $case = ['capture_id' => 'case-a', 'source_path' => 'composer.json', 'source_line' => 1,
        'source_sha256' => hash_file('sha256', base_path('composer.json')), 'raw_expression' => '$record->name'];
    $db = new PDO('sqlite::memory:');
    $service = Mockery::mock(GenerationCaseDecisions::class);
    $service->shouldReceive('snapshot')->andReturn(['cases' => ['case-a' => $case]]);
    $service->shouldReceive('connection')->andReturn($db);
    $service->shouldReceive('decisions')->andReturn([]);
    $service->shouldReceive('save')->once()->with($db, $case, 'translate', 'Needs translation', 7, 0)
        ->andThrow(new RuntimeException('The source file changed during review.'));
    app()->instance(GenerationCaseDecisions::class, $service);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->times(3);
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $user = new User;
    $user->id = 7;
    $this->actingAs($user);

    $toast = fn (string $field, string $message) => fn ($event, $params) => $params['dataset']['variant'] === 'danger'
        && str_ends_with($params['dataset']['noticeId'], ':'.$field)
        && $params['slots']['text'] === $message;

    $component = Livewire::test(SourceCaseReview::class)->call('open', 'case-a')
        ->call('save')->assertHasErrors(['decision' => 'required', 'reason' => 'required'])
        ->assertDispatched('toast-show', $toast('decision', __('Choose a decision')))
        ->assertDispatched('toast-show', $toast('reason', __('Choose a reason')))
        ->assertSet('modalOpen', true);
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    expect($dom->querySelector('dialog[data-modal="source-usage-decision"] [data-flux-error]'))->toBeNull();

    $successToast = fn (string $field, string $heading) => fn ($event, $params) => $params['dataset']['variant'] === 'success'
        && str_ends_with($params['dataset']['replaceNoticeId'], ':'.$field)
        && $params['dataset']['replaceNoticeId'] === $params['dataset']['noticeId']
        && $params['slots']['heading'] === $heading
        && $params['duration'] > 0;

    $component->set('decision', 'translate')
        ->assertHasNoErrors('decision')->assertHasErrors('reason')
        ->assertDispatched('toast-show', $successToast('decision', __('Decision selected')))
        ->assertNotDispatched('toast-show', $successToast('reason', __('Reason selected')))
        ->set('reason', 'Needs translation')->assertHasNoErrors('reason')
        ->assertDispatched('toast-show', $successToast('reason', __('Reason selected')))
        ->call('save')->assertSet('modalOpen', true)
        ->assertDispatched('toast-show', $toast('save', 'The source file changed during review.'));
});

it('requires editor access for mutations', function () {
    $service = Mockery::mock(GenerationCaseDecisions::class);
    $service->shouldReceive('snapshot')->andReturn(['cases' => []]);
    $db = new PDO('sqlite::memory:');
    $service->shouldReceive('connection')->andReturn($db);
    $service->shouldReceive('decisions')->andReturn([]);
    $service->shouldNotReceive('save');
    app()->instance(GenerationCaseDecisions::class, $service);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->andThrow(new AuthorizationException);
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    Livewire::test(SourceCaseReview::class)->call('save')->assertForbidden();
});

it('sorts source cases before pagination while retaining identities and filters', function () {
    $cases = [];
    for ($line = 12; $line >= 1; $line--) {
        $cases['case-'.$line] = ['capture_id' => 'case-'.$line, 'source_path' => 'example.php',
            'source_line' => $line, 'raw_expression' => $line === 12 ? 'Alpha' : 'Zulu'];
    }
    $db = new PDO('sqlite::memory:');
    $service = Mockery::mock(GenerationCaseDecisions::class);
    $service->shouldReceive('snapshot')->andReturn(['cases' => $cases]);
    $service->shouldReceive('connection')->andReturn($db);
    $service->shouldReceive('decisions')->andReturn([
        'case-1' => ['decision' => 'database_value'], 'case-2' => ['decision' => 'translate'],
    ]);
    app()->instance(GenerationCaseDecisions::class, $service);
    $keys = fn ($expected) => fn ($rows) => array_keys($rows->items()) === $expected;
    $test = Livewire::test(SourceCaseReview::class)->set('filter', 'all');
    foreach (['source', 'expression', 'status'] as $column) {
        expect(html_entity_decode($test->html(), ENT_QUOTES | ENT_HTML5))
            ->toContain('wire:click="sortBy(\''.$column.'\')"');
    }
    $test->call('setPage', 2, 'sourceCasesPage')->set('perPage', 25)
        ->assertSet('paginators.sourceCasesPage', 1)->assertSet('filter', 'all')
        ->assertViewHas('rows', fn ($rows) => $rows->perPage() === 25 && count($rows->items()) === 12)
        ->set('perPage', 0)->assertSet('perPage', 10);
    $test->assertViewHas('rows', $keys(array_map(fn ($n) => 'case-'.$n, range(1, 10))))
        ->call('setPage', 2, 'sourceCasesPage')->assertViewHas('rows', $keys(['case-11', 'case-12']))
        ->call('sortBy', 'source')->assertSet('sortDirection', 'desc')->assertSet('paginators.sourceCasesPage', 1)
        ->assertViewHas('rows', $keys(array_map(fn ($n) => 'case-'.$n, range(12, 3))))
        ->call('sortBy', 'expression')->assertSet('sortDirection', 'asc')
        ->assertViewHas('rows', fn ($rows) => array_key_first($rows->items()) === 'case-12')
        ->call('sortBy', 'status')->assertViewHas('rows', $keys(array_map(fn ($n) => 'case-'.$n, range(3, 12))))
        ->call('setPage', 2, 'sourceCasesPage')->assertViewHas('rows', $keys(['case-2', 'case-1']))
        ->call('sortBy', 'status')->assertViewHas('rows', fn ($rows) => array_slice(array_keys($rows->items()), 0, 2) === ['case-1', 'case-2'])
        ->set('search', 'alpha')->assertViewHas('rows', $keys(['case-12']))
        ->call('toggleTextSearchOption', 'search', 'case')->assertViewHas('rows', fn ($rows) => $rows->total() === 0)
        ->set('search', 'Alph')->call('toggleTextSearchOption', 'search', 'word')
        ->assertViewHas('rows', fn ($rows) => $rows->total() === 0)
        ->set('search', 'Alpha')->assertViewHas('rows', $keys(['case-12']))
        ->call('sortBy', 'source')->assertSet('search', 'Alpha')->assertViewHas('rows', $keys(['case-12']))
        ->call('sortBy', 'invalid')->assertSet('sortColumn', 'source')
        ->set('search', '')->assertSet('textSearchOptions', [])->set('filter', 'open')
        ->assertViewHas('rows', fn ($rows) => $rows->total() === 10 && ! isset($rows->items()['case-1']) && ! isset($rows->items()['case-2']));
});

it('shows source usage workflow states without inventing translation progress', function () {
    $case = ['capture_id' => 'case-a', 'source_path' => 'composer.json', 'source_line' => 1,
        'source_sha256' => hash_file('sha256', base_path('composer.json')), 'raw_expression' => '$record->name'];
    $db = new PDO('sqlite::memory:');
    $decisions = [];
    $service = Mockery::mock(GenerationCaseDecisions::class);
    $service->shouldReceive('snapshot')->andReturn(['cases' => ['case-a' => $case]]);
    $service->shouldReceive('connection')->andReturn($db);
    $service->shouldReceive('decisions')->andReturnUsing(function () use (&$decisions) {
        return $decisions;
    });
    app()->instance(GenerationCaseDecisions::class, $service);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->times(2);
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $test = Livewire::test(SourceCaseReview::class)
        ->call('openUsageWorkflow', 'case-a')->assertSet('usageWorkflowOpen', true)
        ->assertSee('Source occurrence captured')->assertSee('Decide source usage')
        ->assertViewHas('workflowDecision', null);
    $decisions['case-a'] = ['decision' => 'translate', 'reason' => 'Needs translation'];
    $test->call('$refresh')->assertSee('This source usage case has no verified finding link in this view.');
    $decisions['case-a'] = ['id' => 1, 'decision' => 'database_value', 'reason' => 'Display database value', 'actor_id' => 7, 'occurred_at' => '2026-11-01'];
    $test->call('$refresh')->assertSee('DatabaseValue — review complete')
        ->assertDontSee('This source usage case has no verified finding link in this view.')
        ->call('reviewWorkflowCase')->assertSet('usageWorkflowOpen', false)
        ->assertSet('modalOpen', true)->assertSet('selected', 'case-a')
        ->assertSet('decision', 'database_value')
        ->assertSeeInOrder([
            __('Review the captured source expression and record how its values should be handled. Your decision applies only to the source occurrence shown below.'),
            __('Source expression'),
            __('Choose Translate if the values still need translation. Choose DatabaseValue if the values should be displayed as stored.'),
            __('Reason'),
        ]);
});

it('keeps the source usage decision locked only for a changed source', function (bool $changed) {
    $case = ['capture_id' => 'case-a', 'source_path' => 'composer.json', 'source_line' => 1,
        'source_sha256' => $changed ? 'outdated' : hash_file('sha256', base_path('composer.json')), 'raw_expression' => '$record->name'];
    $service = Mockery::mock(GenerationCaseDecisions::class);
    $service->shouldReceive('snapshot')->andReturn(['cases' => ['case-a' => $case]]);
    $service->shouldReceive('connection')->andReturn(new PDO('sqlite::memory:'));
    $service->shouldReceive('decisions')->andReturn([]);
    app()->instance(GenerationCaseDecisions::class, $service);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize');
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);

    $component = Livewire::test(SourceCaseReview::class)->call('open', 'case-a');
    $dom = HTMLDocument::createFromString($component->html(), LIBXML_NOERROR);
    $buttons = $dom->querySelectorAll('dialog[data-modal="source-usage-decision"] button[wire\\:click="save"]');
    expect($buttons)->toHaveCount(1)
        ->and($buttons[0]->hasAttribute('disabled'))->toBe($changed)
        ->and($buttons[0]->closest('[data-source-changed]')->getAttribute('data-source-changed'))->toBe($changed ? 'true' : 'false');
})->with([false, true]);
