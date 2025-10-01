@extends('layouts.app')

@section('title', 'Buku Besar')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📖 Buku Besar</h1>

    <form method="GET" class="mb-4 flex space-x-2">
        <input type="date" name="from" value="{{ $from }}" class="border rounded px-2 py-1">
        <input type="date" name="to" value="{{ $to }}" class="border rounded px-2 py-1">
        <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded">Filter</button>
    </form>

    <h2 class="font-bold mt-4 mb-2">📥 Pemasukan (Invoice)</h2>
    <table class="w-full border text-sm mb-6">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Project</th>
                <th class="p-2 border text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
                <tr>
                    <td class="p-2 border">{{ $invoice->updated_at->format('d/m/Y') }}</td>
                    <td class="p-2 border">{{ $invoice->project->name ?? '-' }}</td>
                    <td class="p-2 border text-right">Rp {{ number_format($invoice->amount,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-2 border text-center text-gray-500">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2 class="font-bold mt-4 mb-2">📤 Pengeluaran (Expense)</h2>
    <table class="w-full border text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Deskripsi</th>
                <th class="p-2 border text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td class="p-2 border">{{ $expense->approved_at?->format('d/m/Y') ?? '-' }}</td>
                    <td class="p-2 border">{{ $expense->description ?? '-' }}</td>
                    <td class="p-2 border text-right">Rp {{ number_format($expense->amount,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="p-2 border text-center text-gray-500">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
