<?php

use Illuminate\Support\Facades\Route;

// A felületet a külön Vue alkalmazás adja (frontend mappa); itt csak az API fut az /api előtag alatt.
Route::get('/', fn () => response()->json([
    'name' => 'Boardly API',
    'status' => 'ok',
]));
