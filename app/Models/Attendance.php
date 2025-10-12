<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'check_in',
        'check_out',
        'status',
        'location_in',
        'location_out',
        'address_in',
        'address_out',
        'late_minutes',
        'work_hours',
        'hourly_rate',
        'overtime_rate',
        'overtime_hours',
        'daily_salary',
        'overtime_salary',
        'total_salary',
    ];

    /**
     * Casting otomatis ke Carbon atau tipe yang sesuai.
     */
    protected $casts = [
        'check_in'         => 'datetime',
        'check_out'        => 'datetime',
        'date'             => 'date:Y-m-d',
        'work_hours'       => 'decimal:2',
        'overtime_hours'   => 'decimal:2',
        'hourly_rate'      => 'decimal:2',
        'overtime_rate'    => 'decimal:2',
        'daily_salary'     => 'decimal:2',
        'overtime_salary'  => 'decimal:2',
        'total_salary'     => 'decimal:2',
    ];

    /* ----------------------------------------------------------------------
       🔗 RELASI
    ---------------------------------------------------------------------- */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* ----------------------------------------------------------------------
       📅 FORMAT TANGGAL & JAM (ACCESSOR)
    ---------------------------------------------------------------------- */

    public function getFormattedDateAttribute(): string
    {
        return $this->date ? $this->date->format('d M Y') : '-';
    }

    public function getFormattedCheckInAttribute(): string
    {
        return $this->check_in
            ? $this->check_in->clone()->timezone(config('app.timezone'))->format('H:i:s')
            : '-';
    }

    public function getFormattedCheckOutAttribute(): string
    {
        return $this->check_out
            ? $this->check_out->clone()->timezone(config('app.timezone'))->format('H:i:s')
            : '-';
    }

    /* ----------------------------------------------------------------------
       🌍 LABEL LOKASI
    ---------------------------------------------------------------------- */

    public function getLocationInLabelAttribute(): string
    {
        return $this->address_in ?: ($this->location_in ?: '-');
    }

    public function getLocationOutLabelAttribute(): string
    {
        return $this->address_out ?: ($this->location_out ?: '-');
    }

    /* ----------------------------------------------------------------------
       ⏱️ FUNGSI BANTU PERHITUNGAN WAKTU & GAJI
    ---------------------------------------------------------------------- */

    /**
     * Hitung jam kerja (check_out - check_in)
     */
    public function getCalculatedWorkHoursAttribute(): float
    {
        if (!$this->check_in || !$this->check_out) return 0;
        return round($this->check_out->diffInMinutes($this->check_in) / 60, 2);
    }

    /**
     * Hitung jam lembur berdasarkan work_schedules user (jika ada)
     */
    public function getCalculatedOvertimeHoursAttribute(): float
    {
        if (!$this->check_in || !$this->check_out || !$this->user?->workSchedule) return 0;

        $start = Carbon::parse($this->user->workSchedule->start_time);
        $end = Carbon::parse($this->user->workSchedule->end_time);
        $normalHours = $end->diffInMinutes($start) / 60;
        $totalHours = $this->calculated_work_hours;

        return $totalHours > $normalHours ? round($totalHours - $normalHours, 2) : 0;
    }

    /**
     * Hitung total gaji otomatis (gaji normal + lembur)
     */
    public function getCalculatedTotalSalaryAttribute(): float
    {
        $hourly = $this->hourly_rate ?? $this->user->hourly_rate ?? 0;
        $overtimeRate = $this->overtime_rate ?? $this->user?->workSchedule?->overtime_rate ?? ($hourly * 1.5);
        $workHours = $this->calculated_work_hours;
        $overtimeHours = $this->calculated_overtime_hours;

        $normalPay = $workHours * $hourly;
        $overtimePay = $overtimeHours * $overtimeRate;

        return round($normalPay + $overtimePay, 2);
    }

    /**
     * Hitung keterlambatan (menit)
     */
    public function getCalculatedLateMinutesAttribute(): int
    {
        if (!$this->check_in || !$this->user?->workSchedule) return 0;

        $start = Carbon::parse($this->user->workSchedule->start_time);
        if ($this->check_in->gt($start)) {
            return $this->check_in->diffInMinutes($start);
        }
        return 0;
    }
}
