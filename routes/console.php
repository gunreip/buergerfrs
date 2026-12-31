<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Stündlicher Healthcheck der Kern-Datenbanktabellen.
Schedule::command('project:db-health --fail-on-empty --quiet-ok')
    ->hourly()
    ->withoutOverlapping();

// DB-Backup alle 10 Minuten inkl. projektspezifischer Aufbewahrungslogik.
Schedule::command('project:db-backup')
    ->everyTenMinutes()
    ->withoutOverlapping();

// Expired temporary scan plans, status and source evidence; keep saved scans and finding history.
Schedule::command('translation-workbench:prune-scan-cache')
    ->hourly()
    ->withoutOverlapping();

Schedule::command('translation-workbench:renew-source-evidence')
    ->everyThirtyMinutes()
    ->withoutOverlapping(10)
    ->runInBackground();
