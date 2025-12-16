<!doctype html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Rekap Lembur Bulanan - {{ $month }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color:#222; font-size:12px; }
        table { border-collapse: collapse; width:100%; margin-top:10px; }
        th, td { border:1px solid #ddd; padding:6px; text-align:left; }
        thead th { background:#f6f6f6; }
        .center { text-align:center; }
        .qr { width:100px; height:100px; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h3>Rekap Lembur Bulanan</h3>
            <div>{{ config('app.name') }} — Bulan: {{ $month }}</div>
        </div>
        <div>
            @if(!empty($qrCode))
                <img src="data:image/png;base64,{{ $qrCode }}" alt="QR" class="qr">
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Durasi (menit)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $row = 1; @endphp
            @foreach($overtimes as $userId => $items)
                @foreach($items as $item)
                    <tr>
                        <td>{{ $row++ }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ $item->date }}</td>
                        <td>{{ $item->start_time }}</td>
                        <td>{{ $item->end_time }}</td>
                        <td class="center">{{ $item->total_minutes }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:20px;display:flex;justify-content:space-between;">
        <div>
            <div style="font-weight:700">Manager</div>
            <div style="margin-top:60px">{{ $manager_name ?? '' }}</div>
            <div style="color:#666">{{ $manager_jabatan ?? '' }}</div>
        </div>

        <div>
            <div style="font-weight:700">HRD</div>
            <div style="margin-top:60px">{{ $hr_name ?? '' }}</div>
            <div style="color:#666">{{ $hr_jabatan ?? '' }}</div>
        </div>
    </div>
</body>
</html>
