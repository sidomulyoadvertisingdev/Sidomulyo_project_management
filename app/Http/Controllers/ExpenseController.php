<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with(['project', 'user'])->latest()->paginate(10);
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('expenses.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'   => 'nullable|exists:projects,id',
            'category'     => 'required|string|max:100',
            'fund_source'  => 'required|string|max:100', // ✅ ambil dari dropdown
            'description'  => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'receipt'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt'] = $request->file('receipt')->store('receipts', 'public');
        }

        // ✅ user login
        $validated['user_id'] = auth()->id();

        Expense::create($validated);

        if ($request->input('from') === 'production') {
            return redirect()->route('production.index')
                             ->with('success', 'Pengeluaran berhasil ditambahkan ke produksi.');
        }

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit(Expense $expense)
    {
        $projects = Project::all();
        return view('expenses.edit', compact('expense', 'projects'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'project_id'   => 'nullable|exists:projects,id',
            'category'     => 'required|string|max:100',
            'fund_source'  => 'required|string|max:100', // ✅ tetap dari dropdown
            'description'  => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'status'       => 'required|in:pending,approved,rejected',
            'receipt'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('receipt')) {
            if ($expense->receipt && Storage::disk('public')->exists($expense->receipt)) {
                Storage::disk('public')->delete($expense->receipt);
            }
            $validated['receipt'] = $request->file('receipt')->store('receipts', 'public');
        }

        // ✅ jangan ubah fund_source, tetap dari input
        // tetap simpan siapa yang update (kalau belum ada)
        $validated['user_id'] = $expense->user_id ?? auth()->id();

        if ($validated['status'] === 'approved' && !$expense->approved_at) {
            $validated['approved_at'] = now();
        }

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->receipt && Storage::disk('public')->exists($expense->receipt)) {
            Storage::disk('public')->delete($expense->receipt);
        }

        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil dihapus.');
    }

    public function approve($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Pengeluaran disetujui.');
    }

    public function reject($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->update(['status' => 'rejected']);

        return back()->with('success', 'Pengeluaran ditolak.');
    }
}
