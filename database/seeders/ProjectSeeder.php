<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\User;
use App\Models\Project;
use App\Models\Product;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada client
        $client = Client::first() ?? Client::create([
            'name'    => 'Client Default',
            'email'   => 'client@example.com',
            'phone'   => '08123456789',
            'address' => 'Jl. Raya No. 123',
            'npwp'    => '123456789012345',
            'finance_contact' => 'finance@example.com', // kalau kolom wajib
        ]);

        // Pastikan ada user (super admin)
        $user = User::first() ?? User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Buat project contoh
        $project = Project::updateOrCreate(
            ['name' => 'Project Gedung A'],
            [
                'client_id'      => $client->id,
                'user_id'        => $user->id,
                'target_user_id' => $user->id, // tambahkan agar tidak error
                'offer'          => 100000000,
                'terms'          => json_encode([
                    ['type' => 'dp', 'percent' => 30],
                    ['type' => 'termin', 'percent' => 70],
                ]),
                'status'         => 'pengajuan',
            ]
        );

        // Pastikan ada produk
        $product = Product::first() ?? Product::create([
            'name'        => 'Paket Pemasangan ACP',
            'description' => 'Pemasangan aluminium composite panel untuk fasad gedung',
            'unit_price'  => 500000,
        ]);

        // Hubungkan project dengan produk (pivot)
        $project->products()->syncWithoutDetaching([
            $product->id => [
                'quantity'    => 10,
                'width'       => 2.0,
                'height'      => 1.0,
                'total_area'  => (2.0 * 1.0) * 10,
                'price'       => $product->unit_price,
                'total_price' => $product->unit_price * (2.0 * 1.0) * 10,
            ]
        ]);
    }
}
