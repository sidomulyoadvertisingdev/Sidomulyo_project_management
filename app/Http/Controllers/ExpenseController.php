<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Daftar semua pengeluaran (opsional).
     */
    public function index()
    {
        $expenses = Expense::with('project')->latest()->paginate(10);

        return view('expenses.index', compact('expenses'));
    }

    /**
     * Form tambah pengeluaran.
     */
    public function create()
    {
        $projects = Project::all();
        return view('expenses.create', compact('projects'));
    }

    /**
     * Simpan pengeluaran baru.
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

        // ✅ Set default status = pending
        $validated['status'] = 'pending';

        $expense = Expense::create($validated);

        if ($request->hasFile('receipt')) {
            $expense->update([
                'receipt' => $request->file('receipt')->store('expenses', 'public'),
            ]);
        }

        // ✅ Balik ke Produksi, bukan daftar expenses
        return redirect()
            ->route('production.index')
            ->with('success', '✅ Pengeluaran berhasil ditambahkan, menunggu approval!');
    }

    /**
     * Detail pengeluaran tertentu.
     */
    public function show(Expense $expense)
    {
        return view('expenses.show', compact('expense'));
    }

    /**
     * Form edit pengeluaran.
     */
    public function edit(Expense $expense)
    {
        $projects = Project::all();
        return view('expenses.edit', compact('expense', 'projects'));
    }

    /**
     * Update pengeluaran.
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
            'status'       => 'in:pending,approved', // ✅ update status
        ]);

        $expense->update($validated);

        if ($request->hasFile('receipt')) {
            $expense->update([
                'receipt' => $request->file('receipt')->store('expenses', 'public'),
            ]);
        }

        // ✅ Tetap redirect ke Produksi
        return redirect()
            ->route('production.index')
            ->with('success', '✅ Pengeluaran berhasil diperbarui!');
    }

    /**
     * Hapus pengeluaran.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()
            ->route('production.index')
            ->with('success', '🗑️ Pengeluaran berhasil dihapus!');
    }
}
