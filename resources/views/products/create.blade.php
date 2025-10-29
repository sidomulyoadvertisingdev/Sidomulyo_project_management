@extends('layouts.app')

@section('content')
<div class="container max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Tambah Produk</h1>

    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Produk --}}
    <form action="{{ route('products.store') }}" method="POST" class="space-y-5">
        @csrf

        {{-- Nama Produk --}}
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                required
            >
        </div>

        {{-- Jenis Produk (ENUM: M1 / M2) --}}
        <div>
            <label for="type" class="block text-sm font-semibold text-gray-700 mb-1">Jenis Produk</label>
            <select
                id="type"
                name="type"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                required
            >
                <option value="">-- Pilih Jenis --</option>
                <option value="M1" {{ old('type') === 'M1' ? 'selected' : '' }}>M1 - Tipe Pertama</option>
                <option value="M2" {{ old('type') === 'M2' ? 'selected' : '' }}>M2 - Tipe Kedua</option>
            </select>
            <small class="text-gray-500 text-xs">Pilih salah satu: M1 atau M2</small>
        </div>

        {{-- Stok Produk --}}
        <div>
            <label for="stock" class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Stok</label>
            <input
                id="stock"
                type="number"
                name="stock"
                value="{{ old('stock') }}"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                min="0"
                required
            >
        </div>

        {{-- Harga Satuan --}}
        <div>
            <label for="unit_price" class="block text-sm font-semibold text-gray-700 mb-1">Harga Satuan</label>
            <input
                id="unit_price"
                type="number"
                name="unit_price"
                value="{{ old('unit_price') }}"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                step="0.01"
                min="0"
                required
            >
        </div>

        {{-- Deskripsi Produk --}}
        <div>
            <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
            <textarea
                id="description"
                name="description"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                rows="3"
            >{{ old('description') }}</textarea>
        </div>

        {{-- Tombol Simpan --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded transition"
            >
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
