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
            $table->engine = 'InnoDB'; // ✅ pastikan FK bisa dipakai
            $table->id();

            // Relasi ke project
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->onDelete('cascade');

            // Info progress
            $table->string('title'); // ✅ supaya tiap progress punya judul
            $table->text('description')->nullable();
            $table->integer('percent_complete')->default(0); // ✅ progress persen
            $table->json('images')->nullable(); // ✅ simpan path foto progress dalam JSON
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
