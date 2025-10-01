@extends('layouts.app')

@section('content')
<div class="container max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Detail Produk</h1>

    <div class="space-y-3">
        <p><strong>Nama Produk:</strong> {{ $product->name }}</p>
        <p><strong>Jenis:</strong> {{ $product->type }}</p>
        <p><strong>Jumlah Stok:</strong> {{ $product->stock }}</p>
        <p><strong>Harga Satuan:</strong> Rp {{ number_format($product->unit_price, 0, ',', '.') }}</p>
        <p><strong>Deskripsi:</strong> {{ $product->description }}</p>
    </div>

    <div class="mt-4 flex space-x-2">
        <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
        <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
    </div>
</div>
@endsection
