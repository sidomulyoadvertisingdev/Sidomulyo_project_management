<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Struktur:
     * carts → keranjang utama (per user)
     * cart_items → isi keranjang (produk marketplace / reseller)
     */
    public function up(): void
    {
        // ✅ 1. Buat tabel carts (hanya kalau belum ada)
        if (!Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->constrained()
                    ->cascadeOnDelete();
                $table->timestamps();
            });
        }

        // ✅ 2. Buat tabel cart_items (jika belum ada)
        if (!Schema::hasTable('cart_items')) {
            Schema::create('cart_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cart_id')
                    ->constrained('carts')
                    ->cascadeOnDelete();
                
                // Produk fleksibel (bisa dari dua tabel berbeda)
                $table->nullableMorphs('productable'); // product_marketplace / product_reseller
                
                $table->integer('qty')->default(1);
                $table->decimal('price', 12, 2);
                $table->json('options')->nullable(); // misal ukuran, warna, finishing, dsb.
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ✅ Drop tabel dengan urutan aman
        if (Schema::hasTable('cart_items')) {
            Schema::dropIfExists('cart_items');
        }

        if (Schema::hasTable('carts')) {
            Schema::dropIfExists('carts');
        }
    }
};
