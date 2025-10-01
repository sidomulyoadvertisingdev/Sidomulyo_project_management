<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;

class FinanceReportController extends Controller
{
    /**
     * Dashboard laporan keuangan (ringkasan)
     */
    public function index(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        // ✅ Pemasukan = total invoice paid
        $income = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->sum('amount');

        // ✅ Pengeluaran = total expense approved
        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        // Laba kotor & bersih
        $grossProfit = $income;
        $netProfit   = $income - $expenses;

        // ✅ Tambahan: data per project untuk grafik
        $projects = \App\Models\Project::withSum(['invoices' => function ($q) use ($from, $to) {
                $q->where('status', 'paid')->whereBetween('updated_at', [$from, $to]);
            }], 'amount')
            ->withSum(['expenses' => function ($q) use ($from, $to) {
                $q->where('status', 'approved')->whereBetween('approved_at', [$from, $to]);
            }], 'amount')
            ->get();

        $labels      = $projects->pluck('name');
        $incomeData  = $projects->pluck('invoices_sum_amount');
        $expenseData = $projects->pluck('expenses_sum_amount');

        // Export PDF
        if ($request->get('export') === 'pdf') {
            $pdf = Pdf::loadView('keuangan.index', compact(
                'from','to','income','expenses','grossProfit','netProfit',
                'labels','incomeData','expenseData'
            ))->setPaper('A4', 'portrait');
            return $pdf->download("finance_report_{$from}_to_{$to}.pdf");
        }

        // Export CSV
        if ($request->get('export') === 'csv') {
            $data = new Collection([[
                'From'       => $from,
                'To'         => $to,
                'Pemasukan'  => $income,
                'Pengeluaran'=> $expenses,
                'Laba Kotor' => $grossProfit,
                'Laba Bersih'=> $netProfit,
            ]]);

            return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromCollection {
                protected $data;
                public function __construct($data) { $this->data = $data; }
                public function collection() { return $this->data; }
            }, "finance_report_{$from}_to_{$to}.csv");
        }

        // ✅ Tampilkan view dengan data tambahan grafik
        return view('keuangan.index', compact(
            'from','to','income','expenses','grossProfit','netProfit',
            'labels','incomeData','expenseData'
        ));
    }

    /**
     * Buku Besar
     */
    public function ledger(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $invoices = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->get();

        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->get();

        return view('keuangan.buku-besar', compact('from','to','invoices','expenses'));
    }

    /**
     * Neraca Saldo
     */
    public function trialBalance(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $invoices = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->get();

        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->get();

        $totalDebit  = $expenses->sum('amount');
        $totalCredit = $invoices->sum('amount');

        return view('keuangan.neraca-saldo', compact(
            'from','to','invoices','expenses','totalDebit','totalCredit'
        ));
    }

    /**
     * Laba Rugi
     */
    public function incomeStatement(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $income = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->sum('amount');

        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        $grossProfit = $income;
        $netProfit   = $income - $expenses;

        return view('keuangan.laba-rugi', compact(
            'from', 'to', 'income', 'expenses', 'grossProfit', 'netProfit'
        ));
    }

    /**
     * Neraca
     */
    public function balanceSheet(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $assets = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->sum('amount');

        $liabilities = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        $equity = $assets - $liabilities;

        return view('keuangan.neraca', compact(
            'from', 'to', 'assets', 'liabilities', 'equity'
        ));
    }

    /**
     * Arus Kas
     */
    public function cashFlow(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $cashIn = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->sum('amount');

        $cashOut = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$from, $to])
            ->sum('amount');

        $netCashFlow = $cashIn - $cashOut;

        return view('keuangan.arus-kas', compact(
            'from', 'to', 'cashIn', 'cashOut', 'netCashFlow'
        ));
    }

    /**
     * Piutang (Receivables)
     */
    public function receivables(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $receivables = Invoice::with('project.client')
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->whereBetween('issue_date', [$from, $to])
            ->get();

        $totalReceivables = $receivables->sum(fn($invoice) => $invoice->remaining_amount);

        return view('keuangan.piutang', compact('from', 'to', 'receivables', 'totalReceivables'));
    }

    /**
     * Hutang (Payables)
     */
    public function payables(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $payables = Expense::with('project')
            ->where('status', 'pending')
            ->whereBetween('created_at', [$from, $to])
            ->get();

        $totalPayables = $payables->sum('amount');

        return view('keuangan.hutang', compact('from', 'to', 'payables', 'totalPayables'));
    }

    /**
     * ✅ Laporan Saldo Pajak
     */
    public function saldoPajak(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $invoices = Invoice::with('project.client')
            ->where('status', 'paid')
            ->whereBetween('updated_at', [$from, $to])
            ->get();

        $pph = $invoices->sum(fn($inv) => $inv->amount * 0.02); // 2%
        $ppn = $invoices->sum(fn($inv) => $inv->amount * 0.11); // 11%

        return view('keuangan.saldo-pajak', compact(
            'from', 'to', 'invoices', 'pph', 'ppn'
        ));
    }
    
}
