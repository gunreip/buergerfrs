<?php

namespace Gunreip\TranslationWorkbench\Generation;

use RuntimeException;

final class NestedSourceReplacement extends RuntimeException
{
    public function __construct(
        public readonly int $outerFinding,
        public readonly int $innerFinding,
        public readonly int $outerLine,
        public readonly int $outerColumn,
    ) {
        parent::__construct('Another stored call overlaps the edited argument: finding #'.$outerFinding.'.');
    }

    public function details(): array
    {
        return [
            'outer_finding' => $this->outerFinding,
            'inner_finding' => $this->innerFinding,
            'outer_line' => $this->outerLine,
            'outer_column' => $this->outerColumn,
        ];
    }
}
