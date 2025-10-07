@extends('layouts.app')

@section('title', 'Detail Invoice')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            🧾 Detail Invoice {{ $invoice->invoice_number }}
        </h1>

        {{-- Dropdown Tombol Cetak PDF --}}
        <div class="relative inline-block text-left">
            <button id="pdfMenuButton"
                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 flex items-center gap-2">
                🖨 Cetak PDF
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            {{-- Dropdown Menu --}}
            <div id="pdfDropdown"
                 class="hidden absolute right-0 mt-2 w-56 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg z-10">
                <a href="{{ route('invoices.exportPdf', ['id' => $invoice->id, 'type' => 'non-ppn']) }}"
                   target="_blank"
                   class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-t-lg">
                    🧾 Cetak Invoice Non-PPN/PPh
                </a>
                <a href="{{ route('invoices.exportPdf', ['id' => $invoice->id, 'type' => 'ppn']) }}"
                   target="_blank"
                   class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-b-lg">
                    💼 Cetak Invoice + PPN/PPh
                </a>
            </div>
        </div>
    </div>

    @php
        $pph = ($invoice->include_pph ?? false) ? $invoice->amount * 0.02 : 0;
        $ppn = ($invoice->include_ppn ?? false) ? $invoice->amount * 0.11 : 0;
        $total_setelah_pajak = $invoice->amount - $pph + $ppn;
        $sisa = $total_setelah_pajak - $invoice->amount_paid;
    @endphp

    {{-- Informasi Utama --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="space-y-1">
            <p><strong>Project:</strong> {{ $invoice->project->name ?? '-' }}</p>
            <p><strong>Client:</strong> {{ $invoice->project->client->name ?? '-' }}</p>
            <p><strong>Marketing:</strong> {{ $invoice->project->owner->name ?? '-' }}</p>
            <p><strong>Ditujukan:</strong> {{ $invoice->project->targetUser->name ?? '-' }}</p>
        </div>
        <div class="space-y-1">
            <p><strong>Status:</strong>
                <span class="px-2 py-1 text-xs rounded font-semibold
                    @if($invoice->status === 'unpaid') bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100
                    @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-700 dark:bg-yellow-700 dark:text-yellow-100
                    @elseif($invoice->status === 'paid') bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100
                    @else bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200
                    @endif">
                    {{ ucfirst($invoice->status) }}
                </span>
            </p>
            <p><strong>Tanggal Terbit:</strong> {{ $invoice->issue_date ? $invoice->issue_date->format('d M Y') : '-' }}</p>
            <p><strong>Jatuh Tempo:</strong> {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</p>
        </div>
    </div>

    {{-- Jumlah Tagihan --}}
    <div class="mb-6 space-y-1">
        <p><strong>Nilai Tagihan (Sebelum Pajak):</strong> Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>

        @if($invoice->include_pph ?? false)
            <p><strong>PPh 23 (2%):</strong> -Rp {{ number_format($pph, 0, ',', '.') }}</p>
        @endif

        @if($invoice->include_ppn ?? false)
            <p><strong>PPN (11%):</strong> +Rp {{ number_format($ppn, 0, ',', '.') }}</p>
        @endif

        <p><strong>Total Setelah Pajak:</strong>
            <span class="font-bold text-blue-600">Rp {{ number_format($total_setelah_pajak, 0, ',', '.') }}</span>
        </p>
        <p><strong>Dibayar:</strong> Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</p>
        <p><strong>Sisa:</strong>
            <span class="text-red-600 font-bold">Rp {{ number_format($sisa, 0, ',', '.') }}</span>
        </p>
    </div>

    {{-- Produk --}}
    <h3 class="text-lg font-bold mt-6 mb-2">📦 Produk dalam Invoice</h3>
    @if($invoice->project && $invoice->project->products->count() > 0)
        <table class="w-full border-collapse text-sm mb-6">
            <thead class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-2 text-left">Produk</th>
                    <th class="p-2 text-left">Qty</th>
                    <th class="p-2 text-left">Harga Satuan</th>
                    <th class="p-2 text-left">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->project->products as $product)
                    <tr class="border-t dark:border-gray-600">
                        <td class="p-2">{{ $product->name }}</td>
                        <td class="p-2">{{ $product->pivot->quantity }}</td>
                        <td class="p-2">Rp {{ number_format($product->pivot->price, 0, ',', '.') }}</td>
                        <td class="p-2 font-semibold">Rp {{ number_format($product->pivot->total_price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500"><em>Tidak ada produk yang tercatat.</em></p>
    @endif

    {{-- Riwayat Pembayaran --}}
    <h3 class="text-lg font-bold mt-6 mb-2">📜 Riwayat Pembayaran</h3>
    @if($invoice->payments->count() > 0)
        <table class="w-full border-collapse text-sm">
            <thead class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-2 text-left">Tanggal</th>
                    <th class="p-2 text-left">Jumlah</th>
                    <th class="p-2 text-left">Metode</th>
                    <th class="p-2 text-left">Catatan</th>
                    <th class="p-2 text-left">Dicatat Oleh</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->payments as $payment)
                    <tr class="border-t dark:border-gray-600">
                        <td class="p-2">{{ $payment->formatted_date }}</td>
                        <td class="p-2 text-green-600 font-semibold">{{ $payment->formatted_amount }}</td>
                        <td class="p-2">{{ $payment->method ?? '-' }}</td>
                        <td class="p-2">{{ $payment->notes ?? '-' }}</td>
                        <td class="p-2">{{ $payment->user->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500"><em>Belum ada pembayaran.</em></p>
    @endif

    {{-- Tombol Aksi --}}
    <div class="mt-6 flex gap-2">
        <a href="{{ route('invoices.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            🔙 Kembali
        </a>
        @if($invoice->status !== 'paid')
            <a href="{{ route('invoices.process', $invoice->id) }}"
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                ➕ Tambah Pembayaran
            </a>
        @endif
    </div>
</div>

{{-- Script Dropdown --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('pdfMenuButton');
        const dropdown = document.getElementById('pdfDropdown');

        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', (e) => {
            if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });
</script>
@endsection
