<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_notes', function (Blueprint $table) {
            $table->uuid('id')->primary(); // ✅ UUID sebagai primary key
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('number')->unique(); // nomor unik surat jalan (SJ-00001 dst.)
            $table->string('client_address');
            $table->json('items'); // daftar barang dalam JSON
            $table->date('date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_notes');
    }
};
