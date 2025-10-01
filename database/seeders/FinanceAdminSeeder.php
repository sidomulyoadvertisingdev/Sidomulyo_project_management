<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class FinanceAdminSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        // 🔹 Buat permission kalau belum ada
        $permissions = [
            'view_expense',
            'approve_expense',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // 🔹 Buat role Admin Keuangan
        $role = Role::firstOrCreate(['name' => 'Admin Keuangan', 'guard_name' => 'web']);

        // 🔹 Assign permission ke role
        $role->syncPermissions($permissions);

        // 🔹 Assign role ke user dengan email tertentu
        // (ganti sesuai admin keuangan Anda)
        $user = User::where('email', 'finance@example.com')->first();
        if ($user) {
            $user->assignRole($role);
        }
    }
}
