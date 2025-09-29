<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * 📋 Daftar semua pengeluaran.
     */
    public function index()
    {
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
        $projects = Project::all();
        return view('expenses.create', compact('projects'));
    }

    /**
     * 💾 Simpan pengeluaran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'   => 'required|exists:projects,id',
            'category'     => 'required|string|max:255',
            'fund_source'  => 'required|string|max:255',
            'description'  => 'required|string',
            'amount'       => 'required|numeric|min:0',
            'receipt'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $validated['status']  = 'pending';
        $validated['user_id'] = auth()->id(); // ✅ simpan siapa yang input

        $expense = Expense::create($validated);

        if ($request->hasFile('receipt')) {
            $expense->update([
                'receipt' => $request->file('receipt')->store('expenses', 'public'),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', '✅ Pengeluaran berhasil ditambahkan, menunggu approval!');
    }

    /**
     * 👁️ Detail pengeluaran.
     */
    public function show(Expense $expense)
    {
        $expense->load(['project', 'user']);
        return view('expenses.show', compact('expense'));
    }

    /**
     * ✏️ Form edit pengeluaran.
     */
    public function edit(Expense $expense)
    {
        $projects = Project::all();
        return view('expenses.edit', compact('expense', 'projects'));
    }

    /**
     * 🔄 Update pengeluaran.
     */
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'project_id'   => 'required|exists:projects,id',
            'category'     => 'required|string|max:255',
            'fund_source'  => 'required|string|max:255',
            'description'  => 'required|string',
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
            ->back()
            ->with('success', '✅ Pengeluaran berhasil diperbarui!');
    }

    /**
     * 🗑️ Hapus pengeluaran.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->back()
            ->with('success', '🗑️ Pengeluaran berhasil dihapus!');
    }

    /**
     * ✅ Approve pengeluaran.
     */
    public function approve(Expense $expense)
    {
        $expense->update([
            'status'      => 'approved',
            'approved_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', '✅ Pengeluaran berhasil disetujui!');
    }

    /**
     * ❌ Reject pengeluaran.
     */
    public function reject(Expense $expense)
    {
        $expense->update([
            'status'      => 'rejected',
            'approved_at' => null,
        ]);

        return redirect()
            ->back()
            ->with('error', '❌ Pengeluaran ditolak!');
    }
}
