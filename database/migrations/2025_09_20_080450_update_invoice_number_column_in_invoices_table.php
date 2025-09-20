<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Hapus unique lama
            $table->dropUnique('invoices_invoice_number_unique');

            // Ubah jadi index biasa biar tetap bisa cepat dicari
            $table->string('invoice_number')->index()->change();
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            // Balikkan lagi jadi unique kalau rollback
            $table->unique('invoice_number');
        });
    }
};
