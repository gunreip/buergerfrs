<?php

use Gunreip\TranslationWorkbench\Generation\CompleteRescanPlan;
use Gunreip\TranslationWorkbench\Scanner\TranslationWorkbenchScanner;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

uses(TestCase::class);

it('compares surviving Blade echoes with every historical window before archiving', function () {
    $directory = storage_path('framework/testing/surviving-windows-'.uniqid());
    File::ensureDirectoryExists($directory);
    try {
        config(['translation-workbench.exclude_paths' => [], 'translation-workbench.exclude_directory_names' => []]);
        $path = substr($directory, strlen(base_path()) + 1).'/badge.blade.php';
        $expression = "__('Shared candidate')";
        $badge = <<<'BLADE'
<flux:badge
    icon-variant="outline"
                    label="{{ __('Shared candidate') }}{{ $count }}"
/>
BLADE;
        $paragraph = "<p>\n    {{ $expression }} · {{ \$count }}\n</p>";
        $original = str_repeat("\n", 9).$badge."\n\n".$paragraph;
        $lines = explode("\n", $original);
        $old = [];
        foreach ([28283 => 12, 28282 => 16] as $id => $line) {
            $column = strpos($lines[$line - 1], $expression) + 1;
            $old[$id] = ['id' => $id, 'path' => $path, 'source_line' => $line, 'source_column' => $column,
                'raw_expression' => $expression, 'captured_context' => 'blade_echo',
                'source_window' => CompleteRescanPlan::sourceWindow($lines, $line, $column)];
        }
        $planner = new CompleteRescanPlan;
        $scanner = app(TranslationWorkbenchScanner::class);
        $scan = fn ($records) => $planner->build($scanner, [$path], $records)['files'][$path];
        file_put_contents(base_path($path), str_repeat("\n", 8).$badge);
        $plan = $scan(array_reverse($old));
        expect($plan['moved'])->toHaveCount(1)
            ->and($plan['moved'][0]['predecessor'])->toBe(28283)
            ->and($plan['moved'][0]['evidence'])->toMatchArray(['method' => 'source_window', 'from' => '12:31', 'to' => '11:31'])
            ->and($plan['removed'])->toBe([28282])
            ->and($plan['position_preview'][28282]['state'])->toBe('surplus')
            ->and($plan['window_checks'])->toMatchArray([28283 => 'unique', 28282 => 'different']);

        $third = $old[28282];
        $third['id'] = 999;
        $third['source_line'] = 24;
        file_put_contents(base_path($path), str_repeat("\n", 8).$badge."\n\n\n\n".$paragraph);
        $partial = $scan([...$old, $third]);
        expect(array_column($partial['moved'], 'predecessor'))->toBe([28283])
            ->and($partial['removed'])->toBe([])
            ->and($partial['preserved'])->toEqualCanonicalizing([999, 28282]);

        file_put_contents(base_path($path), str_repeat("\n", 8).$badge);
        file_put_contents(base_path($path), "\n\n<p>{{ __( 'Shared candidate' ) }}</p>", FILE_APPEND);
        $reformatted = $scan($old);
        expect($reformatted['removed'])->toBe([])
            ->and($reformatted['window_checks'][28282])->toBe('reformatted');

        file_put_contents(base_path($path), str_repeat("\n", 8).$badge);
        foreach ([null, $old[28283]['source_window']] as $window) {
            $old[28282]['source_window'] = $window;
            $blocked = $scan($old);
            expect($blocked['moved'])->toBe([])
                ->and($blocked['removed'])->toBe([])
                ->and($blocked['preserved'])->toHaveCount(2);
        }
    } finally {
        File::deleteDirectory($directory);
    }
});

it('marks the expression separately from the evidence for moving and archiving', function () {
    $expression = "__('Shared candidate')";
    $line = ['number' => 12, 'before' => 'label="{{ ', 'match' => $expression, 'after' => ' }}"', 'focus' => true];
    $record = ['id' => 28283, 'source_line' => 12, 'source_column' => 31, 'key_id' => null, 'confirmed' => false,
        'snippet_finding' => 28283, 'lines' => [$line], 'captured_context' => 'blade_echo'];
    $other = array_replace($record, ['id' => 28282, 'source_line' => 16, 'snippet_finding' => 28282]);
    $current = ['line' => 11, 'column' => 31, 'lines' => [$line], 'confirmed' => [], 'occupants' => [], 'context' => 'blade_echo'];
    $html = view('translation-workbench::livewire.translation-workbench.scan.position-group', [
        'finding' => $record + ['path' => 'badge.blade.php', 'raw_expression' => $expression],
        'positionGroup' => ['stored' => [$record, $other], 'current' => ['11:31' => $current]],
        'windowChecks' => [28283 => 'unique', 28282 => 'different'],
        'windowTargets' => ['11:31' => 28283], 'plannedSurplus' => [28282],
        'moveTargets' => ['11:31' => 28283], 'sourceComparison' => [],
    ])->render();
    expect($html)->toContain('Matching evidence', 'match only at 11:31', 'will archive this finding',
        'bg-cyan-500/20', 'bg-red-500/15', '<mark', 'Move finding #28283 here on save');
});
