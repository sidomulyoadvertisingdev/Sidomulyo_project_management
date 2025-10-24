<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Marketplace\{
    ProductMarketplaceController,
    CategoryController,
    SliderController,
    CartController,
    OrderController,
    ProfileController,
    AffiliateController,
    TemplateController,
    DesignController,
    DomainController,
    UiSettingController
};

/*
|--------------------------------------------------------------------------
| 🛍️ Marketplace API Routes
|--------------------------------------------------------------------------
| Semua endpoint untuk Marketplace Frontend / Mobile.
| URL otomatis diawali dengan: /api/marketplace/...
|--------------------------------------------------------------------------
*/

Route::prefix('marketplace')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | 👀 PUBLIC ROUTES (Tanpa login)
    |--------------------------------------------------------------------------
    */
    Route::get('slider', [SliderController::class, 'index']);
    Route::get('categories', [CategoryController::class, 'index']);

    // 🛍️ Produk Marketplace
    Route::get('products', [ProductMarketplaceController::class, 'index']);
    Route::get('products/latest', [ProductMarketplaceController::class, 'latest']);
    Route::get('products/{slug}', [ProductMarketplaceController::class, 'show']);

    // 🎨 Template & UI Settings
    Route::get('template', [TemplateController::class, 'index']);
    Route::get('ui-settings', [UiSettingController::class, 'index']);

    // 📦 Tracking Order (tanpa login)
    Route::get('orders/track/{number}', [OrderController::class, 'track'])
        ->name('marketplace.orders.track');

    /*
    |--------------------------------------------------------------------------
    | 🔐 PROTECTED ROUTES (Wajib login via Sanctum)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        // 👤 Profil user login
        Route::get('profile', [ProfileController::class, 'index'])
            ->name('marketplace.profile.index');

        // 🛒 Keranjang belanja
        Route::get('cart', [CartController::class, 'index'])->name('marketplace.cart.index');
        Route::post('cart', [CartController::class, 'store'])->name('marketplace.cart.store');
        Route::delete('cart/{id}', [CartController::class, 'destroy'])->name('marketplace.cart.destroy');

        // 🧾 Pesanan (Order)
        Route::get('orders', [OrderController::class, 'index'])->name('marketplace.orders.index');
        Route::post('orders', [OrderController::class, 'store'])->name('marketplace.orders.store');
        Route::get('orders/{id}', [OrderController::class, 'show'])->name('marketplace.orders.show');
        Route::post('orders/{id}/pay', [OrderController::class, 'pay'])->name('marketplace.orders.pay');

        // 💳 Upload bukti pembayaran
        Route::post('orders/{id}/upload-proof', [OrderController::class, 'uploadProof'])
            ->name('marketplace.orders.uploadProof');

        // 📋 Daftar pesanan user login
        Route::get('orders/user', [OrderController::class, 'userOrders'])
            ->name('marketplace.orders.user');

        // 🎨 Upload desain custom
        Route::post('design/upload', [DesignController::class, 'upload'])
            ->name('marketplace.design.upload');

        // 🌐 Custom domain (undangan / toko)
        Route::post('domain', [DomainController::class, 'store'])
            ->name('marketplace.domain.store');

        // 💰 Affiliate system
        Route::get('affiliate', [AffiliateController::class, 'index'])
            ->name('marketplace.affiliate.index');
        Route::post('affiliate', [AffiliateController::class, 'store'])
            ->name('marketplace.affiliate.store');

        // 🧭 UI Settings (update oleh admin)
        Route::post('ui-settings/update', [UiSettingController::class, 'update'])
            ->name('marketplace.ui.update');
    });
});
