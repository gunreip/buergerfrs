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
      \{\{ \s* (?<call> (?:__|trans)\(\s* (?<quote>['"])(?<key>[\w:-]+(?:\.[\w:-]+)+)\k<quote>
        (?:\s*,\s*\[ (?: [^\[\]{};]++ | \[ [^\[\]{};]* \] )* \])? \s*\) ) \s* \}\}
~isx
REGEX;

    public static function prepare(string $blade): string
    {
        return preg_replace_callback(self::TEXT, static function (array $match): string {
            return $match['tag'].$match['space']."{{ \\App\\Support\\TranslationInspectorBlade::text('".$match['key']."', ".$match['call'].') }}';
        }, $blade) ?? $blade;
    }

    public static function text(string $key, mixed $value): mixed
    {
        if (! is_string($value) || ! once(fn () => TranslationInspectorSession::active())) {
            return $value;
        }

        return new HtmlString('<span data-inspector-key="'.e($key).'">'.e($value).'</span>');
    }
}
