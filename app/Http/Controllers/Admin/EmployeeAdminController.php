<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeAdminController extends Controller
{
    // ==============================
    //  LIST DATA KARYAWAN
    // ==============================
    public function index()
    {
        $employees = Employee::latest()->paginate(20);
        return view('admin.employees.index', compact('employees'));
    }

    // ==============================
    //  FORM TAMBAH KARYAWAN
    // ==============================
    public function create()
    {
        return view('admin.employees.create');
    }

    // ==============================
    //  SIMPAN DATA KARYAWAN
    // ==============================
    public function store(Request $req)
    {
        // VALIDASI INPUT
        $req->validate([
            'name'       => 'required|string',
            'nik'        => 'required|unique:employees,nik',
            'position'   => 'nullable|string',
            'department' => 'nullable|string',
            'phone'      => 'nullable|string',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            // ENUM SESUAI MIGRATION (active / inactive)
            'status'     => 'nullable|in:active,inactive',
        ]);

        // Data tanpa foto
        $data = $req->except('photo');

        // Status default = active
        $data['status'] = $req->status ?? 'active';

        // Upload foto jika ada
        if ($req->hasFile('photo')) {
            $data['photo'] = $req->file('photo')->store('employees', 'public');
        }

        // Simpan ke database
        Employee::create($data);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    // ==============================
    //  FORM EDIT KARYAWAN
    // ==============================
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('admin.employees.edit', compact('employee'));
    }

    // ==============================
    //  UPDATE KARYAWAN
    // ==============================
    public function update(Request $req, $id)
    {
        $employee = Employee::findOrFail($id);

        // VALIDASI
        $req->validate([
            'name'       => 'required|string',
            'nik'        => 'required|unique:employees,nik,' . $employee->id,
            'position'   => 'nullable|string',
            'department' => 'nullable|string',
            'phone'      => 'nullable|string',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status'     => 'required|in:active,inactive',
        ]);

        $data = $req->except('photo');

        // Jika upload foto baru, hapus foto lama
        if ($req->hasFile('photo')) {

            if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
                Storage::disk('public')->delete($employee->photo);
            }

            $data['photo'] = $req->file('photo')->store('employees', 'public');
        }

        $employee->update($data);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    // ==============================
    //  HAPUS KARYAWAN
    // ==============================
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        // Hapus foto jika ada
        if ($employee->photo && Storage::disk('public')->exists($employee->photo)) {
            Storage::disk('public')->delete($employee->photo);
        }

        $employee->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
