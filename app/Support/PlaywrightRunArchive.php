<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class PlaywrightRunArchive
{
    public const KEEP = 20;

    public const ID = '[0-9]{13}';

    public function __construct(private Filesystem $files = new Filesystem) {}

    public static function root(?string $run = null): string
    {
        $root = realpath(Storage::disk('local')->path('playwright-outputs'));
        abort_if($root === false, 404);
        if ($run === null) {
            return $root;
        }

        $path = $root.'/runs/'.$run;
        abort_unless(preg_match('/^'.self::ID.'$/D', $run) && realpath($path) === $path, 404);

        return $path;
    }

    public static function url(string $page, ?string $run, ?string $file = null): string
    {
        $prefix = $run === null ? 'admin.playwright.' : 'admin.playwright.run.';

        return route($prefix.$page, array_filter(compact('run', 'file')));
    }

    public function store(string $root, ?string $expectedStart = null): void
    {
        $report = (new PlaywrightReportReader)->read($root);
        $summary = $report['summary'] ?? [];
        $id = (string) ($summary['startTime'] ?? '');
        if (! preg_match('/^'.self::ID.'$/D', $id) || ($expectedStart !== null && $expectedStart !== $id)) {
            throw new RuntimeException('Missing or mismatched Playwright report.');
        }

        $runs = $root.'/runs';
        $this->files->ensureDirectoryExists($runs);
        if (realpath($runs) !== $runs) {
            throw new RuntimeException('Invalid Playwright archive path.');
        }
        if (is_dir("$runs/$id")) {
            return;
        }

        $stage = $runs.'/.pending-'.bin2hex(random_bytes(8));
        $this->files->makeDirectory($stage);
        try {
            $this->snapshot($root, $stage, $report);
            rename($stage, "$runs/$id");
        } finally {
            if (is_dir($stage)) {
                $this->files->deleteDirectory($stage);
            }
        }

        foreach (array_slice(array_keys($this->history($root)), self::KEEP) as $expired) {
            if (! $this->files->deleteDirectory("$runs/$expired")) {
                throw new RuntimeException('Could not remove expired Playwright run.');
            }
        }
    }

    private function snapshot(string $root, string $stage, array $report): void
    {
        $summary = $report['summary'];
        $this->files->makeDirectory($stage.'/report/data', 0750, true);
        $this->files->makeDirectory($stage.'/hardcopies', 0750);
        copy($root.'/report/index.html', $stage.'/report/index.html');
        foreach (glob($root.'/report/data/*') as $source) {
            if (realpath($source) === $source && preg_match('/^[a-f0-9]{40}\.(png|md|txt)$/D', basename($source))) {
                copy($source, $stage.'/report/data/'.basename($source));
            }
        }

        // Use the last attempt's own attachments, never the previous successful gallery.
        $shots = [];
        foreach ($report['tests'] as $test) {
            $attempt = array_last($test['results']);
            foreach ($attempt['attachments'] ?? [] as $attachment) {
                $name = $attachment['name'];
                $path = $attachment['path'] ?? '';
                if (! preg_match('/^[a-zA-Z0-9_-]+$/D', $name) || ! preg_match('~^data/[a-f0-9]{40}\.png$~D', $path)
                    || ! is_file("$stage/report/$path") || isset($shots[$name])) {
                    continue;
                }

                link("$stage/report/$path", "$stage/hardcopies/$name.png");
                $shots[$name] = true;
            }
        }

        $coverage = ['captured' => array_keys($shots), 'capturedAt' => date(DATE_ATOM, (int) ($summary['startTime'] / 1000))];
        $manifest = $root.'/hardcopies/coverage.json';
        if ($summary['stats']['ok'] && realpath($manifest) === $manifest) {
            $latest = $this->files->json($manifest);
            if (($latest['captured'] ?? []) === $coverage['captured']
                && isset($latest['capturedAt'])
                && strtotime($latest['capturedAt']) <= (int) (($summary['startTime'] + $summary['duration']) / 1000)
                && strtotime($latest['capturedAt']) >= (int) ($summary['startTime'] / 1000)) {
                $coverage = $latest;
            }
        }
        if ($shots) {
            $this->files->put($stage.'/hardcopies/coverage.json', json_encode($coverage, JSON_THROW_ON_ERROR));
        }
        $this->files->put($stage.'/run.json', json_encode([
            'startTime' => $summary['startTime'],
            'duration' => $summary['duration'],
            'stats' => $summary['stats'],
            'shots' => $coverage['captured'],
        ], JSON_THROW_ON_ERROR));
    }

    public function history(string $root): array
    {
        $history = [];
        foreach (glob($root.'/runs/*/run.json') as $file) {
            $id = basename(dirname($file));
            if (realpath($file) !== $file || ! preg_match('/^'.self::ID.'$/D', $id)) {
                continue;
            }

            if (! is_readable($file)) {
                continue;
            }

            $run = $this->files->json($file);
            if ((string) ($run['startTime'] ?? '') === $id && isset($run['stats'], $run['shots'])) {
                $history[$id] = $run;
            }
        }
        krsort($history);

        return $history;
    }
}
