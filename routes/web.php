<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

require "user.php";

Route::get('/', [IndexController::class, 'index'])->name('home');
Route::get('/register', [IndexController::class, 'register'])->name('register');
