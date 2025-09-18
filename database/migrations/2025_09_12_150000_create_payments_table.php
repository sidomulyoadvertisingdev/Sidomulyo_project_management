<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relasi ke invoices
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');

            // Relasi ke users (siapa yang mencatat pembayaran)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

            // Data pembayaran
            $table->decimal('amount', 15, 2);
            $table->date('payment_date');
            $table->string('method')->nullable(); // e.g. cash, transfer
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
