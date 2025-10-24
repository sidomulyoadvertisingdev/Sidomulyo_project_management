@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        ➕ Tambah Produk Marketplace
    </h1>

    <form action="{{ route('admin.marketplace.product-marketplace.store') }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf

        {{-- Nama Produk --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                required>
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Kategori</label>
            <select name="category_id"
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Harga & Stok --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}"
                    class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                    required>
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Stok</label>
                <input type="number" name="stock" value="{{ old('stock') }}"
                    class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                    required>
            </div>
        </div>

        {{-- 🧩 VARIAN PRODUK --}}
        <div class="border-t pt-4 mt-4">
            <label class="block mb-2 text-sm font-semibold text-gray-800 dark:text-gray-100">
                Varian Produk (Opsional)
            </label>
            <div id="variant-container" class="space-y-2"></div>
            <button type="button" 
                    onclick="addVariant()"
                    class="mt-2 text-sm px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                + Tambah Varian
            </button>
        </div>

        {{-- Gambar Utama --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Gambar Utama Produk</label>
            <input type="file" name="image" accept="image/*"
                   onchange="previewImage(event, 'mainImagePreview')"
                   class="w-full text-sm text-gray-800 dark:text-gray-100">
            <img id="mainImagePreview"
                 class="mt-2 w-32 h-32 object-cover rounded border hidden"
                 alt="Preview Gambar Utama">
        </div>

        {{-- Gambar Galeri (maks 5) --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Galeri Produk (Maks. 5 Gambar)
            </label>
            <input type="file" name="gallery[]" accept="image/*" multiple
                   onchange="previewGallery(event)"
                   class="w-full text-sm text-gray-800 dark:text-gray-100">
            <div id="galleryPreview" class="mt-2 flex flex-wrap gap-2"></div>
        </div>

        {{-- Spesifikasi Produk --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Spesifikasi Produk
            </label>
            <textarea name="specifications" rows="3" placeholder="Contoh: Bahan flexy China, ukuran 280cm, tahan air..."
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">{{ old('specifications') }}</textarea>
        </div>

        {{-- Deskripsi Produk --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Deskripsi Produk
            </label>
            <textarea name="description" rows="5" placeholder="Tulis deskripsi produk..."
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">{{ old('description') }}</textarea>
        </div>

        {{-- Status Aktif --}}
        <div class="flex items-center space-x-2">
            <input type="checkbox" name="active" value="1" id="active"
                class="h-4 w-4 text-green-600 rounded border-gray-300"
                {{ old('active') ? 'checked' : '' }}>
            <label for="active" class="text-sm text-gray-700 dark:text-gray-300">Aktifkan produk</label>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.marketplace.product-marketplace.index') }}"
                class="px-4 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                Batal
            </a>
            <button type="submit"
                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded transition">
                💾 Simpan Produk
            </button>
        </div>
    </form>
</div>

{{-- 🧠 SCRIPT --}}
<script>
function previewImage(event, previewId) {
    const file = event.target.files[0];
    const preview = document.getElementById(previewId);
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

function previewGallery(event) {
    const files = event.target.files;
    const previewContainer = document.getElementById('galleryPreview');
    previewContainer.innerHTML = '';

    if (files.length > 5) {
        alert("⚠️ Maksimal hanya 5 gambar galeri!");
        event.target.value = '';
        return;
    }

    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.classList.add('w-24', 'h-24', 'object-cover', 'rounded', 'border');
            previewContainer.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}

/* 🧩 VARIAN PRODUK */
function addVariant() {
    const container = document.getElementById('variant-container');
    const index = container.children.length;
    const div = document.createElement('div');
    div.classList.add('flex', 'gap-2', 'items-center');
    div.innerHTML = `
        <input type="text" name="variants[${index}][name]" placeholder="Nama Varian (cth: Warna Merah)"
            class="w-1/3 px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
        <input type="number" name="variants[${index}][price]" placeholder="Harga (opsional)"
            class="w-1/3 px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
        <input type="number" name="variants[${index}][stock]" placeholder="Stok"
            class="w-1/3 px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
        <button type="button" onclick="removeVariant(this)" 
            class="text-red-500 text-sm hover:text-red-700">✖</button>
    `;
    container.appendChild(div);
}

function removeVariant(btn) {
    btn.parentElement.remove();
}
</script>
@endsection
