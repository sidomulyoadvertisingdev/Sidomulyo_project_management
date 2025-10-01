<?php

namespace App\Services;

use App\Models\Project;
use App\Models\MarketingShare;
use App\Models\MarketingRule;

class MarketingShareService
{
    /**
     * 📌 Generate otomatis pembagian hasil
     */
    public function generateShares()
    {
        $projects = Project::with(['invoices', 'productions', 'expenses'])
            ->whereHas('invoices', fn($q) => $q->where('status', 'paid')) // sudah lunas
            ->whereHas('productions', fn($q) => $q->where('status', 'done')) // produksi selesai
            ->get();

        foreach ($projects as $project) {
            $netProfit = $project->invoices->sum('amount') - $project->expenses->sum('amount');

            // Ambil aturan marketing
            $rules = MarketingRule::all();

            foreach ($rules as $rule) {
                MarketingShare::firstOrCreate(
                    [
                        'project_id' => $project->id,
                        'user_id'    => $rule->user_id,
                    ],
                    [
                        'percentage' => $rule->percentage,
                        'amount'     => ($netProfit * $rule->percentage / 100),
                        'status'     => 'pending', // ✅ hanya pending
                    ]
                );
            }
        }
    }
}
