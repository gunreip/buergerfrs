<?php

use App\Livewire\Admin\PlaywrightGallery;
use App\Livewire\Admin\PlaywrightReport;
use App\Models\User;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Storage::fake('local');
    $this->admin = User::factory()->create();
    $this->admin->assignRole(Role::findOrCreate('Admin', 'web'));
    $this->actingAs($this->admin);
    app()['env'] = 'local';
});

it('serves only the local Playwright pages and images privately', function (string $url, string $file) {
    Storage::disk('local')->put("playwright-outputs/$file", 'example');
    $response = $this->get("/admin/playwright/$url")->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');
    expect($response->headers->get('Cache-Control'))->toContain('private', 'no-store')
        ->and($response->getFile()->getPathname())->toBe(Storage::disk('local')->path("playwright-outputs/$file"));
})->with([
    ['gallery/edit-finding.png?v=123', 'hardcopies/edit-finding.png'],
    ['report/original.html', 'report/index.html'],
    ['report/data/'.str_repeat('a', 40).'.png', 'report/data/'.str_repeat('a', 40).'.png'],
]);

it('denies access outside local or without an administrative role', function () {
    Storage::disk('local')->put('playwright-outputs/report/index.html', 'report');
    $url = '/admin/playwright/report/index.html';
    app()['env'] = 'production';
    $this->get($url)->assertNotFound();
    app()['env'] = 'local';
    $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    $this->view('layouts.app.sidebar.⚡administration')->assertDontSee('Playwright');
});

it('uses normal admin access for the menu and both outputs without extra email verification', function (string $role) {
    $user = User::factory()->unverified()->create();
    $user->assignRole(Role::findOrCreate($role, 'web'));
    $this->actingAs($user);
    Storage::disk('local')->put('playwright-outputs/hardcopies/coverage.json', '{"captured":["findings"]}');
    Storage::disk('local')->put('playwright-outputs/report/index.html', 'report');

    $this->view('layouts.app.sidebar.⚡administration')
        ->assertSee('/admin/playwright/gallery/index.html')
        ->assertSee('/admin/playwright/report/index.html');
    $this->get('/admin/playwright/gallery/index.html')->assertOk();
    $this->get('/admin/playwright/report/index.html')->assertOk();
})->with(['Admin', 'Super-Admin']);

it('rejects missing pages, private session data and symlinks', function () {
    $disk = Storage::disk('local');
    $disk->put('playwright/auth.json', 'private');
    $disk->put('playwright/hardcopies/index.html', 'old gallery');
    $disk->put('playwright/report/index.html', 'old report');
    $this->view('layouts.app.sidebar.⚡administration')
        ->assertDontSee('/admin/playwright/gallery/index.html')
        ->assertDontSee('/admin/playwright/report/index.html');
    $disk->makeDirectory('playwright-outputs/hardcopies');
    symlink($disk->path('playwright/auth.json'), $disk->path('playwright-outputs/hardcopies/link.png'));
    foreach (['gallery/index.html', 'report/index.html', 'auth.json', 'gallery/auth.json', 'gallery/link.png', 'report/data/auth.json'] as $path) {
        $this->get('/admin/playwright/'.$path)->assertNotFound();
    }
});

it('enables each sidebar link only when its output exists', function () {
    Storage::disk('local')->put('playwright-outputs/hardcopies/coverage.json', '{"captured":["findings"]}');
    $view = 'layouts.app.sidebar.⚡administration';
    $this->view($view)->assertSee('Playwright')->assertSee('/admin/playwright/gallery/index.html')
        ->assertDontSee('/admin/playwright/report/index.html')->assertSee('disabled');
    Storage::disk('local')->put('playwright-outputs/report/index.html', 'report');
    $this->view($view)->assertSee('/admin/playwright/report/index.html');
    app()['env'] = 'production';
    $this->view($view)->assertDontSee('Playwright');
});

it('filters translated titles and groups while keeping new screenshots discoverable', function () {
    app('translator')->addLines(['translation-workbench.finding.edit_finding' => 'Fundstelle bearbeiten'], app()->getLocale());
    Storage::disk('local')->put('playwright-outputs/hardcopies/coverage.json', json_encode([
        'capturedAt' => '2026-12-18T07:23:38.387Z',
        'captured' => ['edit-finding', 'review', 'new-screen', '../auth', 'edit-finding'],
        'unavailable' => ['preserved-findings: no preserved findings in the latest scan'],
    ]));

    Livewire\Livewire::test(PlaywrightGallery::class)
        ->assertViewHas('count', 3)
        ->assertSee('Fundstelle bearbeiten')
        ->assertSee('New Screen')
        ->assertDontSee('auth.png')
        ->assertSee('The latest scan had no preserved findings.')
        ->assertDontSee('preserved-findings: no preserved findings')
        ->set('search', 'fundstelle')
        ->assertViewHas('count', 1)
        ->assertSee('edit-finding.png')
        ->set('group', 'review')
        ->assertViewHas('count', 0)
        ->set('search', '')
        ->assertViewHas('count', 1)
        ->assertSee('review.png');
});

it('protects the gallery outside local and from non-admins', function () {
    Storage::disk('local')->put('playwright-outputs/hardcopies/coverage.json', '{"captured":[]}');
    app()['env'] = 'production';
    $this->get('/admin/playwright/gallery/index.html')->assertNotFound();
    app()['env'] = 'local';
    $this->actingAs(User::factory()->create())->get('/admin/playwright/gallery/index.html')->assertForbidden();
});

it('filters the embedded report and separates retries, errors and attachments', function () {
    $location = ['file' => 'example.spec.ts', 'line' => 6, 'column' => 1];
    $result = ['status' => 'passed', 'steps' => [], 'errors' => [], 'attachments' => []];
    $failed = [
        'status' => 'failed',
        'errors' => [['message' => "\033[31m<script>Failure</script>\033[0m"]],
        'steps' => [[
            'title' => 'Open editor', 'duration' => 30, 'location' => $location,
            'steps' => [[
                'title' => 'Set up browser', 'duration' => 20,
                'steps' => [['title' => 'Launch browser', 'duration' => 10]],
            ]],
        ], [
            'title' => 'Navigate', 'duration' => 5, 'subtitle' => '/admin',
        ]],
        'attachments' => [
            ['name' => 'missing', 'contentType' => 'image/png', 'path' => 'data/'.str_repeat('b', 40).'.png'],
            ['name' => 'stdout', 'contentType' => 'text/plain', 'body' => "Open view: openScanWorkflow\r\nTest output\nCapture: run-scan: first\nOpen view: openScanWorkflow"],
            ['name' => 'context', 'contentType' => 'text/markdown', 'path' => 'data/'.str_repeat('a', 40).'.md'],
        ],
    ];
    $test = [
        'testId' => 'example', 'title' => 'Example test', 'projectName' => 'Desktop',
        'location' => $location, 'path' => [], 'outcome' => 'flaky', 'duration' => 230,
        'results' => [$failed, $result],
    ];
    $file = ['fileId' => 'sample', 'tests' => [$test]];
    $summary = [
        'files' => [$file], 'startTime' => 1700000000000, 'duration' => 250,
        'stats' => ['ok' => true, 'expected' => 0, 'unexpected' => 0, 'skipped' => 0, 'flaky' => 1],
    ];
    $disk = Storage::disk('local');
    $disk->put('playwright-outputs/report/data/'.str_repeat('a', 40).'.md', 'Error context');
    $zip = new ZipArchive;
    $zip->open($disk->path('fixture.zip'), ZipArchive::CREATE);
    $zip->addFromString('report.json', json_encode($summary));
    $zip->addFromString('sample.json', json_encode($file));
    $zip->close();
    $disk->put('playwright-outputs/report/index.html', '<template id="playwrightReportBase64">data:application/zip;base64,'.base64_encode($disk->get('fixture.zip')).'</template>');

    $report = Livewire::test(PlaywrightReport::class)
        ->assertSee('Example test')
        ->assertSee('example.spec.ts:6:1')
        ->set('status', 'unexpected')->assertDontSee('Example test')
        ->set('status', 'flaky')->assertSee('Example test')
        ->set('search', 'never matches')->assertDontSee('Example test')
        ->set('search', 'desktop')->assertSee('Example test')
        ->call('openTest', 'example', 1)->assertSee('No errors for this attempt.')
        ->assertSee('No other attachments for this attempt.')
        ->set('attempt', 0)->assertSee('Open editor')
        ->assertSee('<script>Failure</script>')->assertDontSee('<script>Failure</script>', false)
        ->assertSee('Test output')->assertSee('Error context')
        ->assertSee('Screenshot unavailable: missing');

    $document = HTMLDocument::createFromString($report->html(), LIBXML_NOERROR);
    $screenshots = $document->querySelectorAll('[data-flux-tab-panel][name="screenshots"] [data-flux-callout]');
    expect($screenshots)->toHaveCount(1)
        ->and($screenshots->item(0)->textContent)->toContain('Screenshots', 'Screenshot unavailable: missing');

    $errors = $document->querySelectorAll('[data-flux-tab-panel][name="errors"] [data-flux-callout]');
    $attachments = $document->querySelectorAll('[data-flux-tab-panel][name="attachments"] [data-flux-callout]');
    expect($errors)->toHaveCount(1)
        ->and($errors->item(0)->textContent)->toContain('Errors', 'example.spec.ts', 'Failure')
        ->and($attachments)->toHaveCount(1)
        ->and($attachments->item(0)->textContent)->toContain('Attachments', 'Test output', 'Error context');

    $output = $attachments->item(0)->querySelector('dl:last-child');
    expect(array_map(fn ($node) => trim($node->textContent), iterator_to_array($output->querySelectorAll('dt, dd'))))
        ->toBe(['Open view:', 'openScanWorkflow', 'Output', 'Test output', 'Capture:', 'run-scan: first', 'Open view:', 'openScanWorkflow']);

    $steps = $document->querySelector('[data-flux-tab-panel][name="steps"]');
    expect($steps->querySelectorAll('[data-flux-callout]'))->toHaveCount(1)
        ->and($steps->querySelector('[data-flux-callout]')->textContent)->toContain('Open editor', 'Set up browser', 'Launch browser', 'Navigate', '/admin');
    $leaves = $steps->querySelectorAll('[data-playwright-step-leaf]');
    expect($leaves)->toHaveCount(1)
        ->and($leaves->item(0)->textContent)->toContain('Launch browser', '10 ms')
        ->and($leaves->item(0)->querySelector('button, summary, svg'))->toBeNull();

    $report->call('openTest', 'unknown', 0)->assertSee('This test attempt is no longer available.');
});

it('offers the original report when the embedded data is unreadable', function () {
    Storage::disk('local')->put('playwright-outputs/report/index.html', '<html>unsupported</html>');
    $this->get('/admin/playwright/report/index.html')->assertOk()
        ->assertSee('The test report could not be read.')
        ->assertSee('/admin/playwright/report/original.html');
});
