<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\BajuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::apiResource('kategori', KategoriController::class)->only(['index', 'show']);
    Route::apiResource('baju', BajuController::class)->only(['index', 'show']);
    Route::apiResource('penyewaan', PenyewaanController::class)->only(['index', 'show', 'store']);

    Route::middleware(CekRole::class . ':admin')->group(function () {
        Route::apiResource('kategori', KategoriController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('baju', BajuController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('penyewaan', PenyewaanController::class)->only(['update', 'destroy']);
        Route::post('/penyewaan/{penyewaan}/kembali', [PenyewaanController::class, 'kembali']);
    });
});
