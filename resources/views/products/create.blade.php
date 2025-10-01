@extends('layouts.app')

@section('content')
<div class="container max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Tambah Produk</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Nama Produk -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <!-- Jenis Produk -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Jenis Produk</label>
            <select name="type" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="M1" {{ old('type') == 'M1' ? 'selected' : '' }}>M1</option>
                <option value="M2" {{ old('type') == 'M2' ? 'selected' : '' }}>M2</option>
            </select>
        </div>

        <!-- Jumlah Stok -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Jumlah Stok</label>
            <input type="number" name="stock" value="{{ old('stock') }}"
                   class="w-full border rounded px-3 py-2" min="0" required>
        </div>

        <!-- Harga Satuan -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Harga Satuan</label>
            <input type="number" name="unit_price" value="{{ old('unit_price') }}"
                   class="w-full border rounded px-3 py-2" step="0.01" required>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Deskripsi</label>
            <textarea name="description"
                      class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection
