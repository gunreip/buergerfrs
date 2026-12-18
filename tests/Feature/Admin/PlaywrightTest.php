<?php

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
    ['gallery/index.html', 'hardcopies/index.html'],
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
    Storage::disk('local')->put('playwright-outputs/hardcopies/index.html', 'gallery');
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
    Storage::disk('local')->put('playwright-outputs/hardcopies/index.html', 'gallery');
    $view = 'layouts.app.sidebar.⚡administration';
    $this->view($view)->assertSee('Playwright')->assertSee('/admin/playwright/gallery/index.html')
        ->assertDontSee('/admin/playwright/report/index.html')->assertSee('disabled');
    Storage::disk('local')->put('playwright-outputs/report/index.html', 'report');
    $this->view($view)->assertSee('/admin/playwright/report/index.html');
    app()['env'] = 'production';
    $this->view($view)->assertDontSee('Playwright');
});
