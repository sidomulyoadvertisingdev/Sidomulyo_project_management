<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            if (!Schema::hasColumn('expenses', 'category')) {
                $table->string('category', 100)->nullable()->after('project_id');
            }
            if (!Schema::hasColumn('expenses', 'fund_source')) {
                $table->string('fund_source', 150)->nullable()->after('category');
            }
            if (!Schema::hasColumn('expenses', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('fund_source')->constrained()->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['category', 'fund_source', 'user_id']);
        });
    }
};
