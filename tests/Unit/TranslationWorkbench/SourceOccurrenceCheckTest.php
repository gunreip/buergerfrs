<?php

use Gunreip\TranslationWorkbench\Generation\SourceOccurrenceCheck;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementGroups;
use Gunreip\TranslationWorkbench\Generation\SourceReplacementPreview;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Cache\Repository;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Filesystem\Filesystem;
use Pdo\Sqlite;
use Tests\TestCase;

uses(TestCase::class);

function sourceEvidenceDatabase(): PDO
{
    $db = Sqlite::connect('sqlite::memory:');
    $db->createFunction('current_database', fn () => 'test');
    $db->createFunction('current_schema', fn () => 'workbench');
    $db->exec("CREATE TABLE workbench_generation AS SELECT 'first' AS generation, 10 AS version");

    return $db;
}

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
    $groups = new SourceReplacementGroups(sourceEvidenceDatabase(), $root);
    $row = ['id' => 1, 'key_id' => 2, 'link_id' => 3, 'status' => 'active', 'namespace' => '',
        'path' => 'example.php', 'source_line' => 1, 'source_column' => 7, 'raw_expression' => $expression,
        'raw_source_code_literal' => 'ui.test.example', 'full_name' => 'ui.test.example'];

    try {
        $expected = [['id' => 1, 'path' => 'example.php', 'hash' => hash('sha256', $bytes)]];
        expect($groups->verifiedAssignedOccurrences([$row]))->toBe($expected)
            ->and($groups->verifiedAssignedOccurrences([$row]))->toBe($expected);
        file_put_contents($file, str_replace('example', 'another', $bytes));
        expect($groups->verifiedAssignedOccurrences([$row]))->toBe([]);
        file_put_contents($file, $bytes);
        $row['source_column']++;
        expect($groups->verifiedAssignedOccurrences([$row]))->toBe([]);
    } finally {
        unlink($file);
        rmdir($root);
    }
});

it('rechecks expiring groups using the current assignment and preserves fresh entries', function () {
    $root = sys_get_temp_dir().'/source-renewal-'.bin2hex(random_bytes(6));
    $pdo = sourceEvidenceDatabase();
    $pdo->exec('CREATE TABLE evidence (key TEXT PRIMARY KEY, value TEXT, expiration INTEGER)');
    config(['cache.default' => 'renewal', 'cache.stores.renewal.table' => 'evidence']);
    $original = app('cache');
    $groups = new SourceReplacementGroups($pdo, $root);
    $call = "__('ui.test.example')";
    $file = ['key_id' => 2, 'link_id' => 3, 'status' => 'active', 'namespace' => '',
        'source_line' => 1, 'source_column' => 7, 'raw_expression' => $call,
        'raw_source_code_literal' => 'ui.test.example', 'full_name' => 'ui.test.example'];
    mkdir($root);
    try {
        app()->instance('cache', new Repository(new DatabaseStore(new SQLiteConnection($pdo), 'evidence', 'test_%_')));
        $rows = [];
        foreach ([1, 2, 3] as $id) {
            $path = "example-$id.php";
            file_put_contents($root.'/'.$path, '<?php '.$call.';');
            $rows[] = compact('id', 'path') + $file;
        }
        $expected = $groups->verifiedAssignedOccurrences($rows);
        $due = time() + 1800;
        $fresh = time() + 7200;
        $pdo->exec("UPDATE evidence SET expiration=$fresh");
        $pdo->exec("UPDATE evidence SET expiration=$due, value='a:0:{}' WHERE rowid IN (1, 2)");
        $rows[1]['link_id']++;
        expect($groups->verifiedAssignedOccurrences($rows, renew: true))->toBe($expected)
            ->and($pdo->query("SELECT count(*) FROM evidence WHERE expiration=$fresh")->fetchColumn())->toBe(1)
            ->and($pdo->query("SELECT count(*) FROM evidence WHERE expiration=$due")->fetchColumn())->toBe(1)
            ->and($pdo->query("SELECT count(*) FROM evidence WHERE expiration>$fresh")->fetchColumn())->toBe(2);
    } finally {
        app()->instance('cache', $original);
        (new Filesystem)->deleteDirectory($root);
    }
});

it('checks grouped calls at byte positions and discards a file changed between calls', function (string $path) {
    $root = sys_get_temp_dir().'/source-group-'.bin2hex(random_bytes(6));
    mkdir($root);
    $file = $root.'/'.$path;
    $call = "__('ui.test.example')";
    $blade = str_ends_with($path, '.blade.php');
    $prefix = $blade ? 'Ä {{ ' : '/* Ä */ ';
    $line = $prefix.$call.($blade ? ' }}' : ';');
    $bytes = ($blade ? '<p>' : '<?php')."\r\n".$line."\r\n".$line;
    $hash = hash('sha256', $bytes);
    $first = ['id' => 1, 'key_id' => 2, 'link_id' => 3, 'status' => 'active', 'namespace' => '',
        'path' => $path, 'source_line' => 2, 'source_column' => strlen($prefix) + 1, 'raw_expression' => $call,
        'raw_source_code_literal' => 'ui.test.example', 'full_name' => 'ui.test.example'];
    $second = ['id' => 2, 'source_line' => 3] + $first;
    $expected = [['id' => 1, 'path' => $path, 'hash' => $hash], ['id' => 2, 'path' => $path, 'hash' => $hash]];
    $preview = new SourceReplacementPreview;
    $groups = new SourceReplacementGroups(sourceEvidenceDatabase(), $root);

    try {
        file_put_contents($file, $bytes);
        expect($groups->verifiedAssignedOccurrences([$second, $first]))->toBe($expected)
            ->and($groups->verifiedAssignedOccurrences([$first, $second]))->toBe($expected)
            ->and($groups->verifiedAssignedOccurrences([['source_column' => 1] + $first, $second]))->toBe([$expected[1]])
            ->and($groups->verifiedAssignedOccurrences([['status' => 'archived'] + $first, $second]))->toBe([$expected[1]]);

        foreach (['edit', 'append', 'remove'] as $change) {
            $rows = (function () use ($first, $second, $file, $change, $bytes) {
                yield $first;
                match ($change) {
                    'edit' => file_put_contents($file, str_replace('example', 'another', $bytes)),
                    'append' => file_put_contents($file, "\n", FILE_APPEND),
                    'remove' => unlink($file),
                };
                yield $second;
            })();
            expect($preview->verifiedFileOccurrences($root, $path, $hash, $rows))->toBe([]);
            file_put_contents($file, $bytes);
            expect($preview->verifiedFileOccurrences($root, $path, $hash, [$first, $second]))->toBe($expected);
        }

        file_put_contents($file, $bytes."\n");
        expect($preview->verifiedFileOccurrences($root, $path, $hash, [$first, $second]))->toBe([])
            ->and(array_column($groups->verifiedAssignedOccurrences([$first, $second]), 'hash'))
            ->toBe(array_fill(0, 2, hash('sha256', $bytes."\n")));
    } finally {
        (new Filesystem)->deleteDirectory($root);
    }
})->with(['example.php', 'example.blade.php']);

it('batches only database reads and rechecks just missing or changed file groups', function (bool $database) {
    $root = sys_get_temp_dir().'/source-batches-'.bin2hex(random_bytes(6));
    $pdo = sourceEvidenceDatabase();
    $pdo->exec('CREATE TABLE cache (key TEXT PRIMARY KEY, value TEXT, expiration INTEGER)');
    $store = $database ? new DatabaseStore(new SQLiteConnection($pdo), 'cache') : new ArrayStore;
    $cache = new class($store) extends Repository
    {
        public array $reads = [];

        public function many(array $keys)
        {
            $values = parent::many($keys);
            $this->reads[] = [count($keys), count(array_filter($values, 'is_array'))];

            return $values;
        }
    };
    $original = app('cache');
    $groups = new SourceReplacementGroups($pdo, $root);
    $bytes = "<?php __('ui.test.example');";
    $rows = [];
    $expected = [];
    mkdir($root);
    try {
        app()->instance('cache', $cache);
        foreach (range(1, 129) as $id) {
            $path = "example-$id.php";
            file_put_contents($root.'/'.$path, $bytes);
            $rows[] = ['id' => $id, 'key_id' => 2, 'link_id' => $id, 'status' => 'active', 'namespace' => '',
                'path' => $path, 'source_line' => 1, 'source_column' => 7, 'raw_expression' => "__('ui.test.example')",
                'raw_source_code_literal' => 'ui.test.example', 'full_name' => 'ui.test.example'];
            $expected[] = ['id' => $id, 'path' => $path, 'hash' => hash('sha256', $bytes)];
        }

        expect($groups->verifiedAssignedOccurrences(array_slice($rows, 0, 64)))->toBe(array_slice($expected, 0, 64))
            ->and($cache->reads)->toBe([[64, 0]]);
        $cache->reads = [];
        expect($groups->verifiedAssignedOccurrences($rows))->toBe($expected)
            ->and($cache->reads)->toBe($database ? [[64, 64], [64, 0], [1, 0]] : [[129, 64]]);

        $cache->reads = [];
        file_put_contents($root.'/example-65.php', "<?php __('ui.test.changed');");
        unset($expected[64]);
        expect($groups->verifiedAssignedOccurrences($rows))->toBe(array_values($expected))
            ->and($cache->reads)->toBe($database ? [[64, 64], [64, 63], [1, 1]] : [[129, 128]]);

        $cache->reads = [];
        $pdo->exec("UPDATE workbench_generation SET generation='second'");
        $row = $rows[0];
        $groups->verifiedAssignedOccurrences([$row]);
        $groups->verifiedAssignedOccurrences([$row]);
        $groups->verifiedAssignedOccurrences([['link_id' => 999] + $row]);
        $pdo->exec('UPDATE workbench_generation SET version=11');
        $groups->verifiedAssignedOccurrences([$row]);
        expect($cache->reads)->toBe([[1, 0], [1, 1], [1, 0], [1, 0]]);

        $cache->reads = [];
        $pdo->exec('DELETE FROM workbench_generation');
        expect($groups->verifiedAssignedOccurrences([$row]))->toBe([$expected[0]])
            ->and($cache->reads)->toBe([]);
    } finally {
        app()->instance('cache', $original);
        (new Filesystem)->deleteDirectory($root);
    }
})->with(['database' => true, 'array' => false]);
