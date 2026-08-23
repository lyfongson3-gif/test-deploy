<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// User
Route::middleware('auth')->group(function () {

    Route::get('/user', [UserController::class, 'index'])
        ->middleware('permission:user.view')
        ->name('user.index');

    Route::post('/user', [UserController::class, 'store'])
        ->name('user.store');

    Route::put('/user/{user}', [UserController::class, 'update'])
        ->name('user.update');

    Route::delete('/user/{user}', [UserController::class, 'destroy'])
        ->name('user.destroy');

    Route::resource('permission', PermissionController::class)
    ->only([
        'index',
        'store',
        'update',
        'destroy'
    ]);

});

// Language
Route::get('/category', [CategoryController::class, 'index'])->name('category.index');

Route::get('/language/{locale}', function ($locale) {
 if (! in_array($locale, ['en', 'km'])) {
 abort(404);
 }
 session(['locale' => $locale]);
 return back();
})->name('language.switch');

// Category
Route::post('/category', [CategoryController::class, 'store'])
->name('category.store');

Route::get('/category/{id}', [CategoryController::class, 'show'])
->name('category.show');
Route::put('/category/{id}', [CategoryController::class, 'update'])
->name('category.update');

// Product
Route::get('/product', [ProductController::class, 'index'])
    ->name('product.index');

Route::post('/product', [ProductController::class, 'store'])
    ->name('product.store');

Route::put('/product/{id}', [ProductController::class, 'update'])
    ->name('product.update');

Route::delete('/product/{id}', [ProductController::class, 'destroy'])
    ->name('product.destroy');

// StockIn
Route::resource('stock-in', StockInController::class)
    ->only(['index', 'store']);

// StockOut
Route::resource('stock-out', StockOutController::class)
    ->only(['index', 'store']);

// Supplier
Route::resource('supplier', SupplierController::class)
    ->only(['index', 'store', 'show', 'update', 'destroy']);

// Sale
Route::resource('sale', SaleController::class)
    ->only(['index', 'store', 'show']);

Route::post('/sale/{sale}/void', [SaleController::class, 'void'])
->name('sale.void');

// Order
Route::get('/order', [OrderController::class, 'index'])
    ->name('order.index');

Route::post('/order', [OrderController::class, 'store'])
    ->name('order.store');

Route::get('/order/{order}', [OrderController::class, 'show'])
    ->name('order.show');

Route::post('/order/{order}/complete', [OrderController::class, 'complete'])
    ->name('order.complete');

Route::post('/order/{order}/cancel', [OrderController::class, 'cancel'])
    ->name('order.cancel');

// Customer
Route::get('/customer', [CustomerController::class, 'index'])
    ->name('customer.index');

Route::post('/customer', [CustomerController::class, 'store'])
    ->name('customer.store');

Route::get('/customer/{customer}', [CustomerController::class, 'show'])
    ->name('customer.show');

Route::put('/customer/{customer}', [CustomerController::class, 'update'])
    ->name('customer.update');

Route::delete('/customer/{customer}', [CustomerController::class, 'destroy'])
    ->name('customer.destroy');

// Stock Adjustment
Route::get('/stock-adjustment', [StockAdjustmentController::class, 'index'])
    ->name('stock-adjustment.index');

Route::post('/stock-adjustment', [StockAdjustmentController::class, 'store'])
    ->name('stock-adjustment.store');

Route::get('/stock-adjustment/{stockAdjustment}', [StockAdjustmentController::class, 'show'])
    ->name('stock-adjustment.show');

// Stock Report
Route::get('/stock-report', [StockReportController::class, 'index'])
    ->name('stock-report.index');
   
// Role
Route::resource('role', RoleController::class)
    ->only(['index', 'store', 'update', 'destroy']);

require __DIR__.'/auth.php';
