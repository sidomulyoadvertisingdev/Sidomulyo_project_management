@extends('layouts.app')

@section('title', 'Proses Pembayaran Invoice')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">
        💳 Proses Pembayaran Invoice {{ $invoice->invoice_number }}
    </h1>

    @php
        // Hitung pajak
        $pph = $invoice->amount * 0.02; // PPh 23
        $ppn = $invoice->amount * 0.11; // PPN 11%

        // Total setelah pajak
        $total_setelah_pajak = $invoice->amount - $pph + $ppn;

        // Sisa pembayaran (tanpa double count PPN)
        $sisa = $total_setelah_pajak - $invoice->amount_paid;
    @endphp

    {{-- Info singkat invoice --}}
    <div class="mb-6 space-y-1">
        <p><strong>Project:</strong> {{ $invoice->project->name ?? '-' }}</p>
        <p><strong>Client:</strong> {{ $invoice->project->client->name ?? '-' }}</p>

        <p><strong>Nilai Tagihan (Sebelum Pajak):</strong> Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>
        <p><strong>PPh 23 (2%):</strong> -Rp {{ number_format($pph, 0, ',', '.') }}</p>
        <p><strong>PPN (11%):</strong> +Rp {{ number_format($ppn, 0, ',', '.') }}</p>
        <p><strong>Total Setelah Pajak:</strong> 
            <span class="font-bold text-blue-600">
                Rp {{ number_format($total_setelah_pajak, 0, ',', '.') }}
            </span>
        </p>

        <p><strong>Sudah Dibayar:</strong> Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</p>
        <p><strong>Sisa:</strong> 
            <span class="text-red-600 font-bold">
                Rp {{ number_format($sisa, 0, ',', '.') }}
            </span>
        </p>
    </div>

    {{-- Form konfirmasi pembayaran --}}
    <form action="{{ route('invoices.recordPayment', $invoice->id) }}" method="POST" 
          class="space-y-4 bg-gray-100 dark:bg-gray-700 p-4 rounded">
        @csrf
        <div>
            <label class="block font-medium">Jumlah</label>
            <input type="number" name="amount" step="0.01" required 
                   class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:text-gray-100">
        </div>
        <div>
            <label class="block font-medium">Tanggal Pembayaran</label>
            <input type="date" name="payment_date" required 
                   class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:text-gray-100">
        </div>
        <div>
            <label class="block font-medium">Metode</label>
            <input type="text" name="method" 
                   class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:text-gray-100">
        </div>
        <div>
            <label class="block font-medium">Catatan</label>
            <textarea name="notes" class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:text-gray-100"></textarea>
        </div>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            ✅ Konfirmasi Pembayaran
        </button>
    </form>

    <div class="mt-6">
        <a href="{{ route('invoices.index') }}" 
           class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            🔙 Kembali
        </a>
    </div>
</div>
@endsection
