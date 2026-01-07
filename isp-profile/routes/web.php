<?php

use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

// Grouping Route Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [LandingPageController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/orders', [LandingPageController::class, 'adminOrders'])->name('orders');
});

// Mengarahkan halaman utama ke Controller
Route::get('/', [LandingPageController::class, 'index']);
Route::post('/order', [LandingPageController::class, 'storeOrder'])->name('order.store');
