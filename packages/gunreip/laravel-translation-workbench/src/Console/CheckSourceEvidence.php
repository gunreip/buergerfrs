<?php

namespace Gunreip\TranslationWorkbench\Console;

use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\WorkingScanService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Formatter\OutputFormatter;
use Throwable;

class CheckSourceEvidence extends Command
{
    protected $signature = 'translation-workbench:check-source-evidence
        {--details : List the relative paths of file groups missing current evidence}';

    protected $description = 'Compare current published file groups with stored source evidence without renewing it';

    public function handle(WorkingScanService $service): int
    {
        try {
            $target = $service->target();
            if ($target['schema_version'] < 12) {
                $this->error('Checking stored source evidence requires schema 12 or later.');

                return self::INVALID;
            }

            $coverage = app(GenerationEditor::class)->sourceEvidenceCoverage($target['generation'], $this->option('details'));
            if ($target !== $service->target()) {
                $this->error('The working generation changed. Run the check again.');

                return self::INVALID;
            }
        } catch (Throwable $error) {
            $this->error($error->getMessage());

            return self::INVALID;
        }

        if ($coverage === null) {
            $this->error('No completed regular scan is available.');

            return self::INVALID;
        }

        $status = match (true) {
            $coverage['expected'] === 0 => 'No groups expected',
            $coverage['missing'] > 0 => 'Incomplete',
            default => 'Complete',
        };
        $this->table(['Source evidence', 'Value'], [
            ['Latest scan', $coverage['scan']],
            ['Requested ticket', $coverage['requested'] ?? 'None'],
            ['Active ticket', $coverage['active'] ?? 'None'],
            ['Ticket status', $coverage['ticket']],
            ['Expected groups', $coverage['expected']],
            ['Matching groups', $coverage['matching']],
            ['Missing groups', $coverage['missing']],
            ['Extra groups', $coverage['extra']],
            ['Coverage', $status],
        ]);

        if (! empty($coverage['missing_paths'])) {
            $this->line('Missing source evidence');
            foreach ($coverage['missing_paths'] as $path) {
                $this->line(OutputFormatter::escape(preg_replace('/[[:cntrl:]]/', '?', $path)));
            }
        }

        return $coverage['ticket'] === 'Published' && $coverage['missing'] === 0
            ? self::SUCCESS
            : self::FAILURE;
    }
}
