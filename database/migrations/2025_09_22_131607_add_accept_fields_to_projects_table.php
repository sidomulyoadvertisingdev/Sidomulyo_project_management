<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // ✅ Tambahkan kolom hanya jika belum ada
            if (!Schema::hasColumn('projects', 'accepted_by')) {
                $table->unsignedBigInteger('accepted_by')->nullable()->after('status');
            }

            if (!Schema::hasColumn('projects', 'accepted_at')) {
                $table->timestamp('accepted_at')->nullable()->after('accepted_by');
            }
        });

        // ✅ Tambahkan foreign key hanya jika belum ada
        $connection = Schema::getConnection();
        $sm = $connection->getDoctrineSchemaManager();
        $foreignKeys = $sm->listTableForeignKeys('projects');

        $acceptedByFKExists = collect($foreignKeys)
            ->contains(fn($fk) => in_array('accepted_by', $fk->getLocalColumns()));

        if (!$acceptedByFKExists) {
            Schema::table('projects', function (Blueprint $table) {
                $table->foreign('accepted_by')
                      ->references('id')
                      ->on('users')
                      ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // ✅ Hapus FK hanya kalau ada
            $connection = Schema::getConnection();
            $sm = $connection->getDoctrineSchemaManager();
            $foreignKeys = $sm->listTableForeignKeys('projects');

            foreach ($foreignKeys as $fk) {
                if (in_array('accepted_by', $fk->getLocalColumns())) {
                    $table->dropForeign($fk->getName());
                }
            }

            // ✅ Drop kolom hanya jika ada
            if (Schema::hasColumn('projects', 'accepted_by')) {
                $table->dropColumn('accepted_by');
            }

            if (Schema::hasColumn('projects', 'accepted_at')) {
                $table->dropColumn('accepted_at');
            }
        });
    }
};
