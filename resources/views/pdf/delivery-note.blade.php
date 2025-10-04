<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Jalan {{ $deliveryNote->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 35px; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 20px; }
        .company-name { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .company-info { font-size: 11px; color: #333; margin-top: 4px; }

        .title { font-size: 16px; font-weight: bold; text-align: center; margin: 20px 0 10px; text-decoration: underline; }

        .info-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .info-table td { padding: 4px 6px; vertical-align: top; font-size: 12px; }
        .info-label { width: 25%; font-weight: bold; }

        .items-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .items-table th, .items-table td { border: 1px solid #444; padding: 6px; font-size: 12px; }
        .items-table th { background: #f2f2f2; text-align: center; }

        .footer { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature { width: 200px; text-align: center; font-size: 12px; }
        .signature .line { margin-top: 60px; border-top: 1px solid #000; padding-top: 2px; }
    </style>
</head>
<body>

    {{-- Header Perusahaan --}}
    <div class="header">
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
            <td class="info-label">No. Surat Jalan</td>
            <td>: {{ $deliveryNote->number }}</td>
        </tr>
        <tr>
            <td class="info-label">Project</td>
            <td>: {{ $deliveryNote->project->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Client</td>
            <td>: {{ $deliveryNote->project->client->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Alamat Client</td>
            <td>: {{ $deliveryNote->client_address }}</td>
        </tr>
        <tr>
            <td class="info-label">Tanggal</td>
            <td>: {{ \Carbon\Carbon::parse($deliveryNote->date)->format('d M Y') }}</td>
        </tr>
    </table>

    {{-- ============================= --}}
    {{-- Daftar Barang Dikirim --}}
    {{-- ============================= --}}
    <h4 style="margin-top:15px;">Barang Dikirim</h4>
    <table class="items-table">
        <thead>
            <tr>
                <th width="8%">No</th>
                <th>Nama Barang</th>
                <th width="15%">Qty Dikirim</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deliveryNote->items as $i => $item)
                <tr>
                    <td style="text-align: center;">{{ $i+1 }}</td>
                    <td>{{ $item->product->name ?? '-' }}</td>
                    <td style="text-align: center;">{{ $item->qty }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align:center;">Tidak ada data barang dikirim.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ============================= --}}
    {{-- Daftar Pemesanan Produk --}}
    {{-- ============================= --}}
    <h4 style="margin-top:25px;">Detail Pemesanan Produk</h4>
    <table class="items-table">
        <thead>
            <tr>
                <th width="8%">No</th>
                <th>Nama Produk</th>
                <th width="10%">Qty Pesan</th>
                <th width="10%">Sudah Dikirim</th>
                <th width="10%">Sisa</th>
            </tr>
        </thead>
        <tbody>
            @php $projectProducts = $deliveryNote->project->projectProducts ?? collect(); @endphp
            @forelse($projectProducts as $i => $pp)
                @php
                    $delivered = $pp->deliveryNoteItems()->sum('qty');
                    $remaining = max(0, $pp->quantity - $delivered);
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $i+1 }}</td>
                    <td>{{ $pp->product->name ?? '-' }}</td>
                    <td style="text-align: center;">{{ $pp->quantity }}</td>
                    <td style="text-align: center;">{{ $delivered }}</td>
                    <td style="text-align: center;">{{ $remaining }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Belum ada data pemesanan produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tanda Tangan --}}
    <div class="footer">
        <div class="signature">
            <strong>Penerima</strong>
            <div class="line">Tanda Tangan</div>
        </div>
        <div class="signature">
            <strong>Hormat Kami</strong>
            <div class="line">
                {{ $deliveryNote->project->owner->name ?? '-' }}
                <br>
                <small>{{ now()->format('d M Y') }}</small>
            </div>
        </div>
    </div>

</body>
</html>
