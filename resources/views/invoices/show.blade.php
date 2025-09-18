@extends('layouts.app')

@section('title', 'Detail Invoice')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">
        📄 Invoice {{ $invoice->invoice_number }}
    </h1>

    @php
        $pph = $invoice->amount * 0.02; // PPh 23 (2%)
        $ppn = $invoice->amount * 0.11; // PPN (11%)
        $total_setelah_pajak = $invoice->amount - $pph + $ppn;
        $sisa = $total_setelah_pajak - $invoice->amount_paid;
    @endphp

    {{-- Detail Project & Client --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Project</h3>
            <p class="text-gray-800 dark:text-gray-100">
                {{ $invoice->project->name ?? '-' }}
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Client</h3>
            <p class="text-gray-800 dark:text-gray-100">
                {{ $invoice->project->client->name ?? '-' }}
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Status Invoice</h3>
            <span class="px-3 py-1 text-xs rounded font-semibold
                @if($invoice->status === 'unpaid') bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100
                @elseif($invoice->status === 'paid') bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100
                @elseif($invoice->status === 'overdue') bg-yellow-100 text-yellow-700 dark:bg-yellow-700 dark:text-yellow-100
                @else bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200
                @endif">
                {{ ucfirst($invoice->status) }}
            </span>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Tanggal Terbit</h3>
            <p class="text-gray-800 dark:text-gray-100">
                {{ $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') : '-' }}
            </p>
        </div>
    </div>

    {{-- Ringkasan Tagihan --}}
    <div class="mb-6 space-y-1">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">💰 Jumlah Tagihan</h3>
        <p><strong>Nilai Tagihan (Sebelum Pajak):</strong> Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
        <p><strong>PPh 23 (2%):</strong> -Rp {{ number_format($pph, 0, ',', '.') }}</p>
        <p><strong>PPN (11%):</strong> +Rp {{ number_format($ppn, 0, ',', '.') }}</p>
        <p><strong>Total Setelah Pajak:</strong> 
            <span class="text-blue-600 font-bold">Rp {{ number_format($total_setelah_pajak, 0, ',', '.') }}</span>
        </p>

        <p><strong>Dibayar:</strong> Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</p>
        <p><strong>Sisa:</strong> 
            <span class="text-red-600 font-bold">Rp {{ number_format($sisa, 0, ',', '.') }}</span>
        </p>
    </div>

    {{-- Riwayat Pembayaran --}}
    <h3 class="text-lg font-bold mt-6">📜 Riwayat Pembayaran</h3>
    @if($invoice->payments->count() > 0)
        <table class="w-full border-collapse mt-2 text-sm">
            <thead class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-2 text-left">Tanggal</th>
                    <th class="p-2 text-right">Jumlah</th>
                    <th class="p-2">Metode</th>
                    <th class="p-2">Catatan</th>
                    <th class="p-2">Dicatat Oleh</th>
                    <th class="p-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->payments as $payment)
                <tr class="border-t dark:border-gray-600">
                    <td class="p-2">{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : '-' }}</td>
                    <td class="p-2 text-right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td class="p-2">{{ $payment->method ?? '-' }}</td>
                    <td class="p-2">{{ $payment->notes ?? '-' }}</td>
                    <td class="p-2">{{ $payment->user->name ?? '-' }}</td>
                    <td class="p-2">
                        @if($payment->status === 'pending')
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">⏳ Pending</span>
                        @elseif($payment->status === 'approved')
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">✔ Approved</span>
                        @else
                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">❌ Rejected</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500 dark:text-gray-400"><em>Belum ada pembayaran.</em></p>
    @endif

    <div class="mt-6 flex space-x-2">
        <a href="{{ route('invoices.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            🔙 Kembali
        </a>
        <a href="{{ route('invoices.pdf', $invoice->id) }}" target="_blank"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            🖨 Cetak PDF
        </a>
    </div>
</div>
@endsection
