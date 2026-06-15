<?php

use Illuminate\Support\Facades\Route;

// Register API routes under /api (this app's bootstrap doesn't autoload routes/api.php)
Route::prefix('api')->middleware('api')->group(function () {
    require __DIR__ . '/api.php';
});

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/', function () {
//     return view('home');
// });
// Route::get('/', function () {
//     return view('about');
// });
// Route::get('/', function () {
//     return view('product');
// });



Route::get('/products', [App\Http\Controllers\ProductController::class, 'index']) -> name('products.index');
route::get('/users', [App\Http\Controllers\UserController::class, 'index']) -> name('users.index');
route::get('/users/{id}', [App\Http\Controllers\UserController::class, 'show']) -> name('users.show') -> where('id', '[0-9]+');
Route::get('/users/{username}/{email}', [App\Http\Controllers\UserController::class, 'getusername']) -> name('users.getusername');
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index']) -> name('categories.index');
Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create']) -> name('categories.create');
Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store']) -> name('categories.store');
Route::get('/categories/{category}/edit', [App\Http\Controllers\CategoryController::class, 'edit']) -> name('categories.edit') -> where('category', '[0-9]+');
Route::put('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'update']) -> name('categories.update') -> where('category', '[0-9]+');
Route::delete('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'destroy']) -> name('categories.destroy') -> where('category', '[0-9]+');
Route::get('/categories/{category}', [App\Http\Controllers\CategoryController::class, 'show']) -> name('categories.show') -> where('category', '[0-9]+');
Route::get('/movies', [App\Http\Controllers\MovieController::class, 'index']) -> name('movies.index');
Route::get('/customers', [App\Http\Controllers\CustomerController::class, 'index']) -> name('customers.index');

