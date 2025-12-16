<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Violation;
use App\Models\User;

class PelanggaranController extends Controller
{
    /**
     * Tampilkan daftar pelanggaran
     */
    public function index()
    {
        $violations = Violation::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.absensi.pelanggaran.index', compact('violations'));
    }

    /**
     * Halaman form tambah pelanggaran
     */
    public function create()
    {
        // Dropdown semua karyawan
        $employees = User::orderBy('name')->get();

        return view('admin.absensi.pelanggaran.create', compact('employees'));
    }

    /**
     * Simpan data pelanggaran
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type'    => 'required|string|max:255',
            'level'   => 'required|string|max:20',
            'date'    => 'required|date',
            'notes'   => 'nullable|string',
        ]);

        Violation::create([
            'user_id' => $request->user_id,
            'type'    => $request->type,
            'level'   => $request->level,
            'date'    => $request->date,
            'notes'   => $request->notes,
        ]);

        return redirect()
            ->route('admin.absensi.pelanggaran')
            ->with('success', 'Pelanggaran berhasil ditambahkan.');
    }
}
