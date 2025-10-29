<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Project;
use App\Models\Production;
use App\Models\User;
use App\Models\MarketingShare;
use App\Models\Payment;
use App\Services\Activities\ActivityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Enums\RoleEnum;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Redirect ke produksi jika role = PRODUKSI
        if ($user->hasRole(RoleEnum::PRODUKSI)) {
            return redirect()->route('production.index');
        }

        // === RANGE TANGGAL ===
        $fromInput = $request->get('from', now()->startOfMonth()->toDateString());
        $toInput   = $request->get('to', now()->endOfMonth()->toDateString());

        try {
            $from = Carbon::parse($fromInput)->startOfDay();
            $to   = Carbon::parse($toInput)->endOfDay();
        } catch (\Throwable $e) {
            $from = now()->startOfMonth();
            $to   = now()->endOfMonth();
        }

        // === QUERY DASAR ===
        $invoiceQuery = Invoice::whereBetween('issue_date', [$from, $to]);
        $expenseQuery = Expense::where('status', 'approved')->whereBetween('approved_at', [$from, $to]);
        $shareQuery   = MarketingShare::whereBetween('updated_at', [$from, $to]);
        $projectQuery = Project::query();

        // === FILTER BERDASARKAN USER ===
        if (!$user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])) {
            $userProjects = Project::where('user_id', $user->id)->pluck('id')->toArray();
            $invoiceQuery->whereIn('project_id', $userProjects);
            $expenseQuery->whereIn('project_id', $userProjects);
            $shareQuery->where('user_id', $user->id);
            $projectQuery->where('user_id', $user->id);
        }

        // === PEMASUKAN (REAL DARI PEMBAYARAN) ===
        $invoices = (clone $invoiceQuery)->with('payments')->get();

        // Total pemasukan = total semua payments dari invoice paid/partial
        $income = $invoices->sum(fn($inv) => $inv->amount_paid);

        // Jika tidak ada pembayaran, fallback ke jumlah invoice paid
        if ($income <= 0) {
            $income = $invoices->where('status', 'paid')
                ->sum(fn($inv) => $inv->amount - ($inv->pph ?? 0));
        }

        // === PERHITUNGAN LAINNYA ===
        $ppnBalance = $invoices->sum('ppn');

        $operationalExpenses = (clone $expenseQuery)
            ->where('category', '<>', 'Marketing Share')
            ->sum('amount');

        $marketingExpenses = (clone $shareQuery)
            ->where('status', 'paid')
            ->sum('amount');

        $expensesTotal = $operationalExpenses + $marketingExpenses;
        $grossProfit = $income;
        $netProfit   = $income - $expensesTotal;

        // === PENAGIHAN ===
        $projectDealIds = (clone $projectQuery)->where('status', 'deal')->pluck('id');
        $dealInvoices = Invoice::whereIn('project_id', $projectDealIds)->with('payments')->get();

        $totalTagihan = $dealInvoices->sum('amount');
        $totalDibayar = $dealInvoices->sum('amount_paid');
        $totalSisaTagihan = $totalTagihan - $totalDibayar;
        $invoiceBelumSelesai = $dealInvoices->whereIn('status', ['unpaid', 'partial', 'pending'])->count();

        // === GRAFIK PEMASUKAN DAN PENGELUARAN ===
        $daysDiff = $from->diffInDays($to);
        $useDaily = $daysDiff <= 62;

        $expensesRaw = (clone $expenseQuery)->get();

        $labels = [];
        if ($useDaily) {
            $period = new \DatePeriod($from, new \DateInterval('P1D'), $to->copy()->addDay());
            foreach ($period as $d) $labels[] = $d->format('d M');
        } else {
            $cursor = $from->copy()->startOfMonth();
            $endMonth = $to->copy()->startOfMonth();
            while ($cursor->lessThanOrEqualTo($endMonth)) {
                $labels[] = $cursor->format('Y-m');
                $cursor->addMonth();
            }
        }

        // Kelompokkan data invoice by tanggal issue_date
        $invoicesGrouped = $invoices->groupBy(function ($i) use ($useDaily) {
            return $useDaily
                ? $i->issue_date->format('d M')
                : $i->issue_date->format('Y-m');
        })->map(fn($g) => $g->sum(fn($inv) => $inv->amount_paid));

        $expensesGrouped = $expensesRaw->groupBy(function ($e) use ($useDaily) {
            return $useDaily
                ? Carbon::parse($e->approved_at)->format('d M')
                : Carbon::parse($e->approved_at)->format('Y-m');
        })->map(fn($g) => $g->sum('amount'));

        $chartIncome = [];
        $chartExpense = [];
        foreach ($labels as $label) {
            $chartIncome[] = (float) ($invoicesGrouped[$label] ?? 0);
            $chartExpense[] = (float) ($expensesGrouped[$label] ?? 0);
        }

        // === LEGACY DATA (KOMPATIBILITAS) ===
        $incomeChart = $invoices->groupBy(fn($i) => $i->issue_date->format('Y-m'))
            ->map(fn($g) => $g->sum(fn($i) => $i->amount_paid));

        $expenseChart = $expensesRaw->groupBy(fn($e) => Carbon::parse($e->approved_at)->format('Y-m'))
            ->map(fn($g) => $g->sum('amount'));

        $ppnChart = $invoices->groupBy(fn($i) => $i->issue_date->format('Y-m'))
            ->map(fn($g) => $g->sum('ppn'));

        // === DATA PROYEK ===
        $projects = $projectQuery->withSum('invoices', 'amount')
            ->withSum('expenses', 'amount')
            ->get()
            ->map(function ($p) {
                $income = $p->invoices_sum_amount ?? 0;
                $expense = $p->expenses_sum_amount ?? 0;
                $p->profit = $income - $expense;
                return $p;
            });

        // === TRANSAKSI ===
        $invoicesArr = $invoices->map(fn($i) => [
            'date' => $i->issue_date,
            'income' => $i->amount_paid,
            'expense' => 0,
        ])->values()->all();

        $expensesArr = $expensesRaw->map(fn($e) => [
            'date' => $e->approved_at,
            'income' => 0,
            'expense' => $e->amount,
        ])->values()->all();

        $transactions = collect(array_merge($invoicesArr, $expensesArr))
            ->filter(fn($t) => !empty($t['date']))
            ->sortBy(fn($t) => $t['date'])
            ->values()
            ->map(fn($t, $i) => (object)[
                'id' => $i + 1,
                'date' => $t['date'],
                'income' => $t['income'],
                'expense' => $t['expense'],
            ]);

        // === AKTIVITAS ===
        $activities = $user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])
            ? ActivityService::getAllActivities(10)
            : ActivityService::getUserActivities($user->id, 10);

        // === COUNTS ===
        $produksiCount = $user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]) ? Production::count() : null;
        $marketingCount = $user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN]) ? User::role(RoleEnum::MARKETING)->count() : null;

        // === STATUS PROYEK ===
        $projectStatus = $projectQuery->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->mapWithKeys(fn($v, $k) => [ucfirst($k) => $v]);

        $projectPengajuan = (clone $projectQuery)->where('status', 'pengajuan')->count();
        $projectNegosiasi = (clone $projectQuery)->where('status', 'negosiasi')->count();
        $projectDeal      = (clone $projectQuery)->where('status', 'deal')->count();

        // === TOP MARKETING ===
        $topMarketing = User::role(RoleEnum::MARKETING)
            ->with(['projects.invoices' => fn($q) => $q->withSum('payments', 'amount')])
            ->get()
            ->map(function ($u) {
                $u->omset = $u->projects->flatMap->invoices->sum('amount_paid');
                return $u;
            })
            ->sortByDesc('omset')
            ->take(5);

        // === KOMISI MARKETING ===
        $komisiTotal = 0;
        $komisiPaid = 0;
        $komisiUnpaid = 0;

        if ($user->hasRole(RoleEnum::SUPER_ADMIN)) {
            $komisiTotal  = MarketingShare::sum('amount');
            $komisiPaid   = MarketingShare::where('status', 'paid')->sum('amount');
            $komisiUnpaid = MarketingShare::whereIn('status', ['unpaid', 'pending'])->sum('amount');
        } elseif ($user->hasRole(RoleEnum::MARKETING)) {
            $komisiTotal  = MarketingShare::where('user_id', $user->id)->sum('amount');
            $komisiPaid   = MarketingShare::where('user_id', $user->id)->where('status', 'paid')->sum('amount');
            $komisiUnpaid = MarketingShare::where('user_id', $user->id)->whereIn('status', ['unpaid', 'pending'])->sum('amount');
        }

        // === PRODUKSI BERDASARKAN STATUS (TAMBAHAN) ===
        // Ambil produksi beserta relasi project agar bisa tampilkan nama proyek
        $produksiPending = Production::where('status', 'pending')->with('project')->latest()->take(10)->get();
        $produksiProgres = Production::where('status', 'progress')->with('project')->latest()->take(10)->get();
        $produksiSelesai = Production::where('status', 'selesai')->with('project')->latest()->take(10)->get();

        // === RETURN VIEW ===
        return view('dashboard.index', compact(
            'from',
            'to',
            'income',
            'ppnBalance',
            'operationalExpenses',
            'marketingExpenses',
            'expensesTotal',
            'grossProfit',
            'netProfit',
            'incomeChart',
            'ppnChart',
            'expenseChart',
            'chartIncome',
            'chartExpense',
            'labels',
            'projects',
            'transactions',
            'activities',
            'produksiCount',
            'marketingCount',
            'projectStatus',
            'projectPengajuan',
            'projectNegosiasi',
            'projectDeal',
            'topMarketing',
            'komisiTotal',
            'komisiPaid',
            'komisiUnpaid',
            // Tambahan penagihan
            'totalTagihan',
            'totalDibayar',
            'totalSisaTagihan',
            'invoiceBelumSelesai',
            // Produksi berdasarkan status
            'produksiPending',
            'produksiProgres',
            'produksiSelesai'
        ));
    }
}
