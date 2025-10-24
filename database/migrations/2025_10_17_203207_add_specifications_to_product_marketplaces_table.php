<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom specifications dan active jika belum ada.
     */
    public function up(): void
    {
        Schema::table('product_marketplaces', function (Blueprint $table) {
            // Kolom spesifikasi tambahan (nullable)
            if (!Schema::hasColumn('product_marketplaces', 'specifications')) {
                $table->text('specifications')->nullable()->after('image');
            }

            // Pastikan juga kolom active ada (boolean)
            if (!Schema::hasColumn('product_marketplaces', 'active')) {
                $table->boolean('active')->default(true)->after('specifications');
            }
        });
    }

    /**
     * Hapus kolom jika rollback.
     */
    public function down(): void
    {
        Schema::table('product_marketplaces', function (Blueprint $table) {
            if (Schema::hasColumn('product_marketplaces', 'specifications')) {
                $table->dropColumn('specifications');
            }

            if (Schema::hasColumn('product_marketplaces', 'active')) {
                $table->dropColumn('active');
            }
        });
    }
};
