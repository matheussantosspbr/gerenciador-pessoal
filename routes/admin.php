<?php

use App\Http\Controllers\Admin\Auth\AuthenticationController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    
    Route::controller(AuthenticationController::class)->group(function () {
        Route::get('/', 'index')->name('admin.login');   // URL: /login
        Route::post('/login', 'login')->name('admin.api.login');
        Route::post('/logout', 'logout')->name('admin.api.logout');
    });

    Route::middleware(['auth:admins', config('jetstream.auth_session'), 'verified'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    });
    
    
});