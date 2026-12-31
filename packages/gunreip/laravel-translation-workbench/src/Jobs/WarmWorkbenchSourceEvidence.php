<?php

namespace Gunreip\TranslationWorkbench\Jobs;

use Gunreip\TranslationWorkbench\Generation\GenerationDatabase;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class WarmWorkbenchSourceEvidence implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $scan, public array $target, public bool $renew = false) {}

    public function handle(WorkingScanService $service): void
    {
        if (($this->target['schema'] ?? null) !== GenerationDatabase::SCHEMA || $this->target !== $service->target()) {
            return;
        }

        Cache::lock('tw-warm-source:'.$this->scan, 300)->get(function () {
            app(GenerationEditor::class)->warmSourceEvidence($this->scan, $this->renew);
        });
    }
}
