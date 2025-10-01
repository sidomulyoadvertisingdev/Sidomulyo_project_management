<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_notes', function (Blueprint $table) {
            $table->id();

            // Relasi ke project
            $table->foreignId('project_id')
                ->constrained('projects')
                ->onDelete('cascade');

            // Alamat client
            $table->text('client_address');

            // Tanggal pengiriman
            $table->date('date');

            // User pembuat (boleh null, kalau user dihapus jadi null)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_notes');
    }
};