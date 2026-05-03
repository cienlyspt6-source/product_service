<?php
// user-service/routes/api.php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — User Service
|--------------------------------------------------------------------------
| Semua route di sini otomatis memiliki prefix /api
| Contoh: GET /api/users, POST /api/users, GET /api/users/{id}
*/

Route::get('/users',       [UserController::class, 'index']);
Route::post('/users',      [UserController::class, 'store']);
Route::get('/users/{id}',  [UserController::class, 'show']);