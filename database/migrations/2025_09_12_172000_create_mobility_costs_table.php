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
        Schema::create('mobility_costs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->nullable()->constrained()->onDelete('cascade');
    $table->string('type'); // transport, lodging, etc.
    $table->decimal('amount', 15, 2);
    $table->date('date');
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
        Schema::dropIfExists('mobility_costs');
    }
};
