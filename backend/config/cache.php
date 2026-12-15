<?php

use Illuminate\Support\Str;

/*
| A gyorsítótár (például a bejelentkezési kísérletek korlátozása) fájlokban tárolódik,
| így az adatbázisban nincs szükség külön gyorsítótár-táblára.
*/

return [

    'default' => env('CACHE_STORE', 'file'),

    'stores' => [

        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

    ],

    'prefix' => env('CACHE_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-cache-'),

];
