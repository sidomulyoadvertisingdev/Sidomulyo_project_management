@extends('layouts.app')

@section('content')
<div class="container max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Edit Produk</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-600">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                   class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-600">Jenis</label>
            <select name="type" class="w-full border rounded px-3 py-2" required>
                <option value="M1" {{ old('type', $product->type) == 'M1' ? 'selected' : '' }}>M1</option>
                <option value="M2" {{ old('type', $product->type) == 'M2' ? 'selected' : '' }}>M2</option>
                <option value="PCS" {{ old('type', $product->type) == 'PCS' ? 'selected' : '' }}>PCS</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-600">Jumlah Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                   class="w-full border rounded px-3 py-2" min="0" required>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-600">Harga Satuan</label>
            <input type="number" name="unit_price" value="{{ old('unit_price', $product->unit_price) }}"
                   class="w-full border rounded px-3 py-2" min="0" required>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-600">Deskripsi</label>
            <textarea name="description"
                      class="w-full border rounded px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded">Update</button>
        </div>
    </form>
</div>
@endsection
