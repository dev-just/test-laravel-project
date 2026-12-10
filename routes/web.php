<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Image\Transformations\Rotate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/dashboard', 'dashboard')->middleware('auth')->name('dashboard');

Route::get('/register', [RegisterController::class, 'create'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('guest');

Route::view('/auth', 'auth.auth')->middleware('guest')->name('auth');
Route::post('/auth', [LoginController::class, 'store'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('auth.store');
