<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi - {{ $attendance->user->name }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            line-height: 1.5;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 20px;
            border-left: 4px solid #4CAF50;
            padding-left: 6px;
        }
        table {
            width: 100%;
            margin-top: 10px;
        }
        td {
            padding: 6px;
            vertical-align: top;
        }
        .photo {
            width: 100%;
            border-radius: 6px;
            margin-top: 5px;
        }
        .status-on {
            color: green;
            font-weight: bold;
        }
        .status-late {
            color: red;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #555;
        }
    </style>

</head>
<body>

<div class="header">
    <h2>LAPORAN DETAIL ABSENSI</h2>
    <h3>{{ $attendance->user->name }}</h3>
</div>

<!-- Informasi Karyawan -->
<div class="section-title">Informasi Karyawan</div>
<table>
    <tr>
        <td><strong>Nama</strong></td>
        <td>{{ $attendance->user->name }}</td>
    </tr>
    <tr>
        <td><strong>Tanggal</strong></td>
        <td>{{ $attendance->date }}</td>
    </tr>
    <tr>
        <td><strong>Tipe</strong></td>
        <td>{{ strtoupper($attendance->type) }}</td>
    </tr>
    <tr>
        <td><strong>Status</strong></td>
        <td>
            @if ($attendance->status == 'On Time')
                <span class="status-on">Tepat Waktu</span>
            @else
                <span class="status-late">Terlambat</span>
            @endif
        </td>
    </tr>
</table>

<!-- Foto -->
<div class="section-title">Foto Absensi</div>
<table>
    <tr>
        <td width="50%">
            <strong>Check-In</strong><br>
            @if ($attendance->photo_in)
                <img src="{{ public_path('storage/'.$attendance->photo_in) }}" class="photo">
            @else
                <em>Tidak ada foto</em>
            @endif
        </td>

        <td width="50%">
            <strong>Check-Out</strong><br>
            @if ($attendance->photo_out)
                <img src="{{ public_path('storage/'.$attendance->photo_out) }}" class="photo">
            @else
                <em>Tidak ada foto</em>
            @endif
        </td>
    </tr>
</table>

<!-- Lokasi -->
@if ($attendance->latitude)
<div class="section-title">Lokasi Absensi</div>
<table>
    <tr>
        <td><strong>Latitude</strong></td>
        <td>{{ $attendance->latitude }}</td>
    </tr>
    <tr>
        <td><strong>Longitude</strong></td>
        <td>{{ $attendance->longitude }}</td>
    </tr>
</table>
@endif

<div class="footer">
    Dicetak otomatis oleh Sistem Absensi • {{ date('d M Y H:i') }}
</div>

</body>
</html>
