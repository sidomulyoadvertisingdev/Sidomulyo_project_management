<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body{font-family: DejaVu Sans, sans-serif; font-size:13px; line-height:1.4}
    header { text-align:center; margin-bottom:20px; }
    table.meta { width:100%; margin-top:10px; }
    .sign { margin-top:60px; display:flex; justify-content:space-between; }
  </style>
</head>
<body>
  <header>
    <h2>WORKSHOP SIDOMULYO</h2>
    <h3>SURAT PERINGATAN {{ $sp->sp_type }}</h3>
  </header>

  <p><strong>Nama:</strong> {{ $sp->employee->name ?? '—' }}</p>
  <p><strong>Jabatan:</strong> {{ $sp->employee->position ?? '—' }}</p>

  <h4>Uraian Pelanggaran</h4>
  <p>{!! nl2br(e($sp->description)) !!}</p>

  <h4>Rekam Pelanggaran Terkait (6 bulan terakhir)</h4>
  @if($violations->isEmpty())
    <p>- Tidak ada pelanggaran tercatat -</p>
  @else
    <ul>
      @foreach($violations as $v)
        <li>{{ optional($v->occurred_at)->format('d-m-Y') ?? '-' }} — {{ $v->type }} ({{ ucfirst($v->level) }}) — {{ $v->summary }}</li>
      @endforeach
    </ul>
  @endif

  <p><strong>Dasar:</strong> {{ $sp->basis ?? 'SOP Umum Kedisiplinan & Perilaku Kerja' }}</p>
  <p><strong>Tanggal Dikeluarkan:</strong> {{ optional($sp->issued_at)->format('d-m-Y H:i') ?? now()->format('d-m-Y H:i') }}</p>

  <div class="sign">
    <div>
      <p>Owner / Penerbit</p>
      <p style="margin-top:80px">(_____________________)</p>
    </div>
    <div>
      <p>Karyawan</p>
      <p style="margin-top:80px">(_____________________)</p>
    </div>
  </div>

  <p style="margin-top:20px; font-size:11px">Catatan: Jika karyawan menolak menandatangani, centang opsi "Menolak tanda tangan" dan cantumkan saksi.</p>
</body>
</html>
