@extends('layouts.app')

@section('content')
<div class="container">
    <h2>📊 Dashboard Marketing</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>Total Proyek</h5>
                    <p>{{ $projects }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>Total Bagi Hasil</h5>
                    <p>Rp {{ number_format($shares, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5>Total Pengeluaran</h5>
                    <p>Rp {{ number_format($expenses, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
