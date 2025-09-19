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
            ['name' => 'PT Sidomulyo Jaya', 'email' => 'info@sidomulyo.com', 'phone' => '08123456789'],
            ['name' => 'CV Mandiri Abadi', 'email' => 'contact@mandiriabadi.com', 'phone' => '08234567890'],
        ];

        foreach ($clients as $client) {
            Client::updateOrCreate(['name' => $client['name']], $client);
        }
    }
}
