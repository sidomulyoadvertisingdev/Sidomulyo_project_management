<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('work_schedules', function (Blueprint $table) {
            $table->id();

            // Relasi ke user
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Nama Shift (Shift Pagi, Shift Siang, Shift Malam, dll)
            $table->string('shift_name')->nullable();

            // Jam kerja
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();

            // Jam istirahat
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();

            // Apakah absensi diperbolehkan saat istirahat?
            $table->boolean('allow_attendance_during_break')->default(true);

            // Apakah jadwal aktif?
            $table->boolean('active')->default(true);

            $table->timestamps();

            // Setiap user hanya boleh punya 1 jadwal aktif
            $table->unique('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_schedules');
    }
};
