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
         * Semua aksi otomatis diizinkan jika user punya role:
         * - super_admin
         * - admin_produksi
         */
        Gate::before(function ($user, $ability) {
            // ✅ Jika pakai Spatie Laravel Permission
            if (method_exists($user, 'hasRole') && $user->hasRole(['super_admin', 'admin_produksi'])) {
                return true;
            }

            // ✅ Jika pakai field `role` langsung di tabel users
            if (isset($user->role) && in_array($user->role, ['super_admin', 'admin_produksi'])) {
                return true;
            }

            return null; // lanjut ke policy normal
        });
    }
}
