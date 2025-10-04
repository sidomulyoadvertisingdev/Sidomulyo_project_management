<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use App\Models\Project;
use App\Models\Production;
use App\Models\User;
use App\Models\MarketingShare;
use App\Services\Activities\ActivityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleEnum;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 👉 Jika role PRODUKSI, langsung masuk ke menu Produksi
        if ($user->hasRole(RoleEnum::PRODUKSI)) {
            return redirect()->route('production.index');
        }

        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to', now()->endOfMonth()->toDateString());

        $invoiceQuery = Invoice::where('status', 'paid')->whereBetween('updated_at', [$from, $to]);
        $expenseQuery = Expense::where('status', 'approved')->whereBetween('approved_at', [$from, $to]);
        $shareQuery   = MarketingShare::whereBetween('updated_at', [$from, $to]);
        $projectQuery = Project::query();

        // 🔒 Filter kalau bukan Super Admin / Admin
        if (!$user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])) {
            $userProjects = Project::where('user_id', $user->id)->pluck('id');

            $invoiceQuery->whereIn('project_id', $userProjects);
            $expenseQuery->whereIn('project_id', $userProjects);
            $shareQuery->where('user_id', $user->id); // hanya komisi miliknya
            $projectQuery->where('user_id', $user->id);
        }

        // 📊 Ringkasan keuangan
        $income = $invoiceQuery->get()->sum(fn($inv) => ($inv->amount - ($inv->pph ?? 0)));
        $ppnBalance = $invoiceQuery->sum('ppn');

        // ✅ Sesuaikan dengan Finance Dashboard
        $operationalExpenses = (clone $expenseQuery)
            ->where('category', '<>', 'Marketing Share')
            ->sum('amount');

        $marketingExpenses = (clone $shareQuery)
            ->where('status', 'paid')
            ->sum('amount');

        $expensesTotal = $operationalExpenses + $marketingExpenses;

        $grossProfit = $income;
        $netProfit   = $income - $expensesTotal;

        // 📈 Grafik
        $incomeChart = (clone $invoiceQuery)
            ->get()
            ->filter(fn($item) => $item->updated_at)
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum(fn($inv) => $inv->amount - ($inv->pph ?? 0)));

        $ppnChart = (clone $invoiceQuery)
            ->get()
            ->filter(fn($item) => $item->updated_at)
            ->groupBy(fn($item) => $item->updated_at->format('Y-m'))
            ->map(fn($group) => $group->sum('ppn'));

        $expenseChart = (clone $expenseQuery)
            ->get()
            ->filter(fn($item) => $item->approved_at)
            ->groupBy(fn($item) => $item->approved_at->format('Y-m'))
            ->map(fn($group) => $group->sum('amount'));

        // 📂 Data proyek
        $projects = $projectQuery->withSum('invoices', 'amount')
            ->withSum('expenses', 'amount')
            ->get()
            ->map(function ($project) {
                $income  = $project->invoices_sum_amount ?? 0;
                $expense = $project->expenses_sum_amount ?? 0;
                $project->profit = $income - $expense;
                return $project;
            });

        // 💰 Transaksi
        $invoices = $invoiceQuery->get()->map(fn($i) => (object)[
            'date'    => $i->updated_at,
            'income'  => ($i->amount - ($i->pph ?? 0)),
            'expense' => 0,
        ]);
        $expensesList = $expenseQuery->get()->map(fn($e) => (object)[
            'date'    => $e->approved_at,
            'income'  => 0,
            'expense' => $e->amount,
        ]);
        $transactions = $invoices->merge($expensesList)->sortBy('date')->values();

        // 🔔 Aktivitas
        $activities = $user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])
            ? ActivityService::getAllActivities(10)
            : ActivityService::getUserActivities($user->id, 10);

        // 🏭 Produksi & Marketing count
        $produksiCount = $user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])
            ? Production::count()
            : null;

        $marketingCount = $user->hasAnyRole([RoleEnum::SUPER_ADMIN, RoleEnum::ADMIN])
            ? User::role(RoleEnum::MARKETING)->count()
            : null;

        // 📊 Status Proyek
        $projectStatus = $projectQuery->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // 📌 Detail status proyek
        $projectPengajuan = (clone $projectQuery)->where('status', 'pengajuan')->count();
        $projectNegosiasi = (clone $projectQuery)->where('status', 'negosiasi')->count();
        $projectDeal      = (clone $projectQuery)->where('status', 'deal')->count();

        // 👥 Daftar marketing dengan omset tertinggi
        $topMarketing = User::role(RoleEnum::MARKETING)
            ->with(['projects.invoices' => function ($q) {
                $q->where('status', 'paid');
            }])
            ->get()
            ->map(function ($user) {
                $user->omset = $user->projects->flatMap->invoices->sum('amount');
                return $user;
            })
            ->sortByDesc('omset')
            ->take(5);

        // 💰 Komisi Marketing (Super Admin lihat semua, Marketing lihat miliknya)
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
            'komisiUnpaid'
        ));
    }
}
