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
        Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->onDelete('cascade');
    $table->string('invoice_number')->unique();
    $table->decimal('amount', 15, 2);
    $table->date('issue_date');
    $table->date('due_date');
    $table->enum('status', ['unpaid','paid','overdue'])->default('unpaid');
    $table->softDeletes(); // 👈 tambahkan ini
    $table->timestamps();
});

Schema::table('projects', function (Blueprint $table) {
    $table->softDeletes();
});


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
    
};
