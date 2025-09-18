<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'invoice_number')) {
                // Tambah kolom baru dengan unique
                $table->string('invoice_number')->unique()->after('id');
            } else {
                // Kalau sudah ada, cukup pastikan NOT NULL (jangan tambah unique lagi)
                $table->string('invoice_number')->nullable(false)->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'invoice_number')) {
                // Drop unique hanya kalau memang ada (hindari error duplikat)
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $indexes = $sm->listTableIndexes('invoices');
                if (array_key_exists('invoices_invoice_number_unique', $indexes)) {
                    $table->dropUnique('invoices_invoice_number_unique');
                }

                // Kembalikan jadi nullable
                $table->string('invoice_number')->nullable()->change();
            }
        });
    }
};
