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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Relasi ke clients
            $table->foreignId('client_id')
                ->nullable()
                ->constrained('clients')
                ->nullOnDelete();

            // Relasi ke users (marketing / owner)
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Informasi project
            $table->string('name');
            $table->text('description')->nullable();

            // Harga penawaran
            $table->decimal('offer', 15, 2)->default(0);

            // Terms (bisa JSON atau string teks yang diserialisasi)
            $table->json('terms')->nullable();

            // Jadwal
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Status project
            $table->enum('status', [
                'pengajuan',
                'negosiasi',
                'deal',
                'progress',
                'selesai',
                'cancelled'
            ])->default('pengajuan');

            $table->timestamps();
            $table->softDeletes(); // biar bisa soft delete
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
