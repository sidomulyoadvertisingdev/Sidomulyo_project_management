<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpNotice;
use App\Models\Employee;
use App\Models\Violation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PDF;

class SpAdminController extends Controller
{
    /**
     * Halaman index SP
     * Menampilkan semua SP + dropdown karyawan untuk membuat SP
     */
    public function index()
    {
        // Ambil daftar SP
        $sp = SpNotice::with('employee')
            ->latest()
            ->paginate(20);

        // Ambil semua karyawan untuk dropdown "Buat SP"
        $employees = Employee::orderBy('name')->get();

        return view('admin.sp.index', compact('sp', 'employees'));
    }

    /**
     * Halaman membuat SP untuk karyawan tertentu
     */
    public function create($employee_id)
    {
        $employee = Employee::findOrFail($employee_id);
        return view('admin.sp.create', compact('employee'));
    }

    /**
     * Simpan SP baru
     */
    public function store(Request $req)
    {
        $data = $req->validate([
            'employee_id' => 'required|exists:employees,id',
            'sp_type'     => 'required|in:SP1,SP2,SP3',
            'description' => 'required|string',
            'basis'       => 'nullable|string',
        ]);

        $data['issued_at'] = now();
        $data['issued_by'] = auth()->id();

        // Simpan SP
        $sp = SpNotice::create($data);

        // Ambil pelanggaran 6 bulan terakhir
        $violations = Violation::where('employee_id', $sp->employee_id)
            ->whereBetween('occurred_at', [now()->subMonths(6), now()])
            ->get();

        // Generate PDF
        $pdf = PDF::loadView('sp.template', compact('sp', 'violations'));

        // Simpan file PDF
        $path = "sp_documents/sp_{$sp->id}.pdf";
        Storage::disk('public')->put($path, $pdf->output());

        // Update SP dengan path file
        $sp->update(['document_path' => $path]);

        return redirect()
            ->route('admin.sp.index')
            ->with('success', "SP {$sp->sp_type} telah diterbitkan.");
    }

    /**
     * Download file SP
     */
    public function download($id)
    {
        $sp = SpNotice::findOrFail($id);

        $filePath = storage_path("app/public/{$sp->document_path}");

        if (!file_exists($filePath)) {
            return back()->with('error', 'File SP tidak ditemukan.');
        }

        return response()->download($filePath);
    }
}
