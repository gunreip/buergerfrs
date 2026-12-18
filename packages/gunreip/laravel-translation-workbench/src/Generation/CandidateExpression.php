<?php

namespace Gunreip\TranslationWorkbench\Generation;

/** Compare captured calls without evaluating PHP or collapsing whitespace inside strings. */
final class CandidateExpression
{
    public static function signature(string $expression, string $literal): string
    {
        $tokens = [];
        foreach (token_get_all('<?php '.$expression) as $token) {
            if (is_array($token) && in_array($token[0], [T_OPEN_TAG, T_WHITESPACE], true)) {
                continue;
            }
            $tokens[] = is_array($token) ? [$token[0], $token[1]] : $token;
        }

        // A rewritten key and its original literal share the verified source text.
        // Leave every subsequent argument (including named locales) untouched.
        $open = array_search('(', $tokens, true);
        if ($open !== false && ($tokens[$open + 1][0] ?? null) === T_CONSTANT_ENCAPSED_STRING
            && in_array($tokens[$open + 2] ?? null, [',', ')'], true)) {
            $tokens[$open + 1] = [T_CONSTANT_ENCAPSED_STRING, $literal];
        }
        if (array_slice($tokens, -2) === [',', ')']) {
            array_splice($tokens, -2, 1);
        }

        return hash('sha256', serialize([$literal, $tokens]));
    }
}
