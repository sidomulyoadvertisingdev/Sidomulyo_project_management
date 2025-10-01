<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_note_items', function (Blueprint $table) {
            $table->id();

            // FK ke delivery_notes
            $table->foreignId('delivery_note_id')
                ->constrained('delivery_notes')
                ->onDelete('cascade');

            // FK ke project_products
            $table->foreignId('project_product_id')
                ->constrained('project_products')
                ->onDelete('cascade');

            // FK ke products (redundant tapi berguna untuk histori)
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');

            // Qty tidak boleh minus
            $table->unsignedInteger('qty')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_note_items');
    }
};
