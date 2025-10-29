<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan perubahan struktur tabel products.
     */
    public function up(): void
    {
        // 🧠 Gunakan raw SQL untuk menghindari Doctrine DBAL ENUM error
        DB::statement("
            ALTER TABLE products 
            MODIFY COLUMN type ENUM('barang', 'jasa') 
            DEFAULT 'barang' 
            NOT NULL
        ");
    }

    /**
     * Kembalikan perubahan.
     */
    public function down(): void
    {
        // Rollback ke tipe string jika dibutuhkan
        DB::statement("
            ALTER TABLE products 
            MODIFY COLUMN type VARCHAR(50) 
            DEFAULT 'barang' 
            NOT NULL
        ");
    }
};
