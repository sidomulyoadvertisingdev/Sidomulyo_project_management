<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Langkah 1: Normalisasi status lama yang tidak valid
        DB::table('projects')->whereNotIn('status', [
            'pengajuan', 'deal', 'progress', 'selesai', 'cancelled'
        ])->update(['status' => 'pengajuan']);

        // ✅ Langkah 2: Ubah kolom jadi ENUM baru dengan raw SQL (hindari DBAL)
        DB::statement("
            ALTER TABLE projects 
            MODIFY COLUMN status 
            ENUM('pengajuan','deal','progress','selesai','cancelled') 
            DEFAULT 'pengajuan' 
            NOT NULL
        ");
    }

    public function down(): void
    {
        // ✅ Rollback ke versi sebelumnya (kalau kamu tahu ENUM lama)
        DB::statement("
            ALTER TABLE projects 
            MODIFY COLUMN status 
            ENUM('pengajuan','negosiasi','deal','progress','completed','on_hold','cancelled','diterima') 
            DEFAULT 'pengajuan' 
            NOT NULL
        ");
    }
};
