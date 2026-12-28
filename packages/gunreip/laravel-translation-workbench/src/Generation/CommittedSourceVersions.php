<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Symfony\Component\Process\Exception\ExceptionInterface;
use Symfony\Component\Process\Process;

/** Read versions of one path and match them by the hash saved at capture time. */
final class CommittedSourceVersions
{
    private ?array $blobs = null;

    private array $objectsByHash = [];

    private array $tabWindows = [];

    public function __construct(private string $root, private string $path) {}

    public function lines(string $hash): ?array
    {
        if ($this->blobs === null) {
            $history = $this->git(['log', '--format=', '--raw', '--no-abbrev', '--no-renames', 'HEAD', '--', ':(literal)'.$this->path]);
            preg_match_all('/^:[0-7]{6} [0-7]{6} [a-f0-9]+ ([a-f0-9]+) /m', $history ?? '', $entries);
            $this->blobs = array_reverse(array_values(array_unique(array_filter($entries[1], fn ($id) => trim($id, '0') !== ''))));
        }

        if (isset($this->objectsByHash[$hash])) {
            $bytes = $this->git(['cat-file', 'blob', $this->objectsByHash[$hash]]);

            return $bytes !== null && hash('sha256', $bytes) === $hash
                ? explode("\n", $bytes) : null;
        }
        while (($blob = array_pop($this->blobs)) !== null) {
            $bytes = $this->git(['cat-file', 'blob', $blob]);
            if ($bytes === null) {
                continue;
            }
            $digest = hash('sha256', $bytes);
            $this->objectsByHash[$digest] = $blob;
            // An uncommitted capture may share an exact three-line window with
            // another revision. Only index self-contained named tab labels.
            if (str_ends_with($this->path, '.blade.php') && str_contains($bytes, '<flux:tab ')) {
                $lines = explode("\n", $bytes);
                foreach ($lines as $index => $line) {
                    if (str_contains($line, '<flux:tab ') && ($column = strpos($line, '__(')) !== false) {
                        $window = CompleteRescanPlan::sourceWindow($lines, $index + 1, $column + 1);
                        $this->tabWindows[$window] = $line;
                    }
                }
            }
            if ($digest === $hash) {
                return explode("\n", $bytes);
            }
        }

        return null;
    }

    public function tabLine(string $hash, string $window): ?string
    {
        if (! isset($this->tabWindows[$window]) && ! isset($this->objectsByHash[$hash])) {
            $this->lines($hash);
        }

        return $this->tabWindows[$window] ?? null;
    }

    private function git(array $args): ?string
    {
        $root = realpath($this->root);
        if ($root === false || (! is_dir($root.'/.git') && ! is_file($root.'/.git'))) {
            return null;
        }
        try {
            // The application root is configured locally, even when the worker runs as www-data.
            $process = new Process(['git', '-c', 'safe.directory='.$root, ...$args], $root);
            $process->run();

            return $process->isSuccessful() ? $process->getOutput() : null;
        } catch (ExceptionInterface) {
            return null;
        }
    }
}
