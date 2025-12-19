<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect('/categories');
});

// список категорій
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// перегляд однієї категорії
Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show');

// перегляд одного товару
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
