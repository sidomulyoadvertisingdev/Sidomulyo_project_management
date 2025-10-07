@extends('layouts.app')

@section('title', 'Detail Invoice')

@section('content')
<style>
    body {
        background: #fff;
        font-family: 'Poppins', sans-serif;
    }

    .invoice-detail-container {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
        padding: 2.5rem;
        max-width: 900px;
        margin: 2rem auto;
    }

    h1 {
        color: #000;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }

    h3 {
        color: #000;
        font-weight: 600;
    }

    .info-box {
        border-radius: 15px;
        background: #f8f9fa;
        padding: 1.5rem;
        box-shadow: inset 0 0 8px rgba(0, 0, 0, 0.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0.5rem;
    }

    th, td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
        color: #000;
    }

    th {
        background: #e0f7fa;
        font-weight: 600;
    }

    tr:hover {
        background: #f1f9ff;
    }

    .status {
        border-radius: 9999px;
        font-size: 0.75rem;
        padding: 5px 10px;
        font-weight: 600;
    }

    .status-lunas {
        background: #c8e6c9;
        color: #2e7d32;
    }

    .status-terlambat {
        background: #ffcdd2;
        color: #c62828;
    }

    .status-belum {
        background: #fff8e1;
        color: #f57f17;
    }

    .btn {
        border-radius: 9999px;
        padding: 10px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-green {
        background: #4caf50;
    }

    .btn-green:hover {
        background: #43a047;
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(76, 175, 80, 0.4);
    }

    .btn-gray {
        background: #607d8b;
    }

    .btn-gray:hover {
        background: #546e7a;
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(96, 125, 139, 0.4);
    }

    .amount-highlight {
        font-weight: 700;
        color: #1976d2;
    }
</style>

<div class="invoice-detail-container">

    {{-- Judul --}}
    <h1>🧾 Invoice #{{ $invoice->invoice_number }}</h1>

    {{-- Info Project & Client --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h3>Project</h3>
            <p>{{ $invoice->project->name ?? '-' }}</p>
        </div>
        <div>
            <h3>Client</h3>
            <p>{{ $invoice->project->client->name ?? '-' }}</p>
        </div>
        <div>
            <h3>Marketing</h3>
            <p>{{ $invoice->project->owner->name ?? '-' }}</p>
        </div>
        <div>
            <h3>Status</h3>
            @if($invoice->isPaid())
                <span class="status status-lunas">Lunas</span>
            @elseif($invoice->isOverdue())
                <span class="status status-terlambat">Terlambat</span>
            @else
                <span class="status status-belum">Belum Lunas</span>
            @endif
        </div>
    </div>

    {{-- Ringkasan Tagihan --}}
    <div class="info-box mb-6">
        <h3 class="text-lg mb-3">💵 Ringkasan Tagihan</h3>
        <table>
            <tr>
                <td>Nilai Dasar</td>
                <td class="text-right">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>PPN (11%)</td>
                <td class="text-right">Rp {{ number_format($invoice->ppn, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="font-semibold">Total Setelah Pajak</td>
                <td class="text-right amount-highlight">
                    Rp {{ number_format($invoice->total_after_tax, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Sudah Dibayar</td>
                <td class="text-right text-green-600 font-semibold">
                    Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Sisa</td>
                <td class="text-right text-red-600 font-semibold">
                    Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    {{-- Riwayat Pembayaran --}}
    <h3 class="text-lg mb-3">📜 Riwayat Pembayaran</h3>
    @if($invoice->payments->count())
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th class="text-right">Jumlah</th>
                    <th>Metode</th>
                    <th>Catatan</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                        <td class="text-right text-green-700 font-semibold">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                        <td>{{ ucfirst($payment->method ?? '-') }}</td>
                        <td>{{ $payment->notes ?? '-' }}</td>
                        <td>{{ $payment->user->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-600 mt-2">Belum ada pembayaran.</p>
    @endif

    {{-- Tombol Aksi --}}
    <div class="flex gap-3 mt-6">
        @if(!$invoice->isPaid())
            <a href="{{ route('invoices.process', $invoice->id) }}" class="btn btn-green">
                ➕ Tambah Pembayaran
            </a>
        @endif
        <a href="{{ route('invoices.index') }}" class="btn btn-gray">
            🔙 Kembali
        </a>
    </div>
</div>
@endsection
