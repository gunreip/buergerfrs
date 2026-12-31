<?php

namespace Gunreip\TranslationWorkbench\Jobs;

use Gunreip\TranslationWorkbench\Generation\GenerationDatabase;
use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\SourceEvidenceStore;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class WarmWorkbenchSourceEvidence implements ShouldQueue
{
    use Queueable;

    // Older serialized jobs have no ticket and can only run on the original cache path.
    public ?int $ticket = null;

    public function __construct(public string $scan, public array $target, public bool $renew = false, ?int $ticket = null)
    {
        $this->ticket = $ticket;
    }

    public static function afterScan(array $saved, array $target): void
    {
        $ticket = $saved['evidence_ticket'] ?? null;
        if (($target['schema_version'] ?? 0) >= 12 && $ticket === null) {
            return;
        }

        try {
            self::dispatch($saved['result']['scan'], $target, false, $ticket)->onConnection('background');
        } catch (\Throwable $error) {
            report($error);
        }
    }

    public function handle(WorkingScanService $service): void
    {
        if (($this->target['schema'] ?? null) !== GenerationDatabase::SCHEMA || $this->target !== $service->target()) {
            return;
        }

        if (($this->target['schema_version'] ?? 0) >= 12) {
            if ($this->ticket !== null) {
                Cache::lock(SourceEvidenceStore::lockKey($this->scan, $this->ticket), 300)->get(function () {
                    app(GenerationEditor::class)->prepareSourceEvidence($this->scan, $this->target['generation'], $this->ticket);
                });
            }

            return;
        }

        Cache::lock('tw-warm-source:'.$this->scan, 300)->get(function () {
            app(GenerationEditor::class)->warmSourceEvidence($this->scan, $this->renew);
        });
    }
}
