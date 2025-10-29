<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Gunakan raw SQL untuk ubah kolom type
        DB::statement("ALTER TABLE products MODIFY COLUMN type ENUM('M1', 'M2') NOT NULL");
    }

    public function down(): void
    {
        // Balik lagi ke string kalau rollback
        DB::statement("ALTER TABLE products MODIFY COLUMN type VARCHAR(255) NOT NULL");
    }
};
