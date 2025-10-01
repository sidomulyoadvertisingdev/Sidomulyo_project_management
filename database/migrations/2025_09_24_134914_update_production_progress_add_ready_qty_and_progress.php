<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('production_progress', 'ready_qty')) {
                $table->integer('ready_qty')->default(0)->after('production_id');
            }

            if (!Schema::hasColumn('production_progress', 'progress')) {
                $table->integer('progress')->default(0)->after('ready_qty'); // persentase
            }
        });
    }

    public function down(): void
    {
        Schema::table('production_progress', function (Blueprint $table) {
            if (Schema::hasColumn('production_progress', 'ready_qty')) {
                $table->dropColumn('ready_qty');
            }
            if (Schema::hasColumn('production_progress', 'progress')) {
                $table->dropColumn('progress');
            }
        });
    }
};
