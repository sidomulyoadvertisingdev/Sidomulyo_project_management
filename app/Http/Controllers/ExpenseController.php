<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('project')->latest()->paginate(10);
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
            'description'  => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
        ]);

        Expense::create($validated);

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
            'description'  => 'required|string|max:255',
            'amount'       => 'required|numeric|min:0',
            'status'       => 'required|in:pending,approved,rejected',
        ]);

        if ($validated['status'] === 'approved' && !$expense->approved_at) {
            $validated['approved_at'] = now();
        }

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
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
