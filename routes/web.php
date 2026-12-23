<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::view('/', 'pages.home')->name('home');

Route::middleware('guest')->group(function () {
    // Регистрация ученика.
    Route::view('/register', 'auth.register')
        ->name('register');

    Route::post('/register', [UserController::class, 'store'])
        ->name('register.store');

    // Вход.
    Route::view('/auth', 'auth.auth')
        ->name('login');

    Route::post('/auth', [UserController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])
        ->name('logout');

    Route::middleware('role:student')
        ->prefix('student')
        ->name('student.')
        ->group(function () {
            
            Route::view('/dashboard', 'student.dashboard')
                ->name('dashboard');
        });

    Route::middleware('role:tutor')
        ->prefix('tutor')
        ->name('tutor.')
        ->group(function () {
            // В будущем:
            // Route::get('/dashboard', ...)->name('dashboard');
        });

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            // В будущем:
            // Route::get('/dashboard', ...)->name('dashboard');
        });
});