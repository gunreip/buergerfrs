<?php

namespace Gunreip\TranslationWorkbench\Support;

use PhpParser\Error;
use PhpParser\Node;
use PhpParser\NodeFinder;
use PhpParser\Parser;
use PhpParser\ParserFactory;

/** Conservative static context check. Never compiles/evaluates application Blade directives. */
final class CopiedSourceContext
{
    private ?string $sourcePath = null;

    private ?string $sourceBytes = null;

    private array $regions = [];

    private ?Parser $parser = null;

    public function check(string $path, string $bytes, int $offset): array
    {
        // Repeated calls on the same immutable string can reuse its parsed regions.
        if ($path !== $this->sourcePath || $bytes !== $this->sourceBytes) {
            $this->regions = [];
            $this->sourcePath = $path;
            $this->sourceBytes = $bytes;
            if (str_ends_with($path, '.blade.php')) {
                $this->blade($bytes);
            } else {
                $this->registerPhp($bytes, 0, 0, strlen($bytes), 'php_file');
            }
        }
        foreach ($this->regions as $index => $region) {
            if ($offset < $region['start'] || $offset >= $region['end']) {
                continue;
            }
            if (isset($region['state'])) {
                return ['state' => $region['state'], 'context' => $region['context']];
            }
            if (isset($region['php'])) {
                $region = $this->analyzePhp($region);
                $this->regions[$index] = $region;
            }
            if (isset($region['calls'][$offset])) {
                $result = ['state' => 'confirmed_call', 'context' => $region['context'], 'call' => $region['calls'][$offset]];
                if (isset($region['blade_attribute'])) {
                    $result['blade_attribute'] = $region['blade_attribute'];
                    if (isset($region['array_keys'][$offset])) {
                        $result['blade_attribute']['component'] = $region['component'];
                        $result['blade_attribute']['array_key'] = $region['array_keys'][$offset];
                    }
                }

                return $result;
            }
            foreach ($region['excluded'] as $span) {
                if ($offset >= $span['start'] && $offset < $span['end']) {
                    return ['state' => $span['state'], 'context' => $region['context']];
                }
            }

            return ['state' => 'unresolved', 'context' => $region['context']];
        }

        return ['state' => 'unresolved', 'context' => 'outside_supported_code_region'];
    }

    // Blade needs the bounds immediately to skip nested openers. Parse only on first access.
    private function registerPhp(string $php, int $shift, int $start, int $end, string $context, ?int $directiveOffset = null): void
    {
        $this->regions[] = compact('start', 'end', 'context', 'php', 'shift', 'directiveOffset');
    }

    private function analyzePhp(array $region): array
    {
        ['php' => $php, 'shift' => $shift, 'context' => $context, 'directiveOffset' => $directiveOffset] = $region;
        unset($region['php'], $region['shift'], $region['directiveOffset']);
        $excluded = [];
        $position = 0;
        foreach (token_get_all($php) as $token) {
            $text = is_array($token) ? $token[1] : $token;
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT, T_CONSTANT_ENCAPSED_STRING, T_ENCAPSED_AND_WHITESPACE], true)) {
                $excluded[] = ['start' => $position + $shift, 'end' => $position + $shift + strlen($text),
                    'state' => in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true) ? 'excluded_comment' : 'excluded_string'];
            }
            $position += strlen($text);
        }
        $calls = [];
        try {
            $nodes = ($this->parser ??= (new ParserFactory)->createForHostVersion())->parse($php) ?? [];
            $arrayKeys = $context === 'blade_bound_attribute' ? $this->staticArrayCallKeys($nodes, $shift) : [];
            foreach ((new NodeFinder)->find($nodes, fn (Node $node) => $node instanceof Node\Expr\FuncCall || $node instanceof Node\Expr\StaticCall) as $node) {
                if ($node instanceof Node\Expr\FuncCall && $node->name instanceof Node\Name) {
                    $calls[$node->getStartFilePos() + $shift] = $node->name->toString();
                } elseif ($node instanceof Node\Expr\StaticCall && $node->class instanceof Node\Name && $node->name instanceof Node\Identifier) {
                    $calls[$node->getStartFilePos() + $shift] = $node->class->toString().'::'.$node->name->toString();
                }
            }
            if ($directiveOffset !== null) {
                $calls[$directiveOffset] = $context;
            }
        } catch (Error) {
            $region['context'] .= '_parse_failed';
        }

        return $region + ['calls' => $calls, 'excluded' => $excluded, 'array_keys' => $arrayKeys ?? []];
    }

    private function staticArrayCallKeys(array $nodes, int $shift): array
    {
        // expression() wraps the attribute in a PHP array to preserve source offsets.
        $wrapper = $nodes[0]->expr ?? null;
        $array = $wrapper instanceof Node\Expr\Array_ && count($wrapper->items) === 1
            ? $wrapper->items[0]->value : null;
        if (! $array instanceof Node\Expr\Array_) {
            return [];
        }

        $keys = $calls = [];
        foreach ($array->items as $item) {
            if (! ($item->key instanceof Node\Scalar\String_ || $item->key instanceof Node\Scalar\Int_)
                || isset($keys[$item->key->value])) {
                return [];
            }
            $key = $item->key->value;
            $keys[$key] = true;
            if ($item->value instanceof Node\Expr\FuncCall || $item->value instanceof Node\Expr\StaticCall) {
                $calls[$item->value->getStartFilePos() + $shift] = array_key_last($keys);
            }
        }

        return $calls;
    }

    private function expression(string $bytes, int $start, int $end, string $context, ?int $directiveOffset = null): void
    {
        $code = substr($bytes, $start, $end - $start);
        // Wrapping as an array also supports comma-separated directive arguments.
        $prefix = '<?php [';
        $this->registerPhp($prefix.$code.'];', $start - strlen($prefix), $directiveOffset ?? $start, $end, $context, $directiveOffset);
    }

    private function covered(int $offset): bool
    {
        foreach ($this->regions as $region) {
            if ($offset >= $region['start'] && $offset < $region['end']) {
                return true;
            }
        }

        return false;
    }

    /** End delimiter outside PHP strings/comments, or balanced closing parenthesis. */
    private function close(string $bytes, int $start, string $delimiter): ?int
    {
        // Most Blade expressions are short. Only tokenize more of the file when needed.
        $remaining = strlen($bytes) - $start;
        for ($length = min(128, $remaining); ; $length = min($length * 2, $remaining)) {
            $position = $start;
            $depth = 0;
            $tokens = token_get_all('<?php '.substr($bytes, $start, $length));
            array_shift($tokens);
            foreach ($tokens as $token) {
                $text = is_array($token) ? $token[1] : $token;
                if (! is_array($token)) {
                    if ($delimiter === ')') {
                        if ($token === '(') {
                            $depth++;
                        } elseif ($token === ')') {
                            if ($depth === 0) {
                                return $position;
                            }
                            $depth--;
                        }
                    } elseif (substr($bytes, $position, strlen($delimiter)) === $delimiter) {
                        return $position;
                    }
                }
                $position += strlen($text);
            }

            if ($length === $remaining) {
                return null;
            }
        }
    }

    private function phpBlockEnd(string $bytes, int $position, ?int $length = null): ?int
    {
        $tokens = token_get_all('<?php '.substr($bytes, $position, $length));
        array_shift($tokens);
        foreach ($tokens as $token) {
            if ($token === '@' && substr($bytes, $position, 7) === '@endphp') {
                return $position;
            }
            $position += strlen(is_array($token) ? $token[1] : $token);
        }

        return null;
    }

    private function blade(string $bytes): void
    {
        // Read in source order so PHP strings inside a recognized region cannot open Blade regions.
        $pattern = '/<!--|\{\{--|(?<!@)@verbatim\b|<\?php\b|<\?=|(?<!@)@php\b|@?\{!!|@?\{\{|(?<!@)@[A-Za-z_][A-Za-z0-9_]*\s*\(|<(?:x-|flux:)[A-Za-z0-9_.:-]+\b/';
        preg_match_all($pattern, $bytes, $matches, PREG_OFFSET_CAPTURE);
        $nextRegion = 0;
        $furthestEnd = 0;
        foreach ($matches[0] as [$opening, $offset]) {
            // A component can register several attributes ahead of the current
            // opening. Check gaps exactly, but skip regions that all ended.
            while (isset($this->regions[$nextRegion])) {
                $furthestEnd = max($furthestEnd, $this->regions[$nextRegion]['end']);
                $nextRegion++;
            }
            if ($offset < $furthestEnd && $this->covered($offset)) {
                continue;
            }
            if (in_array($opening, ['{{--', '<!--', '@verbatim'], true)) {
                $closing = match ($opening) {
                    '{{--' => '--}}', '<!--' => '-->', default => '@endverbatim'
                };
                $end = strpos($bytes, $closing, $offset + strlen($opening));
                $this->regions[] = ['start' => $offset, 'end' => $end === false ? strlen($bytes) : $end + strlen($closing),
                    'state' => $opening !== '@verbatim' ? 'excluded_comment' : 'excluded_verbatim', 'context' => 'blade_literal_region'];
            } elseif (str_starts_with($opening, '<?')) {
                // Tokenize native PHP to locate its closing tag without matching tags inside strings.
                $end = strlen($bytes);
                $position = $offset;
                foreach (token_get_all(substr($bytes, $offset)) as $token) {
                    $position += strlen(is_array($token) ? $token[1] : $token);
                    if (is_array($token) && $token[0] === T_CLOSE_TAG) {
                        $end = $position;
                        break;
                    }
                }
                $this->registerPhp(substr($bytes, $offset, $end - $offset), $offset, $offset, $end, 'blade_native_php');
            } elseif ($opening === '@php') {
                if (preg_match('/^\s*\(/', substr($bytes, $offset + 4))) {
                    $start = strpos($bytes, '(', $offset + 4) + 1;
                    $end = $this->close($bytes, $start, ')');
                    if ($end !== null) {
                        $this->expression($bytes, $start, $end, 'blade_inline_php');
                    }

                    continue;
                }
                $start = $offset + 4;
                $candidate = strpos($bytes, '@endphp', $start);
                if ($candidate === false) {
                    continue;
                }

                $length = $candidate + 7 - $start;
                $end = $this->phpBlockEnd($bytes, $start, $length);
                if ($end === null && $start + $length < strlen($bytes)) {
                    // A string or comment can contain the first marker. Restart
                    // at the block opening to preserve the tokenizer's state.
                    $end = $this->phpBlockEnd($bytes, $start);
                }
                if ($end !== null) {
                    $this->registerPhp('<?php '.substr($bytes, $start, $end - $start), $offset - 2, $offset, $end + 7, 'blade_php_block');
                }
            } elseif (str_contains($opening, '{{') || str_contains($opening, '{!!')) {
                $delimiter = str_contains($opening, '{!!') ? '!!}' : '}}';
                $start = $offset + strlen($opening);
                $end = $this->close($bytes, $start, $delimiter);
                if ($end !== null) {
                    if (str_starts_with($opening, '@')) {
                        $this->regions[] = ['start' => $offset, 'end' => $end + strlen($delimiter), 'state' => 'excluded_escaped_blade', 'context' => 'escaped_echo'];
                    } else {
                        $this->expression($bytes, $start, $end, 'blade_echo');
                    }
                }
            } elseif (str_starts_with($opening, '@')) {
                $name = trim(substr($opening, 1), " \t\r\n(");
                $start = $offset + strlen($opening);
                $end = $this->close($bytes, $start, ')');
                if ($end === null) {
                    continue;
                }
                $supported = ['lang', 'js', 'if', 'elseif', 'unless', 'switch', 'case', 'include', 'includeIf', 'includeWhen', 'includeUnless', 'props', 'aware', 'class', 'style', 'section', 'yield', 'checked', 'selected', 'disabled', 'readonly', 'required'];
                if (in_array($name, ['foreach', 'forelse', 'for', 'while'], true)) {
                    $prefix = '<?php '.($name === 'forelse' ? 'foreach' : $name).'(';
                    $this->registerPhp($prefix.substr($bytes, $start, $end - $start).') {}', $start - strlen($prefix), $offset, $end + 1, 'blade_loop_'.$name);
                } elseif (in_array($name, $supported, true)) {
                    $this->expression($bytes, $start, $end, 'blade_directive_'.$name, in_array($name, ['lang', 'js'], true) ? $offset : null);
                } else {
                    $this->regions[] = ['start' => $offset, 'end' => $end + 1, 'state' => 'unresolved', 'context' => 'unsupported_directive_'.$name];
                }
            } else {
                $position = $offset + strlen($opening);
                $boundRegions = [];
                $models = [];
                while (preg_match('/\G\s+/A', $bytes, $space, 0, $position)) {
                    $position += strlen($space[0]);
                    if (substr($bytes, $position, 4) === '{{--') {
                        $end = strpos($bytes, '--}}', $position + 4);
                        if ($end === false) {
                            break;
                        }
                        $position = $end + 4;

                        continue;
                    }
                    if (substr($bytes, $position, 2) === '{{') {
                        $end = $this->close($bytes, $position + 2, '}}');
                        if ($end === null) {
                            break;
                        }
                        $position = $end + 2;

                        continue;
                    }
                    if (preg_match('/\G@[A-Za-z]+\s*\(/A', $bytes, $directive, 0, $position)) {
                        $end = $this->close($bytes, $position + strlen($directive[0]), ')');
                        if ($end === null) {
                            break;
                        }
                        $position = $end + 1;

                        continue;
                    }
                    if (! preg_match('/\G([A-Za-z_:][A-Za-z0-9_.:-]*)(?:\s*=\s*(?:"([^"]*)"|\x27([^\x27]*)\x27|([^\s>]+)))?/A', $bytes, $attribute, PREG_OFFSET_CAPTURE | PREG_UNMATCHED_AS_NULL, $position)) {
                        break;
                    }
                    $position += strlen($attribute[0][0]);
                    $name = $attribute[1][0];
                    $value = $attribute[2][0] !== null ? $attribute[2] : $attribute[3];
                    if (preg_match('/^wire:model(?:\.[A-Za-z0-9_-]+)*$/D', $name)) {
                        $model = $value[0] ?? $attribute[4][0] ?? '';
                        $models[] = preg_match('/^[A-Za-z_][A-Za-z0-9_.-]*$/D', $model) ? $model : null;
                    }
                    if (str_starts_with($name, ':') && ! str_starts_with($name, '::') && $value[0] !== null) {
                        $this->expression($bytes, $value[1], $value[1] + strlen($value[0]), 'blade_bound_attribute');
                        $boundRegions[array_key_last($this->regions)] = $name;
                    }
                }
                foreach ($boundRegions as $region => $name) {
                    $this->regions[$region]['blade_attribute'] = [
                        'name' => $name,
                        'model' => count($models) === 1 ? $models[0] : null,
                    ];
                    $this->regions[$region]['component'] = $opening;
                }
                // Ordinary attributes may still contain Blade echos, handled separately.
            }
        }
    }
}
