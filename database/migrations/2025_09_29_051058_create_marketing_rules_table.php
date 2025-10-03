<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('marketing_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // marketing user
            $table->decimal('percentage', 5, 2)->default(0); // % profit
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('marketing_rules');
    }
};
