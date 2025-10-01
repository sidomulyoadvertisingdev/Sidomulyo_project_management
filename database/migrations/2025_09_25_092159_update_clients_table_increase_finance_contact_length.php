<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // ubah panjang finance_contact jadi 191 karakter
            $table->string('finance_contact', 191)->change();
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // rollback ke ukuran awal (20 karakter)
            $table->string('finance_contact', 20)->change();
        });
    }
};
