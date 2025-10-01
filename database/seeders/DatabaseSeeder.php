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
        // ✅ Jalankan semua seeder utama
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            SuperAdminSeeder::class,
            ClientSeeder::class,       // data client bawaan
            UserSeeder::class,         // user tambahan
            ProjectSeeder::class,      // contoh project
            ProductSeeder::class,      // produk dengan unit_price
            InvoiceSeeder::class,      // contoh invoice
            ActivitySeeder::class,     // aktivitas dummy (opsional)
            MarketingUserSeeder::class // ✅ tambahkan seeder marketing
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

        // ✅ Superadmin otomatis punya semua permission
        $superadmin->givePermissionTo(Permission::all());

        // ✅ Buat produksi default untuk project pertama (jika ada)
        $firstProject = Project::first();
        if ($firstProject) {
            Production::firstOrCreate(
                ['project_id' => $firstProject->id],
                ['status' => 'pending']
            );
        }
    }
}
