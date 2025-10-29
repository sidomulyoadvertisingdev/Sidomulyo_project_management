<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // ✅ Cek apakah foreign key "expenses_user_id_foreign" ada, baru dihapus
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $foreignKeys = $sm->listTableForeignKeys('expenses');

            foreach ($foreignKeys as $fk) {
                if (in_array('user_id', $fk->getLocalColumns())) {
                    $table->dropForeign($fk->getName());
                }
            }

            // ✅ Tambahkan ulang kolom user_id kalau belum ada
            if (!Schema::hasColumn('expenses', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // ✅ Cek lagi sebelum menghapus FK supaya aman rollback
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $foreignKeys = $sm->listTableForeignKeys('expenses');

            foreach ($foreignKeys as $fk) {
                if (in_array('user_id', $fk->getLocalColumns())) {
                    $table->dropForeign($fk->getName());
                }
            }

            // ✅ Drop kolom jika memang ada
            if (Schema::hasColumn('expenses', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }
};
