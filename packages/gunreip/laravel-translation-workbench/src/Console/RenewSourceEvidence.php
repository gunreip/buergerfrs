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

    protected $description = 'Verify missing source evidence and renew entries expiring within one hour';

    public function handle(WorkingScanService $service): int
    {
        if (! Cache::getStore() instanceof DatabaseStore) {
            $this->info('Source evidence renewal requires a database cache.');

            return self::SUCCESS;
        }

        $scan = app(GenerationEditor::class)->latestCompletedScanId();
        if ($scan !== null) {
            // The scheduler already runs this command in the background.
            (new WarmWorkbenchSourceEvidence($scan, $service->target(), renew: true))->handle($service);
        }

        return self::SUCCESS;
    }
}
