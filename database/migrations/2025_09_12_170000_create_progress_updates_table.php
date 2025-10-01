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
        Schema::create('progress_updates', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // ✅ pastikan support FK
            $table->id();

            // Relasi ke project
            $table->foreignId('project_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Relasi ke user (siapa yang update progress)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            // Info progress
            $table->string('title'); 
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('percent_complete')->default(0); // ✅ 0-100
            $table->json('images')->nullable(); // ✅ bisa simpan banyak foto
            $table->date('update_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_updates');
    }
};
