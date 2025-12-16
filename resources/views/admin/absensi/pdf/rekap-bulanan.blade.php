<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Bulanan</title>

    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 6px; border: 1px solid #444; text-align: center; }
        th { background: #f2f2f2; }
        .header { text-align:center; font-weight:bold; margin-bottom:10px; }
        .user-section { margin-top: 40px; font-size: 14px; font-weight:bold; }
    </style>
</head>

<body>

<div class="header">
    <h2>REKAP ABSENSI BULAN {{ strtoupper(\Carbon\Carbon::parse($month)->translatedFormat('F Y')) }}</h2>
</div>

@foreach ($attendances as $userId => $rows)
    <div class="user-section">
        Karyawan: {{ $rows->first()->user->name }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
                <th>Durasi Kerja</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($rows as $a)
                <tr>
                    <td>{{ $a->date }}</td>
                    <td>{{ $a->check_in ?? '-' }}</td>
                    <td>{{ $a->check_out ?? '-' }}</td>

                    <td>
                        @if ($a->status == 'On Time')
                            Tepat Waktu
                        @else
                            Terlambat
                        @endif
                    </td>

                    <td>
                        @if ($a->check_in && $a->check_out)
                            {{ \Carbon\Carbon::parse($a->check_in)->diff(\Carbon\Carbon::parse($a->check_out))->format('%H:%I') }}
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $a->note ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endforeach

</body>
</html>
