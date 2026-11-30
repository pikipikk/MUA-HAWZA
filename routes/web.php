<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// P3: Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// P3: Admin brand & portofolio
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::resource('brands', BrandController::class)->except('show');
        Route::resource('portfolios', PortfolioController::class)->except('show');
    });