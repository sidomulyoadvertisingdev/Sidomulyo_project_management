<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Violation;
use App\Models\SpNotice;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class CheckDiscipline extends Command
{
    protected $signature = 'discipline:check';
    protected $description = 'Check discipline rules and auto-generate SP when thresholds reached';

    public function handle()
    {
        $cfg = config('discipline');

        // 1) 3x ringan in X days -> create SP1
        $lightWindow = now()->subDays($cfg['light_to_medium']['days']);
        $lightThreshold = $cfg['light_to_medium']['count'];

        $lightGroups = Violation::where('level','ringan')
            ->where('occurred_at', '>=', $lightWindow)
            ->selectRaw('employee_id, count(*) as cnt')
            ->groupBy('employee_id')
            ->having('cnt','>=',$lightThreshold)
            ->get();

        foreach ($lightGroups as $g) {
            // check existing SP1 in last 90 days to avoid duplicates
            $exists = SpNotice::where('employee_id',$g->employee_id)
                ->where('sp_type','SP1')
                ->where('issued_at','>=', now()->subDays($cfg['suppress_duplicate_days']))
                ->exists();

            if ($exists) continue;

            SpNotice::create([
                'employee_id' => $g->employee_id,
                'sp_type' => 'SP1',
                'description' => "Terdeteksi {$g->cnt} pelanggaran ringan dalam {$cfg['light_to_medium']['days']} hari. Otomatis dihasilkan oleh sistem.",
                'basis' => 'SOP Kedisiplinan',
                'issued_by' => 1, // system owner id - sesuaikan
                'issued_at' => now(),
            ]);

            Log::info("SP1 auto-generated for employee {$g->employee_id}");
        }

        // 2) 2x sedang in X days -> SP1 (example)
        $medWindow = now()->subDays($cfg['medium_to_sp1']['days']);
        $medThreshold = $cfg['medium_to_sp1']['count'];

        $medGroups = Violation::where('level','sedang')
            ->where('occurred_at', '>=', $medWindow)
            ->selectRaw('employee_id, count(*) as cnt')
            ->groupBy('employee_id')
            ->having('cnt','>=',$medThreshold)
            ->get();

        foreach ($medGroups as $g) {
            $exists = SpNotice::where('employee_id',$g->employee_id)
                ->where('sp_type','SP1')
                ->where('issued_at','>=', now()->subDays($cfg['suppress_duplicate_days']))
                ->exists();

            if ($exists) continue;

            SpNotice::create([
                'employee_id' => $g->employee_id,
                'sp_type' => 'SP1',
                'description' => "Terdeteksi {$g->cnt} pelanggaran sedang dalam {$cfg['medium_to_sp1']['days']} hari. Otomatis dihasilkan oleh sistem.",
                'basis' => 'SOP Kedisiplinan',
                'issued_by' => 1,
                'issued_at' => now(),
            ]);

            Log::info("SP1 auto-generated for employee {$g->employee_id} (medium rule)");
        }

        $this->info('Discipline check completed.');
        return 0;
    }
}
