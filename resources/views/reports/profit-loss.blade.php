<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi - {{ $period }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h1 {
            text-align: center;
            margin-bottom: 5px;
        }
        p.period {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            padding: 8px 10px;
            border: 1px solid #ddd;
        }
        th {
            background: #f2f2f2;
            text-align: left;
        }
        td.text-end {
            text-align: right;
        }
        .success {
            background: #d4edda;
            font-weight: bold;
        }
        .primary {
            color: #0d6efd;
            font-weight: bold;
        }
        .danger {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>📊 Laporan Laba Rugi</h1>
    <p class="period">Periode: <strong>{{ $period }}</strong></p>

    <table>
        <tr>
            <th width="70%">Pendapatan (setelah PPh, tanpa PPN)</th>
            <td class="text-end">Rp {{ number_format($income, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>PPN Terkumpul (saldo khusus)</th>
            <td class="text-end primary">+ Rp {{ number_format($ppnBalance, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Pengeluaran</th>
            <td class="text-end danger">- Rp {{ number_format($expenses, 0, ',', '.') }}</td>
        </tr>
        <tr class="success">
            <th>Laba Bersih</th>
            <td class="text-end">Rp {{ number_format($profit, 0, ',', '.') }}</td>
        </tr>
    </table>

    <p><em>Catatan: PPN tercatat sebagai saldo khusus (liabilitas) dan tidak dihitung dalam laba bersih.</em></p>
</body>
</html>
