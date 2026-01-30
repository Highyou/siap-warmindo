<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Authentication Routes (Laravel Breeze sudah handle ini)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Categories
    Route::resource('categories', CategoryController::class);

    // Menus
    Route::resource('menus', MenuController::class);

    // POS System
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/order', [POSController::class, 'createOrder'])->name('pos.create-order');
    Route::patch('/pos/order/{order}/status', [POSController::class, 'updateStatus'])->name('pos.update-status');
    Route::get('/pos/orders', [POSController::class, 'getOrders'])->name('pos.get-orders');

    // Orders History
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Subscription
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::post('/subscription/checkout', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::post('/subscription/callback', [SubscriptionController::class, 'callback'])->name('subscription.callback');
});

require __DIR__.'/auth.php';
