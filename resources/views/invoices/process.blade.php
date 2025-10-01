@extends('layouts.app')

@section('title', 'Proses Pembayaran Invoice')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">
        💳 Proses Pembayaran Invoice {{ $invoice->invoice_number }}
    </h1>

    @php
        $pph = $invoice->amount * 0.02; // PPh 23
        $ppn = $invoice->amount * 0.11; // PPN 11%
    @endphp

    {{-- Info singkat invoice --}}
    <div class="mb-6 space-y-1">
        <p><strong>Project:</strong> {{ $invoice->project->name ?? '-' }}</p>
        <p><strong>Client:</strong> {{ $invoice->project->client->name ?? '-' }}</p>

        <p><strong>Nilai Tagihan (Sebelum Pajak):</strong> Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>

        {{-- Checkbox Pajak --}}
        <div class="flex items-center gap-2">
            <input type="checkbox" id="exclude_pph" class="h-4 w-4">
            <label for="exclude_pph" class="text-sm text-gray-700 dark:text-gray-200">
                Abaikan PPh 23 (2%)
            </label>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" id="exclude_ppn" class="h-4 w-4">
            <label for="exclude_ppn" class="text-sm text-gray-700 dark:text-gray-200">
                Abaikan PPN (11%)
            </label>
        </div>

        <p><strong>PPh 23 (2%):</strong> <span id="pph_text">-Rp {{ number_format($pph, 0, ',', '.') }}</span></p>
        <p><strong>PPN (11%):</strong> <span id="ppn_text">+Rp {{ number_format($ppn, 0, ',', '.') }}</span></p>
        <p><strong>Total Setelah Pajak:</strong> 
            <span id="total_text" class="font-bold text-blue-600">
                Rp {{ number_format($invoice->amount - $pph + $ppn, 0, ',', '.') }}
            </span>
        </p>

        <p><strong>Sudah Dibayar:</strong> Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</p>
        <p><strong>Sisa:</strong> 
            <span id="sisa_text" class="text-red-600 font-bold">
                Rp {{ number_format(($invoice->amount - $pph + $ppn) - $invoice->amount_paid, 0, ',', '.') }}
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
            <label class="block font-medium">Metode Pembayaran</label>
            <select name="method" class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:text-gray-100" required>
                <option value="">-- Pilih Bank --</option>
                <option value="BCA" {{ old('method') == 'BCA' ? 'selected' : '' }}>
                    BCA - 123455689 a.n. Sidomulyo Project
                </option>
                <option value="BRI" {{ old('method') == 'BRI' ? 'selected' : '' }}>
                    BRI - a.n. Sidomulyo Project
                </option>
                <option value="Mandiri" {{ old('method') == 'Mandiri' ? 'selected' : '' }}>
                    Mandiri - a.n. Sidomulyo Project
                </option>
            </select>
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

{{-- Script hitung ulang pajak --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const excludePph = document.getElementById("exclude_pph");
        const excludePpn = document.getElementById("exclude_ppn");

        const pphValue = {{ $pph }};
        const ppnValue = {{ $ppn }};
        const amount = {{ $invoice->amount }};
        const paid = {{ $invoice->amount_paid }};

        function updateTotals() {
            let pph = excludePph.checked ? 0 : pphValue;
            let ppn = excludePpn.checked ? 0 : ppnValue;
            let total = amount - pph + ppn;
            let sisa = total - paid;

            document.getElementById("pph_text").innerText = (pph > 0 ? "-Rp " : "Rp 0") + new Intl.NumberFormat('id-ID').format(pph);
            document.getElementById("ppn_text").innerText = (ppn > 0 ? "+Rp " : "Rp 0") + new Intl.NumberFormat('id-ID').format(ppn);
            document.getElementById("total_text").innerText = "Rp " + new Intl.NumberFormat('id-ID').format(total);
            document.getElementById("sisa_text").innerText = "Rp " + new Intl.NumberFormat('id-ID').format(sisa);
        }

        excludePph.addEventListener("change", updateTotals);
        excludePpn.addEventListener("change", updateTotals);
    });
</script>
@endsection
