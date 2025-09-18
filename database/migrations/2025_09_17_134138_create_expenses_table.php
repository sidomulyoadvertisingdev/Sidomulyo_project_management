<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('cascade'); // terkait project
            $table->string('description'); // deskripsi pengeluaran
            $table->decimal('amount', 15, 2); // jumlah uang
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // status
            $table->timestamp('approved_at')->nullable(); // kapan disetujui
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
