<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('type');                // jenis aktivitas (project_created, invoice_paid, dll)
            $table->string('title');               // judul singkat aktivitas
            $table->nullableMorphs('subject');     // relasi polymorphic ke project/invoice
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_read')->default(false); // status notifikasi dibaca/belum
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
