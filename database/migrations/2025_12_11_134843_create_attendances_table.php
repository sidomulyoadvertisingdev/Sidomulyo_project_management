<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // optional shift snapshot
            $table->foreignId('work_schedule_id')
                ->nullable()
                ->constrained('work_schedules')
                ->nullOnDelete();

            // 🔥 FIX: sesuaikan enum dengan type API terbaru
            $table->enum('type', [
                'checkin',
                'checkout',
                'break_start',
                'break_end'
            ]);

            // status absensi opsional
            $table->enum('status', [
                'success',
                'late',
                'early_leave',
                'break',
                'absent'
            ])->default('success');

            $table->string('photo')->nullable();

            // GPS
            $table->decimal('latitude', 11, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('accuracy', 8, 2)->nullable();

            // snapshot jadwal kerja waktu absen
            $table->json('schedule_snapshot')->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('time')->useCurrent();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};
