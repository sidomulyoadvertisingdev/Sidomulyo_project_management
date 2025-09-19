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
        Schema::create('project_products', function (Blueprint $table) {
            $table->id();

            // Relasi ke project & produk
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            // Detail pesanan
            $table->integer('quantity')->default(1);       // pcs
            $table->decimal('width', 10, 2)->default(0);   // panjang/lebar
            $table->decimal('height', 10, 2)->default(0);  // tinggi / sisi lain
            $table->decimal('total_area', 12, 2)->default(0); // luas (otomatis dihitung)
            $table->decimal('price', 15, 2)->default(0);   // harga per unit
            $table->decimal('total_price', 20, 2)->default(0); // subtotal

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_products');
    }
};
