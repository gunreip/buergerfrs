<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PlaywrightController
{
    public function gallery(string $file): BinaryFileResponse
    {
        return $this->output('hardcopies/'.$file);
    }

    public function report(string $file): BinaryFileResponse
    {
        return $this->output($file === 'original.html' ? 'report/index.html' : 'report/'.$file);
    }

    private function output(string $relative): BinaryFileResponse
    {
        abort_unless(app()->isLocal(), 404);

        $root = realpath(Storage::disk('local')->path('playwright-outputs'));
        abort_if($root === false, 404);
        $path = $root.'/'.$relative;
        abort_unless(realpath($path) === $path && is_file($path) && is_readable($path), 404);

        // Only the interactive report needs JavaScript and localStorage.
        $policy = $relative === 'report/index.html'
            ? "sandbox allow-scripts allow-same-origin allow-downloads; script-src 'unsafe-inline';"
            : 'sandbox;';
        $response = response()->file($path, [
            'Content-Type' => str_ends_with($path, '.png') ? 'image/png' : 'text/html; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => $policy." default-src 'none'; style-src 'unsafe-inline'; img-src 'self' data: blob:; font-src data:; frame-ancestors 'none'",
        ]);
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
}
