<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

final class TranslationInspectorBlade
{
    // Only instrument component properties that render escaped HTML content.
    private const PROPERTIES = [
        'x-translation-workbench::ui.common.tooltip-label' => ['label', 'text'],
        'x-translation-workbench::ui.common.tooltip-content' => ['heading', 'text'],
        'x-translation-workbench::ui.common.details.item' => ['label', 'tooltip'],
        'flux:callout' => ['heading'],
    ];

    private const ATTRIBUTE = <<<'REGEX'
~ "[^"]*" (*SKIP)(*F) | '[^']*' (*SKIP)(*F)
    | \s+:(?<property>\w+)\s*=\s*"\s*(?<call>(?:__|trans)\(\s*'(?<label>[^'"\\$\r\n{}]+)'\s*\))\s*"
~x
REGEX;

    private const TEXT = <<<'REGEX'
~
    (?: <!-- .*? --> | \{\{-- .*? --\}\} | @verbatim .*? @endverbatim
        | <(?<raw>script|style|textarea|title|option)\b [^>]*> .*? </\k<raw>\s*>
    ) (*SKIP)(*F)
    | (?<tag> <(?<name>/?[a-zA-Z][\w.:-]*) (?: [^<>"']++ | "[^"]*" | '[^']*' )* > )
      (?: \s*
      \{\{ \s* (?<call> (?:__|trans)\(\s* (?<quote>['"])(?<label>[^'"\\$\r\n{}]+)\k<quote>
        (?:\s*,\s*\[ (?: [^\[\]{};]++ | \[ [^\[\]{};]* \] )* \])? \s*\) ) \s* \}\} )?
~isx
REGEX;

    public static function prepare(string $blade, ?string $path = null): string
    {
        // Inline compilations can inherit the previous view's path.
        $file = null;
        if ($path && (str_starts_with($path, resource_path('views/')) || str_starts_with($path, base_path('packages/')))
            && is_file($path) && file_get_contents($path) === $blade) {
            $file = substr($path, strlen(base_path()) + 1);
        }

        return preg_replace_callback(self::TEXT, static function (array $match) use ($blade, $file): string {
            [$tag, $offset] = $match['tag'];
            $properties = self::PROPERTIES[$match['name'][0]] ?? [];
            if ($properties) {
                $tag = preg_replace_callback(self::ATTRIBUTE, static function (array $attr) use ($properties, $blade, $file, $offset): string {
                    if (! in_array($attr['property'][0], $properties, true)) {
                        return $attr[0][0];
                    }

                    return self::wrap($attr, $blade, $file, $offset);
                }, $tag, -1, $count, PREG_OFFSET_CAPTURE) ?? $tag;
            }

            $full = isset($match['call']) ? self::wrap($match, $blade, $file, 0) : $match[0][0];

            return $tag.substr($full, strlen($match['tag'][0]));
        }, $blade, -1, $count, PREG_OFFSET_CAPTURE) ?? $blade;
    }

    private static function wrap(array $match, string $blade, ?string $file, int $base): string
    {
        [$call, $offset] = $match['call'];
        $relative = $offset - $match[0][1];
        $offset += $base;
        $label = $match['label'][0];
        $key = preg_match('/^[\w:-]+(?:\.[\w:-]+)+$/D', $label) ? $label : null;
        $line = 1 + substr_count($blade, "\n", 0, $offset);
        $start = strrpos(substr($blade, 0, $offset), "\n");
        $start = $start === false ? 0 : $start + 1;
        $column = 1 + mb_strlen(substr($blade, $start, $offset - $start));

        // VS Code uses character positions, the scanner counts bytes.
        $byteColumn = 1 + $offset - $start;
        $hash = hash('sha256', $call);
        $wrapped = '\App\Support\TranslationInspectorBlade::text('
            .var_export($key, true).', '.$call.', '.var_export($file, true).", $line, $column, $byteColumn, '$hash')";

        return substr_replace($match[0][0], $wrapped, $relative, strlen($call));
    }

    public static function text(?string $key, mixed $value, ?string $file, int $line, int $column, ?int $byteColumn = null, ?string $hash = null): mixed
    {
        if (! is_string($value) || ! once(fn () => TranslationInspectorSession::active())) {
            return $value;
        }

        $source = '';
        if ($file !== null) {
            $distro = rawurlencode((string) config('translation-workbench.editor.vscode_wsl_distro'));
            $path = str_replace('%2F', '/', rawurlencode(base_path($file)));
            $source = ' data-inspector-source="'.e($file).':'.$line.':'.$column.'"'
                .' data-inspector-column="'.$byteColumn.'" data-inspector-hash="'.$hash.'"'
                .' data-inspector-editor="vscode://vscode-remote/wsl+'.$distro.$path.':'.$line.':'.$column.'"';
        }

        return new HtmlString('<span'.$source.' data-inspector-key="'.e($key ?? '').'">'.e($value).'</span>');
    }
}
