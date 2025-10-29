<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // ✅ Cek dulu biar gak error "Duplicate column"
            if (!Schema::hasColumn('projects', 'notes')) {
                $table->text('notes')->nullable()->after('offer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'notes')) {
                $table->dropColumn('notes');
            }
        });
    }
};
