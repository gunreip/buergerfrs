<?php

use App\Livewire\Admin\PlaywrightGallery;
use App\Models\User;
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
    ['report/index.html', 'report/index.html'],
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
    app('translator')->addLines(['*.Edit finding' => 'Fundstelle bearbeiten'], app()->getLocale());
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
