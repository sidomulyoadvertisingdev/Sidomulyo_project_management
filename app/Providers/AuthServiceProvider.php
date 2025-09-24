<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Project::class    => \App\Policies\ProjectPolicy::class,
        \App\Models\Production::class => \App\Policies\ProductionPolicy::class,
        \App\Models\Invoice::class    => \App\Policies\InvoicePolicy::class,
        \App\Models\Expense::class => \App\Policies\ExpensePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        /**
         * 🔧 Global Gate
         * Semua aksi otomatis diizinkan jika role = admin_produksi
         * (jadi tidak perlu cek policy satu per satu)
         */
        Gate::before(function ($user, $ability) {
            if ($user->role === 'admin_produksi') {
                return true;
            }
        });
    }

    
}
