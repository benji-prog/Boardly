<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    /**
     * Minden teszt üres, memóriában futó SQLite adatbázist kap,
     * amelyet ugyanaz a database/boardly.sql fájl hoz létre, mint a valódit.
     */
    protected function setUp(): void
    {
        parent::setUp();

        DB::unprepared(file_get_contents(database_path('boardly.sql')));
    }
}
