<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Production;
use App\Models\Project;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ Jalankan seeder-seeder utama
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            SuperAdminSeeder::class,
            ClientSeeder::class,     // kalau ada client bawaan
            UserSeeder::class,       // kalau ada user tambahan
            ProjectSeeder::class,    // seeder project contoh
            ProductSeeder::class,    // seeder produk dengan unit_price
            InvoiceSeeder::class,
        ]);

        // ✅ Pastikan permission 'view_dashboard' ada
        $viewDashboard = Permission::firstOrCreate([
            'name'       => 'view_dashboard',
            'guard_name' => 'web',
        ]);

        // ✅ Pastikan role superadmin ada
        $superadmin = Role::firstOrCreate([
            'name'       => 'superadmin',
            'guard_name' => 'web',
        ]);

        // ✅ Kasih superadmin semua permission
        $superadmin->givePermissionTo(Permission::all());

        // ✅ Buat produksi default untuk project pertama (jika ada)
        if (Project::first()) {
            Production::firstOrCreate(
                ['project_id' => Project::first()->id],
                ['status' => 'pending']
            );
        }
    }
}
