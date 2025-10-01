<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 5px 0; font-size: 22px; letter-spacing: 2px; }
        .header img { max-height: 70px; margin-bottom: 5px; }
        .company-info { text-align: center; font-size: 11px; color: #555; margin-bottom: 20px; }
        .flex { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .box { width: 48%; border: 1px solid #ccc; padding: 10px; border-radius: 4px; }
        .box h3 { margin-top: 0; font-size: 13px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 8px; text-align: left; }
        th { background: #f9f9f9; }
        .summary { margin-top: 10px; width: 100%; }
        .summary td { padding: 5px; }
        .summary .label { text-align: right; font-weight: bold; }
        .sign { margin-top: 40px; display: flex; justify-content: space-between; }
        .sign-box { width: 45%; text-align: center; }
        .sign-box p { margin-top: 60px; border-top: 1px solid #000; display: inline-block; padding: 5px 20px; font-size: 11px; }
        .qr { margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <img src="{{ public_path('images/logo.svg') }}" alt="Logo Perusahaan">
        <h1>INVOICE</h1>
        <p>No. Invoice: <strong>{{ $invoice->invoice_number }}</strong></p>
    </div>

    {{-- Info Perusahaan --}}
    <div class="company-info">
        <p><strong>SIDOMULYO ADVERTISING & PRINTING</strong></p>
        <p>Jl. Raya Sidomulyo No. 123, Kudus - Jawa Tengah</p>
        <p>Telp: (0291) 123456 • Email: sidomulyoadv.printing@gmail.com</p>
    </div>

    {{-- Info Client & Invoice --}}
    <div class="flex">
        <div class="box">
            <h3>Kepada:</h3>
            <p><strong>{{ $invoice->project->client->name ?? '-' }}</strong></p>
            <p>{{ $invoice->project->client->address ?? '-' }}</p>
        </div>
        <div class="box">
            <h3>Detail Invoice:</h3>
            <p><strong>Project:</strong> {{ $invoice->project->name ?? '-' }}</p>
            <p><strong>Tanggal Terbit:</strong> {{ $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') : '-' }}</p>
            <p><strong>Jatuh Tempo:</strong> {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') : '-' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>
        </div>
    </div>

    {{-- Rincian Tagihan --}}
    <table>
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th style="width: 30%;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Pekerjaan / Project: {{ $invoice->project->name ?? '-' }}</td>
                <td>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Ringkasan --}}
    <table class="summary">
        <tr>
            <td class="label">Total Tagihan:</td>
            <td>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Dibayar:</td>
            <td>Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Sisa:</td>
            <td>Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    {{-- Riwayat Pembayaran --}}
    <h3>Riwayat Pembayaran</h3>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Catatan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoice->payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : '-' }}</td>
                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td>{{ $payment->method ?? '-' }}</td>
                    <td>{{ $payment->notes ?? '-' }}</td>
                    <td>{{ ucfirst($payment->status ?? 'pending') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada pembayaran</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- QR Code --}}
    <div class="qr">
        <p><strong>Scan untuk melihat detail invoice:</strong></p>
        {!! QrCode::size(120)->generate(route('invoices.detail', $invoice->id)) !!}
    </div>

    {{-- Tanda tangan --}}
    <div class="sign">
        <div class="sign-box">
            <strong>Penerima</strong>
            <p>(Tanda Tangan & Nama Jelas)</p>
        </div>
        <div class="sign-box">
            <strong>Hormat Kami</strong>
            <p>Sidomulyo Advertising & Printing</p>
        </div>
    </div>

    <p style="margin-top:20px; font-size:10px; text-align:center;">
        Dicetak pada {{ now()->format('d M Y H:i') }}
    </p>
</body>
</html>
