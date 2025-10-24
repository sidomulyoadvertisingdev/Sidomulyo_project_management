<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_marketplace_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_marketplace_id')->constrained()->onDelete('cascade');
            $table->string('name'); // nama varian: contoh "Merah", "Ukuran XL"
            $table->integer('price')->default(0); // harga khusus varian
            $table->integer('stock')->default(0); // stok khusus varian
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_marketplace_variants');
    }
};
