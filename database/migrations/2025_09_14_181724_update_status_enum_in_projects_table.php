<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
{
    DB::statement("ALTER TABLE projects MODIFY COLUMN status 
        ENUM('pengajuan','negosiasi','deal','progress','selesai','cancelled') 
        DEFAULT 'pengajuan'");
}

public function down(): void
{
    DB::statement("ALTER TABLE projects MODIFY COLUMN status 
        ENUM('pengajuan','deal','progress','selesai','cancelled') 
        DEFAULT 'pengajuan'");
}

};
