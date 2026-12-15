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
