<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'name'        => 'Website Company Profile',
                'price'       => 5000000,
                'description' => 'Pembuatan website profil perusahaan sederhana',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Mobile App',
                'price'       => 15000000,
                'description' => 'Aplikasi mobile Android/iOS',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Branding Design',
                'price'       => 3000000,
                'description' => 'Logo, kartu nama, dan kebutuhan branding lainnya',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
