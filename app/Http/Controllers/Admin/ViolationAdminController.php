<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Violation;
use App\Models\Employee;
use Illuminate\Support\Facades\Storage;

class ViolationAdminController extends Controller
{
    public function index()
    {
        $violations = Violation::with('employee')->latest()->paginate(20);
        return view('admin.violations.index', compact('violations'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('admin.violations.create', compact('employees'));
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|string',
            'level' => 'required|in:ringan,sedang,berat',
            'summary' => 'nullable|string',
            'occurred_at' => 'nullable|date',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf'
        ]);

        if ($req->hasFile('evidence')) {
            $data['evidence_url'] = $req->file('evidence')->store('violations/evidence','public');
        }

        Violation::create($data);

        return redirect()->route('admin.violations.index')
            ->with('success','Pelanggaran berhasil ditambahkan.');
    }

    public function show($id)
    {
        $v = Violation::with('employee')->findOrFail($id);
        return view('admin.violations.show', compact('v'));
    }

    public function edit($id)
    {
        $v = Violation::findOrFail($id);
        $employees = Employee::all();
        return view('admin.violations.edit', compact('v','employees'));
    }

    public function update(Request $req, $id)
    {
        $v = Violation::findOrFail($id);

        $data = $req->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|string',
            'level' => 'required|in:ringan,sedang,berat',
            'summary' => 'nullable|string',
            'occurred_at' => 'nullable|date',
            'evidence' => 'nullable|file|mimes:jpg,jpeg,png,pdf'
        ]);

        if ($req->hasFile('evidence')) {
            if ($v->evidence_url) {
                Storage::disk('public')->delete($v->evidence_url);
            }
            $data['evidence_url'] = $req->file('evidence')->store('violations/evidence','public');
        }

        $v->update($data);

        return redirect()->route('admin.violations.index')->with('success','Pelanggaran diperbarui.');
    }

    public function destroy($id)
    {
        $v = Violation::findOrFail($id);

        if ($v->evidence_url) {
            Storage::disk('public')->delete($v->evidence_url);
        }

        $v->delete();
        return redirect()->route('admin.violations.index')->with('success','Pelanggaran dihapus.');
    }
}
