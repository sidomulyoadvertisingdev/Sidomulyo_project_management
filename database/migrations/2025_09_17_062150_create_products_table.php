<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // Nama produk
            $table->enum('type', ['M1', 'M2']);              // Jenis produk
            $table->integer('stock')->default(0);            // Jumlah stok
            $table->decimal('unit_price', 15, 2)->default(0);// Harga satuan
            $table->text('description')->nullable();         // Deskripsi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
