<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleEnum;

class ExpenseController extends Controller
{
    /**
     * 📌 Daftar kategori tetap
     */
    protected array $categories = [
        'Produksi',
        'Marketing Share',
        'Operasional',
        'Lainnya'
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * 📋 Daftar semua pengeluaran (hanya Keuangan & Super Admin).
     */
    public function index()
    {
        if (!Auth::user()->hasAnyRole([RoleEnum::KEUANGAN, RoleEnum::SUPER_ADMIN])) {
            abort(403, 'Anda tidak memiliki akses ke daftar pengeluaran.');
        }

        $expenses = Expense::with(['project', 'user'])
            ->latest()
            ->paginate(10);

        return view('expenses.index', compact('expenses'));
    }

    /**
     * ➕ Form tambah pengeluaran.
     */
    public function create()
    {
        if (!Auth::user()->hasAnyRole([
            RoleEnum::PRODUKSI,
            RoleEnum::MARKETING,
            RoleEnum::KEUANGAN,
            RoleEnum::SUPER_ADMIN
        ])) {
            abort(403, 'Anda tidak boleh membuat pengeluaran.');
        }

        $projects = Project::all();
        $categories = $this->categories;

        return view('expenses.create', compact('projects', 'categories'));
    }

    /**
     * 💾 Simpan pengeluaran baru (support AJAX & non-AJAX).
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasAnyRole([
            RoleEnum::PRODUKSI,
            RoleEnum::MARKETING,
            RoleEnum::KEUANGAN,
            RoleEnum::SUPER_ADMIN
        ])) {
            abort(403, 'Anda tidak boleh menambahkan pengeluaran.');
        }

        try {
            $validated = $request->validate([
                'project_id'   => 'required|exists:projects,id',
                'category'     => 'required|in:' . implode(',', $this->categories),
                'fund_source'  => 'required|string|max:255',
                'description'  => 'required|string|max:500',
                'amount'       => 'required|numeric|min:0',
                'receipt'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Jika AJAX, kirim JSON error
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors'  => $e->errors(),
                ], 422);
            }
            throw $e;
        }

        $validated['status']  = 'pending';
        $validated['user_id'] = auth()->id();

        $expense = Expense::create($validated);

        if ($request->hasFile('receipt')) {
            $expense->update([
                'receipt' => $request->file('receipt')->store('expenses', 'public'),
            ]);
        }

        /**
         * ✅ Jika request dari AJAX (misalnya dari halaman produksi)
         */
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '✅ Expense berhasil ditambahkan. Menunggu konfirmasi admin keuangan.',
                'expense' => [
                    'id'          => $expense->id,
                    'project_id'  => $expense->project_id,
                    'category'    => $expense->category,
                    'fund_source' => $expense->fund_source,
                    'description' => $expense->description,
                    'amount'      => $expense->amount,
                    'status'      => $expense->status,
                    'user_id'     => $expense->user_id,
                ],
            ], 201);
        }

        /**
         * 🔁 Kalau dari produksi → redirect ke produksi
         */
        if ($request->input('redirect_to') === 'production') {
            return redirect()
                ->route('production.index')
                ->with('success', '✅ Pengeluaran berhasil ditambahkan ke produksi, menunggu approval!');
        }

        /**
         * 🔁 Default redirect (non-AJAX)
         */
        return redirect()
            ->route('expenses.index')
            ->with('success', '✅ Pengeluaran berhasil ditambahkan, menunggu approval!');
    }

    /**
     * 👁️ Detail pengeluaran (hanya Keuangan & Super Admin).
     */
    public function show(Expense $expense)
    {
        if (!Auth::user()->hasAnyRole([RoleEnum::KEUANGAN, RoleEnum::SUPER_ADMIN])) {
            abort(403);
        }

        $expense->load(['project', 'user']);
        return view('expenses.show', compact('expense'));
    }

    /**
     * ✏️ Form edit pengeluaran (hanya Keuangan & Super Admin).
     */
    public function edit(Expense $expense)
    {
        if (!Auth::user()->hasAnyRole([RoleEnum::KEUANGAN, RoleEnum::SUPER_ADMIN])) {
            abort(403);
        }

        $projects = Project::all();
        $categories = $this->categories;

        return view('expenses.edit', compact('expense', 'projects', 'categories'));
    }

    /**
     * 🔄 Update pengeluaran (hanya Keuangan & Super Admin).
     */
    public function update(Request $request, Expense $expense)
    {
        if (!Auth::user()->hasAnyRole([RoleEnum::KEUANGAN, RoleEnum::SUPER_ADMIN])) {
            abort(403);
        }

        $validated = $request->validate([
            'project_id'   => 'required|exists:projects,id',
            'category'     => 'required|in:' . implode(',', $this->categories),
            'fund_source'  => 'required|string|max:255',
            'description'  => 'required|string|max:500',
            'amount'       => 'required|numeric|min:0',
            'receipt'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'status'       => 'in:pending,approved,rejected',
        ]);

        $expense->update($validated);

        if ($request->hasFile('receipt')) {
            $expense->update([
                'receipt' => $request->file('receipt')->store('expenses', 'public'),
            ]);
        }

        return redirect()
            ->route('expenses.index')
            ->with('success', '✅ Pengeluaran berhasil diperbarui!');
    }

    /**
     * 🗑️ Hapus pengeluaran (hanya Keuangan & Super Admin).
     */
    public function destroy(Expense $expense)
    {
        if (!Auth::user()->hasAnyRole([RoleEnum::KEUANGAN, RoleEnum::SUPER_ADMIN])) {
            abort(403);
        }

        $expense->delete();

        return redirect()
            ->route('expenses.index')
            ->with('success', '🗑️ Pengeluaran berhasil dihapus!');
    }

    /**
     * ✅ Approve pengeluaran (hanya Keuangan & Super Admin).
     */
    public function approve(Expense $expense)
    {
        if (!Auth::user()->hasAnyRole([RoleEnum::KEUANGAN, RoleEnum::SUPER_ADMIN])) {
            abort(403);
        }

        $expense->update([
            'status'      => 'approved',
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('success', '✅ Pengeluaran berhasil disetujui!');
    }

    /**
     * ❌ Reject pengeluaran (hanya Keuangan & Super Admin).
     */
    public function reject(Expense $expense)
    {
        if (!Auth::user()->hasAnyRole([RoleEnum::KEUANGAN, RoleEnum::SUPER_ADMIN])) {
            abort(403);
        }

        $expense->update([
            'status'      => 'rejected',
            'approved_at' => null,
        ]);

        return redirect()
            ->route('expenses.index')
            ->with('error', '❌ Pengeluaran ditolak!');
    }
}
