<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/register', 'auth.register')->name('register');

Route::view('/auth', 'auth.auth')->name('auth'); 
