<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| 🔐 Authentication API (Sanctum)
|--------------------------------------------------------------------------
|
| API ini digunakan untuk login, register, logout, dan ambil data user.
| Ditempatkan terpisah agar tidak bentrok dengan sistem Chatify, Marketplace,
| atau API lainnya.
|
*/

Route::prefix('auth')->group(function () {
    // 🔑 Login user (email / nomor HP)
    Route::post('login', [AuthController::class, 'login']);

    // 🧾 Register akun baru
    Route::post('register', [AuthController::class, 'register']);

    // 🚪 Logout & Info user (harus login)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});
