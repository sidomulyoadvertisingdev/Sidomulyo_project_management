<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .clearfix::after { content: ""; display: table; clear: both; }

        .logo { float: left; width: 100px; }
        .company { text-align: right; font-size: 12px; }

        h2 { margin: 0; padding: 0; font-size: 16px; }
        p { margin: 2px 0; }

        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #444; padding: 6px; font-size: 12px; }
        th { background: #f0f0f0; text-align: center; }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .info-table { width: 100%; border: none; margin-bottom: 15px; }
        .info-table td { border: none; padding: 2px 4px; font-size: 12px; }
        .label { width: 120px; text-align: left; }
        .colon { width: 10px; text-align: center; }

        .totals { margin-top: 10px; width: 40%; float: right; }
        .totals th, .totals td { border: 1px solid #444; padding: 6px; }

        .signature { margin-top: 40px; width: 100%; }
        .signature td { text-align: center; vertical-align: bottom; height: 80px; }

        footer {
            position: fixed;
            bottom: 15px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="clearfix">
        <div class="logo">
            <img src="{{ public_path('images/logo MW.svg') }}" alt="Logo" style="max-width:100%;">
        </div>
        <div class="company">
            <h2>CV MUKTI WIBOWO</h2>
            <p>Jalan Kartini PR 01, RT 004 RW 004</p>
            <p>Kec. Sidorejo, Kota Salatiga, Jawa Tengah 50711</p>
            <p>Telp. 0858-7085-4639 | Email: cvmuktiwibowo1@gmail.com</p>
        </div>
    </div>

    <hr style="margin:10px 0;">

    {{-- SALAM --}}
    <p><strong>Salam Hormat,</strong></p>
    <p>Bersama ini kami sampaikan penagihan dengan rincian sebagai berikut:</p>

    {{-- INFO KLIEN & INVOICE --}}
    <table class="info-table">
        <tr>
            <td class="label"><strong>Klien</strong></td>
            <td class="colon">:</td>
            <td>{{ $invoice->project->client->name ?? '-' }}</td>

            <td class="label"><strong>No. Invoice</strong></td>
            <td class="colon">:</td>
            <td>{{ $invoice->invoice_number }}</td>
        </tr>
        <tr>
            <td class="label"><strong>Alamat</strong></td>
            <td class="colon">:</td>
            <td>{{ $invoice->project->client->address ?? '-' }}</td>

            <td class="label"><strong>Tanggal Invoice</strong></td>
            <td class="colon">:</td>
            <td>{{ $invoice->issue_date?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label"><strong>Marketing</strong></td>
            <td class="colon">:</td>
            <td>{{ $invoice->project->owner->name ?? ($invoice->project->user->name ?? '-') }}</td>

            <td class="label"><strong>Jatuh Tempo</strong></td>
            <td class="colon">:</td>
            <td>{{ $invoice->due_date?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label"><strong>Status</strong></td>
            <td class="colon">:</td>
            <td>{{ ucfirst($invoice->status) }}</td>

            <td class="label"></td>
            <td class="colon"></td>
            <td></td>
        </tr>
    </table>

    {{-- ITEM TABLE --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang & Keterangan</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoice->project->projectProducts as $i => $pp)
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

    {{-- TOTAL --}}
    @php
        $subtotal = $invoice->project->projectProducts->sum('total_price');
        $ppn = ($invoice->include_ppn ?? true) ? $subtotal * 0.11 : 0;
        $pph = ($invoice->include_pph ?? false) ? $subtotal * 0.02 : 0;
        $total = $subtotal - $pph + $ppn;
    @endphp

    <table class="totals">
        <tr>
            <th>Sub Total</th>
            <td class="text-right">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($invoice->include_ppn ?? true)
        <tr>
            <th>PPN (11%)</th>
            <td class="text-right">Rp {{ number_format($ppn, 0, ',', '.') }}</td>
        </tr>
        @endif
        @if($invoice->include_pph ?? false)
        <tr>
            <th>PPh 23 (2%)</th>
            <td class="text-right">-Rp {{ number_format($pph, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <th>Total</th>
            <td class="text-right"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    <div style="clear:both; margin-top:20px;">
        <p>Demikian dari kami <strong>CV MUKTI WIBOWO</strong>.</p>
    </div>

    {{-- SIGNATURE --}}
    <table class="signature">
        <tr>
            <td>
                <p><strong>Hormat Kami</strong></p>
                <br><br>
                <p><u>{{ $invoice->createdBy->name ?? 'Admin' }}</u></p>
            </td>
            <td>
                <p><strong>Penerima</strong></p>
                <br><br>
                <p><u>{{ $invoice->project->client->name ?? '-' }}</u></p>
            </td>
        </tr>
    </table>

    {{-- FOOTER --}}
    <footer>
        CV MUKTI WIBOWO - Jalan Kartini PR 01, RT 004 RW 004, Sidorejo, Kota Salatiga, Jawa Tengah 50711 <br>
        Telp. 0858-7085-4639 | Email: cvmuktiwibowo1@gmail.com
    </footer>
</body>
</html>
