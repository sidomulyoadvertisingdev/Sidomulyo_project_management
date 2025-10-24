<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_marketplace_images', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel utama produk marketplace
            $table->foreignId('product_marketplace_id')
                ->constrained('product_marketplaces')
                ->onDelete('cascade')      // hapus otomatis kalau produk dihapus
                ->index();                 // untuk mempercepat query relasi

            // Path gambar (misal: storage/marketplace/products/xxxx.jpg)
            $table->string('image')->nullable();

            // Tambahan: urutan gambar di galeri (opsional untuk UI drag & drop)
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_marketplace_images');
    }
};
