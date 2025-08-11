<?php

use Illuminate\Support\Facades\Route;



use App\Http\Controllers\UserController;
Route::get('/', function () {
    return view('auth.button'); // your signup.blade.php
})->name('button');


Route::get('/register', [UserController::class, 'create'])->name('register');


Route::resource('users', UserController::class)->only(['create', 'store']);



Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login', [UserController::class, 'loginForm'])->name('login.submit');

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');



