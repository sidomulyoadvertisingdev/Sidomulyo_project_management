<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('marketing_shares', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->decimal('percentage', 5, 2);
    $table->decimal('amount', 15, 2)->default(0);
    $table->enum('status', ['pending', 'paid'])->default('pending'); // ✅ hanya 2 pilihan
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_shares');
    }
};
