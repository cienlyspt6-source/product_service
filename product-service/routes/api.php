<?php
// product-service/routes/api.php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Product Service
|--------------------------------------------------------------------------
*/

Route::get('/products',       [ProductController::class, 'index']);
Route::post('/products',      [ProductController::class, 'store']);
Route::get('/products/{id}',  [ProductController::class, 'show']);