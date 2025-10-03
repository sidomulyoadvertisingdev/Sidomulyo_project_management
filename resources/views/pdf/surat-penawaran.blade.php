<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Penawaran</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 10px; }
        .header, .footer { width: 100%; margin-bottom: 20px; }
        .header td { border: none; padding: 0; }
        .footer td { border: none; padding: 0; }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <table class="header">
        <tr>
            <td style="width: 15%;">
                <img src="{{ public_path('images/logo MW.svg') }}" alt="Logo" style="max-width: 90px;">
            </td>
            <td style="width: 55%;">
                <strong>CV MUKTI WIBOWO</strong><br>
                Jl. Kartini No.108, Salatiga, Kec. Sidorejo<br>
                Kota Salatiga, Jawa Tengah 50711<br>
                HP: 0889-8555-4084<br>
                Email: info@sidomulyoproject.com
            </td>
            <td style="text-align: right; width: 30%;">
                @php
                    $bulanRomawi = [
                        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
                        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
                        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
                    ];
                    $bulan = $bulanRomawi[date('n')];
                    $tahun = date('Y');
                @endphp
                <strong>Nomor Penawaran:</strong> SPN-SM/{{ $bulan }}/{{ $tahun }}/{{ str_pad($project->id, 4, '0', STR_PAD_LEFT) }}<br>
                <strong>Tanggal:</strong> {{ now()->format('d M Y') }}
            </td>
        </tr>
    </table>

    <h2>SURAT PENAWARAN</h2>

    <p>Kepada Yth,<br>
    <strong>{{ $project->client->name ?? '-' }}</strong><br>
    di tempat</p>

    <p>Dengan hormat,</p>
    <p>
        Bersama ini kami ajukan penawaran untuk project <strong>{{ $project->name }}</strong> 
        dengan detail sebagai berikut:
    </p>

    {{-- TABEL PRODUK --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Panjang</th>
                <th>Lebar</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($project->projectProducts as $i => $order)
                @php $total += $order->total_price; @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $order->product->name ?? '-' }}</td>
                    <td>{{ $order->width }}</td>
                    <td>{{ $order->height }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="6" style="text-align: right;"><strong>Total</strong></td>
                <td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top:20px;">
        Demikian surat penawaran ini kami ajukan, semoga dapat menjadi bahan pertimbangan.
        Atas perhatian dan kerjasamanya kami ucapkan terima kasih.
    </p>

    {{-- FOOTER --}}
    <table class="footer" style="margin-top:40px;">
        <tr>
            <td style="width: 70%;"></td>
            <td style="text-align: center;">
                Hormat kami,<br><br><br><br>
                <strong>{{ $project->owner->name ?? 'Marketing' }}</strong><br>
                (Marketing)
            </td>
        </tr>
    </table>
</body>
</html>
