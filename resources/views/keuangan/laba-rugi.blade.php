@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📊 Laporan Laba Rugi</h1>

    {{-- Filter Periode --}}
    <form method="GET" class="mb-4 flex space-x-2">
        <input type="date" name="from" value="{{ $from }}" class="border rounded px-2 py-1">
        <input type="date" name="to" value="{{ $to }}" class="border rounded px-2 py-1">
        <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded">Filter</button>
    </form>

    {{-- Ringkasan Laba Rugi --}}
    <div class="space-y-3">
        <div class="flex justify-between border-b pb-2">
            <span>📥 Pemasukan (Invoice Paid)</span>
            <span class="font-semibold">Rp {{ number_format($income ?? 0, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between border-b pb-2">
            <span>📤 Pengeluaran Operasional (Expense Approved)</span>
            <span class="font-semibold text-red-600">
                Rp {{ number_format($operationalExpenses ?? 0, 0, ',', '.') }}
            </span>
        </div>

        <div class="flex justify-between border-b pb-2">
            <span>📢 Pengeluaran Marketing (Komisi Dibayar)</span>
            <span class="font-semibold text-purple-600">
                Rp {{ number_format($marketingExpenses ?? 0, 0, ',', '.') }}
            </span>
        </div>

        <div class="flex justify-between border-b pb-2">
            <span>📉 Total Pengeluaran</span>
            <span class="font-semibold text-red-700">
                Rp {{ number_format($expenses ?? 0, 0, ',', '.') }}
            </span>
        </div>

        <div class="flex justify-between border-t pt-3 font-bold text-lg">
            <span>💰 Laba Bersih</span>
            <span>Rp {{ number_format($netProfit ?? 0, 0, ',', '.') }}</span>
        </div>
    </div>
</div>
@endsection
