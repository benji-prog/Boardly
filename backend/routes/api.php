<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StatusController;
use Illuminate\Support\Facades\Route;

/*
| Boardly REST API – minden útvonal a /api előtag alatt érhető el, JSON formátumban.
| A bejelentkezést a Laravel munkamenete (süti) tartja meg; a módosító kéréseket
| CSRF-token védi (XSRF-TOKEN süti → X-XSRF-TOKEN fejléc).
*/

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// A bejelentkezett felhasználó, vagy null: a kliens indításkor ezzel ellenőrzi a munkamenetet.
Route::get('/session', [AuthController::class, 'session']);

Route::middleware(['auth', 'auth.session', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::patch('/me', [AuthController::class, 'update']);
    Route::put('/me/password', [AuthController::class, 'password']);
});
