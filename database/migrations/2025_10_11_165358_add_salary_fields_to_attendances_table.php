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
    Schema::table('attendances', function (Blueprint $table) {
        $table->decimal('work_hours', 5, 2)->nullable();
        $table->decimal('hourly_rate', 10, 2)->nullable();
        $table->decimal('overtime_rate', 10, 2)->nullable();
        $table->decimal('overtime_hours', 5, 2)->nullable();
        $table->decimal('daily_salary', 12, 2)->nullable();
        $table->decimal('overtime_salary', 12, 2)->nullable();
        $table->decimal('total_salary', 12, 2)->nullable();
        $table->integer('late_minutes')->default(0);
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('attendances', function (Blueprint $table) {
            //
        });
    }
};
