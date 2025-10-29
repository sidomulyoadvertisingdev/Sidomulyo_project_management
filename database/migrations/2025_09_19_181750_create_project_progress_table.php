<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Pastikan aman dari error "already exists"
        if (!Schema::hasTable('project_progresses')) {
            Schema::create('project_progresses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->integer('ready_qty');
                $table->text('note')->nullable();
                $table->string('photo')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // ✅ Hapus hanya kalau tabel benar-benar ada
        if (Schema::hasTable('project_progresses')) {
            Schema::dropIfExists('project_progresses');
        }
    }
};
