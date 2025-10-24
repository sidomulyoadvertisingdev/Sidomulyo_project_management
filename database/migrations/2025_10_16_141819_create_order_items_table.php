<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // 🧾 Tabel utama: orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('number')->unique();
            $table->string('status')->default('pending'); // pending, paid, processing, shipped, completed, canceled
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->json('shipping_address')->nullable();
            $table->timestamps();
        });

        // 📦 Tabel detail: order_items
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            // Relasi produk (bisa marketplace / reseller)
            $table->nullableMorphs('productable');

            // Informasi produk saat dipesan (snapshot)
            $table->string('name');
            $table->integer('qty')->default(1);
            $table->decimal('price', 12, 2)->default(0);

            // 🧩 Field tambahan untuk marketplace
            $table->decimal('length', 8, 2)->nullable();     // panjang
            $table->decimal('width', 8, 2)->nullable();      // lebar
            $table->decimal('area', 8, 2)->nullable();       // hasil luas
            $table->json('variants')->nullable();            // varian tambahan
            $table->string('design_file')->nullable();       // file desain customer
            $table->text('note')->nullable();                // catatan pemesanan

            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
