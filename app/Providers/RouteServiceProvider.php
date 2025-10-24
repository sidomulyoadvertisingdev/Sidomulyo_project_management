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

        // ✅ Gunakan method mapRoutes agar semua route khusus tetap aktif
        if (! $this->app->routesAreCached()) {
            $this->mapRoutes();
        }
    }

    /**
     * 🗺️ Daftarkan semua file routes tambahan (custom API, Marketplace, dll)
     */
    protected function mapRoutes(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 🌐 Web Routes
        |--------------------------------------------------------------------------
        */
        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        /*
        |--------------------------------------------------------------------------
        | 🔹 Default Laravel API Routes
        |--------------------------------------------------------------------------
        */
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));

        /*
        |--------------------------------------------------------------------------
        | 🛍️ Marketplace API Routes
        |--------------------------------------------------------------------------
        | Jangan beri prefix 'api' lagi di sini, karena sudah otomatis ditangani
        | oleh RouteServiceProvider + prefix 'marketplace' di dalam file-nya.
        |--------------------------------------------------------------------------
        */
        if (file_exists(base_path('routes/marketplace_api.php'))) {
            Route::middleware('api')
                ->prefix('api/marketplace') // ✅ perbaikan penting di sini
                ->group(base_path('routes/marketplace_api.php'));
        }

        /*
        |--------------------------------------------------------------------------
        | 🤝 Reseller API Routes (opsional)
        |--------------------------------------------------------------------------
        */
        if (file_exists(base_path('routes/reseller_api.php'))) {
            Route::middleware('api')
                ->prefix('api/reseller')
                ->group(base_path('routes/reseller_api.php'));
        }

        /*
        |--------------------------------------------------------------------------
        | 🏢 CRM Routes (opsional)
        |--------------------------------------------------------------------------
        */
        if (file_exists(base_path('routes/crm.php'))) {
            Route::middleware('api')
                ->prefix('api/crm')
                ->group(base_path('routes/crm.php'));
        }
    }

    /**
     * 🚦 Batasi rate limit API agar tidak overload
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
