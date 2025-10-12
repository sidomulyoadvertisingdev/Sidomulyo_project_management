<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use App\Models\WorkSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class WorkScheduleController extends Controller
{
    public function __construct()
    {
        // hanya Super Admin & Manager yang bisa akses
        $this->middleware(['auth', 'role:Super Admin|Manager']);
    }

    /**
     * 📋 Daftar semua jam kerja & user
     */
    public function index()
    {
        return view('work_schedules.index', [
            'schedules' => WorkSchedule::orderBy('name')->get(),
            'users'     => User::with('workSchedule')->orderBy('name')->get(),
        ]);
    }

    /**
     * ➕ Tambah jam kerja baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i',
            'hourly_rate'   => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'max_hours'     => 'nullable|numeric|min:0',
        ]);

        WorkSchedule::create($data);

        return back()->with('success', '✅ Jam kerja berhasil ditambahkan.');
    }

    /**
     * ✏️ Update jam kerja
     */
    public function update(Request $request, WorkSchedule $jam_kerja)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i',
            'hourly_rate'   => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'max_hours'     => 'nullable|numeric|min:0',
        ]);

        $jam_kerja->update($data);

        return back()->with('success', '✏️ Jam kerja berhasil diperbarui.');
    }

    /**
     * ❌ Hapus jam kerja
     */
    public function destroy(WorkSchedule $jam_kerja)
    {
        $jam_kerja->delete();

        return back()->with('success', '🗑️ Jam kerja berhasil dihapus.');
    }

    /**
     * 👥 Assign shift & gaji per jam ke user
     */
    public function assignUser(Request $request)
    {
        $data = $request->validate([
            'user_id'          => 'required|exists:users,id',
            'work_schedule_id' => 'nullable|exists:work_schedules,id',
            'hourly_rate'      => 'nullable|numeric|min:0',
        ]);

        $user = User::findOrFail($data['user_id']);

        $user->update([
            'work_schedule_id' => $data['work_schedule_id'] ?? null,
            'hourly_rate'      => $data['hourly_rate'] ?? $user->hourly_rate,
        ]);

        return back()->with('success', '✅ Penugasan shift dan gaji berhasil disimpan.');
    }
}
