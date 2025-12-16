<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji - {{ $user->name }}</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .title { text-align: center; font-size: 20px; font-weight: bold; margin-bottom: 20px; }
        table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        th, td { padding: 6px; border: 1px solid #444; font-size: 12px; }
    </style>
</head>

<body>

<div class="title">SLIP GAJI KARYAWAN</div>

<table>
    <tr><th>Nama</th><td>{{ $user->name }}</td></tr>
    <tr><th>Periode</th><td>{{ $month }}</td></tr>
</table>

<h3>Pendapatan</h3>

<table>
    <tr>
        <th>Gaji Pokok</th>
        <td>Rp {{ number_format($gaji_pokok) }}</td>
    </tr>

    <tr>
        <th>Tunjangan</th>
        <td>Rp {{ number_format($tunjangan) }}</td>
    </tr>

    <tr>
        <th>Uang Lembur</th>
        <td>
            Rp {{ number_format($uang_lembur) }} 
            <br>
            <small>
                {{ $total_hours }} jam × Rp {{ number_format($rate) }}/jam
            </small>
        </td>
    </tr>

    <tr>
        <th><strong>Total Gaji</strong></th>
        <th><strong>Rp {{ number_format($total) }}</strong></th>
    </tr>
</table>

<h3>Rincian Lembur</h3>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Durasi (menit)</th>
            <th>Alasan</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($overtimes as $o)
        <tr>
            <td>{{ $o->date }}</td>
            <td>{{ $o->start_time }}</td>
            <td>{{ $o->end_time }}</td>
            <td>{{ $o->total_minutes }}</td>
            <td>{{ $o->reason }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
