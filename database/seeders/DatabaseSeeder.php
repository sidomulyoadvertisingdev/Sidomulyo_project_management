<?php

namespace Database\Seeders;

use App\Models\Production;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            SuperAdminSeeder::class,
            ProjectSeeder::class,   // ✅ pastikan ada
            ProductSeeder::class,   // ✅ tambahkan seeder produk default
        ]);

        // Buat 1 production default dari project pertama
        if (Project::first()) {
            Production::create([
                'project_id' => Project::first()->id,
                'status'     => 'pending',
            ]);
        }
    }
}
