<?php

namespace App\Http\Controllers\Backend\Absensi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WorkSchedule;
use App\Models\User;

class ScheduleController extends Controller
{
    /**
     * Halaman daftar jadwal kerja + form tambah
     */
    public function index()
    {
        $users = User::orderBy('name')->get();

        // WAJIB paginate untuk links()
        $schedules = WorkSchedule::with('user')
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('admin.absensi.jadwal.index', compact('users', 'schedules'));
    }

    /**
     * Store / Update jadwal berdasarkan user_id
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'      => 'required|exists:users,id',
            'shift_name'   => 'nullable|string',
            'time_in'      => 'nullable',
            'time_out'     => 'nullable',
            'break_start'  => 'nullable',
            'break_end'    => 'nullable',
        ]);

        $schedule = WorkSchedule::where('user_id', $request->user_id)->first();

        if ($schedule) {
            // UPDATE
            $schedule->update([
                'shift_name'  => $request->shift_name,
                'time_in'     => $request->time_in,
                'time_out'    => $request->time_out,
                'break_start' => $request->break_start,
                'break_end'   => $request->break_end,
                'active'      => true,
            ]);
        } else {
            // CREATE
            WorkSchedule::create([
                'user_id'     => $request->user_id,
                'shift_name'  => $request->shift_name,
                'time_in'     => $request->time_in,
                'time_out'    => $request->time_out,
                'break_start' => $request->break_start,
                'break_end'   => $request->break_end,
                'active'      => true,
            ]);
        }

        return redirect()
            ->route('admin.absensi.jadwal')
            ->with('success', 'Jadwal kerja berhasil disimpan.');
    }

    /**
     * Update via modal edit
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'shift_name'  => 'nullable|string',
            'time_in'     => 'nullable',
            'time_out'    => 'nullable',
            'break_start' => 'nullable',
            'break_end'   => 'nullable',
        ]);

        $schedule = WorkSchedule::findOrFail($id);

        $schedule->update([
            'shift_name'  => $request->shift_name,
            'time_in'     => $request->time_in,
            'time_out'    => $request->time_out,
            'break_start' => $request->break_start,
            'break_end'   => $request->break_end,
        ]);

        return redirect()
            ->route('admin.absensi.jadwal')
            ->with('success', 'Jadwal kerja berhasil diperbarui.');
    }
}
