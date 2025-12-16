<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {

            $table->id();

            // Relasi ke users
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            /* ========================
            |  DATA PRIBADI
            =========================*/
            $table->string('nip')->nullable();                    // Nomor induk pegawai
            $table->string('nik')->nullable();                    // Nomor KTP
            $table->string('gender')->nullable();                 // L / P
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('marital_status')->nullable();         // single, married, etc.

            /* ========================
            |  DATA PEKERJAAN
            =========================*/
            $table->string('position')->nullable();               // Jabatan
            $table->string('department')->nullable();             // Departemen
            $table->string('employment_status')->default('active'); // active, resigned, contract
            $table->date('join_date')->nullable();
            $table->date('end_date')->nullable()->comment('Jika kontrak');

            /* ========================
            |  KOMPENSASI
            =========================*/
            $table->decimal('base_salary', 15, 2)->default(0);    // Gaji pokok
            $table->decimal('meal_allowance', 15, 2)->default(0);
            $table->decimal('transport_allowance', 15, 2)->default(0);
            $table->decimal('other_allowance', 15, 2)->default(0);

            /* ========================
            |  JAM KERJA / SHIFT
            =========================*/
            $table->string('shift_type')->nullable();             // pagi / siang / malam
            $table->boolean('is_shift')->default(false);

            /* ========================
            |  STATUS INTERNAL
            =========================*/
            $table->boolean('active')->default(true);
            $table->softDeletes();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};
