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

        // ✅ Total PPN khusus (saldo PPN keluaran)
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

        // ✅ Grafik pendapatan per bulan (pakai amount - pph, tanpa ppn)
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

        // Aktivitas project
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

        // Aktivitas invoice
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
            'activities'
        ));
    }
}
