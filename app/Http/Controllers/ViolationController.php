<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ViolationController extends Controller
{
    // GET /violations
    public function index()
    {
        return Violation::orderBy('id', 'desc')->paginate(20);
    }

    // POST /violations
    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'     => 'required|string',
            'employee_name'   => 'required|string',
            'position'        => 'nullable|string',
            'occurred_at'     => 'required|date',
            'violation_type'  => 'required|string',
            'level'           => 'required|in:Ringan,Sedang,Berat',
            'summary'         => 'nullable|string',
            'evidence'        => 'nullable|array',
            'action'          => 'nullable|string',
            'responsible'     => 'nullable|string'
        ]);

        $violation = Violation::create($data);

        return response()->json([
            'message' => 'Data pelanggaran berhasil disimpan.',
            'data' => $violation
        ], 201);
    }

    // GET /violations/{id}
    public function show($id)
    {
        return Violation::findOrFail($id);
    }

    // GET /violations/counts/{employeeId}
    public function counts(Request $request, $employeeId)
    {
        $days = $request->query('days', 30);

        $from = Carbon::now()->subDays($days);

        return Violation::where('employee_id', $employeeId)
            ->whereDate('occurred_at', '>=', $from)
            ->selectRaw('level, count(*) as total')
            ->groupBy('level')
            ->get();
    }
}
