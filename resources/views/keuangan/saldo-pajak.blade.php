@extends('layouts.app')

@section('title', 'Laporan Saldo Pajak')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">🧾 Laporan Saldo Pajak</h1>
        <div class="text-sm text-gray-600 dark:text-gray-300">
            Periode: <strong>{{ $from }}</strong> — <strong>{{ $to }}</strong>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded shadow-sm">
            <div class="text-sm text-gray-500">Total PPh 23 (2%)</div>
            <div class="text-xl font-semibold text-red-600">Rp {{ number_format($pph, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded shadow-sm">
            <div class="text-sm text-gray-500">Total PPN (11%)</div>
            <div class="text-xl font-semibold text-blue-600">Rp {{ number_format($ppn, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded shadow-sm">
            <div class="text-sm text-gray-500">Total Dasar Pajak (Invoice Paid)</div>
            <div class="text-xl font-semibold text-gray-800">
                Rp {{ number_format($invoices->sum('amount'), 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Tabel detail --}}
    <div class="overflow-x-auto">
        <table class="w-full table-auto text-sm border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="border px-3 py-2 text-left">Tanggal</th>
                    <th class="border px-3 py-2 text-left">Invoice#</th>
                    <th class="border px-3 py-2 text-left">Client</th>
                    <th class="border px-3 py-2 text-left">Project</th>
                    <th class="border px-3 py-2 text-right">Jumlah Bayar</th>
                    <th class="border px-3 py-2 text-right">PPh 23 (2%)</th>
                    <th class="border px-3 py-2 text-right">PPN (11%)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ optional($invoice->updated_at)->format('d M Y') }}</td>
                        <td class="px-3 py-2">{{ $invoice->invoice_number ?? $invoice->id }}</td>
                        <td class="px-3 py-2">{{ $invoice->project->client->name ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $invoice->project->name ?? '-' }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($invoice->amount * 0.02, 0, ',', '.') }}</td>
                        <td class="px-3 py-2 text-right">Rp {{ number_format($invoice->amount * 0.11, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-3 py-4 text-center text-gray-500" colspan="7">Tidak ada data untuk periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination jika ada --}}
    <div class="mt-4">
        @if(method_exists($invoices, 'links'))
            {{ $invoices->links() }}
        @endif
    </div>
</div>
@endsection
