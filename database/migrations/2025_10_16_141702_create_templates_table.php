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
        Schema::create('templates', function (Blueprint $table) {
  $table->id();
  $table->string('name');
  $table->string('slug')->unique();
  $table->json('meta')->nullable(); // config template (warna, font, dsb)
  $table->string('thumbnail')->nullable();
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
        Schema::dropIfExists('templates');
    }
};
