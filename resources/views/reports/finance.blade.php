@extends('layouts.app')

@section('content')
<h1>Laporan Keuangan</h1>

<form method="GET" action="{{ route('finance.reports') }}">
    <label>From:</label>
    <input type="date" name="from" value="{{ $from }}">
    <label>To:</label>
    <input type="date" name="to" value="{{ $to }}">
    <button type="submit">Filter</button>
    <button type="submit" name="export" value="pdf">Export PDF</button>
    <button type="submit" name="export" value="csv">Export CSV</button>
</form>

<hr>

<table border="1" cellpadding="6" cellspacing="0" width="60%">
    <tr>
        <td><strong>Total Pemasukan</strong></td>
        <td>Rp {{ number_format($income, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td><strong>Total Pengeluaran</strong></td>
        <td>Rp {{ number_format($expenses, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td><strong>Laba Kotor</strong></td>
        <td>Rp {{ number_format($grossProfit, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td><strong>Laba Bersih</strong></td>
        <td>
            <strong style="color: {{ $netProfit >= 0 ? 'green' : 'red' }}">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </strong>
        </td>
    </tr>
</table>
@endsection
