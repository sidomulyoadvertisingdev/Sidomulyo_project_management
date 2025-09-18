<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            margin: 0; 
            padding: 0; 
            color: #333; 
        }

        /* Header */
        .header { text-align: center; padding: 15px 20px; border-bottom: 2px solid #444; }
        .company-name { font-size: 16px; font-weight: bold; text-transform: uppercase; }
        .company-info { font-size: 11px; color: #555; line-height: 1.4; margin-top: 5px; }

        /* Title */
        .invoice-title { text-align: center; font-size: 20px; font-weight: bold; margin: 20px 0; }

        /* Detail */
        .details { margin: 20px; }
        .details table { width: 100%; border-collapse: collapse; }
        .details td { padding: 6px; vertical-align: top; }

        /* Amount */
        .amount-table { margin: 20px; width: 100%; border-collapse: collapse; }
        .amount-table th, .amount-table td { padding: 8px; border: 1px solid #ccc; text-align: left; }
        .amount-table th { background: #f2f2f2; }

        /* Signature */
        .signature-section { margin: 60px 20px 80px 20px; text-align: right; }
        .signature-box { display: inline-block; text-align: center; width: 220px; }
        .signature-box img { height: 60px; margin-bottom: 5px; }
        .signature-line { border-top: 1px solid #333; margin-top: 50px; }
        .signature-name { font-size: 12px; font-weight: bold; margin-top: 5px; }
        .signature-role { font-size: 11px; color: #555; }
        .signature-date { font-size: 10px; color: #444; margin-top: 3px; }

        /* Footer */
        .footer { position: fixed; bottom: 20px; left: 0; right: 0; text-align: center; font-size: 10px; color: #555; }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <div class="company-name">SIDOMULYO ADVERTISING & PRINTING</div>
        <div class="company-info">
            Jl. Kartini No.108, Salatiga, Kec. Sidorejo<br>
            Kota Salatiga, Jawa Tengah 50711<br>
            📞 0889-8555-4084
        </div>
    </div>

    {{-- Invoice Title --}}
    <div class="invoice-title">
        INVOICE<br>
        <small>No: {{ $invoice->invoice_number }}</small>
    </div>

    {{-- Client & Project Details --}}
    <div class="details">
        <table>
            <tr>
                <td><strong>Client:</strong> {{ $invoice->project->client->name ?? '-' }}</td>
                <td><strong>Project:</strong> {{ $invoice->project->name ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Issue Date:</strong> {{ $invoice->issue_date ? $invoice->issue_date->format('d M Y') : '-' }}</td>
                <td><strong>Due Date:</strong> {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</td>
            </tr>
            <tr>
                <td><strong>Status:</strong> {{ ucfirst($invoice->status) }}</td>
                <td><strong>Marketing:</strong> {{ $invoice->project->owner->name ?? ($invoice->project->user->name ?? '-') }}</td>
            </tr>
        </table>
    </div>

    {{-- Amount --}}
    @php
        $pph = $invoice->amount * 0.02;
        $ppn = $invoice->amount * 0.11;
        $total_setelah_pajak = $invoice->amount - $pph + $ppn;
        $sisa = $total_setelah_pajak - $invoice->amount_paid;
        $marketing = $invoice->project->owner->name ?? ($invoice->project->user->name ?? 'Authorized Person');
        $signaturePath = public_path('images/signature.png');
        $signatureDate = $invoice->signature_date ?? null;
    @endphp

    <table class="amount-table">
        <tr>
            <th>Deskripsi</th>
            <th>Nominal</th>
        </tr>
        <tr>
            <td>Nilai Tagihan (Sebelum Pajak)</td>
            <td>Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>PPh 23 (2%)</td>
            <td>-Rp {{ number_format($pph, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>PPN (11%)</td>
            <td>+Rp {{ number_format($ppn, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Total Setelah Pajak</strong></td>
            <td><strong>Rp {{ number_format($total_setelah_pajak, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Dibayar</td>
            <td>Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Sisa Tagihan</strong></td>
            <td><strong>Rp {{ number_format($sisa, 0, ',', '.') }}</strong></td>
        </tr>
    </table>

    {{-- Signature --}}
    <div class="signature-section">
        <div class="signature-box">
            @if(file_exists($signaturePath))
                <img src="{{ $signaturePath }}" alt="Tanda Tangan">
            @else
                <div class="signature-line"></div>
            @endif
            <div class="signature-name">{{ $marketing }}</div>
            <div class="signature-role">Authorized Signature</div>
            @if($signatureDate)
                <div class="signature-date">Tanggal: {{ \Carbon\Carbon::parse($signatureDate)->format('d M Y') }}</div>
            @endif
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        Terima kasih atas kepercayaan Anda.<br>
        Invoice ini diterbitkan secara otomatis oleh sistem <strong>SIDOMULYO ADVERTISING & PRINTING</strong>.
    </div>
</body>
</html>
