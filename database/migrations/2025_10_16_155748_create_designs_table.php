<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('product_marketplaces')->nullOnDelete();
            $table->string('canva_design_id')->unique(); // ID dari Canva
            $table->string('design_name')->nullable();
            $table->string('preview_url')->nullable(); // Thumbnail dari Canva
            $table->text('design_url')->nullable(); // URL langsung ke Canva
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};
