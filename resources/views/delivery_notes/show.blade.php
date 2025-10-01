@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 shadow rounded">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">📦 Detail Surat Jalan</h2>
            <p class="text-gray-600">No: SJ-{{ str_pad($deliveryNote->id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>
        <a href="{{ route('delivery_notes.pdf', $deliveryNote->id) }}" 
           target="_blank"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
            📑 Export PDF
        </a>
    </div>

    {{-- Info Surat Jalan --}}
    <div class="mb-6 text-sm">
        <p><strong>Project:</strong> {{ $deliveryNote->project->name ?? '-' }}</p>
        <p><strong>Client:</strong> {{ $deliveryNote->project->client->name ?? '-' }}</p>
        <p><strong>Alamat:</strong> {{ $deliveryNote->client_address }}</p>
        <p><strong>Tanggal:</strong> {{ $deliveryNote->date?->format('d/m/Y') }}</p>
    </div>

    {{-- Daftar Produk --}}
    <table class="w-full border border-collapse text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2 w-12 text-center">No</th>
                <th class="border px-3 py-2">Produk</th>
                <th class="border px-3 py-2 text-center">Dipesan</th>
                <th class="border px-3 py-2 text-center">Sudah Dikirim</th>
                <th class="border px-3 py-2 text-center">Dikirim Sekarang</th>
            </tr>
        </thead>
        <tbody>
            @foreach($deliveryNote->items as $i => $item)
                <tr>
                    <td class="border px-3 py-2 text-center">{{ $i+1 }}</td>
                    <td class="border px-3 py-2">{{ $item->projectProduct->product->name ?? '-' }}</td>
                    <td class="border px-3 py-2 text-center">{{ $item->ordered_qty }}</td>
                    <td class="border px-3 py-2 text-center">{{ $item->delivered_before }}</td>
                    <td class="border px-3 py-2 text-center">{{ $item->delivered_now }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
