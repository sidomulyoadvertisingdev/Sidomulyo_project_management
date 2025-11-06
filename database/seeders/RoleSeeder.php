<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Enums\RoleEnum;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua role dari Enum (termasuk Reseller)
        $roles = RoleEnum::all();

        foreach ($roles as $role) {
            Role::firstOrCreate(
                [
                    'name' => $role,
                    'guard_name' => 'web',
                ]
            );
        }

        $this->command->info('✅ Semua role berhasil dibuat, termasuk role Reseller.');
    }
}
