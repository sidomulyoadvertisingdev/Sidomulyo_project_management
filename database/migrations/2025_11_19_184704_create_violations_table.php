<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('violations', function (Blueprint $table) {
            $table->id();

            // Relasi karyawan
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Tingkat pelanggaran: Ringan / Sedang / Berat
            $table->enum('type', ['Ringan', 'Sedang', 'Berat']);

            // Level SP: SP1 / SP2 / SP3
            $table->enum('level', ['SP1', 'SP2', 'SP3'])->default('SP1');

            // Tanggal pelanggaran
            $table->date('date');

            // Catatan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('violations');
    }
};
