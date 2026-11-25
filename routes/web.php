<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');
Route::view('/portal', 'portal.index')->name('portal');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.login')->name('register');
Route::view('/admin', 'admin.index')->name('admin.dashboard');
