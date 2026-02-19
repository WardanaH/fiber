<?php

use App\Http\Controllers\Dashboard\DashboardController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/tes.php';


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
