<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Buat role Super Admin dengan guard web
        $role = Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web']
        );

        // Cari user ID 1
        $user = User::find(1);

        if ($user) {
            // Assign role ke user ID 1
            if (!$user->hasRole($role->name)) {
                $user->assignRole($role);
            }
            $this->command->info("✅ User ID 1 ({$user->email}) sekarang Super Admin");
        } else {
            $this->command->warn("⚠️ User ID 1 tidak ditemukan. Buat dulu user dengan ID 1.");
        }
    }
}
