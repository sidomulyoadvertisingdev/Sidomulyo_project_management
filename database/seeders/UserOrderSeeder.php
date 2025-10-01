<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserOrder;
use App\Models\Invoice;

class UserOrderSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada invoice
        $invoice = Invoice::first() ?? Invoice::create([
            'number' => 'INV-001',
            'date'   => now(),
            'total'  => 0,
        ]);

        $qty = 4;
        $unitPrice = 440000;
        $subtotal = $qty * $unitPrice;

        $data = [
            'product_name' => 'Restiker Floor Display Sosro',
            'description'  => 'Restiker Floor Display Sosro',
            'note'         => 'Uk. 91 x 81 x 4 sisi',
            'quantity'     => $qty,
            'unit_price'   => $unitPrice,
            'total'        => $subtotal,
            'invoice_id'   => $invoice->id,
        ];

        // 🔎 Debug sementara untuk cek data sebelum insert
        // dd(['fillable' => (new UserOrder)->getFillable(), 'insert_data' => $data]);

        // Insert data
        UserOrder::create($data);
    }
}
