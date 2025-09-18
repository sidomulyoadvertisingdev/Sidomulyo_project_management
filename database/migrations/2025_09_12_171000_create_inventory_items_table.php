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
        Schema::create('inventory_items', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->integer('quantity')->default(0);
    $table->decimal('unit_price', 15, 2)->default(0);
    $table->timestamps();
});
    Schema::table('invoices', function (Blueprint $table) {
    $table->decimal('amount_paid', 15, 2)->default(0);
    });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inventory_items');
    }
};
