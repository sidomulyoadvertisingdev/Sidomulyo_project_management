<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'name'            => 'PT Sidomulyo Jaya',
                'email'           => 'info@sidomulyo.com',
                'phone'           => '08123456789',
                'npwp'            => '123456789012345',
                'finance_contact' => 'finance@sidomulyo.com', // isi field wajib
            ],
            [
                'name'            => 'CV Mandiri Abadi',
                'email'           => 'contact@mandiriabadi.com',
                'phone'           => '08234567890',
                'npwp'            => '987654321098765',
                'finance_contact' => 'finance@mandiriabadi.com', // isi field wajib
            ],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(['name' => $client['name']], $client);
        }
    }
}
