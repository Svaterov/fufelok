<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/cars', [ProductController::class, 'cars'])->name('products.cars');
Route::get('/products/motorcycles', [ProductController::class, 'motorcycles'])->name('products.motorcycles');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');