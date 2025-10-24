<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Reseller\{
    ProductResellerController,
    ResellerAuthController,
    ResellerDashboardController
};

Route::prefix('reseller')->group(function () {

    // 🔑 AUTH RESELLER
    Route::post('register', [ResellerAuthController::class, 'register']);
    Route::post('login', [ResellerAuthController::class, 'login']);

    // 🛡️ RESELLER ACTIVE ONLY
    Route::middleware(['auth:sanctum', 'reseller.active'])->group(function () {
        Route::get('products', [ProductResellerController::class, 'index']);
        Route::get('products/{slug}', [ProductResellerController::class, 'show']);
        Route::get('dashboard', [ResellerDashboardController::class, 'index']);
        Route::get('affiliate', [ResellerDashboardController::class, 'affiliate']);
        Route::get('order', [ResellerDashboardController::class, 'order']);
    });
});
