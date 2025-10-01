<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Relasi ke project
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            // Data invoice
            $table->string('invoice_number')->unique();
            $table->decimal('amount', 15, 2);
            $table->date('issue_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status')->default('unpaid'); // unpaid, paid, overdue

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
