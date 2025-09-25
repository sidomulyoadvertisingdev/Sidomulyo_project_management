<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosongkan dulu tabel activities jika ada
        if (DB::table('activities')->exists()) {
            DB::table('activities')->truncate();
        }

        // ✅ Tambah aktivitas project
        $projects = Project::take(3)->get();
        foreach ($projects as $p) {
            DB::table('activities')->insert([
                'subject_type' => Project::class,
                'subject_id'   => $p->id,
                'type'         => 'project_created',
                'title'        => "Project {$p->name} dibuat",
                'user_id'      => $p->user_id ?? 1, // fallback ke user id 1
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // ✅ Tambah aktivitas invoice
        $invoices = Invoice::take(3)->get();
        foreach ($invoices as $i) {
            DB::table('activities')->insert([
                'subject_type' => Invoice::class,
                'subject_id'   => $i->id,
                'type'         => $i->status === 'paid' ? 'invoice_paid' : 'invoice_created',
                'title'        => "Invoice {$i->invoice_number} {$i->status}",
                'user_id'      => $i->user_id ?? 1, // fallback ke user id 1
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }
}
