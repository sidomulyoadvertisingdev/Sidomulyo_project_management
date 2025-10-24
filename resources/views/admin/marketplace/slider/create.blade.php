@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        ➕ Tambah Slider
    </h1>

    <form action="{{ route('admin.marketplace.slider.store') }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="space-y-5">
        @csrf

        {{-- Judul --}}
        <div>
            <label for="title" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Judul Slider
            </label>
            <input type="text" 
                   name="title" 
                   id="title" 
                   value="{{ old('title') }}" 
                   placeholder="Contoh: Promo Spesial Akhir Tahun"
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg 
                          bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 
                          focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Upload Gambar --}}
        <div>
            <label for="image" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Gambar Slider <span class="text-red-500">*</span>
            </label>

            {{-- Input File --}}
            <input type="file" 
                   name="image" 
                   id="image" 
                   accept="image/*"
                   required
                   class="w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 
                          file:rounded-lg file:border-0 file:text-sm file:font-semibold 
                          file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" 
                   onchange="previewImage(event)">

            {{-- Preview --}}
            <div id="preview" class="mt-4 hidden">
                <p class="text-xs text-gray-500 mb-1">Preview gambar:</p>
                <img id="preview-img" 
                     src="#" 
                     alt="Preview Gambar" 
                     class="w-full max-h-48 object-cover rounded-lg border dark:border-gray-700">
            </div>
        </div>

        {{-- Link --}}
        <div>
            <label for="link" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Link (opsional)
            </label>
            <input type="url" 
                   name="link" 
                   id="link" 
                   value="{{ old('link') }}" 
                   placeholder="https://example.com/promo"
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg 
                          bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 
                          focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Status --}}
        <div>
            <label class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Status Tampilkan
            </label>
            <select name="active" 
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg 
                           bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 
                           focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="1" selected>Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.marketplace.slider.index') }}" 
               class="px-4 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded 
                      hover:bg-gray-400 dark:hover:bg-gray-600 transition">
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
    function previewImage(event) {
        const input = event.target;
        const previewContainer = document.getElementById("preview");
        const previewImage = document.getElementById("preview-img");

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewContainer.classList.remove("hidden");
                previewImage.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
