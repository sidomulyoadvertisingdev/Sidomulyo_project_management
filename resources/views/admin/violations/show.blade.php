@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Pelanggaran</h3>

    <p><strong>Karyawan:</strong> {{ $v->employee->name }}</p>
    <p><strong>Jenis:</strong> {{ $v->type }}</p>
    <p><strong>Level:</strong> {{ strtoupper($v->level) }}</p>
    <p><strong>Kronologi:</strong> {{ $v->summary }}</p>

    @if($v->evidence_url)
        <p><strong>Bukti:</strong></p>
        <a href="{{ asset('storage/'.$v->evidence_url) }}" target="_blank">Lihat Bukti</a>
    @endif
</div>
@endsection
