@extends('layouts.app')

@section('content')
<div class="container mx-auto bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Daftar Produk</h1>
        <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Produk</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-3 py-2">#</th>
                <th class="border px-3 py-2">Nama</th>
                <th class="border px-3 py-2">Jenis</th>
                <th class="border px-3 py-2">Stok</th>
                <th class="border px-3 py-2">Harga Satuan</th>
                <th class="border px-3 py-2">Total Nilai</th>
                <th class="border px-3 py-2">Deskripsi</th>
                <th class="border px-3 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td class="border px-3 py-2">{{ $loop->iteration }}</td>
                    <td class="border px-3 py-2">{{ $product->name }}</td>
                    <td class="border px-3 py-2">{{ $product->type }}</td>
                    <td class="border px-3 py-2">{{ $product->stock }}</td>
                    <td class="border px-3 py-2">Rp {{ number_format($product->unit_price, 0, ',', '.') }}</td>
                    <td class="border px-3 py-2">Rp {{ number_format($product->stock * $product->unit_price, 0, ',', '.') }}</td>
                    <td class="border px-3 py-2">{{ $product->description }}</td>
                    <td class="border px-3 py-2 flex space-x-2">
                        <a href="{{ route('products.show', $product) }}" class="bg-green-500 text-white px-2 py-1 rounded">Detail</a>
                        <a href="{{ route('products.edit', $product) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-2 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4">Belum ada produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
