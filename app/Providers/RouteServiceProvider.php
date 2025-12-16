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

        // Pastikan routes tidak di-load dua kali saat di-cache
        if (! $this->app->routesAreCached()) {
            $this->mapRoutes();
        }
    }

    /**
     * 🗺️ REGISTER SEMUA ROUTES CUSTOM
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
        | 📌 ABSENSI / HRD API ROUTES
        |-------------------------------------------------------------------------- 
        | File ABSENSI Anda sekarang terbaca otomatis:
        | routes/api/absensi.php
        |
        | Tidak perlu prefix tambahan di dalam file absensi.php
        |--------------------------------------------------------------------------
        */
        $absensiFile = base_path('routes/api/absensi.php');
        if (file_exists($absensiFile)) {
            Route::middleware('api')
                ->prefix('api')
                ->group($absensiFile);
        }

        /*
        |--------------------------------------------------------------------------
        | 🛍️ MARKETPLACE API ROUTES
        |--------------------------------------------------------------------------
        */
        $marketplaceFile = base_path('routes/marketplace_api.php');
        if (file_exists($marketplaceFile)) {
            Route::middleware('api')
                ->prefix('api/marketplace')
                ->group($marketplaceFile);
        }

        /*
        |--------------------------------------------------------------------------
        | 🤝 RESELLER API ROUTES
        |--------------------------------------------------------------------------
        */
        $resellerFile = base_path('routes/reseller_api.php');
        if (file_exists($resellerFile)) {
            Route::middleware('api')
                ->prefix('api/reseller')
                ->group($resellerFile);
        }

        /*
        |--------------------------------------------------------------------------
        | 🏢 CRM API ROUTES
        |--------------------------------------------------------------------------
        */
        $crmFile = base_path('routes/crm.php');
        if (file_exists($crmFile)) {
            Route::middleware('api')
                ->prefix('api/crm')
                ->group($crmFile);
        }
    }

    /**
     * 🚦 RATE LIMITING (Keamanan API per menit)
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)
                ->by($request->user()?->id ?: $request->ip());
        });
    }
}
