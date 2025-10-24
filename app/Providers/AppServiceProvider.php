<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // ← tambahkan ini

use App\Models\Project;
use App\Models\Invoice;
use App\Models\ProgressUpdate;
use App\Observers\ProjectObserver;
use App\Observers\InvoiceObserver;
use App\Observers\ProgressUpdateObserver;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // 🔎 Daftar observer supaya aktivitas otomatis tercatat
        Project::observe(ProjectObserver::class);
        Invoice::observe(InvoiceObserver::class);
        ProgressUpdate::observe(ProgressUpdateObserver::class);

        // ✅ Variabel global untuk Chatify agar tidak undefined
        View::share('messengerColor', config('chatify.messenger_color', '#007bff'));
        View::share('dark_mode', config('chatify.dark_mode', 'light')); // ← tambahkan ini
    }
}
