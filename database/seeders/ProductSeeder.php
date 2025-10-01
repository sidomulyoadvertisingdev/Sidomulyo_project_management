<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name'        => 'Website Company Profile',
                'description' => 'Pembuatan website profil perusahaan sederhana',
                'unit_price'  => 5000000, // ✅ gunakan unit_price
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Mobile App',
                'description' => 'Aplikasi mobile Android/iOS',
                'unit_price'  => 15000000, // ✅ gunakan unit_price
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Branding Design',
                'description' => 'Logo, kartu nama, dan kebutuhan branding lainnya',
                'unit_price'  => 3000000, // ✅ gunakan unit_price
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
