<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ui_settings', function (Blueprint $table) {
            // ✅ Tambahkan kolom key dan value jika belum ada
            if (!Schema::hasColumn('ui_settings', 'key')) {
                $table->string('key')->unique()->nullable()->after('id');
            }

            if (!Schema::hasColumn('ui_settings', 'value')) {
                $table->longText('value')->nullable()->after('key');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ui_settings', function (Blueprint $table) {
            if (Schema::hasColumn('ui_settings', 'key')) {
                $table->dropColumn('key');
            }

            if (Schema::hasColumn('ui_settings', 'value')) {
                $table->dropColumn('value');
            }
        });
    }
};
