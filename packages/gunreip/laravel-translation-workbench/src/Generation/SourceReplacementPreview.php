<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Support\CopiedSourceContext;
use PhpParser\Node;
use PhpParser\Parser;
use PhpParser\ParserFactory;
use RuntimeException;

/** Exact, read-only replacement plan. No broad literal matching or source evaluation. */
final class SourceReplacementPreview
{
    private ?CopiedSourceContext $sourceContext = null;

    private ?Parser $parser = null;

    private ?string $languageHash = null;

    private array $languageTree = [];

    public const POSITION_CHANGED = 'Source position changed. Run a fresh scan before continuing.';

    public const OCCURRENCE_CHANGED = 'Source occurrence changed or moved. Run a fresh scan before continuing.';

    public const REVIEW_REQUIRED = 'The saved source-language revision needs approval for the current linked findings. Open Edit finding and choose Review and approve languages.';

    public const REVISION_REQUIRED = 'Save and approve a revision in the source language before replacing the literal.';

    public const PUBLICATION_REQUIRED = 'Publish the approved source-language revision first. The file does not contain that value.';

    public function inspect(array $context, string $sourceLocale, string $root, string $languageRoot): array
    {
        $finding = $context['finding'];
        $key = $this->assignedKey($finding);
        $path = $this->path($root, $finding['path']);
        $bytes = $this->sourceBytes($path);
        ['offset' => $offset, 'start' => $start, 'length' => $length, 'already_set' => $already] = $this->inspectCall($finding, $bytes, explode("\n", $bytes));
        $line = (int) $finding['source_line'];
        $column = (int) $finding['source_column'];
        $before = $finding['raw_expression'];
        $after = substr_replace($before, "'".$key."'", $start, $length);
        if ($already) {
            $after = $before;
        }
        $result = ['finding' => (int) $finding['id'], 'key' => $key, 'key_id' => (int) $finding['key_id'], 'link_id' => (int) $finding['link_id'],
            'path' => $finding['path'], 'line' => $line, 'column' => $column, 'source_sha256' => hash('sha256', $bytes),
            'edit' => ['offset' => $offset + $start, 'length' => $length, 'replacement' => "'".$key."'"],
            'before' => $before, 'after' => $after, 'source_locale' => $sourceLocale, 'already_set' => $already,
            'ready' => false, 'blocker' => null, 'language_path' => null, 'language_sha256' => null, 'published_value' => null];
        if ($already) {
            $result['blocker'] = 'The selected source occurrence already uses its assigned key.';
        } elseif (! ($context['review']['approved'] ?? false) || ($context['review']['context']['locale'] ?? null) !== $sourceLocale) {
            $result['blocker'] = ! empty($context['revision']) && ($context['review']['context']['locale'] ?? null) === $sourceLocale
                ? self::REVIEW_REQUIRED
                : self::REVISION_REQUIRED;
        } else {
            if (! preg_match('/^[A-Za-z0-9_-]+$/D', $sourceLocale)) {
                throw new RuntimeException('Invalid source locale.');
            }
            [$group, $nested] = explode('.', $key, 2);
            $relative = $sourceLocale.'/'.$group.'.php';
            $result['language_path'] = $relative;
            try {
                $languagePath = $this->path($languageRoot, $relative);
                $languageBytes = file_get_contents($languagePath);
                if ($languageBytes === false) {
                    throw new RuntimeException('Language file cannot be read.');
                }
                $hash = hash('sha256', $languageBytes);
                if ($this->languageHash !== $hash) {
                    $this->languageTree = (new BaselineValueReader)->treeFromBytes($languageBytes, true);
                    $this->languageHash = $hash;
                }
                $value = $this->languageTree;
                foreach (explode('.', $nested) as $part) {
                    $value = is_array($value) && array_key_exists($part, $value) ? $value[$part] : null;
                }
                $result['language_sha256'] = $hash;
                $result['published_value'] = is_string($value) ? $value : null;
                if (! is_string($value) || $value !== $context['revision']['value']) {
                    $result['blocker'] = self::PUBLICATION_REQUIRED;
                } else {
                    $result['ready'] = true;
                }
            } catch (RuntimeException $error) {
                $result['blocker'] = $error->getMessage();
            }
        }
        clearstatcache(true, $path);
        if (hash_file('sha256', $path) !== $result['source_sha256']) {
            throw new RuntimeException('Source file changed during preview. Reopen the preview.');
        }
        if ($result['language_sha256'] !== null && hash_file('sha256', $languagePath) !== $result['language_sha256']) {
            throw new RuntimeException('Language file changed during preview. Reopen the preview.');
        }
        $result['fingerprint'] = hash('sha256', json_encode($result, JSON_THROW_ON_ERROR));

        return $result;
    }

    /**
     * Verify read-only evidence against one file version. Never expose a partial
     * result if the file changed while we were checking its occurrences.
     */
    public function verifiedFileOccurrences(string $root, string $relative, string $hash, iterable $rows): array
    {
        try {
            $path = $this->path($root, $relative);
            $bytes = $this->sourceBytes($path);
            if (hash('sha256', $bytes) !== $hash) {
                return [];
            }

            $lines = explode("\n", $bytes);
            $starts = [];
            $position = 0;
            foreach ($lines as $line) {
                $starts[] = $position;
                $position += strlen($line) + 1;
            }

            $verified = [];
            foreach ($rows as $row) {
                if ($row['path'] !== $relative) {
                    throw new RuntimeException('Source evidence must belong to one file.');
                }
                try {
                    $this->assignedKey($row);
                    if ($this->inspectCall($row, $bytes, $lines, $starts)['already_set']) {
                        $verified[] = ['id' => $row['id'], 'path' => $relative, 'hash' => $hash];
                    }
                } catch (RuntimeException) {
                    // A stale position does not invalidate other calls in the same bytes.
                    continue;
                }
            }

            clearstatcache(true, $path);

            return $this->sourceBytes($this->path($root, $relative)) === $bytes ? $verified : [];
        } catch (SourceLocationUnavailable) {
            return [];
        }
    }

    private function assignedKey(array $finding): string
    {
        if ($finding['status'] !== 'active' || ! $finding['key_id']) {
            throw new RuntimeException('An active finding with an explicit key assignment is required.');
        }
        $key = $finding['full_name'];
        if (($finding['namespace'] ?? '') !== '' || ! preg_match('/^[A-Za-z0-9_-]+(?:\.[A-Za-z0-9_-]+){2,}$/D', $key)
            || array_filter(array_slice(explode('.', $key), 1), 'is_numeric') !== []) {
            throw new RuntimeException('Source replacement requires a valid unnamespaced array key.');
        }

        return $key;
    }

    private function sourceBytes(string $path): string
    {
        $bytes = @file_get_contents($path);
        if ($bytes === false) {
            throw new SourceLocationUnavailable('Source file cannot be read.');
        }
        if (trim($bytes) === '') {
            throw new SourceLocationUnavailable('The source file is empty. The captured position no longer exists in this file.');
        }

        return $bytes;
    }

    /** @return array{offset: int, start: int, length: int, already_set: bool} */
    private function inspectCall(array $finding, string $bytes, array $lines, array $starts = []): array
    {
        $line = (int) $finding['source_line'];
        $column = (int) $finding['source_column'];
        if ($line < 1 || $column < 1 || ! isset($lines[$line - 1]) || $column > strlen($lines[$line - 1]) + 1) {
            throw new SourceLocationUnavailable(self::POSITION_CHANGED);
        }
        $startOfLine = $starts[$line - 1] ?? (array_sum(array_map('strlen', array_slice($lines, 0, $line - 1))) + $line - 1);
        $offset = $startOfLine + $column - 1;
        $before = $finding['raw_expression'];
        if ($before === '' || substr($bytes, $offset, strlen($before)) !== $before) {
            throw new RuntimeException(self::OCCURRENCE_CHANGED);
        }
        $sourceContext = ($this->sourceContext ??= new CopiedSourceContext)->check($finding['path'], $bytes, $offset);
        if ($sourceContext['state'] !== 'confirmed_call') {
            throw new RuntimeException('The selected occurrence is not a confirmed active translation call.');
        }
        $parseable = preg_replace('/^@lang\s*\(/', '__(', $before);
        $statements = ($this->parser ??= (new ParserFactory)->createForHostVersion())->parse('<?php '.$parseable.';');
        $call = count($statements ?? []) === 1 && $statements[0] instanceof Node\Stmt\Expression ? $statements[0]->expr : null;
        $supported = $call instanceof Node\Expr\FuncCall && $call->name instanceof Node\Name
            && in_array($call->name->toString(), ['__', 'trans', 'trans_choice'], true);
        $supported = $supported || ($call instanceof Node\Expr\StaticCall && $call->class instanceof Node\Name
            && in_array($call->class->toString(), ['Lang', 'Illuminate\\Support\\Facades\\Lang'], true)
            && $call->name instanceof Node\Identifier && in_array($call->name->toString(), ['get', 'choice'], true));
        $argument = $supported ? ($call->args[0] ?? null) : null;
        if (! $argument instanceof Node\Arg || ! $argument->value instanceof Node\Scalar\String_ || $argument->unpack || $argument->name !== null) {
            throw new RuntimeException('Only supported calls with a static first string argument can be previewed. Dynamic values require a separate decision.');
        }
        $start = $argument->value->getStartFilePos() - 6 + strlen($before) - strlen($parseable);
        $length = $argument->value->getEndFilePos() - $argument->value->getStartFilePos() + 1;

        return ['offset' => $offset, 'start' => $start, 'length' => $length, 'already_set' => $argument->value->value === $finding['full_name']];
    }

    public function path(string $root, string $relative): string
    {
        if ($relative === '' || str_contains($relative, "\0") || str_starts_with($relative, '/') || str_contains($relative, '\\')
            || array_intersect(explode('/', $relative), ['', '.', '..']) || ! is_dir($root) || is_link($root)) {
            throw new SourceLocationUnavailable('Unsafe source or language path.');
        }
        $path = realpath($root);
        foreach (explode('/', $relative) as $part) {
            $path .= '/'.$part;
            if (is_link($path)) {
                throw new SourceLocationUnavailable('Symlink paths are not supported for source replacement.');
            }
        }
        if (! is_file($path) || ! is_readable($path)) {
            throw new SourceLocationUnavailable('Source or language file is missing or unreadable.');
        }

        return $path;
    }
}
