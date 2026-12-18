<?php

// routes/admin.php

use App\Http\Controllers\Admin\PlaywrightController;
use App\Livewire\Admin\ActivityLog;
use App\Livewire\Admin\AppSettings;
use App\Livewire\Admin\ClientList;
use App\Livewire\Admin\CountryReferenceList;
use App\Livewire\Admin\FallbackReportList;
use App\Livewire\Admin\FlagReferenceList;
use App\Livewire\Admin\HtmlViewAudit;
use App\Livewire\Admin\PermissionList;
use App\Livewire\Admin\PersonList;
use App\Livewire\Admin\PlaywrightGallery;
use App\Livewire\Admin\PlaywrightReport;
use App\Livewire\Admin\RoleList;
use App\Livewire\Admin\TranslationLangBallast;
use App\Livewire\Admin\TranslationList;
use App\Livewire\Admin\TranslationStatistics;
use App\Livewire\Admin\TranslationSubLanguages;
use App\Livewire\Admin\TranslationUsageAudit;
use App\Livewire\Admin\UserList;
use App\Support\PlaywrightRunArchive;
// use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbenchRawData;
use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbench;
use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbenchRawDataNew;
use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbenchSettings;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified', 'role:Admin|Super-Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::view('/', 'dashboard')->name('dashboard');

        Route::get('users', UserList::class)->name('users');

        Route::get('people', PersonList::class)->name('people');

        Route::get('clients', ClientList::class)->name('clients');

        // Route::get('users/{user}/edit', UserEdit::class)->name('users.edit');

        Route::get('roles', RoleList::class)->name('roles');

        Route::get('permissions', PermissionList::class)->name('permissions');

        Route::get('translations', TranslationList::class)->name('translations');

        Route::get('translation-workbench', TranslationWorkbench::class)->name('translation-workbench');

        Route::view('translation-workbench/workflow', 'translation-workbench::pages.workflow')
            ->name('translation-workbench.workflow');

        // Retired legacy pages: keep their implementation for reference; current entries and Raw-Data New remain active.

        // Route::get('translation-workbench/raw-data', TranslationWorkbenchRawData::class)->name('translation-workbench.raw-data');

        Route::get('translation-workbench/raw-data-new', TranslationWorkbenchRawDataNew::class)->name('translation-workbench.raw-data-new');

        Route::get('translation-workbench/settings', TranslationWorkbenchSettings::class)->name('translation-workbench.settings');

        $playwright = static function (): void {
            Route::get('gallery/index.html', PlaywrightGallery::class)
                ->name('gallery');

            Route::get('gallery/{file}', [PlaywrightController::class, 'gallery'])
                ->where('file', '[a-zA-Z0-9_-]+\.png')
                ->name('image');

            Route::get('report/index.html', PlaywrightReport::class)
                ->name('report');

            Route::get('report/{file}', [PlaywrightController::class, 'report'])
                ->where('file', 'original\.html|data/[a-f0-9]{40}\.png')
                ->name('report-file');
        };
        Route::prefix('playwright')->name('playwright.')->group($playwright);
        Route::prefix('playwright/runs/{run}')->where(['run' => PlaywrightRunArchive::ID])
            ->name('playwright.run.')->group($playwright);

        Route::view('tw-graph/documentation', 'translation-workbench::pages.tw-graph.documentation')
            ->name('tw-graph.documentation');

        Route::view('tw-graph/diagnostics', 'translation-workbench::pages.tw-graph.diagnostics')
            ->name('tw-graph.diagnostics');

        Route::view('tw-graph/data-driven/datasets', 'translation-workbench::pages.tw-graph.data-driven.datasets')
            ->name('tw-graph.data-driven.datasets');

        Route::view('tw-graph/samples/resume-a-einstein', 'translation-workbench::pages.tw-graph.samples.resume-a-einstein')
            ->name('tw-graph.samples.resume-a-einstein');

        Route::view('tw-graph/samples/bug-lifecycle', 'translation-workbench::pages.tw-graph.samples.bug-lifecycle')
            ->name('tw-graph.samples.bug-lifecycle');

        Route::view('tw-graph/samples/order-lifecycle', 'translation-workbench::pages.tw-graph.samples.order-lifecycle')
            ->name('tw-graph.samples.order-lifecycle');

        Route::view('tw-graph/samples/project-roadmap', 'translation-workbench::pages.tw-graph.samples.project-roadmap')
            ->name('tw-graph.samples.project-roadmap');

        Route::view('tw-graph/samples/translation-migration', 'translation-workbench::pages.tw-graph.samples.translation-migration')
            ->name('tw-graph.samples.translation-migration');

        Route::view('tw-graph/samples/idea-to-paper', 'translation-workbench::pages.tw-graph.samples.idea-to-paper')
            ->name('tw-graph.samples.idea-to-paper');

        Route::get('translations/usage', TranslationUsageAudit::class)->name('translation-usage');

        Route::get('translations/lang-ballast', TranslationLangBallast::class)->name('translation-lang-ballast');

        Route::get('translation-statistics', TranslationStatistics::class)->name('translation-statistics');

        Route::get('translation-sub-languages', TranslationSubLanguages::class)->name('translation-sub-languages');

        Route::get('app-settings', AppSettings::class)->name('app-settings');

        Route::get('logs/activity-log', ActivityLog::class)->name('logs.activity-log');

        Route::get('country-references', CountryReferenceList::class)->name('country-references');

        Route::get('flag-references', FlagReferenceList::class)->name('flag-references');

        Route::get('html-view-audit', HtmlViewAudit::class)->name('html-view-audit');

        Route::get('fallback-reports', FallbackReportList::class)->name('fallback-reports');

        Route::middleware(['role:Super-Admin'])
            ->get('phpdoc', function () {
                if (! file_exists(public_path('docs/phpdoc/index.html'))) {
                    abort(404, 'PHPDoc documentation has not been published yet. Run composer docs:phpdoc:public.');
                }

                return redirect('/docs/phpdoc/index.html');
            })
            ->name('phpdoc');
    });
