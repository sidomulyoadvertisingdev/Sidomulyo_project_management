<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesTable extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // Relasi opsional ke conversation (berguna untuk grup/percakapan terpisah)
            $table->foreignId('conversation_id')->nullable()->constrained()->onDelete('cascade');

            // Relasi customer (tetap seperti versi kamu)
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');

            // Jika ada agent/user yang mengirim dari sisi internal
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sender_name')->nullable();

            // nomor pengirim / penerima (WhatsApp)
            $table->string('from')->nullable();
            $table->string('to')->nullable();

            // isi pesan
            $table->text('body')->nullable();

            // tipe pesan: text, image, template, document, etc.
            $table->string('type')->default('text');

            // boolean kompatibilitas dengan implementasi kamu
            $table->boolean('is_incoming')->default(true);

            // arah pesan yang lebih eksplisit (in/out)
            $table->enum('direction', ['in', 'out'])->default('in');

            // status lokal (sending, sent, delivered, read, failed)
            $table->string('status')->default('sent');

            // id pesan dari WhatsApp (untuk mapping webhook status)
            $table->string('whatsapp_message_id')->nullable()->index();

            // link/penyimpanan media bila ada
            $table->string('media_url')->nullable();

            // meta untuk menyimpan payload raw / json dari provider (e.g. whatsapp response)
            $table->json('meta')->nullable();

            // waktu delivered / read jika tersedia dari webhook
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages');
    }
}
