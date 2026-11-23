<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Symfony\Component\Process\Exception\ExceptionInterface;
use Symfony\Component\Process\Process;

/** Read versions of one path and match them by the hash saved at capture time. */
final class CommittedSourceVersions
{
    private ?array $blobs = null;

    private array $objectsByHash = [];

    public function __construct(private string $root, private string $path) {}

    public function headSnapshot(): array
    {
        $bytes = $this->git(['cat-file', 'blob', 'HEAD:'.$this->path]);

        return $bytes === null ? [] : ['hash' => hash('sha256', $bytes), 'lines' => explode("\n", $bytes)];
    }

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
            if ($digest === $hash) {
                return explode("\n", $bytes);
            }
        }

        return null;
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
