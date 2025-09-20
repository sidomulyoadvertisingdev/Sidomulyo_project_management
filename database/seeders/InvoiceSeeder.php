<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Project;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::first();

        if (!$project) {
            return; // kalau belum ada project, skip
        }

        // Buat invoice contoh
        $invoice = Invoice::create([
            'project_id' => $project->id,
            'issue_date' => now(),
            'due_date'   => now()->addDays(30),
            'status'     => 'unpaid',
            'amount'     => 0, // sementara 0, nanti dihitung dari items
        ]);

        // Tambahkan detail item sesuai contoh PDF
        $invoice->items()->createMany([
            [
                'description' => 'Restiker Floor Display Sosro',
                'note'        => 'Uk. 91 x 81 x 4 sisi',
                'quantity'    => 4,
                'unit_price'  => 440000,
            ],
            [
                'description' => 'Header Restiker Floor Display',
                'note'        => 'Uk. 80 x 35',
                'quantity'    => 4,
                'unit_price'  => 120000,
            ],
            [
                'description' => 'Jasa Mobilisasi',
                'quantity'    => 1,
                'unit_price'  => 200000,
            ],
        ]);

        // Update amount berdasarkan subtotal item
        $invoice->update(['amount' => $invoice->subtotal]);
    }
}
