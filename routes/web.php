<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});
// Login, logout, dan role
Route::get('/login', [\App\Http\Controllers\AuthController::class, 'form'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth');
Route::view('/beranda', 'beranda')->middleware('auth');
Route::get('/admin/cek', fn () => 'Halo Admin')->middleware(['auth', \App\Http\Middleware\CekRole::class . ':admin']);
