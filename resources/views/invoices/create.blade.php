@extends('layouts.app')

@section('content')
<style>
  body {
      background: #fff;
      font-family: 'Poppins', sans-serif;
  }

  .invoice-container {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
      padding: 2.5rem;
      max-width: 800px;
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
      margin-bottom: 0.4rem;
      font-size: 0.95rem;
  }

  input, select {
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 9999px;
      padding: 10px 18px;
      font-size: 0.95rem;
      color: #000;
      background: #fff;
      transition: all 0.3s ease;
  }

  input:focus, select:focus {
      outline: none;
      border-color: #4fc3f7;
      box-shadow: 0 0 10px rgba(79, 195, 247, 0.5);
  }

  small {
      color: #666;
      font-size: 0.8rem;
      display: block;
      margin-top: 0.3rem;
  }

  .form-group {
      margin-bottom: 1.3rem;
  }

  button {
      background: #4fc3f7;
      color: #fff;
      font-weight: 600;
      padding: 12px 25px;
      border: none;
      border-radius: 9999px;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      display: block;
      margin: 1rem auto 0;
  }

  button:hover {
      background: #03a9f4;
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(3, 169, 244, 0.6);
  }

  .text-gray-500 {
      color: #888;
  }
</style>

<div class="invoice-container">
    <h1>🧾 Buat Invoice</h1>

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Project</label>
            <select name="project_id" required>
                <option value="">-- Pilih Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Invoice Number</label>
            <input type="text" name="invoice_number" required>
        </div>

        <div class="form-group">
            <label>Amount (Sebelum Pajak)</label>
            <input type="number" id="amount" name="amount" step="0.01" required oninput="hitungPajak()">
        </div>

        <div class="form-group">
            <label>PPh 23 (2%)</label>
            <input type="number" id="pph" name="pph" step="0.01" readonly>
        </div>

        <div class="form-group">
            <label>PPN (11%)</label>
            <input type="number" id="ppn" name="ppn" step="0.01" readonly>
            <small class="text-gray-500">⚠️ PPN disimpan ke akun khusus PPN, bukan laba bersih</small>
        </div>

        <div class="form-group">
            <label>Total Ditagihkan ke Client (Amount - PPh + PPN)</label>
            <input type="number" id="total_setelah_pajak" name="total_setelah_pajak" step="0.01" readonly>
        </div>

        <div class="form-group">
            <label>Issue Date</label>
            <input type="date" name="issue_date" required>
        </div>

        <div class="form-group">
            <label>Due Date</label>
            <input type="date" name="due_date" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="unpaid">Unpaid</option>
                <option value="paid">Paid</option>
                <option value="overdue">Overdue</option>
            </select>
        </div>

        <button type="submit">💾 Simpan</button>
    </form>
</div>

<script>
function hitungPajak() {
    let amount = parseFloat(document.getElementById('amount').value) || 0;

    let pph = amount * 0.02;   // 2%
    let ppn = amount * 0.11;   // 11%

    // Total yang ditagih ke client
    let totalTagihan = amount - pph + ppn;

    document.getElementById('pph').value = pph.toFixed(2);
    document.getElementById('ppn').value = ppn.toFixed(2);
    document.getElementById('total_setelah_pajak').value = totalTagihan.toFixed(2);
}
</script>
@endsection
