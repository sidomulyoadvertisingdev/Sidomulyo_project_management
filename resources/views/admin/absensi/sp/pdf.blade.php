<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .title { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .section { margin-bottom: 15px; }
        .label { font-weight: bold; width: 150px; display: inline-block; }
        .signature-area { margin-top: 40px; text-align: center; }
    </style>
</head>

<body>

    <div class="title">SURAT PERINGATAN {{ $sp->level }}</div>

    <div class="section">
        <span class="label">Nama Karyawan:</span> {{ $sp->user->name }} <br>
        <span class="label">Tanggal:</span> {{ $sp->date }} <br>
        <span class="label">Level SP:</span> {{ $sp->level }} <br>
    </div>

    <div class="section">
        <div class="label">Alasan:</div>
        <p style="margin-left: 20px;">{{ $sp->reason }}</p>
    </div>

    <div class="signature-area">
        <p>Hormat Kami,</p>
        <br><br><br>
        <strong>{{ $manager_name ?? 'Manager HRD' }}</strong>
    </div>

</body>
</html>
