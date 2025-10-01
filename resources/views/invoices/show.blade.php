@extends('layouts.app')

@section('title', 'Detail Invoice')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4 text-gray-700 dark:text-gray-200">
        🧾 Invoice #{{ $invoice->invoice_number }}
    </h1>

    {{-- Info Project & Client --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Project</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ $invoice->project->name ?? '-' }}</p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Client</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ $invoice->project->client->name ?? '-' }}</p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Marketing</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ $invoice->project->owner->name ?? '-' }}</p>
        </div>
        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Status</h3>
            @if($invoice->isPaid())
                <span class="px-2 py-1 rounded bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100 text-xs font-semibold">Lunas</span>
            @elseif($invoice->isOverdue())
                <span class="px-2 py-1 rounded bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100 text-xs font-semibold">Terlambat</span>
            @else
                <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-700 dark:bg-yellow-700 dark:text-yellow-100 text-xs font-semibold">Belum Lunas</span>
            @endif
        </div>
    </div>

    {{-- Detail Amount --}}
    <div class="border rounded-lg p-4 mb-6 bg-gray-50 dark:bg-gray-700">
        <h3 class="text-lg font-semibold mb-2 text-gray-700 dark:text-gray-200">💵 Ringkasan Tagihan</h3>
        <table class="w-full text-sm">
            <tr>
                <td class="py-1 text-gray-600 dark:text-gray-300">Nilai Dasar</td>
                <td class="py-1 text-right">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="py-1 text-gray-600 dark:text-gray-300">PPN (11%)</td>
                <td class="py-1 text-right">Rp {{ number_format($invoice->ppn, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="py-1 text-gray-600 dark:text-gray-300">Total Setelah Pajak</td>
                <td class="py-1 text-right font-semibold text-gray-800 dark:text-gray-100">
                    Rp {{ number_format($invoice->total_after_tax, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td class="py-1 text-gray-600 dark:text-gray-300">Sudah Dibayar</td>
                <td class="py-1 text-right text-green-600 dark:text-green-400 font-semibold">
                    Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td class="py-1 text-gray-600 dark:text-gray-300">Sisa</td>
                <td class="py-1 text-right text-red-600 dark:text-red-400 font-semibold">
                    Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    {{-- Riwayat Pembayaran --}}
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2 text-gray-700 dark:text-gray-200">📌 Riwayat Pembayaran</h3>
        @if($invoice->payments->count())
            <table class="w-full border text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="border px-3 py-2 text-left">Tanggal</th>
                        <th class="border px-3 py-2 text-right">Jumlah</th>
                        <th class="border px-3 py-2">Metode</th>
                        <th class="border px-3 py-2">Catatan</th>
                        <th class="border px-3 py-2">User</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->payments as $payment)
                        <tr>
                            <td class="border px-3 py-2">{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td class="border px-3 py-2 text-right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2">{{ ucfirst($payment->method ?? '-') }}</td>
                            <td class="border px-3 py-2">{{ $payment->notes ?? '-' }}</td>
                            <td class="border px-3 py-2">{{ $payment->user->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-600 dark:text-gray-300">Belum ada pembayaran.</p>
        @endif
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex gap-2">
        @if(!$invoice->isPaid())
            <a href="{{ route('invoices.process', $invoice->id) }}"
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                ➕ Tambah Pembayaran
            </a>
        @endif
        <a href="{{ route('invoices.index') }}"
           class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            🔙 Kembali
        </a>
    </div>
</div>
@endsection
