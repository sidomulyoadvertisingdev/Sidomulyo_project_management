<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi & Gaji</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h1, h2 {
            text-align: center;
            margin: 0;
            padding: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-green { color: green; font-weight: bold; }
        .text-red { color: red; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <h1>📊 Laporan Absensi & Gaji Karyawan</h1>
    <p class="text-center">
        Periode: <strong>{{ $from }}</strong> s/d <strong>{{ $to }}</strong>
    </p>

    {{-- 🔹 RINGKASAN GAJI --}}
    <h2>Ringkasan Gaji Per Karyawan</h2>
    <table>
        <thead>
            <tr>
                <th>Karyawan</th>
                <th>Hari Kerja</th>
                <th>Terlambat (mnt)</th>
                <th>Lembur (jam)</th>
                <th>Potongan (Rp)</th>
                <th>Gaji Lembur (Rp)</th>
                <th>Total Gaji Bersih (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalGajiSemua = 0; @endphp
            @forelse($attendances->groupBy('user_id') as $uid => $rows)
                @php
                    $user = $rows->first()->user;
                    $hariKerja = $rows->count();
                    $lateMinutes = $rows->sum('late_minutes');
                    $overtimeHours = $rows->sum('overtime_hours');
                    $deductionTotal = $rows->sum('deduction_salary');
                    $overtimePay = $rows->sum('overtime_salary');
                    $totalGaji = $rows->sum('total_salary');
                    $totalGajiSemua += $totalGaji;
                @endphp
                <tr>
                    <td>{{ $user?->name ?? '-' }}</td>
                    <td class="text-center">{{ $hariKerja }}</td>
                    <td class="text-center">{{ $lateMinutes }}</td>
                    <td class="text-center">{{ number_format($overtimeHours, 2) }}</td>
                    <td class="text-right">Rp {{ number_format($deductionTotal, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($overtimePay, 0, ',', '.') }}</td>
                    <td class="text-right text-green">Rp {{ number_format($totalGaji, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">📭 Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">💰 Total Semua Karyawan:</th>
                <th class="text-right text-green">Rp {{ number_format($totalGajiSemua, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    {{-- 🔹 DETAIL KEHADIRAN --}}
    <h2 style="margin-top: 25px;">Detail Kehadiran & Gaji Harian</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Karyawan</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Telat?</th>
                <th>Menit Telat</th>
                <th>Jam Kerja</th>
                <th>Lembur (jam)</th>
                <th>Potongan (Rp)</th>
                <th>Gaji Pokok (Rp)</th>
                <th>Gaji Lembur (Rp)</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $a)
                @php
                    $isLate = ($a->late_minutes ?? 0) > 0;
                    $date = \Carbon\Carbon::parse($a->date)->format('Y-m-d');
                @endphp
                <tr>
                    <td>{{ $date }}</td>
                    <td>{{ $a->user?->name ?? '-' }}</td>
                    <td class="text-center">{{ $a->check_in ? \Carbon\Carbon::parse($a->check_in)->format('H:i') : '-' }}</td>
                    <td class="text-center">{{ $a->check_out ? \Carbon\Carbon::parse($a->check_out)->format('H:i') : '-' }}</td>
                    <td class="text-center {{ $isLate ? 'text-red' : 'text-green' }}">{{ $isLate ? 'Ya' : 'Tepat' }}</td>
                    <td class="text-center">{{ $a->late_minutes ?? 0 }}</td>
                    <td class="text-center">{{ number_format($a->work_hours ?? 0, 2) }}</td>
                    <td class="text-center">{{ number_format($a->overtime_hours ?? 0, 2) }}</td>
                    <td class="text-right">Rp {{ number_format($a->deduction_salary ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($a->daily_salary ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($a->overtime_salary ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right text-green">Rp {{ number_format($a->total_salary ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center">📭 Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d M Y H:i') }}
    </div>

</body>
</html>
