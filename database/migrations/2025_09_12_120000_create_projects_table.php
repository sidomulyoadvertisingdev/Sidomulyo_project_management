<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Matikan foreign key sementara agar drop aman
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('projects');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ✅ Buat ulang tabel projects
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('target_user_id')->nullable()->constrained('users')->nullOnDelete();
            
            // 💰 ENUM status sesuai alur yang sudah kita sepakati
            $table->enum('status', [
                'pengajuan',   // saat user pertama kali buat project
                'negosiasi',   // ketika sedang tawar menawar harga
                'deal',        // ketika disetujui & siap lanjut PO
                'progress',    // sedang dikerjakan
                'selesai',     // project selesai
                'cancelled',   // dibatalkan
                'diterima'     // admin terima project
            ])->default('pengajuan');

            $table->enum('terms', ['cash', 'tempo'])->default('cash');
            $table->boolean('is_tempo')->default(false);
            $table->date('tempo_due_date')->nullable(); // jatuh tempo pembayaran
            $table->decimal('offer', 15, 2)->default(0); // harga penawaran
            $table->text('notes')->nullable();

            // info penerimaan negosiasi
            $table->foreignId('accepted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('accepted_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('projects');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
