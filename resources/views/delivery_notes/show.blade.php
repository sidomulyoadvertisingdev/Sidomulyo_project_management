@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            📦 Surat Jalan {{ $deliveryNote->number }}
        </h1>
        <a href="{{ route('delivery_notes.pdf', $deliveryNote->id) }}" target="_blank"
           class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
            🖨 Cetak PDF
        </a>
    </div>

    {{-- Info Project & Client --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <p><strong>Project:</strong> {{ $deliveryNote->project->name ?? '-' }}</p>
            <p><strong>Client:</strong> {{ $deliveryNote->project->client->name ?? '-' }}</p>
        </div>
        <div>
            <p><strong>Alamat Client:</strong> {{ $deliveryNote->client_address }}</p>
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($deliveryNote->date)->format('d M Y') }}</p>
        </div>
    </div>

    {{-- Daftar Barang --}}
    <h3 class="text-lg font-bold mb-2">📋 Daftar Barang</h3>
    <table class="w-full border-collapse border text-sm mb-6">
        <thead class="bg-gray-100 dark:bg-gray-700">
            <tr>
                <th class="border px-3 py-2 text-left">#</th>
                <th class="border px-3 py-2 text-left">Nama Item</th>
                <th class="border px-3 py-2 text-center">Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deliveryNote->items as $i => $item)
            <tr>
                <td class="border px-3 py-2">{{ $i+1 }}</td>
                <td class="border px-3 py-2">{{ $item['name'] }}</td>
                <td class="border px-3 py-2 text-center">{{ $item['qty'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="flex justify-between mt-6">
        <a href="{{ route('delivery_notes.index') }}"
           class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
            🔙 Kembali
        </a>
    </div>
</div>
@endsection
