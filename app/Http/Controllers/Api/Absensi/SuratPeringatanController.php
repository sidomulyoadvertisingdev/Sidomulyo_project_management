<?php

namespace App\Http\Controllers\Api\Absensi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Absensi\StoreSuratPeringatanRequest;
use App\Models\SuratPeringatan;
use App\Models\Violation;
use Illuminate\Support\Str;

class SuratPeringatanController extends Controller
{
    public function index()
    {
        $this->authorize('manageSchedules');

        return SuratPeringatan::with('violation.user')
            ->orderBy('tanggal', 'DESC')
            ->paginate(20);
    }

    public function store(StoreSuratPeringatanRequest $request)
    {
        $this->authorize('manageSchedules');

        $data = $request->validated();
        $violation = Violation::findOrFail($data['violation_id']);

        // generate nomor SP jika tidak diberikan
        if (empty($data['nomor_sp'])) {
            $data['nomor_sp'] = $this->generateNomorSP($data['level']);
        }

        $sp = SuratPeringatan::create($data);

        return response()->json([
            'success' => true,
            'surat_peringatan' => $sp
        ], 201);
    }

    private function generateNomorSP($level)
    {
        return $level . '/' . now()->format('Y') . '/' . strtoupper(Str::random(5));
    }

    public function show($id)
    {
        $this->authorize('manageSchedules');

        $sp = SuratPeringatan::with('violation.user')->findOrFail($id);
        return response()->json($sp);
    }

    public function destroy($id)
    {
        $this->authorize('manageSchedules');

        SuratPeringatan::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
