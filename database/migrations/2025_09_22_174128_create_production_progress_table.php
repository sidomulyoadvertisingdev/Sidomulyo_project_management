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
    Schema::create('production_progress', function (Blueprint $table) {
    $table->id();
    $table->foreignId('production_id')->constrained()->onDelete('cascade'); 
    $table->string('title'); // contoh: "Pembuatan rangka", "Pemasangan pintu"
    $table->text('description')->nullable(); // detail update
    $table->string('status')->default('in_progress'); // in_progress / done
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
        Schema::dropIfExists('production_progress');
    }
};
