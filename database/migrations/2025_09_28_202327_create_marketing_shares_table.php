<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('marketing_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // user marketing
            $table->foreignId('project_id')->constrained()->onDelete('cascade'); // project
            $table->decimal('percentage', 5, 2); // % komisi (misal 10.00)
            $table->decimal('amount', 15, 2)->default(0); // nominal hasil komisi
            $table->enum('status', ['pending', 'paid'])->default('pending'); // status pembayaran
            $table->timestamps();
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_shares');
    }
};
