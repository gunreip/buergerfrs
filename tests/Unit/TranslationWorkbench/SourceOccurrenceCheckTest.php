<?php

use Gunreip\TranslationWorkbench\Generation\GenerationEditor;
use Gunreip\TranslationWorkbench\Generation\SourceOccurrenceCheck;
use Tests\TestCase;

uses(TestCase::class);

it('distinguishes position evidence without assigning a successor', function () {
    $check = new SourceOccurrenceCheck;
    $finding = ['raw_expression' => "__('Reason')", 'source_line' => 1, 'source_column' => 1];
    expect($check->compare($finding, "__('Reason')\n__('Reason')")['state'])->toBe('position_confirmed');
    $moved = $check->compare($finding, "prefix\n  __('Reason')");
    expect($moved['state'])->toBe('possible_move')
        ->and($moved['positions'])->toBe([['line' => 2, 'column' => 3]]);
    expect($check->compare($finding, "prefix\n__('Reason')\n__('Reason')")['state'])->toBe('ambiguous_matches')
        ->and($check->compare($finding, "__('Other')")['state'])->toBe('expression_missing');
    // Even a sole match inside a comment is only a candidate, never confirmed as a move.
    expect($check->compare($finding, "// __('Reason')")['state'])->toBe('possible_move');
});

it('handles CRLF byte positions and missing expressions', function () {
    $check = new SourceOccurrenceCheck;
    expect($check->compare(['raw_expression' => 'abc', 'source_line' => 2, 'source_column' => 3], "x\r\n  abc")['state'])->toBe('position_confirmed')
        ->and($check->compare(['raw_expression' => '', 'source_line' => 0, 'source_column' => 0], 'abc')['state'])->toBe('expression_missing');
});

it('finds moved calls when formatting splits their replacement arguments across lines', function () {
    $root = sys_get_temp_dir().'/source-format-'.bin2hex(random_bytes(6));
    mkdir($root);
    $path = 'example.blade.php';
    $original = <<<'PHP'
        __('ui.findings.open', ['key' => $entry['key']])
        PHP;
    $reformatted = str_replace(', [', ",\n    [", $original);
    file_put_contents($root.'/'.$path, "\n<x-example :aria-label=\"$reformatted\" />\n"
        ."<x-example :aria-label=\"$reformatted\" />\n"
        ."{{-- <x-example :aria-label=\"$reformatted\" /> --}}\n");
    try {
        $finding = [
            'path' => $path, 'source_line' => 1, 'source_column' => 23,
            'raw_expression' => $original, 'raw_source_code_literal' => 'ui.findings.open', 'raw_literal' => null,
        ];
        $comparison = (new SourceOccurrenceCheck)->inspect($finding, $root, includeChangedCalls: true);

        expect($comparison['state'])->toBe('changed_matches')
            ->and(array_column($comparison['positions'], 'line'))->toBe([2, 4])
            ->and(array_column($comparison['positions'], 'column'))->toBe([25, 25])
            ->and(array_column($comparison['positions'], 'change'))->toBe(['reformatted', 'reformatted'])
            ->and(array_column($comparison['positions'], 'expression'))->toBe([$reformatted, $reformatted]);
    } finally {
        unlink($root.'/'.$path);
        rmdir($root);
    }
});

it('checks a source replacement group including shared files and unavailable sources without writes', function () {
    $root = sys_get_temp_dir().'/source-group-'.bin2hex(random_bytes(6));
    mkdir($root);
    $bytes = "first\nsecond";
    file_put_contents($root.'/example.php', $bytes);
    try {
        $base = ['path' => 'example.php', 'source_line' => 1, 'source_column' => 1];
        $results = (new SourceOccurrenceCheck)->inspectGroup([
            [...$base, 'id' => 1, 'raw_expression' => 'first'],
            [...$base, 'id' => 2, 'raw_expression' => 'second'],
            [...$base, 'id' => 3, 'raw_expression' => 'missing'],
            [...$base, 'id' => 4, 'path' => 'absent.php', 'raw_expression' => 'first'],
        ], $root);
        $comparison = (new SourceOccurrenceCheck)->inspect([...$base, 'raw_expression' => 'second'], $root);
        expect($comparison['contexts'][1]['lines'][1]['match'])->toBe('second')
            ->and($comparison['contexts'][1]['lines'][1]['focus'])->toBeTrue();
        expect(array_column($results, 'state'))->toBe([
            'position_confirmed', 'possible_move', 'expression_missing', 'source_unavailable',
        ])->and(file_get_contents($root.'/example.php'))->toBe($bytes);
    } finally {
        unlink($root.'/example.php');
        rmdir($root);
    }
});

it('reuses verified source evidence only while the matching file bytes remain current', function () {
    $root = sys_get_temp_dir().'/source-evidence-'.bin2hex(random_bytes(6));
    mkdir($root);
    $file = $root.'/example.php';
    $expression = "__('ui.test.example')";
    $bytes = '<?php '.$expression.';';
    file_put_contents($file, $bytes);
    $editor = new GenerationEditor(new PDO('sqlite::memory:'), $root);
    $verify = new ReflectionMethod(GenerationEditor::class, 'verifiedAssignedOccurrences');
    $row = ['id' => 1, 'key_id' => 2, 'link_id' => 3, 'status' => 'active', 'namespace' => '',
        'path' => 'example.php', 'source_line' => 1, 'source_column' => 7, 'raw_expression' => $expression,
        'raw_source_code_literal' => 'ui.test.example', 'full_name' => 'ui.test.example'];

    try {
        $expected = [['id' => 1, 'path' => 'example.php', 'hash' => hash('sha256', $bytes)]];
        expect($verify->invoke($editor, [$row]))->toBe($expected)
            ->and($verify->invoke($editor, [$row]))->toBe($expected);
        file_put_contents($file, str_replace('example', 'another', $bytes));
        expect($verify->invoke($editor, [$row]))->toBe([]);
        file_put_contents($file, $bytes);
        $row['source_column']++;
        expect($verify->invoke($editor, [$row]))->toBe([]);
    } finally {
        unlink($file);
        rmdir($root);
    }
});
