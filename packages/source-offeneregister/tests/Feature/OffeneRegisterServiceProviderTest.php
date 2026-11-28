<?php

use Datio\SourceOffeneregister\OffeneRegister;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class);

test('reads a company through the openregister connection', function () {
    config([
        'database.connections.'.OffeneRegister::CONNECTION.'.database' => openregisterFixture(),
    ]);

    DB::purge(OffeneRegister::CONNECTION);

    $this->assertDatabaseHas('company', [
        'name' => 'Example GmbH',
    ], OffeneRegister::CONNECTION);
});

test('rejects writes to the openregister connection', function () {
    config([
        'database.connections.'.OffeneRegister::CONNECTION.'.database' => openregisterFixture(),
    ]);

    DB::purge(OffeneRegister::CONNECTION);

    expect(fn () => DB::connection(OffeneRegister::CONNECTION)->statement('create table writes (id integer)'))
        ->toThrow(QueryException::class, 'readonly');
});

function openregisterFixture(): string
{
    $database = storage_path('framework/testing/openregister.sqlite');

    if (is_file($database)) {
        unlink($database);
    }

    $directory = dirname($database);

    if (! is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $pdo = new PDO('sqlite:'.$database);
    $pdo->exec('create table company (id integer primary key, name text not null)');
    $pdo->exec("insert into company (name) values ('Example GmbH')");
    $pdo = null;

    return $database;
}
