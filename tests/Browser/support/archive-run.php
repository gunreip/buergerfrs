<?php

use App\Support\PlaywrightRunArchive;

require dirname(__DIR__, 3).'/vendor/autoload.php';

// A failed copy must never publish an incomplete archive or trigger retention.
set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (! (error_reporting() & $severity)) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
}, E_WARNING);

$root = dirname(__DIR__, 3).'/storage/app/private/playwright-outputs';
(new PlaywrightRunArchive)->store($root, $argv[1] ?? null);
