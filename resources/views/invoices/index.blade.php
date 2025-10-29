@extends('layouts.app')

@section('title', 'Daftar Invoice')

@section('content')
<style>
  body {
      background: #fff;
      font-family: 'Poppins', sans-serif;
  }

  .invoice-list-container {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
      padding: 2.5rem;
      max-width: 1200px;
      margin: 2rem auto;
  }

  h1 {
      color: #000;
      font-size: 1.8rem;
      font-weight: 700;
  }

  input[type="text"] {
      border: 1px solid #ccc;
      border-radius: 9999px;
      padding: 10px 18px;
      font-size: 0.9rem;
      background: #fff;
      color: #000;
      transition: all 0.3s ease;
  }

  input[type="text"]:focus {
      outline: none;
      border-color: #4fc3f7;
      box-shadow: 0 0 10px rgba(79, 195, 247, 0.5);
  }

  .btn {
      border-radius: 9999px;
      padding: 10px 20px;
      font-weight: 600;
      font-size: 0.9rem;
      color: #fff;
      text-decoration: none;
      transition: all 0.3s ease;
  }

  .btn-blue { background: #4fc3f7; }
  .btn-blue:hover {
      background: #03a9f4;
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(3, 169, 244, 0.4);
  }

  .btn-indigo { background: #3f51b5; }
  .btn-indigo:hover { background: #3949ab; }

  .btn-green { background: #4caf50; }
  .btn-green:hover { background: #43a047; }

  .table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.9rem;
      margin-top: 1rem;
  }

  th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #e0e0e0;
  }

  th {
      background: #e0f7fa;
      color: #000;
      font-weight: 600;
  }

  tr:hover { background: #f1f9ff; }

  .status {
      border-radius: 9999px;
      font-size: 0.75rem;
      padding: 5px 10px;
      font-weight: 600;
  }

  .status-paid { background: #c8e6c9; color: #2e7d32; }
  .status-partial { background: #fff8e1; color: #f57f17; }
  .status-overdue { background: #ffcdd2; color: #c62828; }
  .status-unpaid { background: #eceff1; color: #37474f; }
</style>

<div class="invoice-list-container">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h1>💰 Daftar Invoice</h1>

        <div class="flex flex-col sm:flex-row items-center gap-2">
            {{-- Search --}}
            <form action="{{ route('invoices.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Cari invoice...">
                <button type="submit" class="btn btn-blue">Cari</button>
            </form>

            {{-- Tambah Invoice --}}
            <a href="{{ route('invoices.create') }}" class="btn btn-indigo">➕ Tambah Invoice</a>
        </div>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter Project --}}
    @if(request('project_id'))
        <div class="mb-3 text-sm text-gray-700">
            Menampilkan invoice untuk project:
            <strong>{{ \App\Models\Project::find(request('project_id'))->name ?? '-' }}</strong>
            <a href="{{ route('projects.index') }}" class="ml-2 text-blue-600 underline">
                🔙 Kembali ke Project
            </a>
        </div>
    @endif

    {{-- Tabel Daftar Invoice --}}
    <div class="overflow-x-auto">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Client</th>
                    <th>Marketing</th>
                    <th>Ditujukan</th>
                    <th class="text-right">Total</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                    <th>Jatuh Tempo</th> {{-- ✅ kolom baru --}}
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->id }}</td>
                        <td><strong>{{ $invoice->project->name ?? '-' }}</strong></td>
                        <td>{{ $invoice->project->client->name ?? '-' }}</td>
                        <td>{{ $invoice->project->owner->name ?? '-' }}</td>
                        <td>{{ $invoice->project->targetUser->name ?? '-' }}</td>

                        <td class="text-right font-semibold">Rp {{ number_format($invoice->amount ?? 0, 0, ',', '.') }}</td>

                        <td>
                            <span class="status 
                                @if($invoice->status === 'paid') status-paid
                                @elseif($invoice->status === 'partial') status-partial
                                @elseif($invoice->status === 'overdue') status-overdue
                                @else status-unpaid
                                @endif">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>

                        <td>{{ $invoice->created_at->format('d/m/Y') }}</td>

                        {{-- ✅ Tanggal Jatuh Tempo --}}
                        <td>
                            @if($invoice->due_date)
                                {{ \Carbon\Carbon::parse($invoice->due_date)->translatedFormat('d M Y') }}
                            @else
                                <span class="text-gray-400 italic">-</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="flex flex-wrap gap-2 justify-center">
                                @if($invoice->status !== 'paid')
                                    <a href="{{ route('invoices.process', $invoice->id) }}" class="btn btn-green text-xs md:text-sm">💵 Proses</a>
                                @endif
                                <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-blue text-xs md:text-sm">📋 Detail</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-gray-500 py-4">
                            Belum ada invoice.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $invoices->withQueryString()->links() }}
    </div>
</div>
@endsection
