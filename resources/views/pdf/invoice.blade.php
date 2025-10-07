<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 40px 40px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            border-bottom: 3px solid #007BFF;
            padding-bottom: 10px;
            margin-bottom: 20px;
            position: relative;
        }
        .logo { float: left; width: 110px; }
        .company { text-align: right; color: #004a99; }
        .company h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .company p { margin: 1px 0; font-size: 11px; }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .info-table td { border: none; padding: 3px 5px; font-size: 12px; }
        .label { width: 120px; color: #333; font-weight: bold; }
        .colon { width: 10px; text-align: center; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            font-size: 12px;
        }
        th {
            background: #e8f0ff;
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .totals {
            width: 40%;
            border-collapse: collapse;
            margin-left: auto;
            margin-top: 20px;
        }
        .totals th, .totals td {
            border: 1px solid #ccc;
            padding: 6px;
            font-size: 12px;
        }
        .totals th {
            text-align: left;
            background: #f9f9f9;
        }

        .signature-section {
            margin-top: 60px;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 45%;
            text-align: center;
        }
        .signature-space { height: 80px; }
        .underline {
            display: inline-block;
            border-top: 1px solid #000;
            padding-top: 3px;
            width: 70%;
        }
        .signature-box small { color: #004a99; }

        footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #555;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(180deg, #f9fcff 0%, #ffffff 100%);
            z-index: -1;
        }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="header clearfix">
        <div class="logo">
            <img src="{{ public_path('images/logo MW.svg') }}" alt="Logo" style="max-width:100%;">
        </div>
        <div class="company">
            <h2>CV MUKTI WIBOWO</h2>
            <p>Jl. Kartini No.108, Salatiga</p>
            <p>Kec. Sidorejo, Kota Salatiga, Jawa Tengah 50711</p>
            <p>HP: 0889-8555-4084 | Email: info@sidomulyoproject.com</p>
        </div>
    </div>

    {{-- INFO CLIENT --}}
    @php
        $project = $invoice->project;
        $client = $project->client ?? null;
    @endphp

    <table class="info-table">
        <tr>
            <td class="label">Klien</td><td class="colon">:</td>
            <td>{{ $client->name ?? '-' }}</td>
            <td class="label">No. Invoice</td><td class="colon">:</td>
            <td>{{ $invoice->invoice_number }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td><td class="colon">:</td>
            <td>{{ $client->address ?? '-' }}</td>
            <td class="label">No. PO</td><td class="colon">:</td>
            <td>{{ $project->po_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Marketing</td><td class="colon">:</td>
            <td>{{ $project->owner->name ?? '-' }}</td>
            <td class="label">Tanggal Invoice</td><td class="colon">:</td>
            <td>{{ $invoice->issue_date?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Jatuh Tempo</td><td class="colon">:</td>
            <td>{{ $invoice->due_date?->format('d F Y') }}</td>
            <td class="label">Status</td><td class="colon">:</td>
            <td>{{ ucfirst($invoice->status) }}</td>
        </tr>
    </table>

    {{-- ITEM TABLE --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang & Keterangan</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($project->projectProducts as $i => $pp)
                <tr>
                    <td class="text-center">{{ $i+1 }}</td>
                    <td>{{ $pp->product->name ?? '-' }}</td>
                    <td class="text-center">{{ $pp->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($pp->price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($pp->total_price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada produk tercatat</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- HITUNG TOTAL --}}
    @php
        $subtotal = $project->projectProducts->sum('total_price');
        $includePpn = $invoice->include_ppn ?? false;
        $includePph = $invoice->include_pph ?? false;
        $ppn = $includePpn ? $subtotal * 0.11 : 0;
        $pph = $includePph ? $subtotal * 0.02 : 0;
        $total = $subtotal + $ppn - $pph;
    @endphp

    <table class="totals">
        <tr><th>Sub Total</th><td class="text-right">Rp {{ number_format($subtotal, 0, ',', '.') }}</td></tr>
        @if($includePpn)
            <tr><th>PPN (11%)</th><td class="text-right">Rp {{ number_format($ppn, 0, ',', '.') }}</td></tr>
        @endif
        @if($includePph)
            <tr><th>PPh 23 (2%)</th><td class="text-right">- Rp {{ number_format($pph, 0, ',', '.') }}</td></tr>
        @endif
        <tr><th>Total</th><td class="text-right"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td></tr>
    </table>

    {{-- SIGNATURE --}}
    <div class="signature-section">
        <div class="signature-box">
            <p><strong>Hormat Kami,</strong></p>
            <div class="signature-space"></div>
            <p class="underline">{{ $project->owner->name ?? 'Marketing' }}</p>
            <small>CV MUKTI WIBOWO</small>
        </div>
        <div class="signature-box">
            <p><strong>Penerima,</strong></p>
            <div class="signature-space"></div>
            <p class="underline">{{ $client->name ?? '-' }}</p>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer>
        CV MUKTI WIBOWO — Jl. Kartini No.108, Salatiga, Jawa Tengah 50711 |
        HP: 0889-8555-4084 | Email: info@sidomulyoproject.com
    </footer>
</body>
</html>
