@extends('layouts.app')

@section('title', 'Laporan Hutang')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📑 Laporan Hutang</h1>

    {{-- Filter Periode --}}
    <form method="GET" class="mb-4 flex space-x-2">
        <input type="date" name="from" value="{{ $from }}" 
               class="border rounded px-2 py-1 dark:bg-gray-700 dark:text-gray-200">
        <input type="date" name="to" value="{{ $to }}" 
               class="border rounded px-2 py-1 dark:bg-gray-700 dark:text-gray-200">
        <button type="submit" 
                class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
            Filter
        </button>
    </form>

    @if($payables->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-sm md:text-base">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Project</th>
                        <th class="p-3 text-left">Keterangan</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-right">Jumlah</th>
                        <th class="p-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payables as $expense)
                        <tr class="border-b dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="p-3">{{ $expense->id }}</td>
                            <td class="p-3">{{ $expense->project->name ?? '-' }}</td>
                            <td class="p-3">{{ $expense->description ?? '-' }}</td>
                            <td class="p-3">{{ $expense->created_at->format('d/m/Y') }}</td>
                            <td class="p-3 text-right text-red-600">
                                Rp {{ number_format($expense->amount, 0, ',', '.') }}
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    @if($expense->status === 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($expense->status === 'approved') bg-green-100 text-green-700
                                    @elseif($expense->status === 'rejected') bg-red-100 text-red-700
                                    @endif">
                                    {{ ucfirst($expense->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Ringkasan --}}
        <div class="mt-4 font-bold text-lg text-right text-gray-800 dark:text-gray-200">
            Total Hutang: 
            <span class="text-red-600">Rp {{ number_format($totalPayables, 0, ',', '.') }}</span>
        </div>
    @else
        <p class="text-gray-500 dark:text-gray-400">Tidak ada data hutang pada periode ini.</p>
    @endif
</div>
@endsection
