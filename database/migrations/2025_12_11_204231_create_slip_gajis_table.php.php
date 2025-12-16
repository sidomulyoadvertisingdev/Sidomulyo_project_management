<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('slip_gajis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            $table->string('month'); // 2025-01
            $table->integer('basic_salary')->default(0);
            $table->integer('overtime_pay')->default(0);
            $table->integer('deductions')->default(0);
            $table->integer('total_salary')->default(0);

            $table->foreignId('generated_by')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('slip_gajis');
    }
};
