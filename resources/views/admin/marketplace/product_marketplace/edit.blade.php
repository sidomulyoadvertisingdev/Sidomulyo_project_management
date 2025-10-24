@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        ✏️ Edit Produk Marketplace
    </h1>

    {{-- 🚨 Error Validasi --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🧾 Form Update Produk --}}
    <form 
        action="{{ route('admin.marketplace.product-marketplace.update', $productMarketplace) }}" 
        method="POST" 
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Produk</label>
            <input 
                type="text" 
                name="name"
                value="{{ old('name', $productMarketplace->name) }}"
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                required
            >
        </div>

        {{-- Kategori --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Kategori</label>
            <select 
                name="category_id"
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                required
            >
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ $c->id == $productMarketplace->category_id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Harga & Stok --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Harga (Rp)</label>
                <input 
                    type="number" 
                    name="price"
                    value="{{ old('price', $productMarketplace->price) }}"
                    class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                    required
                >
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Stok</label>
                <input 
                    type="number" 
                    name="stock"
                    value="{{ old('stock', $productMarketplace->stock) }}"
                    class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
                    required
                >
            </div>
        </div>

        {{-- 🧩 VARIAN PRODUK --}}
        <div class="border-t pt-4 mt-4">
            <label class="block mb-2 text-sm font-semibold text-gray-800 dark:text-gray-100">
                Varian Produk (Opsional)
            </label>

            <div id="variant-container" class="space-y-2">
                @if($productMarketplace->variants && $productMarketplace->variants->count() > 0)
                    @foreach($productMarketplace->variants as $i => $variant)
                        <div class="flex gap-2 items-center">
                            <input type="text" name="variants[{{ $i }}][name]" value="{{ $variant->name }}" placeholder="Nama Varian"
                                class="w-1/3 px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                            <input type="number" name="variants[{{ $i }}][price]" value="{{ $variant->price }}" placeholder="Harga"
                                class="w-1/3 px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                            <input type="number" name="variants[{{ $i }}][stock]" value="{{ $variant->stock }}" placeholder="Stok"
                                class="w-1/3 px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                            <button type="button" onclick="removeVariant(this)" class="text-red-500 text-sm hover:text-red-700">✖</button>
                        </div>
                    @endforeach
                @endif
            </div>

            <button type="button" onclick="addVariant()" 
                class="mt-2 text-sm px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                + Tambah Varian
            </button>
        </div>

        {{-- Gambar Utama --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Gambar Utama</label>
            <input 
                type="file" 
                name="image" 
                accept="image/*"
                onchange="previewImage(event)"
                class="w-full text-sm text-gray-800 dark:text-gray-100"
            >
            <div class="flex gap-4 mt-2">
                @if($productMarketplace->image)
                    <img 
                        src="{{ asset($productMarketplace->image) }}" 
                        class="w-32 h-32 object-cover rounded border"
                        id="currentImage"
                        alt="Current Image"
                    >
                @endif
                <img id="imagePreview" class="w-32 h-32 object-cover rounded border hidden" alt="Preview Gambar Baru">
            </div>
        </div>

        {{-- Galeri Produk --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Galeri Produk (Maks. 5 Gambar)</label>
            <input 
                type="file" 
                name="gallery[]" 
                accept="image/*"
                multiple
                onchange="previewGallery(event)"
                class="w-full text-sm text-gray-800 dark:text-gray-100"
            >

            @if($productMarketplace->images && $productMarketplace->images->count())
                <div class="flex flex-wrap gap-3 mt-3">
                    @foreach($productMarketplace->images as $img)
                        <div class="relative group w-24 h-24 border rounded overflow-hidden">
                            <img src="{{ asset($img->image) }}" alt="Gallery Image" class="w-full h-full object-cover">
                            <form 
                                action="{{ route('admin.marketplace.product-marketplace.image.destroy', [$productMarketplace, $img->id]) }}" 
                                method="POST"
                                onsubmit="return confirm('Hapus gambar ini?')"
                                class="absolute top-0 right-0 bg-red-600 hover:bg-red-700 text-white text-xs rounded-bl p-1 hidden group-hover:block"
                            >
                                @csrf 
                                @method('DELETE')
                                <button type="submit">✕</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 mt-2">Belum ada foto galeri tambahan.</p>
            @endif

            <div id="galleryPreview" class="mt-3 flex flex-wrap gap-2"></div>
        </div>

        {{-- Spesifikasi --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Spesifikasi Produk</label>
            <textarea 
                name="specifications"
                rows="3"
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
            >{{ old('specifications', is_array($productMarketplace->specifications) ? json_encode($productMarketplace->specifications) : $productMarketplace->specifications) }}</textarea>
        </div>

        {{-- Deskripsi --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi Produk</label>
            <textarea 
                name="description" 
                rows="5"
                class="w-full px-3 py-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100"
            >{{ old('description', $productMarketplace->description) }}</textarea>
        </div>

        {{-- Aktif --}}
        <div class="flex items-center space-x-2">
            <input 
                type="checkbox" 
                name="active" 
                value="1"
                id="active"
                class="h-4 w-4 text-green-600 rounded border-gray-300"
                {{ $productMarketplace->active ? 'checked' : '' }}
            >
            <label for="active" class="text-sm text-gray-700 dark:text-gray-300">Aktifkan produk</label>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.marketplace.product-marketplace.index') }}" 
               class="px-4 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>

{{-- Script Preview & Varian --}}
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    const current = document.getElementById('currentImage');
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (current) current.classList.add('hidden');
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

function addVariant() {
    const container = document.getElementById('variant-container');
    const index = container.children.length;
    const div = document.createElement('div');
    div.classList.add('flex', 'gap-2', 'items-center');
    div.innerHTML = `
        <input type="text" name="variants[${index}][name]" placeholder="Nama Varian"
            class="w-1/3 px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
        <input type="number" name="variants[${index}][price]" placeholder="Harga"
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
