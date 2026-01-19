<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\frontendController::class, 'index']);
Route::get('/category', [App\Http\Controllers\frontendController::class, 'category']);
Route::get('/cart', [App\Http\Controllers\frontendController::class, 'cart']);
Route::get('/checkout', [App\Http\Controllers\frontendController::class, 'checkout']);
Route::get('/contact', [App\Http\Controllers\frontendController::class, 'contact']);
Route::get('/product', [App\Http\Controllers\frontendController::class, 'product']);
Route ::get('/details', [App\Http\Controllers\frontendController::class, 'productDetails']);