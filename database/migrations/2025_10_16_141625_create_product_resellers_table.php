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
    public function up()
    {
        Schema::create('product_resellers', function (Blueprint $table) {
  $table->id();
  $table->foreignId('category_id')->constrained()->cascadeOnDelete();
  $table->string('name');
  $table->string('slug')->unique();
  $table->text('description')->nullable();
  $table->decimal('price_reseller', 12, 2);
  $table->integer('stock')->default(0);
  $table->string('image')->nullable();
  $table->json('specifications')->nullable();
  $table->boolean('active')->default(true);
  $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_resellers');
    }
};
