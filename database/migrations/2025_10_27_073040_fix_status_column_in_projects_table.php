<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom status menjadi ENUM agar valid
        DB::statement("ALTER TABLE projects MODIFY COLUMN status ENUM('pengajuan','negosiasi','deal','cancelled','completed','on_hold') NOT NULL DEFAULT 'pengajuan'");
    }

    public function down(): void
    {
        // Kalau rollback, ubah kembali ke VARCHAR
        DB::statement("ALTER TABLE projects MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'pengajuan'");
    }
};
