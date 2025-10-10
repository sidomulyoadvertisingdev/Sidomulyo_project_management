<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use OpenAI\Laravel\Facades\OpenAI;
use Exception;

class TestOpenAICommand extends Command
{
    /**
     * Nama command yang dipanggil lewat terminal
     *
     * @var string
     */
    protected $signature = 'ai:test';

    /**
     * Deskripsi singkat command
     *
     * @var string
     */
    protected $description = '🔍 Test koneksi API OpenAI dan validasi respon model GPT';

    /**
     * Jalankan perintah
     */
    public function handle()
    {
        $this->info('🚀 Mengetes koneksi ke OpenAI...');

        try {
            // Tes sederhana menggunakan chat API
            $response = OpenAI::chat()->create([
                'model' => 'gpt-3.5-turbo', // bisa diganti ke gpt-4o-mini kalau kamu punya akses
                'messages' => [
                    ['role' => 'user', 'content' => 'Halo, apakah koneksi OpenAI saya aktif?'],
                ],
            ]);

            $message = $response['choices'][0]['message']['content'] ?? 'Tidak ada respon dari model.';
            $this->newLine();
            $this->info('✅ OpenAI API Berhasil Terhubung!');
            $this->line('💬 Respon dari model:');
            $this->comment($message);

        } catch (Exception $e) {
            $this->newLine();
            $this->error('❌ Gagal menghubungi OpenAI API');
            $this->error('Pesan error: ' . $e->getMessage());

            $this->newLine();
            $this->line('🔎 Cek hal-hal berikut:');
            $this->line('- Pastikan API key di .env: OPENAI_API_KEY=sk-xxxxxxx');
            $this->line('- Server kamu punya koneksi internet (outbound)');
            $this->line('- Package openai-php/laravel sudah diinstal');
        }
    }
}
