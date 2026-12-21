<?php

use App\Livewire\Admin\PlaywrightReport;
use App\Models\User;
use App\Support\PlaywrightRunArchive;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->disk = Storage::fake('local');
    $this->root = $this->disk->path('playwright-outputs');
    $this->archive = new PlaywrightRunArchive;
    $admin = User::factory()->create();
    $admin->assignRole(Role::findOrCreate('Admin', 'web'));
    $this->actingAs($admin);
    app()['env'] = 'local';
});

function storePlaywrightFixture(int $id, array $shots, bool $passed = true): void
{
    $disk = Storage::disk('local');
    $attachments = [];
    foreach ($shots as $name) {
        $path = 'data/'.sha1($name).'.png';
        $disk->put('playwright-outputs/report/'.$path, "$name-$id");
        $attachments[] = ['name' => $name, 'contentType' => 'image/png', 'path' => $path];
    }
    $test = [
        'testId' => 'sample', 'title' => 'Test '.$id, 'projectName' => 'Example', 'path' => [],
        'location' => ['file' => 'test.spec.ts', 'line' => 1], 'duration' => 200,
        'outcome' => $passed ? 'expected' : 'unexpected', 'results' => [compact('attachments')],
    ];
    $summary = [
        'startTime' => $id, 'duration' => 200,
        'files' => [['fileId' => 'sample', 'tests' => [$test]]],
        'stats' => ['expected' => (int) $passed, 'unexpected' => (int) ! $passed, 'flaky' => 0, 'skipped' => 0, 'ok' => $passed],
    ];
    $zip = new ZipArchive;
    $zip->open($disk->path('test.zip'), ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $zip->addFromString('report.json', json_encode($summary));
    $zip->close();
    $disk->put('playwright-outputs/report/index.html', '<template id="playwrightReportBase64">data:application/zip;base64,'.base64_encode($disk->get('test.zip')).'</template>');
    (new PlaywrightRunArchive)->store($disk->path('playwright-outputs'), (string) $id);
}

it('disables the open report action only for the selected run and links other runs to their results', function () {
    storePlaywrightFixture(1700000000001, ['findings']);
    storePlaywrightFixture(1700000000002, ['findings']);

    $latest = '/admin/playwright/report/index.html';
    $first = '/admin/playwright/runs/1700000000001/report/index.html';
    $second = '/admin/playwright/runs/1700000000002/report/index.html';
    foreach ([[$latest, $second, $first, '1700000000002'], [$first, $first, $second, '1700000000001']] as [$page, $selected, $other, $runId]) {
        $response = $this->get($page)->assertOk()->assertSee('This report is already open.');
        $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
        expect($document->querySelector('table button[disabled]')?->textContent)->toContain('Open report')
            ->and($document->querySelector('a[href$="'.$selected.'"]'))->toBeNull()
            ->and($document->querySelector('a[href$="'.$selected.'#test-results"]'))->toBeNull()
            ->and($document->querySelector('a[href$="'.$other.'#test-results"]'))->not->toBeNull()
            ->and($document->querySelector('#test-results [data-slot="heading"]')?->textContent)
            ->toContain('Test results', 'Run ID #'.$runId);
    }
});

it('disables the opposite comparison run until the selection changes or clears', function () {
    storePlaywrightFixture(1700000000001, ['findings']);
    storePlaywrightFixture(1700000000002, ['findings']);
    $report = Livewire::test(PlaywrightReport::class);
    $disabled = function (string $field) use ($report) {
        $document = HTMLDocument::createFromString($report->html(), LIBXML_NOERROR);
        $options = $document->querySelectorAll('[wire\:model\.live="'.$field.'"] [value][disabled]');

        return array_map(fn ($option) => $option->getAttribute('value'), iterator_to_array($options));
    };

    $report->set('leftRun', '1700000000001');
    expect($disabled('rightRun'))->toBe(['1700000000001'])
        ->and($disabled('leftRun'))->toBe([]);
    $report->set('leftRun', '1700000000002')->set('rightRun', '1700000000001');
    expect($disabled('leftRun'))->toBe(['1700000000001'])
        ->and($disabled('rightRun'))->toBe(['1700000000002']);
    $report->set('rightRun', '')->set('leftRun', '');
    expect($disabled('leftRun'))->toBe([])
        ->and($disabled('rightRun'))->toBe([]);
});

it('keeps reports and images tied to their own run and compares only common screenshots', function () {
    storePlaywrightFixture(1700000000001, ['findings', 'review']);
    storePlaywrightFixture(1700000000002, ['findings', 'edit-finding'], false);
    $url = '/admin/playwright/runs/1700000000001';
    $this->get($url.'/report/index.html')->assertOk()->assertSee('Test 1700000000001')
        ->assertSee($url.'/report/original.html')->assertSee($url.'/gallery/index.html');
    $this->get($url.'/gallery/index.html')->assertOk()->assertSee($url.'/gallery/review.png');
    $this->get($url.'/report/original.html')->assertOk();
    $this->get($url.'/report/data/'.sha1('findings').'.png')->assertOk();
    $file = $this->get($url.'/gallery/findings.png')->assertOk()->getFile();
    expect(file_get_contents($file->getPathname()))->toBe('findings-1700000000001');
    $this->get('/admin/playwright/runs/1700000000002/gallery/index.html')
        ->assertOk()->assertSee('edit-finding.png')->assertDontSee('review.png');

    Livewire::test(PlaywrightReport::class)
        ->assertSeeInOrder(['#1700000000002', '#1700000000001'])
        ->set('leftRun', '1700000000001')->set('rightRun', '1700000000002')
        ->assertViewHas('common', ['findings'])
        ->set('shot', 'findings')
        ->assertSee($url.'/gallery/findings.png')
        ->assertSee('/admin/playwright/runs/1700000000002/gallery/findings.png')
        ->set('shot', '../auth')->assertDontSee('auth.png')
        ->set('rightRun', '1700000000001')->assertSee('Choose two different runs.');
});

it('limits retention to the newest 20 completed archives and ignores unrelated directories', function () {
    $this->disk->put('playwright-outputs/runs/1600000000000/note', 'keep');
    $this->disk->put('playwright-outputs/hardcopies/coverage.json', '{"captured":["old"]}');
    foreach (range(1, 21) as $n) {
        storePlaywrightFixture(1700000000000 + $n, [], false);
    }
    $this->archive->store($this->root);
    $history = $this->archive->history($this->root);
    expect($history)->toHaveCount(20)
        ->and(array_key_first($history))->toBe(1700000000021)
        ->and(array_key_last($history))->toBe(1700000000002);
    $this->disk->assertExists('playwright-outputs/runs/1600000000000/note');
    $this->disk->assertMissing('playwright-outputs/runs/1700000000001');
    $this->get('/admin/playwright/runs/1700000000021/gallery/index.html')->assertNotFound();
    $this->get('/admin/playwright/runs/1700000000001/report/index.html')->assertNotFound();
    expect(fn () => $this->archive->store($this->root, '1700000000001'))->toThrow(RuntimeException::class);
});

it('protects archived reports and images like the current output', function () {
    storePlaywrightFixture(1700000000001, ['example']);
    $url = '/admin/playwright/runs/1700000000001';
    $this->get($url.'/report/run.json')->assertNotFound();
    $this->get($url.'/gallery/auth.json')->assertNotFound();
    app()['env'] = 'production';
    $this->get($url.'/report/index.html')->assertNotFound();
    $this->get($url.'/gallery/example.png')->assertNotFound();
    app()['env'] = 'local';
    $this->actingAs(User::factory()->create())->get($url.'/report/index.html')->assertForbidden();
    $this->get($url.'/gallery/example.png')->assertForbidden();
});
