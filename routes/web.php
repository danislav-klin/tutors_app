<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Главная страница.
Route::view('/', 'pages.home')->name('home');

// Страницы и действия только для гостей.
Route::middleware('guest')->group(function () {
    // Показать форму регистрации.
    Route::view('/register', 'auth.register')->name('register');

    // Обработать форму регистрации.
    Route::post('/register', [UserController::class, 'store'])
        ->name('register.store');

    // Показать страницу входа.
    Route::view('/auth', 'auth.auth')->name('login');


    Route::post('/auth', [UserController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');