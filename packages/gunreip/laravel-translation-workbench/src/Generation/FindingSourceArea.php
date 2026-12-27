<?php

namespace Gunreip\TranslationWorkbench\Generation;

use InvalidArgumentException;

final class FindingSourceArea
{
    private const ROOT = 'packages/gunreip/laravel-translation-workbench/';

    // Both queries join the stored source file as s. Never interpolate a client value.
    public static function condition(string $area): string
    {
        $package = "starts_with(s.path, '".self::ROOT."')";
        $examples = "starts_with(s.path, '".self::ROOT."resources/views/pages/tw-graph/samples/')";
        $graph = "s.path ~ '^".self::ROOT."(src/(Support/TwGraph/|Livewire/TwGraph|View/Components/TwGraph)|resources/views/((pages|livewire|components/ui)/tw-graph(/|[.])|livewire/raw-data/timeline-chains/graph-preview/))'";

        return match ($area) {
            'all' => 'TRUE',
            'exclude_examples' => "NOT $examples",
            'app' => "NOT $package",
            'workbench' => "$package AND NOT ($graph)",
            'graph' => "($graph) AND NOT $examples",
            'examples' => $examples,
            default => throw new InvalidArgumentException('Unknown finding source area.'),
        };
    }
}
