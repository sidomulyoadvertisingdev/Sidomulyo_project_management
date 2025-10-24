@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        ✏️ Edit Produk Reseller
    </h1>

    <form action="{{ route('admin.marketplace.product-reseller.update', $productReseller->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama Produk
            </label>
            <input type="text" 
                   name="name" 
                   value="{{ old('name', $productReseller->name) }}" 
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Kategori
            </label>
            <select name="category_id" 
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected($c->id == $productReseller->category_id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Harga Reseller --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Harga Reseller
            </label>
            <input type="number" 
                   name="price_reseller" 
                   value="{{ old('price_reseller', $productReseller->price_reseller) }}" 
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        {{-- Stock --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Stok
            </label>
            <input type="number" 
                   name="stock" 
                   value="{{ old('stock', $productReseller->stock) }}" 
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Deskripsi
            </label>
            <textarea name="description" 
                      rows="4"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $productReseller->description) }}</textarea>
        </div>

        {{-- Gambar --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Gambar (URL)
            </label>
            <input type="text" 
                   name="image" 
                   value="{{ old('image', $productReseller->image) }}" 
                   placeholder="https://example.com/image.jpg"
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Status Aktif --}}
        <div class="flex items-center space-x-2">
            <input type="checkbox" 
                   name="active" 
                   id="active"
                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                   @checked($productReseller->active)>
            <label for="active" class="text-sm text-gray-700 dark:text-gray-300">
                Aktifkan produk
            </label>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.marketplace.product-reseller.index') }}" 
               class="px-4 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                Batal
            </a>
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                💾 Update
            </button>
        </div>
    </form>
</div>
@endsection
