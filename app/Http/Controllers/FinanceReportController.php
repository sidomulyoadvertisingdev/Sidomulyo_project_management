<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use App\Models\MarketingShare;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class FinanceReportController extends Controller
{
    /**
     * Dashboard laporan keuangan (ringkasan)
     */
    public function index(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        /**
         * ✅ Pemasukan:
         * - paid → full amount
         * - partial → hanya amount_paid
         */
        $paidInvoices = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount');

        $partialInvoices = Invoice::where('status', 'partial')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->get()
            ->sum(fn($inv) => $inv->amount_paid ?? 0);

        $income = $paidInvoices + $partialInvoices;

        // ✅ Pengeluaran Operasional
        $operationalExpenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$fromDt, $toDt])
            ->sum('amount');

        // ✅ Pengeluaran Marketing (komisi dibayar)
        $marketingExpenses = MarketingShare::where('status', 'paid')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount');

        // ✅ Total Pengeluaran
        $expensesTotal = $operationalExpenses + $marketingExpenses;

        // ✅ Laba
        $grossProfit = $income;
        $netProfit   = $income - $expensesTotal;

        // ✅ Data per project
        $projects = \App\Models\Project::withSum(['invoices' => function ($q) use ($fromDt, $toDt) {
                $q->whereIn('status', ['paid', 'partial'])->whereBetween('updated_at', [$fromDt, $toDt]);
            }], 'amount')
            ->withSum(['expenses' => function ($q) use ($fromDt, $toDt) {
                $q->where('status', 'approved')->whereBetween('approved_at', [$fromDt, $toDt]);
            }], 'amount')
            ->get();

        $labels      = $projects->pluck('name');
        $incomeData  = $projects->pluck('invoices_sum_amount');
        $expenseData = $projects->pluck('expenses_sum_amount');

        // Export PDF
        if ($request->get('export') === 'pdf') {
            $pdf = Pdf::loadView('keuangan.index', compact(
                'from','to','income','operationalExpenses','marketingExpenses','expensesTotal',
                'grossProfit','netProfit','labels','incomeData','expenseData'
            ))->setPaper('A4', 'portrait');
            return $pdf->download("finance_report_{$from}_to_{$to}.pdf");
        }

        // Export CSV
        if ($request->get('export') === 'csv') {
            $data = new Collection([[ 
                'From' => $from,
                'To'   => $to,
                'Pemasukan'               => $income,
                'Pengeluaran Operasional' => $operationalExpenses,
                'Pengeluaran Marketing'   => $marketingExpenses,
                'Total Pengeluaran'       => $expensesTotal,
                'Laba Kotor'              => $grossProfit,
                'Laba Bersih'             => $netProfit,
            ]]);

            return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromCollection {
                protected $data;
                public function __construct($data) { $this->data = $data; }
                public function collection() { return $this->data; }
            }, "finance_report_{$from}_to_{$to}.csv");
        }

        return view('keuangan.index', compact(
            'from','to','income','operationalExpenses','marketingExpenses','expensesTotal',
            'grossProfit','netProfit','labels','incomeData','expenseData'
        ));
    }

    /**
     * 📘 Buku Besar
     */
    public function ledger(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $invoices = Invoice::whereIn('status', ['paid', 'partial'])
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->get();

        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$fromDt, $toDt])
            ->get();

        $marketingShares = MarketingShare::whereBetween('updated_at', [$fromDt, $toDt])->get();

        return view('keuangan.buku-besar', compact(
            'from','to','invoices','expenses','marketingShares'
        ));
    }

    /**
     * 📊 Neraca Saldo
     */
    public function trialBalance(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $invoices = Invoice::whereIn('status', ['paid', 'partial'])
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->get();

        $expenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$fromDt, $toDt])
            ->get();

        $totalDebit  = $expenses->sum('amount');
        $totalCredit = $invoices->sum('amount_paid') + $invoices->where('status', 'paid')->sum('amount');

        return view('keuangan.neraca-saldo', compact(
            'from','to','invoices','expenses','totalDebit','totalCredit'
        ));
    }

    /**
     * 📈 Laba Rugi
     */
    public function incomeStatement(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $paid = Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount');

        $partial = Invoice::where('status', 'partial')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->get()
            ->sum(fn($inv) => $inv->amount_paid ?? 0);

        $income = $paid + $partial;

        $operationalExpenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$fromDt, $toDt])
            ->sum('amount');

        $marketingExpenses = MarketingShare::where('status', 'paid')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount');

        $expensesTotal = $operationalExpenses + $marketingExpenses;
        $grossProfit   = $income;
        $netProfit     = $income - $expensesTotal;

        return view('keuangan.laba-rugi', compact(
            'from','to','income','operationalExpenses','marketingExpenses','expensesTotal','grossProfit','netProfit'
        ));
    }

    /**
     * 📑 Neraca
     */
    public function balanceSheet(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $assets = Invoice::whereIn('status', ['paid', 'partial'])
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount_paid') + Invoice::where('status', 'paid')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount');

        $operationalExpenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$fromDt, $toDt])
            ->sum('amount');

        $marketingExpenses = MarketingShare::where('status', 'paid')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount');

        $liabilities = $operationalExpenses + $marketingExpenses;
        $equity = $assets - $liabilities;

        return view('keuangan.neraca', compact(
            'from','to','assets','operationalExpenses','marketingExpenses','liabilities','equity'
        ));
    }

    /**
     * 💵 Arus Kas
     */
    public function cashFlow(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $cashIn = Invoice::whereIn('status', ['paid', 'partial'])
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->get()
            ->sum(fn($inv) => $inv->status === 'paid' ? $inv->amount : ($inv->amount_paid ?? 0));

        $operationalExpenses = Expense::where('status', 'approved')
            ->whereBetween('approved_at', [$fromDt, $toDt])
            ->sum('amount');

        $marketingExpenses = MarketingShare::where('status', 'paid')
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->sum('amount');

        $cashOut = $operationalExpenses + $marketingExpenses;
        $netCashFlow = $cashIn - $cashOut;

        return view('keuangan.arus-kas', compact(
            'from','to','cashIn','operationalExpenses','marketingExpenses','cashOut','netCashFlow'
        ));
    }

    /**
     * 📌 Piutang
     */
    public function receivables(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $receivables = Invoice::with('project.client')
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->whereBetween('issue_date', [$fromDt, $toDt])
            ->get();

        $totalReceivables = $receivables->sum(fn($invoice) => $invoice->remaining_amount);

        return view('keuangan.piutang', compact('from','to','receivables','totalReceivables'));
    }

    /**
     * 📌 Hutang
     */
    public function payables(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $payables = Expense::with('project')
            ->where('status', 'pending')
            ->whereBetween('created_at', [$fromDt, $toDt])
            ->get();

        $totalPayables = $payables->sum('amount');

        return view('keuangan.hutang', compact('from','to','payables','totalPayables'));
    }

    /**
     * 📌 Saldo Pajak
     */
    public function saldoPajak(Request $request)
    {
        $from   = $request->get('from', now()->startOfMonth()->toDateString());
        $to     = $request->get('to', now()->endOfMonth()->toDateString());
        $fromDt = Carbon::parse($from)->startOfDay();
        $toDt   = Carbon::parse($to)->endOfDay();

        $invoices = Invoice::with('project.client')
            ->whereIn('status', ['paid', 'partial'])
            ->whereBetween('updated_at', [$fromDt, $toDt])
            ->get();

        $pph = $invoices->sum(fn($inv) => ($inv->status === 'paid' ? $inv->amount : $inv->amount_paid) * 0.02);
        $ppn = $invoices->sum(fn($inv) => ($inv->status === 'paid' ? $inv->amount : $inv->amount_paid) * 0.11);

        return view('keuangan.saldo-pajak', compact('from','to','invoices','pph','ppn'));
    }

    /**
     * 📌 Laporan Marketing Shares
     */
    public function marketingShares(Request $request)
    {
        $shares = MarketingShare::with(['project.client','user'])
            ->latest()
            ->get();

        $totalPaid   = $shares->where('status','paid')->sum('amount');
        $totalUnpaid = $shares->where('status','unpaid')->sum('amount');

        return view('keuangan.marketing-shares', compact('shares','totalPaid','totalUnpaid'));
    }
}
