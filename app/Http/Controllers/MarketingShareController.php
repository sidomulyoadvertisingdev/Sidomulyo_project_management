<?php

namespace App\Http\Controllers;

use App\Models\MarketingShare;
use App\Models\Expense;
use App\Models\MarketingRule;
use App\Services\MarketingShareService;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleEnum;

class MarketingShareController extends Controller
{
    protected $service;

    public function __construct(MarketingShareService $service)
    {
        $this->middleware('auth');
        $this->service = $service;
    }

    /**
     * 📌 List bagi hasil marketing
     */
    public function index()
    {
        // Generate otomatis sebelum tampilkan data
        $this->service->generateShares();

        $query = MarketingShare::with(['project.client', 'user'])
            ->latest();

        // ✅ Kalau user adalah Marketing, hanya tampilkan bagi hasil miliknya
        if (Auth::user()->hasRole(RoleEnum::MARKETING)) {
            $query->where('user_id', Auth::id());
        }

        $shares = $query->paginate(10);

        // 🔥 Hitung ulang komisi berdasarkan aturan dari MarketingRule
        foreach ($shares as $share) {
            if ($share->project) {
                // total nilai proyek (hanya invoice dibayar)
                $projectValue = $share->project->invoices()
                    ->where('status', 'paid')
                    ->sum('amount');

                // biaya produksi (hanya expenses kategori Produksi yang approved)
                $productionCost = $share->project->expenses()
                    ->where('status', 'approved')
                    ->where('category', 'Produksi')
                    ->sum('amount');

                // laba bersih
                $bersih = $projectValue - $productionCost;

                // ambil persentase komisi dari marketing_rules
                $rule = MarketingRule::where('user_id', $share->user_id)->first();
                $commission = $rule ? $rule->percentage : 10;

                $share->calculated_amount = max(0, $bersih * ($commission / 100));
            } else {
                $share->calculated_amount = 0;
            }
        }

        return view('marketing.shares.index', compact('shares'));
    }

    /**
     * 📌 Tandai bagi hasil sudah dibayar + catat ke pengeluaran
     */
    public function markAsPaid(MarketingShare $share)
    {
        if ($share->status === 'paid') {
            return redirect()->route('marketing_shares.index')
                ->with('info', 'ℹ️ Bagi hasil marketing ini sudah ditandai sebagai dibayar sebelumnya.');
        }

        // ✅ Cegah user Marketing menandai milik orang lain
        if (Auth::user()->hasRole(RoleEnum::MARKETING) && $share->user_id !== Auth::id()) {
            return redirect()->route('marketing_shares.index')
                ->with('error', '🚫 Kamu tidak bisa menandai bagi hasil milik marketing lain.');
        }

        // 🔥 Hitung ulang komisi berdasarkan aturan dari marketing_rules
        $projectValue = $share->project->invoices()
            ->where('status', 'paid')
            ->sum('amount');

        $productionCost = $share->project->expenses()
            ->where('status', 'approved')
            ->where('category', 'Produksi')
            ->sum('amount');

        $bersih = $projectValue - $productionCost;

        $rule = MarketingRule::where('user_id', $share->user_id)->first();
        $commission = $rule ? $rule->percentage : 10;

        $calculatedAmount = max(0, $bersih * ($commission / 100));

        // 1️⃣ Update status share + simpan nilai komisi final
        $share->update([
            'status' => 'paid',
            'amount' => $calculatedAmount,
        ]);

        // 2️⃣ Catat ke tabel expenses (otomatis approved)
        Expense::create([
            'project_id'   => $share->project_id,
            'user_id'      => Auth::id(),
            'category'     => 'Marketing Share',
            'description'  => 'Pembayaran komisi marketing untuk ' . ($share->user->name ?? 'User'),
            'amount'       => $calculatedAmount,
            'status'       => 'approved',
        ]);

        return redirect()->route('marketing_shares.index')
            ->with('success', '✅ Komisi marketing ditandai sudah dibayar & dicatat sebagai pengeluaran.');
    }
}
