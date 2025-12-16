<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Detail Lembur - {{ $overtime->user->name }}</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 8px; border: 1px solid #444; }
        .title { font-size: 18px; font-weight: bold; text-align: center; margin-bottom: 10px; }
        .section-title { font-weight: bold; margin-top: 20px; }
        .signature-box { width: 45%; text-align: center; }
        .qr { margin-top: 10px; text-align: center; }
    </style>
</head>

<body>

    <div class="title">FORMULIR PERMINTAAN LEMBUR</div>

    <table>
        <tr>
            <td><strong>Nama</strong></td>
            <td>{{ $overtime->user->name }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <td>{{ $overtime->date->format('d M Y') }}</td>
        </tr>
        <tr>
            <td><strong>Waktu</strong></td>
            <td>{{ $overtime->start_time }} - {{ $overtime->end_time }}</td>
        </tr>
        <tr>
            <td><strong>Total Durasi</strong></td>
            <td>{{ $overtime->total_minutes }} menit</td>
        </tr>
        <tr>
            <td><strong>Alasan</strong></td>
            <td>{{ $overtime->reason }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td style="text-transform: uppercase;">
                <strong>{{ $overtime->status }}</strong>
            </td>
        </tr>
    </table>

    <br><br>

    <table style="border: none;">
        <tr style="border: none;">
            <td class="signature-box" style="border: none;">
                <div>Disetujui Oleh:</div>
                <div><strong>{{ $manager_name }}</strong></div>
                <div>{{ $manager_jabatan }}</div>
                <br><br><br>
                <div>__________________________</div>
            </td>

            <td class="signature-box" style="border: none;">
                <div>Diperiksa Oleh:</div>
                <div><strong>{{ $hr_name }}</strong></div>
                <div>{{ $hr_jabatan }}</div>
                <br><br><br>
                <div>__________________________</div>
            </td>
        </tr>
    </table>

    <div class="qr">
        <p><strong>QR Verification</strong></p>
        <img src="data:image/png;base64,{{ $qrCode }}" width="120">
        <div>Scan untuk verifikasi keaslian dokumen</div>
    </div>

</body>
</html>
