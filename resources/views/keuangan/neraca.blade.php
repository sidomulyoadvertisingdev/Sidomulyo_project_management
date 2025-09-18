@extends('layouts.app')

@section('title', 'Laporan Neraca')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📊 Laporan Neraca</h1>

    <form method="GET" class="mb-4 flex space-x-2">
        <input type="date" name="from" value="{{ $from }}" class="border rounded px-2 py-1">
        <input type="date" name="to" value="{{ $to }}" class="border rounded px-2 py-1">
        <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded">Filter</button>
    </form>

    <div class="space-y-3">
        <div class="flex justify-between border-b pb-2">
            <span>💼 Aset</span>
            <span class="font-semibold">Rp {{ number_format($assets, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between border-b pb-2">
            <span>📑 Kewajiban</span>
            <span class="font-semibold">Rp {{ number_format($liabilities, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between border-t pt-3 font-bold text-lg">
            <span>⚖️ Ekuitas</span>
            <span>Rp {{ number_format($equity, 0, ',', '.') }}</span>
        </div>
    </div>
</div>
@endsection
