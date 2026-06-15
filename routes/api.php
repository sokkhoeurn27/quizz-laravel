<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseVerifyCsrf;

Route::get('/categories', [App\Http\Controllers\Api\CategoryApiController::class, 'index'])->withoutMiddleware([BaseVerifyCsrf::class]);
Route::get('/categories/{category}', [App\Http\Controllers\Api\CategoryApiController::class, 'show'])->where('category', '[0-9]+')->withoutMiddleware([BaseVerifyCsrf::class]);
Route::post('/categories', [App\Http\Controllers\Api\CategoryApiController::class, 'store'])->withoutMiddleware([BaseVerifyCsrf::class]);
Route::put('/categories/{category}', [App\Http\Controllers\Api\CategoryApiController::class, 'update'])->where('category', '[0-9]+')->withoutMiddleware([BaseVerifyCsrf::class]);
Route::delete('/categories/{category}', [App\Http\Controllers\Api\CategoryApiController::class, 'destroy'])->where('category', '[0-9]+')->withoutMiddleware([BaseVerifyCsrf::class]);

// Convenience GET endpoints for testing via Postman (use query params)
Route::get('/categories/create-via-get', [App\Http\Controllers\Api\CategoryApiController::class, 'storeViaGet'])->withoutMiddleware([BaseVerifyCsrf::class]);
Route::get('/categories/{category}/update-via-get', [App\Http\Controllers\Api\CategoryApiController::class, 'updateViaGet'])->where('category', '[0-9]+')->withoutMiddleware([BaseVerifyCsrf::class]);
Route::get('/categories/{category}/delete-via-get', [App\Http\Controllers\Api\CategoryApiController::class, 'destroyViaGet'])->where('category', '[0-9]+')->withoutMiddleware([BaseVerifyCsrf::class]);
