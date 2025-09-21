<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        // ✅ Total pendapatan = amount - pph (tanpa PPN)
        $income = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->get()
            ->sum(fn($inv) => ($inv->amount - ($inv->pph ?? 0)));

        // ✅ Total PPN (hanya saldo PPN keluaran)
        $ppnBalance = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->sum('ppn');

        // ✅ Total pengeluaran
        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        // ✅ Laba kotor & bersih
        $grossProfit = $income;
        $netProfit   = $income - $expenses;

        // ✅ Grafik pendapatan per bulan
        $incomeChart = Invoice::where('status', 'paid')
            ->get()
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum(fn($inv) => $inv->amount - ($inv->pph ?? 0)));

        // ✅ Grafik PPN per bulan
        $ppnChart = Invoice::where('status', 'paid')
            ->get()
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum('ppn'));

        // ✅ Grafik pengeluaran per bulan
        $expenseChart = Expense::where('status', 'approved')
            ->get()
            ->groupBy(fn($item) => $item->approved_at->format('Y-m'))
            ->map(fn($group) => $group->sum('amount'));

        // ✅ Data per project (untuk tabel & pie chart)
        $projects = Project::withSum('invoices', 'amount')
            ->withSum('expenses', 'amount')
            ->get()
            ->map(function ($project) {
                $income  = $project->invoices_sum_amount ?? 0;
                $expense = $project->expenses_sum_amount ?? 0;
                $project->profit = $income - $expense;
                return $project;
            });

        // ✅ Gabungan transaksi (untuk tabel)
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

        // ✅ Aktivitas project
        $projectActivities = Project::latest('updated_at')
            ->take(10)
            ->get()
            ->map(function ($p) {
                $type = match ($p->status) {
                    'deal'      => 'project_deal',
                    'cancelled' => 'project_cancel',
                    'negosiasi' => 'project_negosiasi',
                    default     => 'project_created',
                };
                return (object)[
                    'id'         => $p->id,
                    'type'       => $type,
                    'title'      => $p->name,
                    'created_at' => $p->updated_at,
                ];
            });

        // ✅ Aktivitas invoice
        $invoiceActivities = Invoice::latest('updated_at')
            ->take(10)
            ->get()
            ->map(function ($i) {
                $type = match ($i->status) {
                    'paid'     => 'invoice_paid',
                    'unpaid'   => 'invoice_created',
                    'overdue'  => 'invoice_overdue',
                    'partial'  => 'invoice_partial',
                    default    => 'invoice_cancel',
                };
                return (object)[
                    'id'         => $i->id,
                    'type'       => $type,
                    'title'      => $i->invoice_number,
                    'created_at' => $i->updated_at,
                ];
            });

        $activities = $projectActivities
            ->merge($invoiceActivities)
            ->sortByDesc('created_at')
            ->take(10);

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
            'transactions',   // ✅ dikirim ke blade untuk tabel
            'activities'
        ));
    }
}
