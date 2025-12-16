<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Enums\RoleEnum;
use App\Models\User;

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
         * ========================================================
         *  🔥 SUPER ADMIN = FULL ACCESS
         * ========================================================
         * Menggunakan Gate::before() dari Spatie Permission.
         *
         * Jika user memiliki role “Super Admin” (sesuai RoleEnum),
         * maka dia bebas akses semua tanpa pengecekan permission.
         *
         * Tidak perlu assign permission satu-satu.
         * Tidak bisa dibatasi oleh middleware apa pun.
         */
        Gate::before(function (User $user, $ability) {

            // Jika user pakai Spatie Permission
            if (method_exists($user, 'hasRole') && $user->hasRole(RoleEnum::SUPER_ADMIN)) {
                return true;
            }

            // Jika user pakai kolom role di tabel users (optional)
            if (isset($user->role) && $user->role === RoleEnum::SUPER_ADMIN) {
                return true;
            }

            return null; // lanjut ke pengecekan policy normal
        });
    }
}
