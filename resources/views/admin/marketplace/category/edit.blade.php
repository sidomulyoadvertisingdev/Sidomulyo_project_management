@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        ✏️ Edit Kategori
    </h1>

    <form action="{{ route('admin.marketplace.category.update', $category->id) }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Nama Kategori --}}
        <div>
            <label for="name" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama Kategori
            </label>
            <input type="text" 
                   name="name" 
                   id="name"
                   value="{{ old('name', $category->name) }}" 
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
            @error('name')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Ikon Kategori --}}
        <div>
            <label for="icon" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                Ikon Kategori
            </label>

            {{-- Preview Ikon Lama --}}
            @if($category->icon)
                <div class="mb-3 flex items-center gap-3">
                    <img src="{{ asset('storage/icons/' . $category->icon) }}" 
                         alt="ikon lama" 
                         class="w-14 h-14 object-contain border rounded bg-gray-50 dark:bg-gray-900">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Ikon saat ini</span>
                </div>
            @endif

            {{-- Input Upload Baru --}}
            <input type="file" 
                   name="icon" 
                   id="icon" 
                   accept="image/*"
                   onchange="previewIcon(event)"
                   class="block w-full text-sm text-gray-700 dark:text-gray-300 file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0 file:text-sm file:font-semibold
                          file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100
                          dark:file:bg-gray-700 dark:file:text-gray-100 dark:hover:file:bg-gray-600">

            @error('icon')
                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
            @enderror

            {{-- Preview Gambar Baru --}}
            <div id="preview-container" class="mt-3 hidden">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Preview ikon baru:</p>
                <img id="preview-image" 
                     src="#" 
                     alt="Preview Ikon" 
                     class="w-14 h-14 object-contain border rounded bg-gray-50 dark:bg-gray-900">
            </div>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.marketplace.category.index') }}" 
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

{{-- Script Preview Gambar --}}
<script>
    function previewIcon(event) {
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');

        const file = event.target.files[0];
        if (!file) {
            previewContainer.classList.add('hidden');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewContainer.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection
