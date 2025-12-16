<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('overtime_requests', function (Blueprint $table) {
            $table->id();

            // Relasi ke user pengaju lembur
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Tanggal & jam lembur
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');

            // Total menit lembur (akan dihitung otomatis)
            $table->integer('total_minutes')->default(0);

            // Alasan lembur
            $table->string('reason')->nullable();

            // File bukti lembur (foto)
            $table->string('proof')->nullable(); // 🔥 DITAMBAHKAN

            // Status pengajuan
            $table->string('status')->default('pending'); 
            // pending | approved | rejected

            // Informasi approval
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_requests');
    }
};
