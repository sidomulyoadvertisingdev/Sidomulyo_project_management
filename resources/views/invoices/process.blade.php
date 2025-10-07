@extends('layouts.app')

@section('title', 'Proses Pembayaran Invoice')

@section('content')
<style>
  body {
      background: #fff;
      font-family: 'Poppins', sans-serif;
  }

  .invoice-process-container {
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
      text-align: center;
      margin-bottom: 2rem;
  }

  label {
      display: block;
      color: #000;
      font-weight: 500;
      margin-bottom: 0.3rem;
      font-size: 0.95rem;
  }

  input, select, textarea {
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 9999px;
      padding: 10px 18px;
      font-size: 0.95rem;
      color: #000;
      background: #fff;
      transition: all 0.3s ease;
  }

  textarea {
      border-radius: 20px;
      resize: none;
      height: 90px;
  }

  input:focus, select:focus, textarea:focus {
      outline: none;
      border-color: #4fc3f7;
      box-shadow: 0 0 10px rgba(79, 195, 247, 0.5);
  }

  .form-group {
      margin-bottom: 1.3rem;
  }

  .invoice-summary {
      background: #f7f9fa;
      padding: 1.2rem;
      border-radius: 12px;
      margin-bottom: 2rem;
      border: 1px solid #e0e0e0;
  }

  .invoice-summary p {
      color: #333;
      font-size: 0.95rem;
      margin: 0.3rem 0;
  }

  .invoice-summary strong {
      color: #000;
  }

  .highlight {
      font-weight: 600;
      color: #0288d1;
  }

  .text-red {
      color: #d32f2f;
  }

  .checkbox {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0.3rem 0;
  }

  button {
      background: #4fc3f7;
      color: #fff;
      font-weight: 600;
      padding: 12px 24px;
      border: none;
      border-radius: 9999px;
      cursor: pointer;
      font-size: 1rem;
      transition: all 0.3s ease;
  }

  button:hover {
      background: #03a9f4;
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(3, 169, 244, 0.6);
  }

  .btn-back {
      background: #ccc;
      color: #000;
      border-radius: 9999px;
      padding: 10px 22px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
  }

  .btn-back:hover {
      background: #b0bec5;
  }

  .action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 1.8rem;
  }
</style>

<div class="invoice-process-container">
    <h1>💳 Proses Pembayaran Invoice {{ $invoice->invoice_number }}</h1>

    @php
        $pph = $invoice->amount * 0.02;
        $ppn = $invoice->amount * 0.11;
    @endphp

    {{-- Ringkasan Invoice --}}
    <div class="invoice-summary">
        <p><strong>Project:</strong> {{ $invoice->project->name ?? '-' }}</p>
        <p><strong>Client:</strong> {{ $invoice->project->client->name ?? '-' }}</p>
        <p><strong>Nilai Tagihan (Sebelum Pajak):</strong> Rp {{ number_format($invoice->amount, 0, ',', '.') }}</p>

        <div class="checkbox">
            <input type="checkbox" id="exclude_pph">
            <label for="exclude_pph">Abaikan PPh 23 (2%)</label>
        </div>

        <div class="checkbox">
            <input type="checkbox" id="exclude_ppn">
            <label for="exclude_ppn">Abaikan PPN (11%)</label>
        </div>

        <p><strong>PPh 23 (2%):</strong> <span id="pph_text" class="text-red">-Rp {{ number_format($pph, 0, ',', '.') }}</span></p>
        <p><strong>PPN (11%):</strong> <span id="ppn_text" class="highlight">+Rp {{ number_format($ppn, 0, ',', '.') }}</span></p>
        <p><strong>Total Setelah Pajak:</strong> 
            <span id="total_text" class="highlight">
                Rp {{ number_format($invoice->amount - $pph + $ppn, 0, ',', '.') }}
            </span>
        </p>

        <p><strong>Sudah Dibayar:</strong> Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</p>
        <p><strong>Sisa:</strong> 
            <span id="sisa_text" class="text-red font-bold">
                Rp {{ number_format(($invoice->amount - $pph + $ppn) - $invoice->amount_paid, 0, ',', '.') }}
            </span>
        </p>
    </div>

    {{-- Form Pembayaran --}}
    <form action="{{ route('invoices.recordPayment', $invoice->id) }}" method="POST" class="space-y-4">
        @csrf
        <div class="form-group">
            <label>Jumlah Pembayaran</label>
            <input type="number" name="amount" step="0.01" required>
        </div>

        <div class="form-group">
            <label>Tanggal Pembayaran</label>
            <input type="date" name="payment_date" required>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="method" required>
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

        <div class="form-group">
            <label>Catatan</label>
            <textarea name="notes" placeholder="Tambahkan catatan (opsional)"></textarea>
        </div>

        <div class="action-buttons">
            <a href="{{ route('invoices.index') }}" class="btn-back">🔙 Kembali</a>
            <button type="submit">✅ Konfirmasi Pembayaran</button>
        </div>
    </form>
</div>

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
