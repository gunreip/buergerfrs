<?php

use Gunreip\TranslationWorkbench\Livewire\TranslationWorkbenchRawDataNew;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class);

it('matches numeric search by exact line or text and combines it with the finding ID', function () {
    config(['database.default' => 'raw_findings', 'database.connections.raw_findings' => ['driver' => 'sqlite', 'database' => ':memory:']]);
    Schema::create('translation_workbench_findings', function (Blueprint $table) {
        $table->id();
        $table->integer('source_line');
        $table->string('literal_text');
    });
    DB::table('translation_workbench_findings')->insert([
        ['id' => 1, 'source_line' => 42, 'literal_text' => 'Save'],
        ['id' => 2, 'source_line' => 7, 'literal_text' => 'Order 42'],
        ['id' => 3, 'source_line' => 142, 'literal_text' => 'Cancel'],
    ]);

    Livewire::test(TranslationWorkbenchRawDataNew::class)
        ->call('setActiveTable', 'translation_workbench_findings')
        ->set('findingsSearch', '42')
        ->assertViewHas('rows', fn ($rows) => $rows->total() === 2 && $rows->pluck('id')->sort()->values()->all() === [1, 2])
        ->set('findingsId', '1')
        ->assertViewHas('rows', fn ($rows) => $rows->total() === 1 && $rows->first()->id === 1)
        ->call('resetFindingsFilters')
        ->assertViewHas('rows', fn ($rows) => $rows->total() === 3);
});
