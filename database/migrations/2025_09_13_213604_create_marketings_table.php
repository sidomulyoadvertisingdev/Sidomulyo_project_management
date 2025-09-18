<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('marketings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'manager', 'staff'])->default('staff'); // tambahan
            $table->rememberToken();
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketings');
    }
};
