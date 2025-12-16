<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi {{ $user->name }} - {{ $month }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .header h4 {
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .info-table td {
            padding: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #f2f2f2;
            border: 1px solid #555;
            padding: 6px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
        }

        td {
            border: 1px solid #555;
            padding: 6px;
            font-size: 11px;
            text-align: center;
        }

        .summary {
            margin-top: 25px;
            font-size: 13px;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            text-align: center;
            color: #555;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>REKAP ABSENSI BULANAN</h2>
    <h4>{{ strtoupper(\Carbon\Carbon::parse($month)->translatedFormat('F Y')) }}</h4>
</div>

<!-- Informasi Karyawan -->
<table class="info-table" width="100%">
    <tr>
        <td><strong>Nama Karyawan</strong></td>
        <td>: {{ $user->name }}</td>
    </tr>
    <tr>
        <td><strong>Jabatan</strong></td>
        <td>: {{ $user->position ?? '-' }}</td>
    </tr>
    <tr>
        <td><strong>Divisi</strong></td>
        <td>: {{ $user->division ?? '-' }}</td>
    </tr>
</table>

<!-- TABEL REKAP -->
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
        @php
            $totalLate = 0;
            $totalDays = 0;
            $totalHours = 0;
        @endphp

        @foreach ($attendances as $a)
            @php
                if ($a->status !== 'On Time') $totalLate++;

                if ($a->check_in && $a->check_out) {
                    $duration = \Carbon\Carbon::parse($a->check_in)->diff(\Carbon\Carbon::parse($a->check_out));
                    $totalHours += $duration->h + ($duration->i / 60);
                }

                $totalDays++;
            @endphp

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

<!-- SUMMARY -->
<div class="summary">
    <p><strong>Total Hari Masuk:</strong> {{ $totalDays }} hari</p>
    <p><strong>Total Terlambat:</strong> {{ $totalLate }} kali</p>
    <p><strong>Total Jam Kerja:</strong> {{ number_format($totalHours, 1) }} jam</p>
</div>
<table width="100%" style="margin-top: 40px;">
    <tr>
        <td style="text-align: center;">
            <strong>Disetujui Oleh</strong><br>
            <span>Manager HRD</span><br><br>

            @if(file_exists(storage_path('app/public/ttd/manager.png')))
                <img src="{{ storage_path('app/public/ttd/manager.png') }}" 
                     style="width: 120px; height:auto;">
            @else
                <br><br><br>
            @endif

            <div style="margin-top: 5px;">
                <strong>{{ $manager_name ?? 'Manager HRD' }}</strong><br>
                <small>NIP: {{ $manager_nip ?? '-' }}</small>
            </div>
        </td>

        <td style="text-align: center;">
            <strong>Diperiksa Oleh</strong><br>
            <span>HR Officer</span><br><br>

            @if(file_exists(storage_path('app/public/ttd/hr.png')))
                <img src="{{ storage_path('app/public/ttd/hr.png') }}" 
                     style="width: 120px; height:auto;">
            @else
                <br><br><br>
            @endif

            <div style="margin-top: 5px;">
                <strong>{{ $hr_name ?? 'HR Officer' }}</strong><br>
                <small>NIP: {{ $hr_nip ?? '-' }}</small>
            </div>
        </td>

        <td style="text-align: center;">
            <strong>Verifikasi Digital</strong><br><br>

            {{-- QR CODE --}}
            <img src="data:image/png;base64,{{ $qrCode }}" 
                 style="width: 110px; height:auto;">

            <div style="margin-top: 5px;">
                <small>SCAN untuk verifikasi dokumen</small>
            </div>
        </td>
    </tr>
</table>

<!-- FOOTER -->
<div class="footer">
    Dicetak oleh Sistem Absensi — {{ date('d M Y H:i') }}
</div>

</body>
</html>
