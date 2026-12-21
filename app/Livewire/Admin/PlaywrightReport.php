<?php

namespace App\Livewire\Admin;

use App\Support\PlaywrightReportReader;
use App\Support\PlaywrightRunArchive;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PlaywrightReport extends Component
{
    #[Locked]
    public ?string $run = null;

    public string $leftRun = '';

    public string $rightRun = '';

    public string $shot = '';

    public string $search = '';

    public string $status = '';

    #[Locked]
    public ?string $selected = null;

    public bool $showDetails = false;

    public int $attempt = 0;

    public function boot(): void
    {
        abort_unless(app()->isLocal(), 404);
        abort_unless(auth()->user()?->hasAnyRole(['Admin', 'Super-Admin']), 403);
    }

    public function openTest(string $id, int $attempt): void
    {
        $this->selected = $id;
        $this->attempt = $attempt;
        $this->showDetails = true;
    }

    public function render(PlaywrightReportReader $reader, PlaywrightRunArchive $archive): View
    {
        $root = PlaywrightRunArchive::root($this->run);
        $history = $archive->history(PlaywrightRunArchive::root());
        $report = $reader->read($root, $this->showDetails ? $this->selected : null);
        $summary = $report['summary'] ?? null;
        $detail = $report['detail'] ?? null;
        $result = $detail['results'][$this->attempt] ?? null;
        $search = trim($this->search);
        $tests = collect($report['tests'] ?? [])->filter(function ($test) use ($search) {
            $text = implode(' ', [$test['title'], $test['projectName'], $test['location']['file'], ...$test['path']]);

            return ($this->status === '' || $test['outcome'] === $this->status)
                && ($search === '' || Str::contains($text, $search, ignoreCase: true));
        });

        $screenshots = $attachments = [];
        foreach ($result['attachments'] ?? [] as $attachment) {
            if ($attachment['contentType'] === 'image/png') {
                $file = $attachment['path'] ?? '';
                $attachment['url'] = preg_match('~^data/[a-f0-9]{40}\.png$~D', $file)
                    && is_readable($root.'/report/'.$file)
                    ? PlaywrightRunArchive::url('report-file', $this->run, $file) : null;
                $screenshots[] = $attachment;
            } else {
                $attachment['rows'] = $this->outputRows($attachment);
                $attachments[] = $attachment;
            }
        }

        $outcomes = [
            'expected' => [__('Passed'), 'green', __('Tests that produced the expected result.')],
            'unexpected' => [__('Failed'), 'red', __('Tests that did not produce the expected result.')],
            'flaky' => [__('Flaky'), 'amber', __('Tests that passed only after a retry.')],
            'skipped' => [__('Skipped'), 'zinc', __('Tests skipped during this run.')],
        ];

        $galleryUrl = is_readable($root.'/hardcopies/coverage.json') ? PlaywrightRunArchive::url('gallery', $this->run) : null;
        $originalUrl = PlaywrightRunArchive::url('report-file', $this->run, 'original.html');
        $common = $this->leftRun !== $this->rightRun
            ? array_intersect($history[$this->leftRun]['shots'] ?? [], $history[$this->rightRun]['shots'] ?? [])
            : [];
        $image = in_array($this->shot, $common, true) ? $this->shot : null;

        return view('livewire.admin.playwright-report', compact(
            'summary', 'tests', 'outcomes', 'detail', 'result', 'screenshots', 'attachments',
            'history', 'galleryUrl', 'originalUrl', 'common', 'image'
        ));
    }

    private function outputRows(array $attachment): array
    {
        if ($attachment['name'] !== 'stdout' || ! is_string($attachment['body'] ?? null)) {
            return [];
        }

        $rows = [];
        foreach (preg_split('/\r\n?|\n/', rtrim($attachment['body'], "\r\n")) as $line) {
            if (! preg_match('/^(Open view|Capture|Hardcopys): (.*)$/', $line, $match)) {
                $rows[] = ['value' => $line];

                continue;
            }

            $rows[] = [
                'label' => match ($match[1]) {
                    'Open view' => __('Open view'),
                    'Capture' => __('Capture'),
                    'Hardcopys' => __('Screenshots directory'),
                },
                'value' => $match[2],
            ];
        }

        return array_column($rows, 'label') ? $rows : [];
    }
}
