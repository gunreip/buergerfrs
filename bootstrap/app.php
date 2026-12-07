<?php

use App\Http\Middleware\ApplyAppLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            ApplyAppLocale::class,
        ]);

        // Spatie Laravel Permission Middleware
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

if (defined('BUERGERFRS_PEST')) {
    $app->loadEnvironmentFrom('tests/.env.pest');
    $app->beforeBootstrapping(LoadConfiguration::class, static function (Application $app): void {
        if ($app->configurationIsCached()) {
            throw new RuntimeException('Pest requires uncached testing configuration.');
        }
    });
    $app->afterBootstrapping(LoadConfiguration::class, static function (Application $app): void {
        $config = $app['config'];

        if ($app['config_loaded_from_cache']
            || ! $app->environment('testing')
            || $config->get('database.default') !== 'sqlite'
            || $config->get('database.connections.sqlite.driver') !== 'sqlite'
            || $config->get('database.connections.sqlite.database') !== ':memory:'
            || ! in_array($config->get('database.connections.sqlite.url'), [null, ''], true)) {
            throw new RuntimeException('Pest requires uncached testing configuration and SQLite in memory.');
        }

        // Tests that need another connection must configure an isolated one explicitly.
        $config->set('database.connections', ['sqlite' => $config->get('database.connections.sqlite')]);
    });
}

return $app;
