<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Project;

class FixPoFiles extends Command
{
    /**
     * Nama command.
     *
     * @var string
     */
    protected $signature = 'fix:po-files';

    /**
     * Deskripsi.
     *
     * @var string
     */
    protected $description = 'Periksa semua file PO project dan pastikan bisa diakses via storage link';

    /**
     * Jalankan command.
     */
    public function handle()
    {
        $this->info("🔍 Mengecek semua file PO...");

        // Pastikan storage link ada
        if (!file_exists(public_path('storage'))) {
            $this->warn("⚠️ Storage symlink belum ada. Membuat link...");
            $this->call('storage:link');
        }

        $projects = Project::whereNotNull('po_file')->get();

        if ($projects->isEmpty()) {
            $this->info("✅ Tidak ada project dengan file PO.");
            return;
        }

        foreach ($projects as $project) {
            $path = 'public/' . $project->po_file;

            if (!Storage::exists($path)) {
                $this->error("❌ File hilang untuk Project #{$project->id} ({$project->name}): {$project->po_file}");
            } else {
                $url = asset('storage/' . $project->po_file);
                $this->info("✅ Project #{$project->id} ({$project->name}) → File OK: {$url}");
            }
        }

        $this->info("🚀 Pengecekan selesai.");
    }
}
