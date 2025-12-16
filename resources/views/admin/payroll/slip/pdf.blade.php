<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        td, th { padding: 6px; border: 1px solid #333; }
        h2 { margin-bottom: 0; }
    </style>
</head>

<body>

<h2>Slip Gaji Karyawan</h2>
<p>Bulan: <strong>{{ $month }}</strong></p>

<table>
    <tr>
        <td><strong>Nama</strong></td>
        <td>{{ $user->name }}</td>
    </tr>
    <tr>
        <td><strong>Jabatan</strong></td>
        <td>{{ $user->position ?? '-' }}</td>
    </tr>
    <tr>
        <td><strong>Gaji Pokok</strong></td>
        <td>Rp{{ number_format($salary) }}</td>
    </tr>
    <tr>
        <td><strong>Total Lembur</strong></td>
        <td>{{ $overtime_minutes }} menit</td>
    </tr>
    <tr>
        <td><strong>Upah Lembur</strong></td>
        <td>Rp{{ number_format($overtime_pay) }}</td>
    </tr>
    <tr>
        <td><strong>Total Gaji</strong></td>
        <td><strong>Rp{{ number_format($total_salary) }}</strong></td>
    </tr>
</table>

<br><br>

<table>
    <tr>
        <td style="text-align:center;">
            <br><br>
            ___________________________<br>
            Bagian HRD
        </td>

        <td style="text-align:center;">
            <br><br>
            ___________________________<br>
            Karyawan
        </td>
    </tr>
</table>

</body>
</html>
