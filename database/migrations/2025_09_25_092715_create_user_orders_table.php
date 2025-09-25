<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_orders', function (Blueprint $table) {
            $table->id();

            // relasi ke invoices (opsional nullable)
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->cascadeOnDelete();

            // detail order
            $table->string('product_name'); // wajib
            $table->text('description')->nullable();
            $table->string('note')->nullable();

            // transaksi
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_orders');
    }
};
