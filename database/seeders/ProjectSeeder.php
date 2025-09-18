<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\User;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada client
        $client = Client::first() ?? Client::create([
            'name' => 'Client Default',
            'email' => 'client@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Raya No. 123',
        ]);

        // Pastikan ada user (super admin)
        $user = User::first() ?? User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Buat project contoh
        Project::create([
            'client_id' => $client->id,
            'user_id'   => $user->id,
            'name'      => 'Project Gedung A',
            'offer'     => 100000000,
            'terms'     => json_encode([
                ['type' => 'dp', 'percent' => 30],
                ['type' => 'termin', 'percent' => 70],
            ]),
            'status'    => 'pengajuan',
        ]);
    }
}
