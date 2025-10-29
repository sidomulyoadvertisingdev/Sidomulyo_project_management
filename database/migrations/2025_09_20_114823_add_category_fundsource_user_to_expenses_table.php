<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // ✅ Tambahkan hanya jika kolom belum ada
            if (!Schema::hasColumn('expenses', 'category')) {
                $table->string('category')->nullable()->after('amount');
            }

            if (!Schema::hasColumn('expenses', 'fund_source')) {
                $table->string('fund_source')->nullable()->after('category');
            }

            if (!Schema::hasColumn('expenses', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('fund_source');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // ✅ Hapus kolom hanya jika ada
            if (Schema::hasColumn('expenses', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('expenses', 'fund_source')) {
                $table->dropColumn('fund_source');
            }
            if (Schema::hasColumn('expenses', 'user_id')) {
                // hapus relasi dulu kalau ada
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $foreignKeys = $sm->listTableForeignKeys('expenses');
                foreach ($foreignKeys as $fk) {
                    if (in_array('user_id', $fk->getLocalColumns())) {
                        $table->dropForeign($fk->getName());
                    }
                }
                $table->dropColumn('user_id');
            }
        });
    }
};
