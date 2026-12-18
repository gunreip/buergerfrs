<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use JsonException;
use UnexpectedValueException;
use ZipArchive;

final class PlaywrightReportReader
{
    // Playwright embeds a ZIP in the HTML. Read only the summary and the requested test file.
    public function read(?string $selected): ?array
    {
        $root = realpath(Storage::disk('local')->path('playwright-outputs'));
        $path = $root.'/report/index.html';
        abort_unless($root && realpath($path) === $path && is_file($path) && is_readable($path), 404);

        if (! class_exists(ZipArchive::class)) {
            return null;
        }

        $html = file_get_contents($path);
        if (! preg_match('~id="playwrightReportBase64">data:application/zip;base64,([^<]+)</template>~', $html, $match)) {
            return null;
        }

        $bytes = base64_decode($match[1], true);
        $temp = tmpfile();
        $zip = new ZipArchive;
        if (! $temp || ! $bytes || fwrite($temp, $bytes) !== strlen($bytes)
            || $zip->open(stream_get_meta_data($temp)['uri'], ZipArchive::RDONLY) !== true) {
            return null;
        }

        try {
            $summary = $this->json($zip, 'report.json');
            if (! is_array($summary['files'] ?? null) || ! is_array($summary['stats'] ?? null)) {
                return null;
            }

            $tests = [];
            $detail = null;
            foreach ($summary['files'] as $file) {
                foreach ($file['tests'] as $test) {
                    $tests[] = $test;
                    if ($selected === $test['testId']) {
                        $full = $this->json($zip, $file['fileId'].'.json');
                        $detail = collect($full['tests'])->firstWhere('testId', $selected);
                    }
                }
            }

            if ($detail) {
                $detail = $this->withTextAttachments($detail, $root.'/report/');
            }

            return compact('summary', 'tests', 'detail');
        } catch (JsonException|UnexpectedValueException) {
            return null;
        } finally {
            $zip->close();
            fclose($temp);
        }
    }

    private function withTextAttachments(array $detail, string $directory): array
    {
        foreach ($detail['results'] as $attempt => $result) {
            foreach ($result['attachments'] as $key => $attachment) {
                $relative = $attachment['path'] ?? '';
                if (! preg_match('~^data/[a-f0-9]{40}\.(md|txt)$~D', $relative)) {
                    continue;
                }

                $text = $directory.$relative;
                if (realpath($text) === $text && is_file($text) && is_readable($text) && filesize($text) <= 1024 * 1024) {
                    $detail['results'][$attempt]['attachments'][$key]['body'] = file_get_contents($text);
                }
            }
        }

        return $detail;
    }

    private function json(ZipArchive $zip, string $name): array
    {
        $entry = $zip->statName($name);
        if (! $entry || $entry['size'] > 32 * 1024 * 1024) {
            throw new UnexpectedValueException;
        }

        $data = json_decode($zip->getFromName($name), true, flags: JSON_THROW_ON_ERROR);
        if (! is_array($data)) {
            throw new UnexpectedValueException;
        }

        // Terminal colour sequences have no meaning in escaped HTML.
        array_walk_recursive($data, static function (&$value): void {
            if (is_string($value) && str_contains($value, "\033")) {
                $value = preg_replace('/\x1b\[[0-9;]*m/', '', $value);
            }
        });

        return $data;
    }
}
