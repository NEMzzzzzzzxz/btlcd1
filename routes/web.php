<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MotorcycleController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\WarrantyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - MotoZone (Laravel 8)
|--------------------------------------------------------------------------
*/

// Public Storefront Routes
Route::get('/', [StorefrontController::class, 'index'])->name('store.home');
Route::get('/xe-may/{motorcycle:slug}', [StorefrontController::class, 'show'])->name('store.motorcycles.show');
Route::post('/xe-may/{motorcycle:slug}/dat-mua', [StorefrontController::class, 'placeOrder'])->name('store.motorcycles.order');
Route::get('/dat-hang-thanh-cong/{order:order_code}', [StorefrontController::class, 'orderSuccess'])->name('store.order.success');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Management Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/so-do-database', [DashboardController::class, 'erd'])->name('erd');

    Route::resource('brands', BrandController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('motorcycles', MotorcycleController::class);
    Route::resource('promotions', PromotionController::class)->except(['show']);
    Route::resource('customers', CustomerController::class);

    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('warranties', [WarrantyController::class, 'index'])->name('warranties.index');
    Route::patch('warranties/{warranty}', [WarrantyController::class, 'update'])->name('warranties.update');
});
