<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));
Route::view('/login', 'auth.login')->name('login');
Route::view('/dashboard', 'app.dashboard')->name('dashboard');
