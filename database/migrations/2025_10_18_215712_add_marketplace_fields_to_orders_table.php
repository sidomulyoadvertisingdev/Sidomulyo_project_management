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
    Schema::table('orders', function (Blueprint $table) {
        $table->unsignedBigInteger('product_id')->nullable()->after('user_id');
        $table->integer('quantity')->nullable();
        $table->decimal('length', 8, 2)->nullable();
        $table->decimal('width', 8, 2)->nullable();
        $table->text('order_note')->nullable();
        $table->json('variants')->nullable();
        $table->string('design_file')->nullable();
        $table->decimal('total_price', 15, 2)->nullable();
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn([
            'product_id', 'quantity', 'length', 'width',
            'order_note', 'variants', 'design_file', 'total_price'
        ]);
    });
}

};
