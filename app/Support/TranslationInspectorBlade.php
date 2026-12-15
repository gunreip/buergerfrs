<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

final class TranslationInspectorBlade
{
    // Match direct text after a tag. Skip raw text, comments and attribute values.
    private const TEXT = <<<'REGEX'
~
    (?: <!-- .*? --> | \{\{-- .*? --\}\} | @verbatim .*? @endverbatim
        | <(?<raw>script|style|textarea|title|option)\b [^>]*> .*? </\k<raw>\s*>
    ) (*SKIP)(*F)
    | (?<tag> </?[a-zA-Z][\w.:-]* (?: [^<>"']++ | "[^"]*" | '[^']*' )* > )
      (?<space>\s*)
      \{\{ \s* (?<call> (?:__|trans)\(\s* (?<quote>['"])(?<label>[^'"\\$\r\n{}]+)\k<quote>
        (?:\s*,\s*\[ (?: [^\[\]{};]++ | \[ [^\[\]{};]* \] )* \])? \s*\) ) \s* \}\}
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
            [$call, $offset] = $match['call'];
            $label = $match['label'][0];
            $key = preg_match('/^[\w:-]+(?:\.[\w:-]+)+$/D', $label) ? $label : null;
            $line = 1 + substr_count($blade, "\n", 0, $offset);
            $start = strrpos(substr($blade, 0, $offset), "\n");
            $start = $start === false ? 0 : $start + 1;
            $column = 1 + mb_strlen(substr($blade, $start, $offset - $start));

            return $match['tag'][0].$match['space'][0].'{{ \App\Support\TranslationInspectorBlade::text('
                .var_export($key, true).', '.$call.', '.var_export($file, true).", $line, $column) }}";
        }, $blade, -1, $count, PREG_OFFSET_CAPTURE) ?? $blade;
    }

    public static function text(?string $key, mixed $value, ?string $file, int $line, int $column): mixed
    {
        if (! is_string($value) || ! once(fn () => TranslationInspectorSession::active())) {
            return $value;
        }

        $source = '';
        if ($file !== null) {
            $distro = rawurlencode((string) config('translation-workbench.editor.vscode_wsl_distro'));
            $path = str_replace('%2F', '/', rawurlencode(base_path($file)));
            $source = ' data-inspector-source="'.e($file).':'.$line.':'.$column.'"'
                .' data-inspector-editor="vscode://vscode-remote/wsl+'.$distro.$path.':'.$line.':'.$column.'"';
        }

        return new HtmlString('<span'.$source.' data-inspector-key="'.e($key ?? '').'">'.e($value).'</span>');
    }
}
