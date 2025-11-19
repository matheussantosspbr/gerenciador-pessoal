<?php

use Illuminate\Support\Facades\Route;
Route::post('/register', [App\Http\Controllers\UserAuthenticationController::class, 'register'])->name('register');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified',])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/carrinho', function () { return view('dashboard');})->name('carrinho');
    Route::get('/check_list', [App\Http\Controllers\CheckListController::class, 'index'])->name('check-list');
    Route::get('/gastos_pessoais', function () { return view('dashboard');})->name('personal-expenses');
    Route::get('/investimentos', function () { return view('dashboard');})->name('investments');
    Route::get('/reserva_de_emergencia', function () { return view('dashboard');})->name('emergency-reserve');
});