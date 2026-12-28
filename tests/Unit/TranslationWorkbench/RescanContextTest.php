<?php

use Gunreip\TranslationWorkbench\Generation\CommittedSourceVersions;
use Gunreip\TranslationWorkbench\Generation\CompleteRescanPlan;
use Gunreip\TranslationWorkbench\Generation\HistoricalRescanContext;
use Gunreip\TranslationWorkbench\Generation\ShiftedSourceBlocks;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->directory = storage_path('framework/testing/context-'.uniqid());
    File::ensureDirectoryExists($this->directory);
    $this->commitSource = function (string $path, string $source) {
        file_put_contents($this->directory.'/'.$path, $source);
        foreach ([['init', '-q'], ['add', $path], ['-c', 'user.name=Test', '-c', 'user.email=test@example.test', 'commit', '-qm', 'Fixture']] as $args) {
            (new Process(['git', ...$args], $this->directory))->mustRun();
        }

        return new CommittedSourceVersions($this->directory, $path);
    };
});

afterEach(function () {
    File::deleteDirectory($this->directory);
});

it('matches a partially confirmed group only when the method retains its tokens and line offsets', function () {
    $expression = "__('Repeated')";
    $original = "<?php\nclass Example {\nfunction save() {\nif (!valid()) {\n$expression;\n$expression;\n$expression;\n}\n}\n}";
    $versions = ($this->commitSource)('Example.php', $original);
    $hash = hash('sha256', $original);
    $old = $rows = [];
    foreach ([5, 6, 7] as $line) {
        $old[$line] = ['id' => $line, 'source_line' => $line === 7 ? 8 : $line, 'source_column' => 1,
            'raw_expression' => $expression, 'capture_hash' => $hash, 'captured_context' => 'php_file'];
        $rows[] = ['source_line' => $line + 1, 'source_column' => 1, 'source_context' => ['context' => 'php_file'],
            'raw_expression' => $expression, 'found_translation_key' => null, 'source_window' => 'new'];
    }
    $pending = [$expression => array_slice($old, 0, 2, true)];
    $check = function ($source, $blocked = []) use ($versions, $old, $pending, $rows, $hash) {
        $history = new HistoricalRescanContext($versions, explode("\n", $source),
            fn ($ids) => array_map(fn ($id) => ['root' => $id, 'id' => $id, 'source_line' => $id, 'capture_hash' => $hash], $ids));

        return (new ShiftedSourceBlocks)->pairs($pending, $old, $rows, $blocked, $source, $history, fn () => true);
    };
    $current = "\n".str_replace('!valid', '! valid', $original);
    expect(array_column($check($current)[$expression], 1))->toBe(['6:1', '7:1'])
        ->and($check(str_replace('valid()', 'different()', $current)))->toBe([])
        ->and($check(str_replace('save()', 'delete()', $current)))->toBe([])
        ->and($check($current, ['7:1' => 'source_usage']))->toBe([]);
});

it('identifies a named tab by its exact historical window and rejects conflicting labels', function () {
    $label = "{{ __('Files') }}";
    $original = "before\n<flux:tab name=\"files\">$label</flux:tab>\nafter";
    $versions = ($this->commitSource)('view.blade.php', $original);
    $column = strpos(explode("\n", $original)[1], '__(') + 1;
    $finding = ['id' => 1, 'raw_expression' => "__('Files')", 'source_column' => $column, 'captured_context' => 'blade_echo',
        'capture_hash' => hash('sha256', "\n".$original), 'source_window' => CompleteRescanPlan::sourceWindow(explode("\n", $original), 2, $column)];
    $tab = "<flux:tab name=\"files\">\n<flux:icon.paperclip />$label\n</flux:tab>";
    $check = function ($source, $blocked = []) use ($versions, $finding) {
        $lines = explode("\n", $source);
        $history = new HistoricalRescanContext($versions, $lines, fn () => []);
        $column = strpos($lines[1], '__(') + 1;
        $rows = ['2:'.$column => ['source_line' => 2, 'source_column' => $column, 'source_context' => ['context' => 'blade_echo']]];

        return $history->tabPair($finding, array_keys($rows), $rows, $blocked);
    };
    expect($check($tab)[0][2]['tab'])->toBe('files')
        ->and($check($tab."\n".$tab))->toBe([])
        ->and($check(str_replace('files', 'other', $tab)))->toBe([])
        ->and($check($tab, [$check($tab)[0][1] => true]))->toBe([]);
});
