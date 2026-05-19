<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products/store', [ProductController::class, 'store']);

Route::get('/cart', [ProductController::class, 'cart']);
Route::get('/cart/add/{id}', [ProductController::class, 'addToCart']);
Route::get('/cart/minus/{id}', [ProductController::class, 'minus']);

Route::get('/checkout', [ProductController::class, 'checkout']);
Route::post('/checkout/confirm', [ProductController::class, 'checkoutConfirm']);

require __DIR__.'/auth.php';