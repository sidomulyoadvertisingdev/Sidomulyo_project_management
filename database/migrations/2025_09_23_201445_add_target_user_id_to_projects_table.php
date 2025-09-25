<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Tambahkan kolom hanya jika belum ada
            if (!Schema::hasColumn('projects', 'target_user_id')) {
                $table->unsignedBigInteger('target_user_id')->after('user_id');

                // tambahkan foreign key
                $table->foreign('target_user_id')
                      ->references('id')->on('users')
                      ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'target_user_id')) {
                // drop foreign key lebih aman pakai array
                $table->dropForeign(['target_user_id']);
                $table->dropColumn('target_user_id');
            }
        });
    }
};
