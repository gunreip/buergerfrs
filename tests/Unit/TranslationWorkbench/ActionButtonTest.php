<?php

use Dom\HTMLDocument;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Js;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

uses(TestCase::class);

it('renders one labelled action with a vertical separator and forwards button attributes', function () {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.common.action-button
            icon="package-open"
            color="sky"
            wire:click="open(11, true)"
            class="edit-trigger"
            disabled-when="expired"
        >Edit finding</x-translation-workbench::ui.common.action-button>
        BLADE);

    expect(substr_count($html, '<button'))->toBe(1)
        ->and(substr_count($html, 'wire:click="open(11, true)"'))->toBe(1)
        ->and($html)->toContain('edit-trigger', 'x-bind:disabled="expired"', 'x-bind:tabindex="(expired) ? 0 : null"', 'data-flux-icon', 'data-orientation="vertical"', 'Edit finding');
});

it('supports a disabled action without an Alpine condition', function () {
    $html = Blade::render('<x-translation-workbench::ui.common.action-button icon="history" disabled>History</x-translation-workbench::ui.common.action-button>');

    expect($html)->toMatch('/<button\b[^>]*\sdisabled(?:=|\s|>)/')
        ->toContain('role="group"', 'aria-label="History"', 'tabindex="0"')
        ->not->toContain('x-bind:disabled');
});

it('renders a single translation editor action per active finding', function (string $tab) {
    $task = [
        'key_id' => 8, 'namespace' => '', 'full_name' => 'ui.button.save', 'finding_id' => 11,
        'findings_count' => 1, 'locales' => [], 'locale' => 'de', 'run' => 'run-1', 'revision' => 5,
        'current_name' => 'ui.button.save', 'current_namespace' => '', 'current_revision_id' => 5,
        'value' => 'Speichern', 'occurred_at' => now(),
    ];
    $rows = [$task];
    if ($tab === 'published') {
        $rows[] = ['finding_id' => null, 'run' => 'run-2', 'key_id' => 9] + $task;
    }

    $prefix = $tab === 'published' ? 'published' : 'translation';
    $html = view("translation-workbench::livewire.translation-workbench.tabs.{$tab}.table", [
        $prefix.'Tasks' => new LengthAwarePaginator($rows, count($rows), 25),
        $prefix.'Sort' => 'key', $prefix.'Direction' => 'asc', $prefix.'Search' => '',
        'textSearchOptions' => [], 'translationFlagCountries' => ['de' => 'DE'],
    ])->render();

    expect(substr_count($html, 'wire:click="open(11)"'))->toBe(1)
        ->and($html)->not->toContain('wire:click="open()"');

    if ($tab === 'published') {
        expect($html)->toContain(__('No active finding'))
            ->and(substr_count($html, 'wire:click="openPublication(\'run-1\')"'))->toBe(1)
            ->and(substr_count($html, 'wire:click="openPublication(\'run-2\')"'))->toBe(1);
    }
})->with(['published', 'translations']);

it('renders one compact open button for each overview run', function (string $view, string $items, string $action) {
    $run = [
        'id' => 'run-42', 'actor' => 7, 'state' => 'complete', 'reason' => 'Test', 'error' => null,
        'kind' => 'source_replacement_batch_prepared', 'path' => 'example.php', 'completed_at' => now(),
        'confirmed' => 1, 'created' => 0, 'moved' => 0, 'removed' => 0, 'review_files' => 1, 'usage_decisions' => 12345,
    ];
    $html = view("translation-workbench::livewire.translation-workbench.overview.{$view}", [
        $items => $view === 'scan-results' ? [$run, ['id' => 'run-43', 'usage_decisions' => 0] + $run] : [$run],
    ])->render();

    expect(substr_count($html, "wire:click=\"{$action}('run-42')\""))->toBe(1);
    if ($view === 'scan-results') {
        expect($html)->toContain("openScan('run-42', 'review_files')");
        $dom = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $buttons = $dom->querySelectorAll('button[wire\\:click*="usage_decisions"]');
        expect($buttons->length)->toBe(1)
            ->and($buttons->item(0)->getAttribute('wire:click'))->toBe("openScan('run-42', 'usage_decisions')")
            ->and($buttons->item(0)->getAttribute('aria-label'))->toBe(__('Open considered usage decisions'))
            ->and(trim($buttons->item(0)->textContent))->toBe('12,345');

        $empty = $dom->querySelector('tbody tr:last-child td:nth-last-child(2)');
        expect(trim($empty->textContent))->toBe('0')
            ->and($empty->querySelector('button'))->toBeNull();
    }
})->with([
    ['publication-runs', 'publications', 'openPublication'],
    ['scan-results', 'scanRuns', 'openScan'],
    ['source-runs', 'sourceRuns', 'openSourceRun'],
]);

it('opens each file in a source batch by its own run ID', function () {
    $file = ['path' => 'example.php', 'state' => 'complete', 'file_state' => 'original', 'impacts' => []];
    $html = view('translation-workbench::livewire.translation-workbench.shared.source-batch-run', ['sourceRun' => [
        'actor' => 7, 'reason' => 'Test', 'state' => 'complete', 'preview' => ['key_id' => 8, 'items' => []],
        'files' => [['run' => 'file-1'] + $file, ['run' => 'file-2', 'path' => 'other.php'] + $file],
    ]])->render();

    foreach (['file-1', 'file-2'] as $run) {
        expect(substr_count($html, "wire:click=\"openSourceRun('{$run}')\""))->toBe(1);
    }
});

it('links each occupant to its own finding at the displayed source coordinate', function () {
    $html = view('translation-workbench::livewire.translation-workbench.shared.source-position-inspect', [
        'coordinate' => '8:15', 'occupants' => [['id' => 21], ['id' => 22]],
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('button');
    expect($buttons->length)->toBe(2);
    foreach ([21, 22] as $index => $id) {
        $button = $buttons->item($index);
        expect($button->getAttribute('wire:click'))->toBe("inspectSourcePositionOccupant($id)")
            ->and(trim($button->textContent))->toBe("Inspect finding #$id at 8:15");
    }
});

it('offers one inspection per occupant and selection only for the free position', function () {
    $html = view('translation-workbench::livewire.translation-workbench.scan.position-group', [
        'finding' => ['id' => 11, 'path' => 'example.php'],
        'positionGroup' => ['stored' => [], 'current' => [
            '8:15' => ['line' => 8, 'column' => 15, 'occupants' => [21, 22], 'confirmed' => [21]],
            '12:19' => ['line' => 12, 'column' => 19, 'occupants' => [], 'confirmed' => []],
        ]],
        'sourceComparison' => ['decision' => ['can_move' => true]],
        'plannedMoves' => [], 'sourcePositionChoice' => '', 'windowChecks' => [],
    ])->render();

    expect(substr_count($html, 'wire:click="inspectSourcePositionOccupant(21)"'))->toBe(1)
        ->and(substr_count($html, 'wire:click="inspectSourcePositionOccupant(22)"'))->toBe(1)
        ->and(substr_count($html, 'wire:click="selectSourcePosition(12, 19)"'))->toBe(1)
        ->and($html)->not->toContain('selectSourcePosition(8, 15)');
});

it('renders each scan result action once for its category and target', function (string $category) {
    view()->share('errors', new ViewErrorBag);
    $path = "views/O'Brien & \"test\".blade.php";
    $row = ['path' => $path, 'source_line' => 12, 'id' => null, 'predecessor' => null];
    $rows = match ($category) {
        'usage_decisions' => [['decision_event_id' => 42, 'usage_decision' => 'database_value'] + $row],
        'review_files' => [
            ['preserved_count' => 1, 'issues' => []] + $row,
            ['preserved_count' => 0, 'issues' => [], 'path' => 'other.php'] + $row,
        ],
        'moved' => [['id' => 87, 'predecessor' => 51] + $row],
    };
    $html = view('translation-workbench::livewire.translation-workbench.scan.results-table', [
        'scanCategory' => $category, 'scanCategoryTotal' => count($rows),
        'scanRows' => new LengthAwarePaginator($rows, count($rows), 25),
    ])->render();

    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $actions = [];
    foreach ($document->querySelectorAll('tbody button[wire\\:click]') as $button) {
        $actions[] = $button->getAttribute('wire:click');
    }
    $argument = Js::from($path);
    expect($actions)->toBe(match ($category) {
        'usage_decisions' => ['openConsideredScanUsage(42)'],
        'review_files' => ["openScanCaptures({$argument})", "openPreservedFindings({$argument})", "openScanCaptures('other.php')"],
        'moved' => ['open(51)', 'open(87)'],
    });
})->with(['usage_decisions', 'review_files', 'moved']);

it('offers one resume action only when the automatic run can continue', function (string $run, bool $pending, array $results, int $count) {
    $html = view('translation-workbench::livewire.translation-workbench.tabs.in-progress.automatic-workflow', [
        'automaticWorkflowRun' => $run,
        'automaticWorkflowSourceScan' => ['pending' => $pending],
        'automaticWorkflowResults' => $results,
        'automaticWorkflowSourceStatuses' => [],
        'automaticWorkflowKeys' => [],
    ])->render();

    expect(substr_count($html, 'aria-haspopup="dialog"'))->toBe($results === [] ? 0 : 1);
    expect(substr_count($html, 'wire:click="resumeAutomaticWorkflow"'))->toBe($count);
})->with([
    'no run' => ['', true, [], 0],
    'pending scan' => ['run-1', true, [], 1],
    'unfinished item' => ['run-1', false, [['error' => null, 'state' => 'pending']], 1],
    'completed item' => ['run-1', false, [['error' => null, 'state' => 'complete']], 0],
    'blocked item' => ['run-1', false, [['error' => 'blocked']], 0],
]);

it('offers one scalar transform action with the formatted selection count', function (int $count) {
    view()->share('errors', new ViewErrorBag);
    $html = view('translation-workbench::livewire.entries.findings.scalar-review', [
        'scalarReviewRows' => [], 'scalarReviewNamespaceOptions' => [],
        'scalarReviewSelectedLangValueIds' => $count ? range(1, $count) : [],
        'scalarReviewSortField' => 'risk', 'scalarReviewSortDirection' => 'asc',
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="openScalarTransformModal"]');
    expect($buttons)->toHaveCount($count ? 1 : 0);
    if ($count) {
        expect(trim($buttons->item(0)->textContent))->toBe(number_format($count));
    }
})->with([0, 1, 1234]);

it('pulses the bulk equalize action only when the selection can be confirmed', function (int $count, bool $ready, bool $existing) {
    $html = view('translation-workbench::livewire.entries.findings.table-work-findings.header', [
        'findingSortField' => 'source', 'findingSortDirection' => 'asc',
        'bulkEqualizeContext' => ['selected_count' => $count, 'can_confirm' => $ready, 'equalize_to_existing_shared_key' => $existing],
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="openBulkEqualizeTranslationKeyModal"]');
    expect($buttons)->toHaveCount($count ? 1 : 0);
    if ($count) {
        $button = $buttons->item(0);
        expect(trim($button->textContent))->toBe((string) $count)
            ->and($button->classList->contains('animate-pulse'))->toBe($ready)
            ->and($html)->toContain($existing ? __('Equalize open candidates to existing shared keys') : __('Equalize selected translation keys'));
    }
})->with([
    'empty' => [0, false, false],
    'pending' => [1, false, false],
    'new shared key' => [12, true, false],
    'existing shared key' => [12, true, true],
]);

it('enables one automatic workflow start button when any selected key is ready', function (array $errors, bool $disabled) {
    view()->share('errors', new ViewErrorBag);
    $selection = [];
    foreach ($errors as $index => $error) {
        $selection[] = ['key' => $index + 1, 'name' => '', 'error' => $error, 'languages' => []];
    }
    $html = view('translation-workbench::livewire.translation-workbench.modals.automatic-workflow', [
        'automaticWorkflowSelection' => $selection,
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="startAutomaticWorkflow"]');
    expect($buttons)->toHaveCount(1);
    $button = $buttons->item(0);
    expect($button->hasAttribute('disabled'))->toBe($disabled)
        ->and($button->parentElement->hasAttribute('tabindex'))->toBeFalse()
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('wire:target'))->toBe('startAutomaticWorkflow')
        ->and(trim($button->textContent))->toBe(__('Start automatic workflow'));
})->with([
    'empty' => [[], true],
    'all blocked' => [['Missing draft', 'Missing revision'], true],
    'partially ready' => [['Missing draft', null], false],
    'all ready' => [[null, null], false],
]);

it('keeps draft submission disabled until Alpine checks the saved revisions', function (int $revision) {
    $html = view('translation-workbench::livewire.translation-workbench.shared.submit-drafts', [
        'selected' => 7,
        'context' => ['sourceRevision' => 4, 'sourceText' => 'Save', 'revision' => ['id' => $revision, 'value' => 'Speichern']],
    ])->render();

    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $button = $document->querySelector('button');

    expect($document->querySelectorAll('button')->length)->toBe(1)
        ->and($button->getAttribute('wire:click'))->toBe('submitForReview')
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->hasAttribute('disabled'))->toBeTrue()
        ->and($button->getAttribute('x-bind:disabled'))->toBe('!canSubmit()')
        ->and($button->parentElement->getAttribute('x-bind:tabindex'))->toBe('(!canSubmit()) ? 0 : null')
        ->and($html)->toContain("submit-drafts-7-4-$revision", 'hasSavedBase: '.($revision ? 'true' : 'false'), 'data-flux-tooltip-content');
})->with([0, 9]);

it('renders one resume action per work item with the appropriate label and finding lock', function (string $step, ?int $finding, ?string $pending, string $label) {
    $row = [
        'key_id' => 8, 'namespace' => '', 'full_name' => 'ui.save', 'finding_id' => $finding,
        'finding_count' => $finding ? 1 : 0, 'step' => $step, 'source_pending' => 0,
        'occurred_at' => now(), 'actor_id' => 7,
    ];
    if ($pending) {
        $row[$pending] = true;
    }

    $html = view('translation-workbench::livewire.translation-workbench.shared.work-table', [
        'tab' => 'in-progress', 'workSearch' => '', 'workRows' => [$row],
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="resumeWork(8)"]');

    expect($buttons->length)->toBe(1)
        ->and(trim($buttons[0]->textContent))->toBe(__($label))
        ->and($buttons[0]->hasAttribute('disabled'))->toBe($finding === null)
        ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($buttons[0]->getAttribute('wire:target'))->toBe('resumeWork')
        ->and($buttons[0]->parentElement->hasAttribute('tabindex'))->toBeFalse();
})->with([
    ['translations', 11, null, 'Continue working'],
    ['complete', 11, null, 'translation-workbench.workflow.workflow_status'],
    ['archived', null, null, 'translation-workbench.workflow.workflow_status'],
    ['complete', 11, 'open_publication', 'Continue working'],
    ['archived', 11, 'open_source', 'Continue working'],
]);

it('offers one new scan action for changed or unconfirmed workflow sources', function (array $statuses, bool $running, bool $visible) {
    $html = view('translation-workbench::livewire.translation-workbench.tabs.in-progress.automatic-workflow', [
        'automaticWorkflowRun' => '',
        'automaticWorkflowResults' => [],
        'automaticWorkflowSourceStatuses' => $statuses,
        'automaticWorkflowFollowUpRunning' => $running,
        'automaticWorkflowKeys' => [],
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="openNewSourceScan"]');

    expect($buttons->length)->toBe((int) $visible);

    if ($visible) {
        expect($buttons[0]->getAttribute('wire:key'))->toBe('automatic-workflow-new-scan')
            ->and($buttons[0]->hasAttribute('disabled'))->toBe($running)
            ->and(trim($buttons[0]->textContent))->toBe(__('translation-workbench.buttons.run_new_scan'));
    }
})->with([
    [[], false, false],
    [['complete'], false, false],
    [['source_changed'], false, true],
    [['awaiting_scan'], true, true],
    [['source_changed', 'awaiting_scan'], false, true],
]);

it('shows one automatic workflow selection button with the selected key count', function (array $keys, string $suffix) {
    $html = view('translation-workbench::livewire.translation-workbench.tabs.in-progress.automatic-workflow', [
        'automaticWorkflowRun' => '',
        'automaticWorkflowResults' => [],
        'automaticWorkflowSourceStatuses' => [],
        'automaticWorkflowKeys' => $keys,
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('button[wire\\:click="prepareAutomaticWorkflow"]');

    expect($buttons->length)->toBe(1)
        ->and($buttons[0]->hasAttribute('disabled'))->toBe($keys === [])
        ->and($buttons[0]->parentElement->hasAttribute('tabindex'))->toBeFalse()
        ->and(preg_replace('/\s+/', ' ', trim($buttons[0]->textContent)))
        ->toBe(__('translation-workbench.selection.check_selection').$suffix);
})->with([
    [[], ''],
    [['8'], ' · 1'],
    [['8', '15', '42'], ' · 3'],
]);

it('renders one publication header action counting distinct selected revisions', function (array $selected, int $count) {
    $html = view('translation-workbench::livewire.translation-workbench.tabs.publication.table', [
        'selectedPublicationRevisions' => $selected,
        'publicationSort' => 'key',
        'publicationDirection' => 'asc',
        'publicationTasks' => new LengthAwarePaginator([], 0, 25),
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)
        ->querySelectorAll('thead button[wire\\:click="openPublicationTask"]');

    expect($buttons->length)->toBe(1)
        ->and($buttons[0]->hasAttribute('disabled'))->toBe($count === 0)
        ->and($buttons[0]->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and(trim($buttons[0]->textContent))->toBe(__('Prepare selected revisions (:count)', ['count' => $count]));
})->with([
    [[], 0],
    [['11'], 1],
    [['11', '12', '11'], 2],
]);

it('keeps individual revision actions available outside a batch selection', function (string $tab, string $action, array $selected, bool $locked) {
    view()->share('errors', new ViewErrorBag);
    $task = ['submission' => 1, 'key_id' => 8, 'namespace' => '', 'full_name' => 'ui.save',
        'locale' => 'de', 'revision' => 19, 'occurred_at' => null, 'actor_id' => 7];
    $html = view("translation-workbench::livewire.translation-workbench.tabs.{$tab}.table", [
        'selected'.ucfirst($tab).'Revisions' => $selected,
        $tab.'Tasks' => new LengthAwarePaginator([$task], 1, 25),
        $tab.'Search' => '', $tab.'Sort' => 'key', $tab.'Direction' => 'asc',
    ])->render();

    $dom = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $header = $dom->querySelectorAll('thead button[wire\\:click="'.$action.'"]');
    $row = $dom->querySelectorAll('tbody button[wire\\:click="'.$action.'(19)"]');

    expect($header)->toHaveCount(1)
        ->and($header[0]->hasAttribute('disabled'))->toBe($selected === [])
        ->and(trim($header[0]->textContent))->toEndWith('('.count(array_unique($selected)).')')
        ->and($row)->toHaveCount(1)
        ->and($row[0]->hasAttribute('disabled'))->toBe($locked)
        ->and($row[0]->parentElement->hasAttribute('tabindex'))->toBe($locked)
        ->and($row[0]->closest('ui-tooltip')->querySelector('[data-flux-tooltip-content]')->textContent)
        ->toContain($locked ? 'Multiple revisions are selected.' : ($tab === 'review' ? 'Review revision' : 'Prepare this saved revision'));
})->with([
    ['review', 'openReviewBatch'],
    ['publication', 'openPublicationTask'],
])->with([
    [[], false],
    [['19'], false],
    [['19', '20'], true],
    [['20', '21'], false],
]);

it('opens each linked candidate with one button including its trailing arrow', function () {
    $html = view('translation-workbench::livewire.translation-workbench.shared.linked-candidates', [
        'asBadge' => false, 'candidateFinding' => 10,
        'summary' => [
            'candidates' => 3, 'linked' => 2, 'key_count' => 2,
            'linked_namespace' => '', 'linked_name' => '',
            'linked_targets' => [['finding' => 11, 'name' => 'ui.first'], ['finding' => 12, 'name' => 'ui.second']],
        ],
    ])->render();

    $buttons = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelectorAll('button');
    expect($buttons)->toHaveCount(2);
    foreach (['ui.first', 'ui.second'] as $index => $key) {
        $button = $buttons[$index];
        expect($button->getAttribute('wire:click'))->toBe('open('.(11 + $index).')')
            ->and($button->textContent)->toContain($key)
            ->and($button->querySelectorAll('[data-orientation="vertical"]'))->toHaveCount(2)
            ->and($button->querySelector('[data-orientation="vertical"] + svg'))->not->toBeNull();
    }
});

it('keeps the workflow action and formatted tooltip together in both layouts', function () {
    $html = Blade::render(<<<'BLADE'
        <x-translation-workbench::ui.common.action-button-workflow
            with-label
            context="key"
            class="workflow-trigger"
            wire:click="openKeyWorkflowStatus(17)"
            wire:loading.attr="disabled"
        />
        BLADE);

    $label = __('translation-workbench.workflow.workflow_status');
    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $button = $document->querySelector('ui-tooltip > button');

    expect($button->getAttribute('wire:click'))->toBe('openKeyWorkflowStatus(17)')
        ->and($button->getAttribute('wire:loading.attr'))->toBe('disabled')
        ->and($button->getAttribute('aria-label'))->toBe($label)
        ->and(trim($button->textContent))->toBe($label)
        ->and($html)->toContain('workflow-trigger', 'data-orientation="vertical"', __('View the workflow status for this translation key.'));

    $html = Blade::render('<x-translation-workbench::ui.common.action-button-workflow disabled />');
    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $button = $document->querySelector('ui-tooltip > span[tabindex="0"] > button[disabled]');

    expect($button->getAttribute('aria-label'))->toBe($label)
        ->and(trim($button->textContent))->toBe('')
        ->and($html)->toContain(__('translation-workbench.workflow.view_the_workflow_status_for_this_finding'))
        ->not->toContain('data-orientation="vertical"');
});

it('shows each saved language revision on one focusable flag without buttons', function () {
    $html = view('translation-workbench::livewire.translation-workbench.tabs.translations.table', [
        'translationTasks' => new LengthAwarePaginator([[
            'key_id' => 17, 'finding_id' => 11, 'namespace' => '', 'full_name' => 'ui.test', 'findings_count' => 1,
            'locales' => [['locale' => 'de', 'revision' => 42], ['locale' => 'en', 'revision' => 73]],
        ]], 1, 25),
        'translationFlagCountries' => ['de' => 'DE', 'en' => 'GB'],
        'translationSort' => 'key', 'translationDirection' => 'desc', 'translationSearch' => '',
    ])->render();

    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    foreach (['de' => 42, 'en' => 73] as $locale => $revision) {
        $tooltip = $document->querySelector('ui-tooltip[wire\\:key="translation-revision-17-'.$locale.'-'.$revision.'"]');
        expect($tooltip->querySelectorAll('[tabindex="0"] [data-flux-flag]')->length)->toBe(1)
            ->and($tooltip->querySelector('button'))->toBeNull()
            ->and($tooltip->querySelector('[data-flux-tooltip-content]')->textContent)->toContain($locale, '#'.$revision);
    }
});

it('keeps the previous finding disabled and opens each successor with one labelled action', function () {
    $html = view('translation-workbench::livewire.translation-workbench.modals.source-run', ['sourceRun' => [
        'state' => 'complete', 'file_state' => 'complete', 'run' => 'test-run', 'reason' => 'Replace literal',
        'preview' => ['path' => 'example.php', 'finding' => 11, 'key_id' => 8, 'key' => 'ui.test', 'before' => 'Test', 'after' => 'ui.test'],
        'result' => ['successors' => [
            ['predecessor' => 11, 'successor' => 21],
            ['predecessor' => 12, 'successor' => 22],
        ]],
    ]])->render();

    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    foreach ([11 => 21, 12 => 22] as $previous => $current) {
        $buttons = $document->querySelectorAll('button[wire\\:click="open('.$current.')"]');
        expect($buttons)->toHaveCount(1);
        $button = $buttons[0];
        $predecessor = $button->previousElementSibling;
        expect(trim($button->textContent))->toBe('#'.$current)
            ->and($button->getAttribute('aria-label'))->toContain('#'.$current)
            ->and($button->querySelector('[data-flux-icon]'))->not->toBeNull()
            ->and(trim($predecessor->textContent))->toBe('#'.$previous)
            ->and($predecessor->hasAttribute('disabled'))->toBeTrue()
            ->and($predecessor->hasAttribute('wire:click'))->toBeFalse();
    }
});
