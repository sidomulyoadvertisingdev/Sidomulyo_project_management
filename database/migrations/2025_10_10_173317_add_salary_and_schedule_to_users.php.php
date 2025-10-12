<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'hourly_rate')) {
                $table->decimal('hourly_rate', 15, 2)->default(0)->after('password');
            }
            if (!Schema::hasColumn('users', 'work_schedule_id')) {
                $table->foreignId('work_schedule_id')->nullable()->after('hourly_rate')
                    ->constrained('work_schedules')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'work_schedule_id')) {
                $table->dropConstrainedForeignId('work_schedule_id');
            }
            if (Schema::hasColumn('users', 'hourly_rate')) {
                $table->dropColumn('hourly_rate');
            }
        });
    }
};
