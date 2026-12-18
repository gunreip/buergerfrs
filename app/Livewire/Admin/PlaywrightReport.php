<?php

namespace App\Livewire\Admin;

use App\Support\PlaywrightReportReader;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PlaywrightReport extends Component
{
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

    public function render(PlaywrightReportReader $reader): View
    {
        $report = $reader->read($this->showDetails ? $this->selected : null);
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
                    && Storage::disk('local')->exists('playwright-outputs/report/'.$file)
                    ? route('admin.playwright.report-file', ['file' => $file]) : null;
                $screenshots[] = $attachment;
            } else {
                $attachments[] = $attachment;
            }
        }

        $outcomes = [
            'expected' => [__('Passed'), 'green', __('Tests that produced the expected result.')],
            'unexpected' => [__('Failed'), 'red', __('Tests that did not produce the expected result.')],
            'flaky' => [__('Flaky'), 'amber', __('Tests that passed only after a retry.')],
            'skipped' => [__('Skipped'), 'zinc', __('Tests skipped during this run.')],
        ];

        return view('livewire.admin.playwright-report', compact(
            'summary', 'tests', 'outcomes', 'detail', 'result', 'screenshots', 'attachments'
        ));
    }
}
