<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Project;
use App\Services\Activities\ActivityService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        /**
         * 📊 Hitung ringkasan keuangan
         */
        $income = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->get()
            ->sum(fn($inv) => ($inv->amount - ($inv->pph ?? 0)));

        $ppnBalance = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->sum('ppn');

        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        $grossProfit = $income;
        $netProfit   = $income - $expenses;

        /**
         * 📈 Data grafik bulanan
         */
        $incomeChart = Invoice::where('status', 'paid')
            ->get()
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum(fn($inv) => $inv->amount - ($inv->pph ?? 0)));

        $ppnChart = Invoice::where('status', 'paid')
            ->get()
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum('ppn'));

        $expenseChart = Expense::where('status', 'approved')
            ->get()
            ->groupBy(fn($item) => $item->approved_at->format('Y-m'))
            ->map(fn($group) => $group->sum('amount'));

        /**
         * 📂 Data per proyek
         */
        $projects = Project::withSum('invoices', 'amount')
            ->withSum('expenses', 'amount')
            ->get()
            ->map(function ($project) {
                $income  = $project->invoices_sum_amount ?? 0;
                $expense = $project->expenses_sum_amount ?? 0;
                $project->profit = $income - $expense;
                return $project;
            });

        /**
         * 💰 Gabungan transaksi
         */
        $invoices = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->get()
            ->map(fn($i) => (object)[
                'date'    => $i->updated_at,
                'income'  => ($i->amount - ($i->pph ?? 0)),
                'expense' => 0,
            ]);

        $expensesList = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->get()
            ->map(fn($e) => (object)[
                'date'    => $e->approved_at,
                'income'  => 0,
                'expense' => $e->amount,
            ]);

        $transactions = $invoices->merge($expensesList)
            ->sortBy('date')
            ->values();

        /**
         * 🔔 Aktivitas terbaru (project & invoice)
         */
        $activities = ActivityService::getAllActivities(10);

        /**
         * 📤 Kirim ke view
         */
        return view('dashboard.index', compact(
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
            'transactions',
            'activities'
        ));
    }
}
