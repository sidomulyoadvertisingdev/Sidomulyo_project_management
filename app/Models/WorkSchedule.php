<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class WorkSchedule extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi (mass assignable)
     */
    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'hourly_rate',     // 💰 Gaji normal per jam
        'overtime_rate',   // 💰 Tarif lembur per jam
        'max_hours',       // ⏱️ Durasi jam kerja normal (opsional)
    ];

    /**
     * Casting otomatis untuk tipe data numerik
     */
    protected $casts = [
        'hourly_rate'   => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'max_hours'     => 'decimal:2',
    ];

    /* ========================================================
     | 🔗 RELASI
     ======================================================== */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /* ========================================================
     | 🕒 PERHITUNGAN JAM KERJA
     ======================================================== */

    /**
     * Hitung total jam kerja normal berdasarkan start dan end.
     * Jika kosong, gunakan `max_hours`.
     */
    public function getWorkDurationHoursAttribute(): float
    {
        if (empty($this->start_time) || empty($this->end_time)) {
            return (float) ($this->max_hours ?? 0);
        }

        try {
            $start = Carbon::parse($this->start_time);
            $end   = Carbon::parse($this->end_time);

            // Jika shift malam (selesai lewat tengah malam)
            if ($end->lessThan($start)) {
                $end->addDay();
            }

            return round($end->diffInMinutes($start) / 60, 2);
        } catch (\Throwable $e) {
            // Hindari error parsing waktu
            return (float) ($this->max_hours ?? 0);
        }
    }

    /* ========================================================
     | 💰 TARIF GAJI & LEMBUR
     ======================================================== */

    /**
     * Dapatkan tarif lembur efektif.
     * Jika `overtime_rate` kosong, ambil 1.5x dari `hourly_rate`.
     */
    public function getEffectiveOvertimeRateAttribute(): float
    {
        if (!empty($this->overtime_rate) && $this->overtime_rate > 0) {
            return (float) $this->overtime_rate;
        }

        return round(($this->hourly_rate ?? 0) * 1.5, 2);
    }

    /**
     * Hitung total jam lembur jika karyawan bekerja lebih dari jam kerja normal.
     */
    public function calculateOvertime(float $workedHours): float
    {
        $normalHours = $this->work_duration_hours;
        if ($workedHours > $normalHours) {
            return round($workedHours - $normalHours, 2);
        }

        return 0;
    }

    /* ========================================================
     | 💵 PERHITUNGAN GAJI
     ======================================================== */

    /**
     * Hitung total gaji berdasarkan jam kerja aktual.
     * Menghasilkan array lengkap: jam normal, lembur, total, dll.
     */
    public function calculateSalary(float $workedHours): array
    {
        $normalHours = min($workedHours, $this->work_duration_hours);
        $overtimeHours = $this->calculateOvertime($workedHours);

        $normalSalary = round($normalHours * ($this->hourly_rate ?? 0), 2);
        $overtimeSalary = round($overtimeHours * $this->effectiveOvertimeRate, 2);
        $totalSalary = $normalSalary + $overtimeSalary;

        return [
            'normal_hours'    => $normalHours,
            'overtime_hours'  => $overtimeHours,
            'normal_salary'   => $normalSalary,
            'overtime_salary' => $overtimeSalary,
            'total_salary'    => $totalSalary,
        ];
    }

    /* ========================================================
     | 🧩 UTILITAS TAMBAHAN
     ======================================================== */

    /**
     * Format jam kerja untuk ditampilkan di UI.
     */
    public function getFormattedWorkTimeAttribute(): string
    {
        if (empty($this->start_time) || empty($this->end_time)) {
            return '-';
        }

        return "{$this->start_time} - {$this->end_time}";
    }
}
