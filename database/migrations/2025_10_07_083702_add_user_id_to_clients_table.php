<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // ✅ Tambahkan kolom user_id hanya jika belum ada
            if (!Schema::hasColumn('clients', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable() // biar aman untuk data lama
                    ->after('id');
            }
        });

        // ✅ Tambahkan foreign key constraint hanya jika belum ada
        $foreignKeys = DB::select("SHOW KEYS FROM clients WHERE Key_name = 'clients_user_id_foreign'");
        if (empty($foreignKeys)) {
            Schema::table('clients', function (Blueprint $table) {
                $table->foreign('user_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        // ✅ Hapus foreign key & kolom hanya jika ada
        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'user_id')) {
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {
                    // kalau constraint tidak ada, abaikan error
                }
                $table->dropColumn('user_id');
            }
        });
    }
};
