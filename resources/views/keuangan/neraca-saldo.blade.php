@extends('layouts.app')

@section('title', 'Neraca Saldo')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📊 Neraca Saldo</h1>

    <form method="GET" class="mb-4 flex space-x-2">
        <input type="date" name="from" value="{{ $from }}" class="border rounded px-2 py-1">
        <input type="date" name="to" value="{{ $to }}" class="border rounded px-2 py-1">
        <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded">Filter</button>
    </form>

    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Akun</th>
                <th class="p-2 border text-right">Debit</th>
                <th class="p-2 border text-right">Kredit</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="p-2 border">📥 Pemasukan (Invoice)</td>
                <td class="p-2 border text-right">-</td>
                <td class="p-2 border text-right">Rp {{ number_format($totalCredit, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="p-2 border">📤 Pengeluaran (Expense)</td>
                <td class="p-2 border text-right">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                <td class="p-2 border">-</td>
            </tr>
        </tbody>
        <tfoot class="bg-gray-50 font-bold">
            <tr>
                <td class="p-2 border text-right">Total</td>
                <td class="p-2 border text-right">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                <td class="p-2 border text-right">Rp {{ number_format($totalCredit, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
