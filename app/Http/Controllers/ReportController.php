<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Halaman Laporan Laba Rugi
     */
    public function profitLoss(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        // ✅ Pendapatan = amount - PPh (tanpa PPN)
        $income = Invoice::where('status', 'paid')
            ->whereMonth('updated_at', $month)
            ->whereYear('updated_at', $year)
            ->get()
            ->sum(fn($inv) => ($inv->amount - ($inv->pph ?? 0)));

        // ✅ Saldo PPN (khusus, tidak masuk laba)
        $ppnBalance = Invoice::where('status', 'paid')
            ->whereMonth('updated_at', $month)
            ->whereYear('updated_at', $year)
            ->sum('ppn');

        // ✅ Pengeluaran
        $expenses = Expense::where('status', 'approved')
            ->whereMonth('approved_at', $month)
            ->whereYear('approved_at', $year)
            ->sum('amount');

        // ✅ Laba bersih (pendapatan - pengeluaran)
        $profit = $income - $expenses;

        $period = Carbon::create($year, $month, 1)->translatedFormat('F Y');

        return view('reports.profit-loss', compact(
            'income',
            'ppnBalance',
            'expenses',
            'profit',
            'month',
            'year',
            'period'
        ));
    }

    /**
     * Export Laba Rugi ke PDF
     */
    public function exportProfitLoss(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);

        // ✅ Pendapatan
        $income = Invoice::where('status', 'paid')
            ->whereMonth('updated_at', $month)
            ->whereYear('updated_at', $year)
            ->get()
            ->sum(fn($inv) => ($inv->amount - ($inv->pph ?? 0)));

        // ✅ Saldo PPN
        $ppnBalance = Invoice::where('status', 'paid')
            ->whereMonth('updated_at', $month)
            ->whereYear('updated_at', $year)
            ->sum('ppn');

        // ✅ Pengeluaran
        $expenses = Expense::where('status', 'approved')
            ->whereMonth('approved_at', $month)
            ->whereYear('approved_at', $year)
            ->sum('amount');

        // ✅ Laba bersih
        $profit = $income - $expenses;

        $period = Carbon::create($year, $month, 1)->translatedFormat('F Y');

        $pdf = Pdf::loadView('pdf.profit-loss', compact(
            'income',
            'ppnBalance',
            'expenses',
            'profit',
            'month',
            'year',
            'period'
        ));

        return $pdf->download("laporan-laba-rugi-{$period}.pdf");
    }

    
}
