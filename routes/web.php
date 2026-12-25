<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'home')->name('home');

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::redirect("login", "google/login")->name("auth.login");
    Route::get('logout', 'logout')->name('auth.logout');

    Route::get('google/login', 'google_redirect')->name('auth.google.login');
    Route::get('google/callback', 'google_callback')->name('auth.google.callback');
});

Route::prefix('user')->controller(UserController::class)->group(function () {
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'register_post');
});
