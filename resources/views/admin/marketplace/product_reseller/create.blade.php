@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        ➕ Tambah Produk Reseller
    </h1>

    {{-- ✅ Tambahkan enctype untuk upload file --}}
    <form action="{{ route('admin.marketplace.product-reseller.store') }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="space-y-5">
        @csrf

        {{-- Nama Produk --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama Produk
            </label>
            <input type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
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
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>
                        {{ $c->name }}
                    </option>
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
                   value="{{ old('price_reseller') }}" 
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
                   value="{{ old('stock') }}" 
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Deskripsi
            </label>
            <textarea name="description" 
                      rows="4" 
                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
        </div>

        {{-- Gambar (Upload File) --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Gambar Produk
            </label>
            <input type="file" 
                   name="image" 
                   accept="image/*"
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">

            {{-- Preview otomatis jika ada file yang dipilih --}}
            <div class="mt-2">
                <img id="preview-image" src="#" alt="" class="hidden w-32 h-32 object-cover rounded border border-gray-300">
            </div>
        </div>

        {{-- Status Aktif --}}
        <div class="flex items-center space-x-2">
            <input type="checkbox" 
                   name="active" 
                   id="active" 
                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                   {{ old('active', true) ? 'checked' : '' }}>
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
                💾 Simpan
            </button>
        </div>
    </form>
</div>

{{-- ✅ Script Preview Gambar --}}
<script>
    const imageInput = document.querySelector('input[name="image"]');
    const preview = document.getElementById('preview-image');

    imageInput?.addEventListener('change', e => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = ev => {
                preview.src = ev.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('hidden');
        }
    });
</script>
@endsection
