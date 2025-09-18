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
    public function up()
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->decimal('pph', 15, 2)->default(0);
        $table->decimal('ppn', 15, 2)->default(0);
        $table->decimal('total_after_tax', 15, 2)->default(0);
    });
}

public function down()
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->dropColumn(['pph', 'ppn', 'total_after_tax']);
    });
}

};
