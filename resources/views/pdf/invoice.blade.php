<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        .header td { border: none; padding: 0; vertical-align: top; }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <table class="header">
        <tr>
            <td style="width: 70%;">
                <img src="{{ public_path('images/logo MW.svg') }}" alt="Logo" height="60"><br>
                <strong>CV MUKTI WIBOWO</strong><br>
                Jl. Kartini No.108, Salatiga<br>
                Kec. Sidorejo, Kota Salatiga, Jawa Tengah 50711<br>
                HP: 0889-8555-4084<br>
                Email: info@sidomulyoproject.com
            </td>
            <td style="text-align: right;">
                <strong>Invoice</strong><br>
                <strong>No. Invoice:</strong> {{ $invoice->invoice_number }} <br>
                <strong>No. PO:</strong> {{ $invoice->project->po_number ?? '-' }} <br>
                <strong>Tanggal:</strong> {{ $invoice->issue_date?->format('d/m/Y') }} <br>
                <strong>Jatuh Tempo:</strong> {{ $invoice->due_date?->format('d/m/Y') }}
            </td>
        </tr>
    </table>

    <p><strong>Kepada Yth:</strong><br>
    {{ $invoice->project->client->name ?? '-' }}<br>
    {{ $invoice->project->client->address ?? '' }}</p>

    {{-- TABEL PRODUK --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang & Keterangan</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @php $subtotal = 0; @endphp
            @foreach($invoice->project->projectProducts as $i => $item)
                @php $subtotal += $item->total_price; @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" style="text-align: right;"><strong>Sub Total</strong></td>
                <td><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
            </tr>
            @if($invoice->include_ppn)
                @php $ppn = $subtotal * 0.11; @endphp
                <tr>
                    <td colspan="4" style="text-align: right;"><strong>PPN (11%)</strong></td>
                    <td>Rp {{ number_format($ppn, 0, ',', '.') }}</td>
                </tr>
            @endif
            @if($invoice->include_pph)
                @php $pph = $subtotal * 0.02; @endphp
                <tr>
                    <td colspan="4" style="text-align: right;"><strong>PPh 23 (2%)</strong></td>
                    <td>- Rp {{ number_format($pph, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr>
                @php 
                    $total = $subtotal 
                           + ($invoice->include_ppn ? $ppn : 0) 
                           - ($invoice->include_pph ? $pph : 0);
                @endphp
                <td colspan="4" style="text-align: right;"><strong>Total</strong></td>
                <td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:20px;">
        Demikian dari kami, atas perhatian dan kerjasamanya kami ucapkan terima kasih.
    </p>

    {{-- FOOTER --}}
    <table style="margin-top:40px; width:100%;">
        <tr>
            <td style="width:70%;"></td>
            <td style="text-align: center;">
                Hormat Kami,<br><br><br><br>
                <strong>{{ $invoice->project->owner->name ?? 'Marketing' }}</strong><br>
                (Marketing)
            </td>
        </tr>
    </table>
</body>
</html>
