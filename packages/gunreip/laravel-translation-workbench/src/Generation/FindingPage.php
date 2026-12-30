<?php

namespace Gunreip\TranslationWorkbench\Generation;

use Illuminate\Pagination\LengthAwarePaginator;

final class FindingPage extends LengthAwarePaginator
{
    /** Null leaves workflow state loading to the caller. An empty array is a complete result. */
    public ?array $workflowStates = null;
}
