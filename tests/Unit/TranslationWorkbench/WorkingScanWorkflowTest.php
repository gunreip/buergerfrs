<?php

use Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchEditorAccess;
use Gunreip\TranslationWorkbench\Generation\CompleteRescanPlan;
use Gunreip\TranslationWorkbench\Generation\GenerationDatabase;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\ScanProgressSteps;
use Gunreip\TranslationWorkbench\Generation\ScanRunCoordinator;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Gunreip\TranslationWorkbench\Jobs\RunWorkbenchScan;
use Gunreip\TranslationWorkbench\Jobs\WarmWorkbenchSourceEvidence;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

uses(TestCase::class);

it('runs a read-only background preview and keeps the executable request out of browser state', function () {
    Queue::fake();
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $id = (string) Str::uuid();
    $target = ['database' => 'isolated'];
    Cache::put($coordinator->key($id), ['actor' => 7, 'target' => $target, 'state' => 'queued_preview'], 60);
    Auth::shouldReceive('onceUsingId')->with(7)->once()->andReturn(true);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->once();
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn($target);
    $service->shouldReceive('preview')->once()->andReturn(['counts' => ['created' => 2], 'request' => ['private' => true]]);
    $service->shouldNotReceive('apply');
    (new RunWorkbenchScan($id, false))->handle($service, $coordinator);
    expect($coordinator->status($id, 7))->toMatchArray(['state' => 'preview_ready'])
        ->and($coordinator->status($id, 7)['preview'])->not->toHaveKey('request');
    expect(fn () => $coordinator->status($id, 8))->toThrow(RuntimeException::class, 'another user');
    Queue::assertNothingPushed();
    $coordinator->confirm($id, 7);
    Queue::assertPushed(RunWorkbenchScan::class, fn ($job) => $job->apply && $job->connection === 'background');
    expect(fn () => $coordinator->confirm($id, 7))->toThrow(RuntimeException::class, 'completed scan preview');
});

it('requires a fresh confirmation when a background scan finds a changed preview', function () {
    Queue::fake();
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $id = (string) Str::uuid();
    $target = ['database' => 'isolated'];
    $preview = ['fingerprint' => 'original'];
    Cache::put($coordinator->key($id), ['actor' => 7, 'target' => $target, 'state' => 'queued_apply', 'preview' => $preview], 60);
    Auth::shouldReceive('onceUsingId')->with(7)->once()->andReturn(true);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->once();
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn($target);
    $service->shouldReceive('apply')->once()->with($preview, 7, Mockery::type('callable'))->andReturn(['state' => 'changed', 'preview' => ['fingerprint' => 'fresh']]);
    (new RunWorkbenchScan($id, true))->handle($service, $coordinator);
    Queue::assertNothingPushed();
    expect($coordinator->status($id, 7)['state'])->toBe('changed')
        ->and($coordinator->status($id, 7)['preview']['fingerprint'])->toBe('fresh');
});

it('saves a direct background scan under the ID used to track its results', function () {
    Queue::fake();
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $id = (string) Str::uuid();
    $target = ['database' => 'isolated'];
    Cache::put($coordinator->key($id), [
        'actor' => 7, 'target' => $target, 'state' => 'queued_apply', 'direct_save' => true,
    ], 60);
    Auth::shouldReceive('onceUsingId')->with(7)->once()->andReturn(true);
    $access = Mockery::mock(TranslationWorkbenchEditorAccess::class);
    $access->shouldReceive('authorize')->once();
    app()->instance(TranslationWorkbenchEditorAccess::class, $access);
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn($target);
    $service->shouldReceive('scanAndSave')->once()->with($target, 7, Mockery::type('callable'), $id)
        ->andReturn(['state' => 'complete', 'result' => ['scan' => $id], 'counts' => []]);

    (new RunWorkbenchScan($id, true))->handle($service, $coordinator);

    Queue::assertPushed(WarmWorkbenchSourceEvidence::class, fn ($job) => $job->scan === $id && $job->target === $target && $job->connection === 'background');
    expect($coordinator->status($id, 7))->toMatchArray(['state' => 'complete', 'result' => ['scan' => $id]]);
});

it('preserves the scan status when saving or dispatching fails', function (bool $saved) {
    config(['cache.default' => 'array']);
    Exceptions::fake();
    $coordinator = new ScanRunCoordinator;
    $id = (string) Str::uuid();
    $target = ['database' => 'isolated'];
    Cache::put($coordinator->key($id), [
        'actor' => 7, 'target' => $target, 'state' => 'queued_apply', 'direct_save' => true,
    ], 60);
    Auth::shouldReceive('onceUsingId')->with(7)->once()->andReturn(true);
    $this->mock(TranslationWorkbenchEditorAccess::class)->shouldReceive('authorize')->once();
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->once()->andReturn($target);
    $failure = new RuntimeException($saved ? 'Queue unavailable' : 'Save failed');
    if ($saved) {
        $service->shouldReceive('scanAndSave')->once()->andReturn(['state' => 'complete', 'result' => ['scan' => $id], 'counts' => []]);
        $this->mock(Dispatcher::class)->shouldReceive('dispatch')->once()->with(Mockery::type(WarmWorkbenchSourceEvidence::class))->andThrow($failure);
    } else {
        $service->shouldReceive('scanAndSave')->once()->andThrow($failure);
        $this->mock(Dispatcher::class)->shouldNotReceive('dispatch');
    }

    (new RunWorkbenchScan($id, true))->handle($service, $coordinator);

    Exceptions::assertReported(fn (RuntimeException $error) => $error === $failure);
    expect($coordinator->status($id, 7)['state'])->toBe($saved ? 'complete' : 'failed');
})->with([true, false]);

it('warms only the persisted scan after confirmation and preserves its result on worker failure', function () {
    Queue::fake();
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $run = (string) Str::uuid();
    $scan = (string) Str::uuid();
    $target = ['schema' => GenerationDatabase::SCHEMA, 'generation' => 'isolated'];
    Cache::put($coordinator->key($run), [
        'actor' => 7, 'target' => $target, 'state' => 'queued_apply', 'preview' => ['fingerprint' => 'original'],
    ], 60);
    Auth::shouldReceive('onceUsingId')->with(7)->once()->andReturn(true);
    $this->mock(TranslationWorkbenchEditorAccess::class)->shouldReceive('authorize')->once();
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->twice()->andReturn($target);
    $service->shouldReceive('apply')->once()->andReturn(['state' => 'complete', 'result' => ['scan' => $scan], 'counts' => []]);
    (new RunWorkbenchScan($run, true))->handle($service, $coordinator);

    $job = Queue::pushed(WarmWorkbenchSourceEvidence::class)->sole();
    $this->mock(GenerationEditor::class)->shouldReceive('warmSourceEvidence')->with($scan, false)->once()->andThrow(new RuntimeException('Cache unavailable'));
    expect(fn () => $job->handle($service))->toThrow(RuntimeException::class, 'Cache unavailable');
    expect($coordinator->status($run, 7))->toMatchArray(['state' => 'complete', 'result' => ['scan' => $scan]]);
});

it('skips test data, changed generations and concurrent preparation of the same scan', function () {
    config(['cache.default' => 'array']);
    $scan = (string) Str::uuid();
    $target = ['schema' => GenerationDatabase::SCHEMA, 'generation' => 'current'];
    $service = Mockery::mock(WorkingScanService::class);
    $service->shouldReceive('target')->times(3)->andReturn($target);
    $job = new WarmWorkbenchSourceEvidence($scan, $target);
    $this->mock(GenerationEditor::class)->shouldReceive('warmSourceEvidence')->once()->with($scan, false)
        ->andReturnUsing(fn () => $job->handle($service));

    (new WarmWorkbenchSourceEvidence($scan, ['schema' => 'testcase']))->handle($service);
    (new WarmWorkbenchSourceEvidence($scan, ['generation' => 'old'] + $target))->handle($service);
    $job->handle($service);
});

it('skips scheduled renewal without a database cache', function () {
    config(['cache.default' => 'array']);
    $this->mock(WorkingScanService::class)->shouldReceive('target')->once()->andReturn(['schema_version' => 11]);
    $this->mock(GenerationEditor::class)->shouldNotReceive('latestCompletedScanId');
    $this->artisan('translation-workbench:renew-source-evidence')->assertSuccessful();
});

it('renews only the latest scan and shares its lock with scan preparation', function () {
    config([
        'cache.default' => 'renewal',
        'cache.stores.renewal' => ['driver' => 'database', 'connection' => 'renewal', 'table' => 'cache', 'lock_table' => 'cache_locks'],
        'database.connections.renewal' => ['driver' => 'sqlite', 'database' => ':memory:'],
    ]);
    DB::connection('renewal')->statement('CREATE TABLE cache_locks (key TEXT PRIMARY KEY, owner TEXT, expiration INTEGER)');
    $scan = (string) Str::uuid();
    $target = ['schema' => GenerationDatabase::SCHEMA, 'generation' => 'current'];
    $service = $this->mock(WorkingScanService::class);
    $service->shouldReceive('target')->times(4)->andReturn($target);
    $editor = $this->mock(GenerationEditor::class);
    $editor->shouldReceive('latestCompletedScanId')->twice()->andReturn(null, $scan);
    $editor->shouldReceive('warmSourceEvidence')->once()->with($scan, true)
        ->andReturnUsing(fn () => (new WarmWorkbenchSourceEvidence($scan, $target))->handle($service));

    $this->artisan('translation-workbench:renew-source-evidence')->assertSuccessful();
    $this->artisan('translation-workbench:renew-source-evidence')->assertSuccessful();
});

it('passes the reserved ticket through the background queue for both scan paths', function (bool $direct) {
    Queue::fake();
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $run = (string) Str::uuid();
    $scan = $direct ? $run : (string) Str::uuid();
    $target = ['schema' => GenerationDatabase::SCHEMA, 'generation' => 'current', 'schema_version' => 12];
    Cache::put($coordinator->key($run), [
        'actor' => 7, 'target' => $target, 'state' => 'queued_apply', 'direct_save' => $direct,
        'preview' => ['fingerprint' => 'original'],
    ], 60);
    Auth::shouldReceive('onceUsingId')->with(7)->once()->andReturn(true);
    $this->mock(TranslationWorkbenchEditorAccess::class)->shouldReceive('authorize')->once();
    $service = $this->mock(WorkingScanService::class);
    $service->shouldReceive('target')->twice()->andReturn($target);
    $service->shouldReceive($direct ? 'scanAndSave' : 'apply')->once()
        ->andReturn(['state' => 'complete', 'result' => ['scan' => $scan], 'counts' => [], 'evidence_ticket' => 17]);
    (new RunWorkbenchScan($run, true))->handle($service, $coordinator);
    $job = unserialize(serialize(Queue::pushed(WarmWorkbenchSourceEvidence::class)->sole()));
    expect($job->connection)->toBe('background')
        ->and($coordinator->status($run, 7)['result'])->toBe(['scan' => $scan]);
    $this->mock(GenerationEditor::class)->shouldReceive('prepareSourceEvidence')->once()->with($scan, 'current', 17);
    $job->handle($service);
})->with([true, false]);

it('ignores schema 12 jobs without a reservation or with an outdated target', function () {
    Queue::fake();
    $scan = (string) Str::uuid();
    $target = ['schema' => GenerationDatabase::SCHEMA, 'generation' => 'current', 'schema_version' => 12];
    $service = $this->mock(WorkingScanService::class);
    $service->shouldReceive('target')->twice()->andReturn($target);
    $this->mock(GenerationEditor::class)->shouldNotReceive('prepareSourceEvidence');
    WarmWorkbenchSourceEvidence::afterScan(['result' => ['scan' => $scan]], $target);
    Queue::assertNothingPushed();
    (new WarmWorkbenchSourceEvidence($scan, $target))->handle($service);
    (new WarmWorkbenchSourceEvidence($scan, ['generation' => 'old'] + $target, ticket: 1))->handle($service);
});

it('renews durable evidence without a database cache and skips unchanged batches', function () {
    config(['cache.default' => 'array']);
    $scan = (string) Str::uuid();
    $target = ['schema' => GenerationDatabase::SCHEMA, 'generation' => 'current', 'schema_version' => 12];
    $this->mock(WorkingScanService::class)->shouldReceive('target')->andReturn($target);
    $editor = $this->mock(GenerationEditor::class);
    $editor->shouldReceive('latestCompletedScanId')->twice()->andReturn($scan);
    $editor->shouldReceive('reserveEvidenceRenewal')->twice()->with($scan, 'current')->andReturn(3, null);
    $editor->shouldReceive('prepareSourceEvidence')->once()->with($scan, 'current', 3);
    $this->artisan('translation-workbench:renew-source-evidence')->assertSuccessful();
    $this->artisan('translation-workbench:renew-source-evidence')->assertSuccessful();
});

it('dispatches the ticket of an applied terminal scan only', function () {
    Queue::fake();
    $target = ['database' => 'isolated', 'schema' => GenerationDatabase::SCHEMA, 'generation' => 'current', 'schema_version' => 12];
    $scan = (string) Str::uuid();
    $service = $this->mock(WorkingScanService::class);
    $service->shouldReceive('preview')->twice()->andReturn(['target' => $target, 'counts' => ['confirmed' => 1]]);
    $service->shouldReceive('apply')->once()->andReturn(['state' => 'complete', 'result' => ['scan' => $scan], 'evidence_ticket' => 4]);
    $this->artisan('translation-workbench:generation-scan')->assertSuccessful();
    Queue::assertNothingPushed();
    $this->artisan('translation-workbench:generation-scan', ['--apply' => true, '--actor' => 7])->assertSuccessful();
    Queue::assertPushed(WarmWorkbenchSourceEvidence::class, fn ($job) => $job->ticket === 4 && $job->scan === $scan);
});

it('reports file-based scan progress without changing the reconciliation plan', function () {
    $directory = storage_path('framework/testing/scan-progress-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        file_put_contents($directory.'/one.blade.php', "{{ __('First literal') }}");
        file_put_contents($directory.'/two.blade.php', "{{ __('Second literal') }}");
        $scanner = app(TranslationWorkbenchScanner::class);
        $plan = new CompleteRescanPlan;
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $scope = substr($directory, strlen(base_path()) + 1);
        $expected = $plan->build($scanner, [$scope], []);
        $updates = [];
        $actual = $plan->build($scanner, [$scope], [], progress: function ($phase, $done, $total) use (&$updates) {
            $updates[] = [$phase, $done, $total];
        });
        expect($actual)->toBe($expected)
            ->and($updates)->toBe([
                ['scanning', 0, 5], ['scanning', 1, 5], ['scanning', 2, 5],
                ['comparing', 2, 5], ['comparing', 3, 5], ['comparing', 4, 5],
            ]);
    } finally {
        File::deleteDirectory($directory);
    }
});

it('keeps completed scan steps when another pass repeats the same phases', function () {
    $progress = new ScanProgressSteps;
    expect($progress->advance('scanning', 2, 9)[0]['percent'])->toBe(50);
    $steps = $progress->advance('comparing', 5, 9);
    expect($steps[0])->toMatchArray(['percent' => 100, 'status' => 'completed'])
        ->and($steps[1]['percent'])->toBe(25);
    $progress->advance('preview_complete', 9, 9);
    $steps = $progress->advance('scanning', 0, 9);
    expect(count($steps))->toBe(4)
        ->and($steps[0]['percent'])->toBe(100)
        ->and($steps[3])->toMatchArray(['percent' => 0, 'status' => 'running']);
    $progress->advance('scanning', 2, 9);
    $steps = $progress->finish(false);
    expect($steps[3])->toMatchArray(['percent' => 50, 'status' => 'failed'])
        ->and($steps[0]['status'])->toBe('completed');
});

it('renders separate completed and running progress bars in the scan modal', function () {
    view()->share('errors', new ViewErrorBag);
    $html = view('translation-workbench::livewire.translation-workbench.modals.run-scan', [
        'scanPositionFinding' => null, 'scanWorkflowOpen' => true, 'scanWorkflowId' => 'test-run', 'testToken' => '',
        'errors' => new ViewErrorBag,
        'scanStorage' => ['scans' => 3, 'confirmations' => 42, 'snapshot_bytes' => 2048, 'result_bytes' => 1024, 'cache' => ['supported' => true, 'bytes' => 512, 'expired' => 2]],
        'scanWorkflow' => ['state' => 'scanning', 'progress' => ['steps' => [
            ['phase' => 'scanning', 'percent' => 100, 'status' => 'completed'],
            ['phase' => 'comparing', 'percent' => 25, 'status' => 'running'],
        ]]],
    ])->render();
    expect(substr_count($html, 'data-flux-progress'))->toBe(2)
        ->and($html)->toContain('Reading source files', 'Comparing findings', 'Completed', 'In progress', 'steps.0.percent', 'steps.1.percent')
        ->and($html)->toContain('value="100"', '--flux-progress-percentage: 100%', 'value="25"', '--flux-progress-percentage: 25%', 'Stored scan snapshots', 'Finding confirmations across scans');
});

it('keeps the scan plan out of status reads and confirmation writes', function () {
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $id = (string) Str::uuid();
    $request = ['source' => str_repeat('Large immutable scan evidence ', 600000)];
    $coordinator->store($id, ['actor' => 7, 'state' => 'preview_ready', 'updated' => time(),
        'preview' => ['fingerprint' => 'preview', 'request' => $request]]);
    $record = Cache::get($coordinator->key($id));
    expect(strlen(serialize($record)))->toBeLessThan(1000)
        ->and($record['preview'])->not->toHaveKey('request')
        ->and($coordinator->previewForWorker($id, $record)['request'])->toBe($request);
    Queue::fake();
    $coordinator->confirm($id, 7);
    expect(strlen(serialize(Cache::get($coordinator->key($id)))))->toBeLessThan(1000)
        ->and($coordinator->status($id, 7)['state'])->toBe('queued_apply');
    Cache::forget($coordinator->key($id).':plan');
    expect(fn () => $coordinator->previewForWorker($id, $record))->toThrow(RuntimeException::class, 'expired');
});

it('includes automatic surplus archival from ready files in the scan position preview', function () {
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $id = (string) Str::uuid();
    $positions = [17 => ['from' => '20:4', 'state' => 'surplus']];
    $coordinator->store($id, ['actor' => 7, 'state' => 'preview_ready', 'preview' => [
        'request' => ['plan' => ['files' => ['example.blade.php' => ['state' => 'ready', 'position_preview' => $positions]]]],
    ]]);

    expect($coordinator->status($id, 7)['preview']['position_files'])->toBe(['example.blade.php'])
        ->and($coordinator->positionPreview($id, 7, 'example.blade.php'))->toBe($positions);
});

it('serves still-matching resolved and ambiguous scan positions to the replacement table', function () {
    config(['cache.default' => 'array']);
    $coordinator = new ScanRunCoordinator;
    $id = (string) Str::uuid();
    $move = ['from' => '4:8', 'to' => '6:8', 'state' => 'unique_move'];
    $coordinator->store($id, ['actor' => 7, 'state' => 'preview_ready', 'preview' => ['request' => ['plan' => [
        'inventory' => ['hashes' => ['example.blade.php' => 'snapshot-hash']],
        'files' => ['example.blade.php' => [
            'state' => 'review', 'moved' => [['predecessor' => 17]],
            'position_preview' => [17 => $move, 18 => ['from' => '9:8', 'state' => 'review', 'reason' => 'ambiguous']],
        ]],
    ]]]]);

    expect($coordinator->plannedPositions($id, 7, ['example.blade.php' => 'snapshot-hash']))
        ->toBe(['example.blade.php' => [17 => $move, 18 => ['from' => '9:8', 'state' => 'review', 'reason' => 'ambiguous']]])
        ->and($coordinator->plannedPositions($id, 7, ['example.blade.php' => 'changed-hash']))->toBe([]);
});

it('previews individual positions while preserving a file with an unresolved dynamic call', function () {
    $directory = storage_path('framework/testing/scan-position-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        $path = substr($directory, strlen(base_path()) + 1).'/file.blade.php';
        file_put_contents(base_path($path), "{{ __('Reason') }}\n{{ __('Reason') }}\n{{ __('Lang key') }}\n{{ __('Lang key') }}\n{{ __(\$key) }}\n{{ __('Open') }}\n{{ __('New') }}\n{{ __('New') }}");
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $old = [];
        foreach ([[642, 11, "__('Reason')"], [21312, 2, "__('Reason')"], [639, 1, "__('Lang key')"], [700, 10, "__('Open')"]] as [$id, $line, $raw]) {
            $old[] = ['id' => $id, 'source_line' => $line, 'source_column' => 4, 'raw_expression' => $raw, 'path' => $path];
        }
        $file = (new CompleteRescanPlan)
            ->build(app(TranslationWorkbenchScanner::class), [$path], $old)['files'][$path];
        expect($file['state'])->toBe('review')->and(array_column($file['moved'], 'predecessor'))->toBe([700])
            ->and(array_column($file['created'], 'source_line'))->toBe([7, 8])->and($file['confirmed'])->toBe([21312])
            ->and($file['preserved'])->toBe([642, 639])
            ->and($file['position_preview'][642])->toMatchArray(['state' => 'unique_move', 'from' => '11:4', 'to' => '1:4'])
            ->and($file['position_preview'][21312]['state'])->toBe('unchanged')
            ->and($file['position_preview'][639]['reason'])->toBe('ambiguous');
        config(['cache.default' => 'array']);
        $coordinator = new ScanRunCoordinator;
        $run = (string) Str::uuid();
        $coordinator->store($run, ['actor' => 7, 'state' => 'preview_ready', 'preview' => [
            'request' => ['plan' => ['files' => [$path => $file]]],
            'counts' => array_fill_keys(['confirmed', 'created', 'moved', 'removed', 'review_files', 'outside_scope_files', 'suggested_keys_initialized', 'usage_decisions'], 0),
        ]]);
        $status = $coordinator->status($run, 7);
        $observations = $coordinator->positionPreview($run, 7, $path);
        expect($status['preview']['position_files'])->toBe([$path])->and($observations)->toBe($file['position_preview']);
        view()->share('errors', new ViewErrorBag);
        $html = view('translation-workbench::livewire.translation-workbench.modals.run-scan', [
            'scanPositionFinding' => null, 'scanWorkflowOpen' => true, 'scanWorkflowId' => $run, 'scanWorkflow' => $status, 'scanStorage' => [], 'testToken' => '',
            'scanPositionRows' => new LengthAwarePaginator($observations, 3, 25, 1, ['pageName' => 'scanPositionPage']),
        ])->render();
        expect($html)->toContain('#642', '11:4', '1:4', 'Unique move', 'Decision required', 'Unchanged');
    } finally {
        File::deleteDirectory($directory);
    }
});

it('uses two matching neighbours to free an occupied move and retains its evidence', function () {
    $directory = storage_path('framework/testing/scan-neighbours-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        $path = substr($directory, strlen(base_path()) + 1).'/calls.blade.php';
        $calls = ['Before', 'Label', 'Blocking', 'Reason', 'Before', 'Label', 'Old'];
        file_put_contents(base_path($path), implode("\n", array_map(fn ($label) => "{{ __('".$label."') }}", $calls)));
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $old = [];
        foreach ([[639, 4, 'Label', 'Before', 'Blocking'], [657, 9, 'Label', 'Before', 'Old'], [642, 10, 'Reason', null, null]] as [$id, $line, $label, $prev, $next]) {
            $old[] = ['id' => $id, 'source_line' => $line, 'source_column' => 4, 'path' => $path, 'raw_expression' => "__('".$label."')",
                'capture_hash' => 'original', 'previous_id' => $id - 1, 'next_id' => $id + 1,
                'previous_expression' => $prev ? "__('".$prev."')" : null, 'next_expression' => $next ? "__('".$next."')" : null];
        }
        $scan = fn ($findings) => (new CompleteRescanPlan)
            ->build(app(TranslationWorkbenchScanner::class), [$path], $findings)['files'][$path];
        $moves = array_column($scan($old)['moved'], null, 'predecessor');
        expect($moves[639]['evidence'])->toMatchArray(['from' => '4:4', 'to' => '2:4', 'previous_finding' => 638, 'next_finding' => 640])
            ->and($moves[657]['evidence']['to'])->toBe('6:4')
            ->and($moves[642]['capture']['source_line'])->toBe(4);

        $old[1]['next_expression'] = null;
        $byId = array_column($scan($old)['moved'], null, 'predecessor');
        expect($byId[657]['capture']['source_line'])->toBe(6);

        $old[1]['next_expression'] = $old[0]['next_expression'];
        $unresolved = $scan($old);
        expect($unresolved['moved'])->toBe([])->and($unresolved['position_preview'][642]['reason'])->toBe('occupied_destination');
    } finally {
        File::deleteDirectory($directory);
    }
});

it('distinguishes displaced Blade echoes that share both neighbours by unique preserved columns', function () {
    $directory = storage_path('framework/testing/scan-neighbour-columns-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $path = substr($directory, strlen(base_path()) + 1).'/timeline.blade.php';
        $expression = "__('Next step')";
        $summary = "{{ __('Complete') ?: $expression ?: __('Pending') }}";
        $lines = ["{{ $expression }}", '', '        '.$summary, '', "{{ $expression }}", '', '  '.$summary];
        $fixed = [
            ['id' => 1, 'source_line' => 1, 'source_column' => 4, 'path' => $path, 'raw_expression' => $expression],
            ['id' => 2, 'source_line' => 5, 'source_column' => 4, 'path' => $path, 'raw_expression' => $expression],
        ];
        $old = $fixed;
        foreach ([3 => 2, 4 => 6] as $id => $line) {
            $old[] = ['id' => $id, 'source_line' => $line, 'source_column' => strpos($lines[$line], $expression) + 1,
                'path' => $path, 'raw_expression' => $expression, 'captured_context' => 'blade_echo',
                'capture_hash' => hash('sha256', 'shared original source'), 'previous_id' => $id + 10, 'next_id' => $id + 20,
                'previous_expression' => "__('Complete')", 'next_expression' => "__('Pending')"];
        }
        $scanner = app(TranslationWorkbenchScanner::class);
        $planner = new CompleteRescanPlan;
        file_put_contents(base_path($path), implode("\n", $lines));
        $file = $planner->build($scanner, [$path], $old)['files'][$path];
        expect(array_column($file['moved'], 'predecessor'))->toBe([3, 4])
            ->and(array_column(array_column($file['moved'], 'capture'), 'source_line'))->toBe([3, 7])
            ->and(array_unique(array_column(array_column($file['moved'], 'evidence'), 'method')))->toBe(['adjacent_calls_and_column']);

        $active = $fixed;
        foreach ($file['moved'] as $move) {
            $active[] = $move['capture'] + ['id' => $move['predecessor'] + 100, 'path' => $path];
        }
        foreach ($file['created'] as $index => $capture) {
            $active[] = $capture + ['id' => $index + 200, 'path' => $path];
        }
        $again = $planner->build($scanner, [$path], $active)['files'][$path];
        expect(array_intersect([1, 2, 103, 104], $again['confirmed']))->toBe([1, 2, 103, 104])
            ->and($again['moved'])->toBe([])->and($again['created'])->toBe([]);

        $lines[6] = $lines[2];
        file_put_contents(base_path($path), implode("\n", $lines));
        $ambiguous = $planner->build($scanner, [$path], $old)['files'][$path];
        expect($ambiguous['moved'])->toBe([])->and($ambiguous['preserved'])->toBe([3, 4]);
    } finally {
        File::deleteDirectory($directory);
    }
});

it('pairs repeated moved calls by their distinct captured Blade contexts', function (string $context, string $markup) {
    $directory = storage_path('framework/testing/scan-blade-context-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        $path = substr($directory, strlen(base_path()) + 1).'/file.blade.php';
        file_put_contents(base_path($path), $markup."\n{{ __('Compare source') }}");
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $old = [];
        foreach (['blade_echo', $context] as $index => $role) {
            $old[] = ['id' => $index + 1, 'source_line' => 10 + $index, 'source_column' => 4,
                'raw_expression' => "__('Compare source')", 'path' => $path, 'captured_context' => $role];
        }
        $scanner = app(TranslationWorkbenchScanner::class);
        $planner = new CompleteRescanPlan;
        $moves = $planner->build($scanner, [$path], $old)['files'][$path]['moved'];
        expect(array_column(array_column($moves, 'capture'), 'source_line'))->toBe([2, 1])
            ->and(array_column(array_column($moves, 'evidence'), 'method'))->toBe(['blade_context', 'blade_context'])
            ->and(array_column(array_column($moves, 'evidence'), 'context'))->toBe(['blade_echo', $context]);
        $old[1]['captured_context'] = 'blade_echo';
        $file = $planner->build($scanner, [$path], $old)['files'][$path];
        expect($file['moved'])->toBe([])->and($file['preserved'])->toBe([1, 2]);

        file_put_contents(base_path($path), "{{ __('Compare source') }}");
        $file = $planner->build($scanner, [$path], $old)['files'][$path];
        expect($file['moved'])->toBe([])->and($file['removed'])->toBe([])
            ->and($file['created'])->toBe([])->and($file['preserved'])->toBe([1, 2]);
    } finally {
        File::deleteDirectory($directory);
    }
})->with([
    'bound attribute' => ['blade_bound_attribute', "<x-example :heading=\"__('Compare source')\" />"],
    'include argument' => ['blade_directive_include', "@include('placeholder', ['label' => __('Compare source')])"],
    'foreach expression' => ['blade_loop_foreach', "@foreach ([__('Compare source')] as \$label) @endforeach"],
]);

it('distinguishes a tab label, tooltip and include without guessing between repeated includes', function () {
    $directory = storage_path('framework/testing/scan-tab-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $path = substr($directory, strlen(base_path()) + 1).'/tabs.blade.php';
        $expression = "__('Review')";
        $include = "@include('placeholder', ['label' => $expression])";
        $tooltip = "<x-ui.tooltip.simple :header=\"$expression\" />";
        $label = "{{ $expression }}";
        $old = [];
        foreach (['blade_echo', 'blade_bound_attribute', 'blade_directive_include'] as $index => $context) {
            $old[] = ['id' => $index + 1, 'source_line' => 40 + $index, 'source_column' => 4,
                'raw_expression' => $expression, 'path' => $path, 'captured_context' => $context];
        }
        $scan = fn () => (new CompleteRescanPlan)->build(app(TranslationWorkbenchScanner::class), [$path], $old)['files'][$path];
        file_put_contents(base_path($path), "$include\n$label\n$tooltip");
        $plan = $scan();
        expect($plan['state'])->toBe('ready')
            ->and(array_column(array_column($plan['moved'], 'capture'), 'source_line'))->toBe([2, 3, 1]);

        file_put_contents(base_path($path), "$include\n$label\n$include");
        $plan = $scan();
        expect($plan['state'])->toBe('review')
            ->and($plan['preserved'])->toContain(3)
            ->and($plan['removed'])->toBe([]);
    } finally {
        File::deleteDirectory($directory);
    }
});

it('matches placeholders to their fields when identical calls swap positions', function () {
    $directory = storage_path('framework/testing/scan-bindings-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $path = substr($directory, strlen(base_path()) + 1).'/fields.blade.php';
        $call = "__('Same label')";
        $input = fn ($model) => '<x-input wire:model="'.$model.'" :placeholder="'.$call.'" />';
        $first = $input('first');
        $second = $input('other');
        $column = strpos($first, $call) + 1;
        $old = [];
        foreach (['first', 'other'] as $index => $model) {
            $old[] = ['id' => $index + 1, 'path' => $path, 'source_line' => $index + 1, 'source_column' => $column,
                'raw_expression' => $call, 'captured_context' => 'blade_bound_attribute',
                'blade_attribute' => ['name' => ':placeholder', 'model' => $model]];
        }
        $scanner = app(TranslationWorkbenchScanner::class);
        $planner = new CompleteRescanPlan;
        file_put_contents(base_path($path), $second."\n".$first);
        $file = $planner->build($scanner, [$path], $old, historicalCaptures: fn () => throw new LogicException('Git evidence was not needed'))['files'][$path];
        expect($file['confirmed'])->toBe([])->and($file['created'])->toBe([])
            ->and($file['position_preview'][1]['to'])->toBe('2:'.$column)
            ->and($file['position_preview'][2]['to'])->toBe('1:'.$column);

        file_put_contents(base_path($path), "\n\n".$first."\n".$first);
        $file = $planner->build($scanner, [$path], $old)['files'][$path];
        expect($file['moved'])->toBe([])->and($file['created'])->toBe([])
            ->and($file['position_preview'][1]['reason'])->toBe('ambiguous');
    } finally {
        File::deleteDirectory($directory);
    }
});

it('reconciles repeated moved calls only with unique matching source windows', function () {
    $directory = storage_path('framework/testing/scan-windows-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        $path = substr($directory, strlen(base_path()) + 1).'/table.blade.php';
        $lines = [];
        $old = [];
        $planner = new CompleteRescanPlan;
        foreach (['header', 'body', 'footer'] as $index => $section) {
            array_push($lines, "<section id=\"$section\">", "{{ __('Same') }}", '</section>');
            $old[] = ['id' => $index + 1, 'path' => $path, 'source_line' => count($lines) + 10,
                'source_column' => 4, 'raw_expression' => "__('Same')", 'captured_context' => 'blade_echo',
                'source_window' => $planner::sourceWindow($lines, count($lines) - 1, 4)];
        }
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $scanner = app(TranslationWorkbenchScanner::class);
        file_put_contents(base_path($path), implode("\n", $lines));
        $moves = $planner->build($scanner, [$path], $old)['files'][$path]['moved'];
        expect(array_column(array_column($moves, 'capture'), 'source_line'))->toBe([2, 5, 8])
            ->and(array_unique(array_column(array_column($moves, 'evidence'), 'method')))->toBe(['source_window']);
        // One predecessor moved; two additional calls now use the same literal.
        $file = $planner->build($scanner, [$path], [$old[1]])['files'][$path];
        expect(array_column($file['moved'], 'predecessor'))->toBe([2])
            ->and($file['moved'][0]['capture']['source_line'])->toBe(5)
            ->and(array_column($file['created'], 'source_line'))->toBe([2, 8]);
        $active = [];
        foreach ([$file['moved'][0]['capture'], ...$file['created']] as $index => $capture) {
            $active[] = $capture + ['path' => $path, 'id' => $index + 10];
        }
        $again = $planner->build($scanner, [$path], $active)['files'][$path];
        expect($again['created'])->toBe([])->and($again['moved'])->toBe([])
            ->and($again['confirmed'])->toHaveCount(3);
        $lines[3] = $lines[0];
        file_put_contents(base_path($path), implode("\n", $lines));
        expect($planner->build($scanner, [$path], $old)['files'][$path]['moved'])->toBe([]);
    } finally {
        File::deleteDirectory($directory);
    }
});

it('reports source evidence coverage separately from ticket status', function (string $ticket, int $expected, int $missing, int $extra, string $status, int $exit) {
    $target = ['schema_version' => 14, 'generation' => 'current'];
    $this->mock(WorkingScanService::class)->shouldReceive('target')->twice()->andReturn($target);
    $this->mock(GenerationEditor::class)->shouldReceive('sourceEvidenceCoverage')->once()->with('current', false)->andReturn([
        'scan' => 'latest', 'requested' => 89, 'active' => $ticket === 'Pending' ? 88 : 89,
        'ticket' => $ticket, 'expected' => $expected, 'matching' => $expected - $missing, 'missing' => $missing, 'extra' => $extra,
    ]);

    $this->artisan('translation-workbench:check-source-evidence')
        ->expectsOutputToContain($ticket)
        ->expectsOutputToContain($status)
        ->assertExitCode($exit);
})->with([
    ['Published', 627, 2, 2, 'Incomplete', 1],
    ['Published', 627, 0, 2, 'Complete', 0],
    ['Pending', 627, 0, 0, 'Complete', 1],
    ['Published', 0, 0, 0, 'No groups expected', 0],
]);

it('declines source evidence checks before schema twelve', function () {
    $this->mock(WorkingScanService::class)->shouldReceive('target')->once()->andReturn(['schema_version' => 11]);
    $this->mock(GenerationEditor::class)->shouldNotReceive('sourceEvidenceCoverage');
    $this->artisan('translation-workbench:check-source-evidence')->assertExitCode(2);
});

it('does not confirm coverage without a scan or after a target change', function (bool $changed) {
    $target = ['schema_version' => 14, 'generation' => 'current'];
    $this->mock(WorkingScanService::class)->shouldReceive('target')->twice()
        ->andReturn($target, $changed ? array_replace($target, ['generation' => 'other']) : $target);
    $this->mock(GenerationEditor::class)->shouldReceive('sourceEvidenceCoverage')->once()->andReturn($changed ? [] : null);
    $this->artisan('translation-workbench:check-source-evidence')
        ->expectsOutputToContain($changed ? 'generation changed' : 'No completed regular scan')
        ->assertExitCode(2);
})->with([true, false]);

it('lists missing source evidence paths only on request without changing the exit code', function (bool $details, bool $missing) {
    $target = ['schema_version' => 14, 'generation' => 'current'];
    $this->mock(WorkingScanService::class)->shouldReceive('target')->twice()->andReturn($target);
    $path = 'resources/views/example.blade.php';
    $this->mock(GenerationEditor::class)->shouldReceive('sourceEvidenceCoverage')->once()->with('current', $details)->andReturn([
        'scan' => 'latest', 'requested' => 89, 'active' => 89, 'ticket' => 'Published',
        'expected' => 2, 'matching' => $missing ? 1 : 2, 'missing' => (int) $missing, 'extra' => 1,
    ] + ($details ? ['missing_paths' => $missing ? [$path] : []] : []));

    $command = $this->artisan('translation-workbench:check-source-evidence', ['--details' => $details]);
    if ($details && $missing) {
        $command->expectsOutput('Missing source evidence')->expectsOutput($path);
    } else {
        $command->doesntExpectOutputToContain('Missing source evidence')->doesntExpectOutputToContain($path);
    }
    $command->assertExitCode($missing ? 1 : 0);
})->with([true, false])->with([true, false]);
