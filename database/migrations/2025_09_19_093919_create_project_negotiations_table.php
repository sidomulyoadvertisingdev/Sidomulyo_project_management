<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('project_negotiations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('offer', 15, 2);   // harga hasil negosiasi
            $table->text('notes')->nullable(); // catatan negosiasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_negotiations');
    }
};
