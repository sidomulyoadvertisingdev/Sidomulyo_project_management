@extends('layouts.app')

@section('title', 'Laporan Piutang')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📑 Laporan Piutang</h1>

    <form method="GET" class="mb-4 flex space-x-2">
        <input type="date" name="from" value="{{ $from }}" class="border rounded px-2 py-1">
        <input type="date" name="to" value="{{ $to }}" class="border rounded px-2 py-1">
        <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded">Filter</button>
    </form>

    @if($receivables->count() > 0)
        <table class="min-w-full border-collapse text-sm md:text-base">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Client</th>
                    <th class="p-3 text-left">Project</th>
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-right">Sisa Piutang</th>
                    <th class="p-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($receivables as $invoice)
                    <tr class="border-b dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="p-3">{{ $invoice->invoice_number ?? 'INV-'.$invoice->id }}</td>
                        <td class="p-3">{{ $invoice->project->client->name ?? '-' }}</td>
                        <td class="p-3">{{ $invoice->project->name ?? '-' }}</td>
                        <td class="p-3">{{ $invoice->issue_date }}</td>
                        <td class="p-3 text-right text-red-600">
                            Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($invoice->status === 'unpaid') bg-red-100 text-red-700
                                @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-700
                                @elseif($invoice->status === 'overdue') bg-orange-100 text-orange-700
                                @endif">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 font-bold text-lg">
            Total Piutang: Rp {{ number_format($totalReceivables, 0, ',', '.') }}
        </div>
    @else
        <p class="text-gray-500 dark:text-gray-400">Tidak ada data piutang pada periode ini.</p>
    @endif
</div>
@endsection
