@extends('layouts.app')

@section('content')
<h1>Buat Invoice</h1>

<form action="{{ route('invoices.store') }}" method="POST">
    @csrf
    <div>
        <label>Project</label>
        <select name="project_id" required>
            <option value="">-- Pilih Project --</option>
            @foreach($projects as $project)
                <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Invoice Number</label>
        <input type="text" name="invoice_number" required>
    </div>

    <div>
        <label>Amount (sebelum pajak)</label>
        <input type="number" id="amount" name="amount" step="0.01" required oninput="hitungPajak()">
    </div>

    <div>
        <label>PPh 23 (2%)</label>
        <input type="number" id="pph" name="pph" step="0.01" readonly>
    </div>

    <div>
        <label>PPN (11%)</label>
        <input type="number" id="ppn" name="ppn" step="0.01" readonly>
        <small class="text-gray-500">⚠️ PPN disimpan ke akun khusus PPN, bukan laba bersih</small>
    </div>

    <div>
        <label>Total Ditagihkan ke Client (Amount - PPh + PPN)</label>
        <input type="number" id="total_setelah_pajak" name="total_setelah_pajak" step="0.01" readonly>
    </div>

    <div>
        <label>Issue Date</label>
        <input type="date" name="issue_date" required>
    </div>

    <div>
        <label>Due Date</label>
        <input type="date" name="due_date" required>
    </div>

    <div>
        <label>Status</label>
        <select name="status" required>
            <option value="unpaid">Unpaid</option>
            <option value="paid">Paid</option>
            <option value="overdue">Overdue</option>
        </select>
    </div>

    <button type="submit">💾 Simpan</button>
</form>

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
