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
    UiSettingController,
    AuthController
};
use App\Http\Controllers\Api\Reseller\{
    ProductResellerController,
    ResellerDashboardController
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

    // 🎞️ Slider
    Route::get('slider', [SliderController::class, 'index']);

    // 📁 Kategori
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{slug}/products', [CategoryController::class, 'productsByCategory'])
        ->where('slug', '[A-Za-z0-9\-_]+')
        ->name('marketplace.categories.products');

    // 🛍️ Produk Marketplace
    Route::get('products', [ProductMarketplaceController::class, 'index']);
    Route::get('products/latest', [ProductMarketplaceController::class, 'latest'])
        ->name('marketplace.products.latest');
    Route::get('products/{id}', [ProductMarketplaceController::class, 'show'])
        ->whereNumber('id')
        ->name('marketplace.products.show');

    // 🎨 Template & UI Settings
    Route::get('template', [TemplateController::class, 'index']);
    Route::get('ui-settings', [UiSettingController::class, 'index']);

    // 📦 Tracking Order (tanpa login)
    Route::get('orders/track/{number}', [OrderController::class, 'track'])
        ->name('marketplace.orders.track');

    /*
    |--------------------------------------------------------------------------
    | 🧾 AUTHENTICATION (Tanpa token)
    |--------------------------------------------------------------------------
    */
    Route::post('register', [AuthController::class, 'register'])
        ->name('marketplace.auth.register');

    Route::post('login', [AuthController::class, 'login'])
        ->name('marketplace.auth.login');

    /*
    |--------------------------------------------------------------------------
    | 🔐 PROTECTED ROUTES (User Login via Sanctum)
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:sanctum')->group(function () {

        // 👤 Profil user login
        Route::get('profile', [AuthController::class, 'profile'])
            ->name('marketplace.auth.profile');

        // 🚪 Logout user
        Route::post('logout', [AuthController::class, 'logout'])
            ->name('marketplace.auth.logout');

        // 🛒 Keranjang Belanja
        Route::get('cart', [CartController::class, 'index'])->name('marketplace.cart.index');
        Route::post('cart', [CartController::class, 'store'])->name('marketplace.cart.store');
        Route::delete('cart/{id}', [CartController::class, 'destroy'])->name('marketplace.cart.destroy');

        // 🧾 Pesanan (Order)
        Route::get('orders', [OrderController::class, 'index'])->name('marketplace.orders.index');
        Route::post('orders', [OrderController::class, 'store'])->name('marketplace.orders.store');
        Route::get('orders/{id}', [OrderController::class, 'show'])
            ->whereNumber('id')
            ->name('marketplace.orders.show');
        Route::post('orders/{id}/pay', [OrderController::class, 'pay'])->name('marketplace.orders.pay');
        Route::post('orders/{id}/upload-proof', [OrderController::class, 'uploadProof'])->name('marketplace.orders.uploadProof');

        // 🧾 Daftar pesanan user login
        Route::get('orders/user', [OrderController::class, 'userOrders'])->name('marketplace.orders.user');

        // 🎨 Upload desain custom
        Route::post('design/upload', [DesignController::class, 'upload'])->name('marketplace.design.upload');

        // 🌐 Custom domain
        Route::post('domain', [DomainController::class, 'store'])->name('marketplace.domain.store');

        // 💰 Affiliate system
        Route::get('affiliate', [AffiliateController::class, 'index'])->name('marketplace.affiliate.index');
        Route::post('affiliate', [AffiliateController::class, 'store'])->name('marketplace.affiliate.store');

        // 🧭 UI Settings (update oleh admin)
        Route::post('ui-settings/update', [UiSettingController::class, 'update'])->name('marketplace.ui.update');

        // 🎨 Canva Design Routes
        Route::get('designs', [DesignController::class, 'index'])->name('marketplace.designs.index');
        Route::post('designs', [DesignController::class, 'store'])->name('marketplace.designs.store');
        Route::get('designs/{id}', [DesignController::class, 'show'])->name('marketplace.designs.show');

        /*
        |--------------------------------------------------------------------------
        | 💼 AREA RESELLER (Dashboard, Produk, Affiliate, Order)
        |--------------------------------------------------------------------------
        | Middleware 'check.reseller.access' memastikan hanya user dengan role
        | 'Reseller' atau 'Super Admin' yang bisa mengakses area ini.
        |--------------------------------------------------------------------------
        */
        Route::prefix('reseller')
            ->middleware('check.reseller.access')
            ->name('marketplace.reseller.')
            ->group(function () {

                // 📊 Dashboard Reseller
                Route::get('dashboard', [ResellerDashboardController::class, 'index'])
                    ->name('dashboard');

                // 🤝 Affiliate Reseller
                Route::get('affiliate', [ResellerDashboardController::class, 'affiliate'])
                    ->name('affiliate');

                // 🧾 Order Reseller
                Route::get('orders', [ResellerDashboardController::class, 'order'])
                    ->name('orders');

                // 🛍️ Produk Reseller
                Route::get('products', [ProductResellerController::class, 'index'])
                    ->name('products.index');

                Route::get('products/{slug}', [ProductResellerController::class, 'show'])
                    ->where('slug', '[A-Za-z0-9\-_]+')
                    ->name('products.show');
            });
    });
});
