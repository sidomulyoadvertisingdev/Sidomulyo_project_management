<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MarketingUserSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('email', 'marketing@example.com')->exists()) {
            $user = User::create([
                'name'     => 'Marketing Test',
                'email'    => 'marketing@example.com',
                'password' => Hash::make('password'),
                'role'     => 'marketing', // kolom role di users
            ]);

            // Kalau pakai Spatie Role
            if (method_exists($user, 'assignRole')) {
                $user->assignRole('marketing');
            }

            $this->command->info('✅ User Marketing dibuat: email=marketing@example.com, password=password');
        } else {
            $this->command->warn('⚠️ User Marketing sudah ada, tidak dibuat ulang.');
        }
    }
}
