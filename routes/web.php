<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Category
Route::get('/category', [CategoryController::class, 'index'])->name('category.index');

Route::get('/language/{locale}', function ($locale) {
 if (! in_array($locale, ['en', 'km'])) {
 abort(404);
 }
 session(['locale' => $locale]);
 return back();
})->name('language.switch');

Route::post('/category', [CategoryController::class, 'store'])
->name('category.store');

Route::get('/category/{id}', [CategoryController::class, 'show'])
->name('category.show');
Route::put('/category/{id}', [CategoryController::class, 'update'])
->name('category.update');

// Product
Route::get('/product', [ProductController::class, 'index'])
    ->name('product.index');

Route::get('/product/create', [ProductController::class, 'create'])
    ->name('product.create');

Route::post('/product', [ProductController::class, 'store'])
    ->name('product.store');

Route::get('/product/{id}', [ProductController::class, 'show'])
    ->name('product.show');

Route::get('/product/{id}/edit', [ProductController::class, 'edit'])
    ->name('product.edit');

Route::put('/product/{id}', [ProductController::class, 'update'])
    ->name('product.update');

Route::delete('/product/{id}', [ProductController::class, 'destroy'])
    ->name('product.destroy');

require __DIR__.'/auth.php';
