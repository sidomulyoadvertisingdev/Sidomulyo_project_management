<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat atau update user super admin dengan ID = 1
        User::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'PC Dev',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('Halaman23'), // 🔑 password bisa diganti
            ]
        );
    }
}
