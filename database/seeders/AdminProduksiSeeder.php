<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminProduksiSeeder extends Seeder
{
    /**
     * Jalankan seeder ini.
     */
    public function run(): void
    {
        // pastikan role admin_produksi ada
        $role = Role::firstOrCreate(['name' => 'admin_produksi']);

        // buat user admin produksi
        $user = User::firstOrCreate(
            ['email' => 'admin.produksi@example.com'], // ganti sesuai kebutuhan
            [
                'name' => 'Admin Produksi',
                'password' => Hash::make('password123'), // 🔑 ubah password setelah login
            ]
        );

        // assign role ke user
        if (!$user->hasRole('admin_produksi')) {
            $user->assignRole('admin_produksi');
        }

        $this->command->info('✅ User Admin Produksi berhasil dibuat/diupdate!');
    }
}
