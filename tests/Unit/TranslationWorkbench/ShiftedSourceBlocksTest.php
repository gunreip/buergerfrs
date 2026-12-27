<?php

use Gunreip\TranslationWorkbench\Generation\CompleteRescanPlan;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

uses(TestCase::class);
it('rejects repeated shifted blocks when their PHP methods have swapped', function () {
    $directory = storage_path('framework/testing/scan-methods-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $path = substr($directory, strlen(base_path()) + 1).'/Links.php';
        $block = "        toast(\n            __('Heading'),\n            __('Text'),\n        );";
        $original = "<?php\nclass Links {\n    function confirm() {\n$block\n    }\n    function unlink() {\n$block\n    }\n}";
        $lines = explode("\n", $original);
        $planner = new CompleteRescanPlan;
        $old = [];
        foreach ($lines as $index => $line) {
            if (str_contains($line, '__(')) {
                $old[] = ['id' => count($old) + 1, 'path' => $path, 'source_line' => $index + 1,
                    'source_column' => 13, 'raw_expression' => trim($line, ' ,'), 'captured_context' => 'php_file',
                    'capture_hash' => hash('sha256', $original), 'source_window' => $planner::sourceWindow($lines, $index + 1, 13)];
            }
        }
        $history = fn (array $ids) => array_map(fn ($id) => ['root' => $id, 'id' => $id,
            'source_method' => $id <= 2 ? 'confirm' : 'unlink'], $ids);
        $scanner = app(TranslationWorkbenchScanner::class);
        $moves = fn () => $planner->build($scanner, [$path], $old, historicalCaptures: $history)['files'][$path]['moved'];
        $shifted = str_repeat("\n", 12).$original;
        file_put_contents(base_path($path), $shifted);
        expect($moves())->toHaveCount(4);
        file_put_contents(base_path($path), strtr($shifted, ['function confirm' => 'function unlink', 'function unlink' => 'function confirm']));
        expect($moves())->toBe([]);
    } finally {
        File::deleteDirectory($directory);
    }
});

it('checks the rank of an already matched PHP call at its new position', function () {
    $directory = storage_path('framework/testing/scan-rank-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $path = substr($directory, strlen(base_path()) + 1).'/Links.php';
        $first = "function open() {\n__('Before');\n__('Heading');\n__('Other');\n}";
        $block = "toast(\n__('Heading'),\n__('Text'),\n);";
        $rest = "function confirm() {\n$block\n}\nfunction unlink() {\n$block\n}";
        $source = "<?php\nclass Links {\n$first\n$rest\n}";
        $original = "\n\n".$source;
        $lines = explode("\n", $original);
        $old = [];
        foreach ($lines as $index => $line) {
            if (str_starts_with($line, '__(')) {
                $id = count($old) + 1;
                $old[$id] = ['id' => $id, 'path' => $path, 'source_line' => $index + 1,
                    'source_column' => 1, 'raw_expression' => rtrim($line, ',;'), 'captured_context' => 'php_file',
                    'capture_hash' => hash('sha256', $original), 'source_window' => CompleteRescanPlan::sourceWindow($lines, $index + 1, 1)];
            }
        }
        $old[2] += ['previous_id' => 1, 'previous_expression' => $old[1]['raw_expression'],
            'next_id' => 3, 'next_expression' => $old[3]['raw_expression']];
        $scan = fn () => (new CompleteRescanPlan)->build(app(TranslationWorkbenchScanner::class), [$path], $old)['files'][$path];
        file_put_contents(base_path($path), $source);
        $plan = $scan();
        expect($plan['state'])->toBe('ready');
        $moves = array_column($plan['moved'], 'capture', 'predecessor');
        foreach ($old as $id => $finding) {
            expect($moves[$id]['source_line'])->toBe($finding['source_line'] - 2);
        }

        // Moving the independently identified heading to the end contradicts rank order.
        file_put_contents(base_path($path), "<?php\nclass Links {\n$rest\n$first\n}");
        $conflict = $scan();
        expect($conflict['state'])->toBe('review')
            ->and($conflict['preserved'])->toContain(4, 6);
    } finally {
        File::deleteDirectory($directory);
    }
});
