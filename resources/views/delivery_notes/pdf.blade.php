<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan {{ $deliveryNote->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 30px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { height: 70px; margin-bottom: 5px; }
        .company-name { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .company-info { font-size: 11px; color: #555; }
        .title { font-size: 16px; font-weight: bold; margin: 20px 0; text-align: center; text-decoration: underline; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { border: 1px solid #444; padding: 6px; }
        table th { background: #f2f2f2; text-align: center; }

        .info-table { margin-bottom: 15px; border: none; }
        .info-table td { padding: 3px 6px; vertical-align: top; border: none; }

        .footer { margin-top: 50px; width: 100%; }
        .signature { text-align: center; width: 45%; display: inline-block; }
        .signature .line { margin-top: 60px; border-top: 1px solid #000; padding-top: 5px; }
    </style>
</head>
<body>

    {{-- Header Perusahaan --}}
    <div class="header">
        <img src="{{ public_path('images/logo.svg') }}" alt="Logo">
        <div class="company-name">SIDOMULYO ADVERTISING & PRINTING</div>
        <div class="company-info">
            Jl. Kartini No.108, Salatiga, Kec. Sidorejo, Kota Salatiga, Jawa Tengah 50711 <br>
            Telp/HP: 0889-8555-4084
        </div>
    </div>

    {{-- Judul --}}
    <div class="title">SURAT JALAN</div>

    {{-- Info Surat Jalan --}}
    <table class="info-table">
        <tr>
            <td width="25%"><strong>No. Surat Jalan</strong></td>
            <td>: SJ-{{ str_pad($deliveryNote->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td><strong>Project</strong></td>
            <td>: {{ $deliveryNote->project->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Client</strong></td>
            <td>: {{ $deliveryNote->project->client->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Alamat Client</strong></td>
            <td>: {{ $deliveryNote->client_address }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td>
            <td>: {{ $deliveryNote->date?->format('d M Y') }}</td>
        </tr>
    </table>

    {{-- Daftar Barang --}}
    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th>Nama Barang</th>
                <th width="15%">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deliveryNote->items as $i => $item)
                <tr>
                    <td style="text-align: center;">{{ $i+1 }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td style="text-align: center;">{{ $item->qty }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Tanda Tangan --}}
    <div class="footer">
        <div class="signature">
            <strong>Penerima</strong>
            <div class="line">Tanda Tangan</div>
        </div>
        <div class="signature" style="float: right;">
            <strong>Hormat Kami</strong>
            <div class="line">
                {{ $deliveryNote->project->owner->name ?? '-' }} <br>
                <small>{{ now()->format('d M Y') }}</small>
            </div>
        </div>
    </div>

</body>
</html>
