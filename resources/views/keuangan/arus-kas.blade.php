@extends('layouts.app')

@section('title', 'Laporan Arus Kas')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center">
        <span class="material-icons text-blue-500 mr-2">swap_vert</span> 
        Laporan Arus Kas
    </h1>

    {{-- Filter Periode --}}
    <form method="GET" class="mb-6 flex flex-wrap items-center gap-3">
        <input type="date" name="from" value="{{ $from }}" 
               class="border rounded px-3 py-2 text-sm dark:bg-gray-700 dark:text-gray-200">
        <input type="date" name="to" value="{{ $to }}" 
               class="border rounded px-3 py-2 text-sm dark:bg-gray-700 dark:text-gray-200">
        <button type="submit" 
                class="px-4 py-2 bg-indigo-600 text-white text-sm rounded shadow hover:bg-indigo-700">
            <span class="material-icons text-sm align-middle">filter_alt</span> Filter
        </button>
    </form>

    {{-- Ringkasan Arus Kas --}}
    <div class="space-y-4">
        {{-- Penerimaan Kas --}}
        <div class="flex justify-between items-center border-b pb-3">
            <div class="flex items-center text-green-600 dark:text-green-400">
                <span class="material-icons mr-2">arrow_downward</span> 
                <span>Penerimaan Kas</span>
            </div>
            <span class="font-semibold text-green-700 dark:text-green-300">
                Rp {{ number_format($cashIn ?? 0, 0, ',', '.') }}
            </span>
        </div>

        {{-- Pengeluaran Operasional --}}
        <div class="flex justify-between items-center border-b pb-3">
            <div class="flex items-center text-red-600 dark:text-red-400">
                <span class="material-icons mr-2">arrow_upward</span> 
                <span>Pengeluaran Operasional</span>
            </div>
            <span class="font-semibold text-red-700 dark:text-red-300">
                Rp {{ number_format($operationalCashOut ?? 0, 0, ',', '.') }}
            </span>
        </div>

        {{-- Pengeluaran Marketing --}}
        <div class="flex justify-between items-center border-b pb-3">
            <div class="flex items-center text-purple-600 dark:text-purple-400">
                <span class="material-icons mr-2">arrow_upward</span> 
                <span>Pengeluaran Marketing</span>
            </div>
            <span class="font-semibold text-purple-700 dark:text-purple-300">
                Rp {{ number_format($marketingCashOut ?? 0, 0, ',', '.') }}
            </span>
        </div>

        {{-- Total Pengeluaran --}}
        <div class="flex justify-between items-center border-b pb-3">
            <div class="flex items-center text-red-800 dark:text-red-300">
                <span class="material-icons mr-2">arrow_upward</span> 
                <span>Total Pengeluaran</span>
            </div>
            <span class="font-semibold text-red-800 dark:text-red-200">
                Rp {{ number_format($cashOut ?? 0, 0, ',', '.') }}
            </span>
        </div>

        {{-- Arus Kas Bersih --}}
        <div class="flex justify-between items-center border-t pt-4 font-bold text-lg">
            <div class="flex items-center text-blue-600 dark:text-blue-400">
                <span class="material-icons mr-2">account_balance_wallet</span> 
                <span>Arus Kas Bersih</span>
            </div>
            <span class="text-blue-700 dark:text-blue-300">
                Rp {{ number_format($netCashFlow ?? 0, 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>
@endsection
