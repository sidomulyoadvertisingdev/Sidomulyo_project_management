<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Project;
use App\Models\MarketingShare;
use App\Services\Activities\ActivityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarketingDashboardController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $user   = Auth::user();
        $userId = $user->id;

        /**
         * 📊 Ringkasan keuangan khusus user ini
         */
        $income = Invoice::where('status', 'paid')
            ->where('user_id', $userId)
            ->whereBetween('updated_at', [$from, $to])
            ->sum(fn($inv) => ($inv->amount - ($inv->pph ?? 0)));

        $ppnBalance = Invoice::where('status', 'paid')
            ->where('user_id', $userId)
            ->whereBetween('updated_at', [$from, $to])
            ->sum('ppn');

        $expenses = Expense::where('status', 'approved')
            ->where('user_id', $userId)
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        $grossProfit = $income;
        $netProfit   = $income - $expenses;

        /**
         * 📈 Data grafik bulanan
         */
        $incomeChart = Invoice::where('status', 'paid')
            ->where('user_id', $userId)
            ->get()
            ->filter(fn($item) => $item->updated_at)
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum(fn($inv) => $inv->amount - ($inv->pph ?? 0)));

        $ppnChart = Invoice::where('status', 'paid')
            ->where('user_id', $userId)
            ->get()
            ->filter(fn($item) => $item->updated_at)
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum('ppn'));

        $expenseChart = Expense::where('status', 'approved')
            ->where('user_id', $userId)
            ->get()
            ->filter(fn($item) => $item->approved_at)
            ->groupBy(fn($item) => $item->approved_at->format('Y-m'))
            ->map(fn($group) => $group->sum('amount'));

        /**
         * 📂 Data per proyek
         */
        $projects = Project::where('user_id', $userId)
            ->withSum('invoices', 'amount')
            ->withSum('expenses', 'amount')
            ->get()
            ->map(function ($project) {
                $income  = $project->invoices_sum_amount ?? 0;
                $expense = $project->expenses_sum_amount ?? 0;
                $project->profit = $income - $expense;
                return $project;
            });

        /**
         * 💰 Komisi Marketing
         */
        $shareQuery = MarketingShare::whereBetween('created_at', [$from, $to]);

        // 🔒 Filter berdasarkan role
        if (! $user->hasRole('Super Admin')) {
            $shareQuery->where('user_id', $userId);
        }

        // Total komisi (baik paid maupun pending)
        $komisiTotal = (clone $shareQuery)->sum('amount');

        // Komisi sudah dibayar
        $komisiPaid = (clone $shareQuery)->where('status', 'paid')->sum('amount');

        // Komisi belum dibayar (pending/unpaid)
        $komisiUnpaid = (clone $shareQuery)
            ->whereIn('status', ['pending', 'unpaid'])
            ->sum('amount');

        /**
         * 🔔 Aktivitas terbaru
         */
        $activities = ActivityService::getAllActivities(10, $userId);

        /**
         * 📤 Kirim ke view
         */
        return view('dashboard.marketing', compact(
            'from',
            'to',
            'income',
            'ppnBalance',
            'expenses',
            'grossProfit',
            'netProfit',
            'incomeChart',
            'ppnChart',
            'expenseChart',
            'projects',
            'komisiTotal',
            'komisiPaid',
            'komisiUnpaid',
            'activities'
        ));
    }
}
