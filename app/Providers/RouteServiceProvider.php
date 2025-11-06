<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        $this->configureRateLimiting();

        // ✅ Register routes only if not cached
        if (! $this->app->routesAreCached()) {
            $this->mapRoutes();
        }
    }

    /**
     * 🗺️ Daftarkan semua file routes tambahan (custom API, Marketplace, Reseller, dll)
     */
    protected function mapRoutes(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 🌐 WEB ROUTES
        |--------------------------------------------------------------------------
        */
        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        /*
        |--------------------------------------------------------------------------
        | 🔹 DEFAULT API ROUTES
        |--------------------------------------------------------------------------
        */
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        /*
        |--------------------------------------------------------------------------
        | 🛍️ MARKETPLACE API ROUTES
        |--------------------------------------------------------------------------
        | ⚠️ Penting:
        | Jangan beri prefix 'marketplace' lagi di dalam file `routes/marketplace_api.php`
        | karena di sini sudah otomatis ditambahkan `api/marketplace/...`
        |--------------------------------------------------------------------------
        */
        if (file_exists(base_path('routes/marketplace_api.php'))) {
            Route::middleware('api')
                ->prefix('api/marketplace')
                ->group(base_path('routes/marketplace_api.php'));
        }

        /*
        |--------------------------------------------------------------------------
        | 🤝 RESELLER API ROUTES (opsional)
        |--------------------------------------------------------------------------
        */
        if (file_exists(base_path('routes/reseller_api.php'))) {
            Route::middleware('api')
                ->prefix('api/reseller')
                ->group(base_path('routes/reseller_api.php'));
        }

        /*
        |--------------------------------------------------------------------------
        | 🏢 CRM ROUTES (opsional)
        |--------------------------------------------------------------------------
        */
        if (file_exists(base_path('routes/crm.php'))) {
            Route::middleware('api')
                ->prefix('api/crm')
                ->group(base_path('routes/crm.php'));
        }
    }

    /**
     * 🚦 RATE LIMITING (batasan request API per menit)
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
