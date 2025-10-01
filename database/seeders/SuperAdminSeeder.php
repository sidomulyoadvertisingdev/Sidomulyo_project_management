<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat atau ambil user Super Admin
        $user = User::updateOrCreate(
            ['email' => 'superadmin@example.com'], // ganti email sesuai kebutuhan
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Halaman23'), // ganti password sesuai kebutuhan
            ]
        );

        // 2. Buat role Super Admin kalau belum ada
        $role = Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web']
        );

        // 3. Assign role ke user
        if (!$user->hasRole($role->name)) {
            $user->assignRole($role->name);
        }

        $this->command->info("✅ User {$user->email} berhasil dijadikan Super Admin.");
    }
}
