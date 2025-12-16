<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sp;
use App\Models\User;
use PDF;

class SpController extends Controller
{
    /**
     * LIST SP
     */
    public function index()
    {
        $sp = Sp::with('user')->latest()->paginate(10);

        return view('admin.absensi.sp.index', compact('sp'));
    }

    /**
     * CREATE FORM — menggunakan dropdown karyawan
     */
    public function create()
    {
        $employees = User::orderBy('name')->get();

        return view('admin.absensi.sp.create', compact('employees'));
    }

    /**
     * STORE SP
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'level'    => 'required|string',
            'reason'   => 'required|string',
            'date'     => 'required|date',
        ]);

        Sp::create([
            'user_id'    => $request->user_id,
            'level'      => $request->level,
            'reason'     => $request->reason,
            'date'       => $request->date,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.absensi.sp')
            ->with('success', 'Surat Peringatan berhasil dibuat.');
    }

    /**
     * DOWNLOAD SP PDF
     */
    public function download($id)
    {
        $sp = Sp::with('user')->findOrFail($id);

        $pdf = PDF::loadView('admin.absensi.sp.pdf', compact('sp'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download("SP-{$sp->user->name}-{$sp->date}.pdf");
    }
}
