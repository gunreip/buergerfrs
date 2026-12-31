<?php

namespace Gunreip\TranslationWorkbench\Console;

use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Gunreip\TranslationWorkbench\Jobs\WarmWorkbenchSourceEvidence;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class RenewSourceEvidence extends Command
{
    protected $signature = 'translation-workbench:renew-source-evidence';

    protected $description = 'Refresh changed source evidence and renew expiring cache entries';

    public function handle(WorkingScanService $service): int
    {
        $target = $service->target();
        $durable = ($target['schema_version'] ?? 0) >= 12;
        if (! $durable && ! Cache::getStore() instanceof DatabaseStore) {
            $this->info('Source evidence renewal requires a database cache.');

            return self::SUCCESS;
        }

        $editor = app(GenerationEditor::class);
        $scan = $editor->latestCompletedScanId();
        if ($scan !== null) {
            // The scheduler already runs this command in the background.
            $ticket = $durable ? $editor->reserveEvidenceRenewal($scan, $target['generation']) : null;
            if (! $durable || $ticket !== null) {
                (new WarmWorkbenchSourceEvidence($scan, $target, renew: true, ticket: $ticket))->handle($service);
            }
        }

        return self::SUCCESS;
    }
}
