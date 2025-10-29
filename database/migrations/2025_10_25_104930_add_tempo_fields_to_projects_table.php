<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom tempo hanya jika belum ada.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'is_tempo')) {
                $table->boolean('is_tempo')->default(false)->after('terms');
            }

            if (!Schema::hasColumn('projects', 'tempo_due_date')) {
                $table->date('tempo_due_date')->nullable()->after('is_tempo');
            }
        });
    }

    /**
     * Hapus kolom hanya kalau ada (supaya rollback aman)
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'tempo_due_date')) {
                $table->dropColumn('tempo_due_date');
            }

            if (Schema::hasColumn('projects', 'is_tempo')) {
                $table->dropColumn('is_tempo');
            }
        });
    }
};
