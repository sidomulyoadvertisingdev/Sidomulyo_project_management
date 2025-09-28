<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Policy mappings untuk model.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Project::class    => \App\Policies\ProjectPolicy::class,
        \App\Models\Production::class => \App\Policies\ProductionPolicy::class,
        \App\Models\Invoice::class    => \App\Policies\InvoicePolicy::class,
        \App\Models\Expense::class    => \App\Policies\ExpensePolicy::class,
    ];

    /**
     * Register authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        /**
         * 🔧 Global Gate
         * Semua aksi otomatis diizinkan jika role = admin_produksi atau super_admin
         * (tidak perlu cek policy manual)
         */
        Gate::before(function ($user, $ability) {
            if (in_array($user->role, ['admin_produksi', 'super_admin'])) {
                return true; // ✅ bypass semua policy
            }

            return null; // lanjut ke policy normal
        });
    }
}
