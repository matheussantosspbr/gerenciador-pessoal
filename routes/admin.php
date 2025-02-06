<?php

use App\Http\Controllers\Admin\Auth\AdminAuthenticationController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminAuthenticationMiddleware;
use Illuminate\Support\Facades\Auth;

Auth::routes();

Route::prefix('admin')->group(function () {
    
    Route::controller(AdminAuthenticationController::class)->group(function () {
        Route::get('/', 'index')->name('admin.login');   // URL: /login
        Route::post('/login', 'login')->name('admin.api.login');
        Route::post('/logout', 'logout')->name('admin.api.logout');
    });

    Route::middleware(AdminAuthenticationMiddleware::class)->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    });
});