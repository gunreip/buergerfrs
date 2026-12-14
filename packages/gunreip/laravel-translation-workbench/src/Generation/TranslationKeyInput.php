<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Gunreip\TranslationWorkbench\Scanner\SuggestedKeyFactory;
use Illuminate\Support\Str;

/** Rules for newly authored keys; existing captured keys are not rewritten. */
final class TranslationKeyInput
{
    private const PREFIX_SEGMENT = '[a-z0-9_-]+';

    public const PATTERN = '/^(?:'.self::PREFIX_SEGMENT.'\.){2,}[a-zA-Z0-9_-]+$/D';

    public static function canAppendSegment(string $draft): bool
    {
        return preg_match('/^'.self::PREFIX_SEGMENT.'(?:\.'.self::PREFIX_SEGMENT.')+\.?$/D', trim($draft)) === 1;
    }

    public static function suggestedLeaf(array $finding): string
    {
        $segment = Str::afterLast(trim($finding['suggested_key'] ?? ''), '.');
        if ($segment === '') {
            return '';
        }

        $hashSuffix = '/_(?:[0-9a-f]{10}|[0-9a-f]{12})$/iD';
        $ordinalSuffix = '/_(?:[2-9]|[1-9][0-9]+)$/D';
        if (preg_match($hashSuffix, $segment) || preg_match($ordinalSuffix, $segment)) {
            $factory = new SuggestedKeyFactory;
            $path = $finding['path'];
            $literal = $finding['raw_literal'] ?? $finding['suggested_literal'] ?? null;
            $base = match (true) {
                $literal !== null => $factory->forLiteral($literal, $path),
                isset($finding['raw_source_code_literal']) => $factory->forExistingKeyAtSource($finding['raw_source_code_literal'], $path),
                default => $factory->forDynamicExpressionAtSource($finding['raw_expression'] ?? '', $path),
            };
            $baseLeaf = Str::afterLast($base->key, '.');
            if ($segment !== $baseLeaf) {
                $segment = preg_replace($ordinalSuffix, '', $segment);
            }
            if ($segment === $baseLeaf && $base->copyableLeaf !== $baseLeaf) {
                $segment = $base->copyableLeaf;
            } elseif ($literal === null || $segment !== $baseLeaf) {
                $segment = preg_replace($hashSuffix, '', $segment);
            }
        }

        return $segment;
    }
}
