<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Lembur - {{ $user->name }} - {{ $month }}</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .title { text-align: center; font-size: 20px; font-weight: bold; margin-bottom: 5px; }
        .subtitle { text-align: center; margin-bottom: 20px; }

        .info { margin-bottom: 20px; }

        table { width: 100%; border-collapse: collapse; }
        th, td {
            border: 1px solid #444; 
            padding: 6px;
            font-size: 11px;
        }
        th { background: #eaeaea; }

        .sign-table { margin-top: 50px; width: 100%; }
        .sign-box { width: 45%; text-align: center; }

        .qr { margin-top: 25px; text-align: center; }
    </style>
</head>

<body>

    <div class="title">REKAP LEMBUR KARYAWAN</div>
    <div class="subtitle">Periode: <strong>{{ $month }}</strong></div>

    <div class="info">
        <strong>Nama : </strong> {{ $user->name }} <br>
        <strong>Jabatan : </strong> {{ $user->position ?? '-' }} <br>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Mulai</th>
                <th>Selesai</th>
                <th>Durasi (menit)</th>
                <th>Alasan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($overtimes as $o)
                <tr>
                    <td>{{ $o->date->format('d M Y') }}</td>
                    <td>{{ $o->start_time }}</td>
                    <td>{{ $o->end_time }}</td>
                    <td>{{ $o->total_minutes }}</td>
                    <td>{{ $o->reason }}</td>
                    <td style="text-transform: uppercase;">{{ $o->status }}</td>
                </tr>
            @endforeach

            <tr>
                <td colspan="3"><strong>Total Lembur</strong></td>
                <td colspan="3"><strong>{{ $totalMinutes }} menit</strong></td>
            </tr>
        </tbody>
    </table>

    <table class="sign-table">
        <tr>
            <td class="sign-box">
                <div>Disetujui Oleh:</div>
                <strong>{{ $manager_name }}</strong><br>
                {{ $manager_jabatan }}
                <br><br><br><br>
                ___________________________
            </td>

            <td class="sign-box">
                <div>Diperiksa Oleh:</div>
                <strong>{{ $hr_name }}</strong><br>
                {{ $hr_jabatan }}
                <br><br><br><br>
                ___________________________
            </td>
        </tr>
    </table>

    <div class="qr">
        <p><strong>QR Verification</strong></p>
        <img src="data:image/png;base64,{{ $qrCode }}" width="120">
        <div>Scan untuk memverifikasi keaslian dokumen</div>
    </div>

</body>
</html>
