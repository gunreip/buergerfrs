<?php

declare(strict_types=1);

require_once dirname(__DIR__).'/vendor/autoload.php';

define('BUERGERFRS_PEST', true);

$environment = [
    'APP_KEY' => 'base64:YnVlcmdlcmZycy1wZXN0LWZpeHR1cmUta2V5LW9ubHk=',
    'APP_ENV' => 'testing',
    'APP_CONFIG_CACHE' => 'bootstrap/cache/testing-config.php',
    'APP_EVENTS_CACHE' => 'bootstrap/cache/testing-events.php',
    'APP_PACKAGES_CACHE' => 'bootstrap/cache/testing-packages.php',
    'APP_ROUTES_CACHE' => 'bootstrap/cache/testing-routes.php',
    'APP_SERVICES_CACHE' => 'bootstrap/cache/testing-services.php',
    'APP_MAINTENANCE_DRIVER' => 'file',
    'BCRYPT_ROUNDS' => '4',
    'BROADCAST_CONNECTION' => 'null',
    'CACHE_STORE' => 'array',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'MAIL_MAILER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'SESSION_DRIVER' => 'array',
    'PULSE_ENABLED' => 'false',
    'TELESCOPE_ENABLED' => 'false',
    'NIGHTWATCH_ENABLED' => 'false',
    'VIEW_COMPILED_PATH' => dirname(__DIR__).'/storage/framework/testing/views',
];

foreach ($environment as $name => $value) {
    $_ENV[$name] = $_SERVER[$name] = $value;
    putenv($name.'='.$value);
}
