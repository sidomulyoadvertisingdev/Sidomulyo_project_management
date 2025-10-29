<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ✅ Cek apakah tabel sudah ada sebelum membuat
        if (!Schema::hasTable('project_pos')) {
            Schema::create('project_pos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')
                    ->constrained('projects')
                    ->cascadeOnDelete();

                $table->string('file_path');
                $table->string('original_name');
                $table->foreignId('uploaded_by')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ✅ Drop hanya jika tabel ada
        if (Schema::hasTable('project_pos')) {
            Schema::dropIfExists('project_pos');
        }
    }
};
