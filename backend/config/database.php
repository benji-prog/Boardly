<?php

/*
| A Boardly egyetlen SQLite adatbázisfájlt használ (database/database.sqlite).
| A sémát a database/boardly.sql fájl írja le; létrehozása: php artisan boardly:install
*/

return [

    'default' => env('DB_CONNECTION', 'sqlite'),

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            // Az SQLite csak bekapcsolt PRAGMA foreign_keys mellett ellenőrzi az idegen kulcsokat.
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
            'transaction_mode' => 'DEFERRED',
        ],

    ],

];
