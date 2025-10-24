@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        {{ isset($template) ? '✏️ Edit Template' : '➕ Tambah Template' }}
    </h1>

    <form 
        action="{{ isset($template) ? route('admin.marketplace.template.update', $template->id) : route('admin.marketplace.template.store') }}" 
        method="POST" 
        class="space-y-5"
        onsubmit="return validateMetaJson()">
        @csrf
        @if(isset($template)) @method('PUT') @endif

        {{-- Nama Template --}}
        <div>
            <label for="name" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama Template
            </label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $template->name ?? '') }}" 
                   placeholder="Contoh: Template Undangan Elegan"
                   required
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        {{-- Thumbnail --}}
        <div>
            <label for="thumbnail" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Thumbnail (URL)
            </label>
            <input type="text" 
                   id="thumbnail" 
                   name="thumbnail" 
                   value="{{ old('thumbnail', $template->thumbnail ?? '') }}" 
                   placeholder="https://example.com/image.jpg"
                   class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">

            @if(isset($template) && $template->thumbnail)
                <div class="mt-3">
                    <img src="{{ $template->thumbnail }}" alt="Thumbnail Preview" class="w-full max-h-48 rounded-lg shadow object-cover">
                </div>
            @endif
        </div>

        {{-- Meta --}}
        <div>
            <label for="meta" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Meta (JSON)
            </label>
            <textarea 
                id="meta" 
                name="meta" 
                rows="4"
                placeholder='{"color":"gold","font":"serif"}'
                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('meta', isset($template) ? json_encode($template->meta, JSON_PRETTY_PRINT) : '{}') }}</textarea>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Gunakan format JSON valid, contoh: <code>{"color":"gold","font":"serif"}</code>
            </p>
        </div>

        {{-- Aktif --}}
        <div class="flex items-center space-x-2">
            <input type="checkbox" 
                   name="active" 
                   id="active"
                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                   @checked(old('active', isset($template) && $template->active))>
            <label for="active" class="text-sm text-gray-700 dark:text-gray-300">Aktifkan Template</label>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('admin.marketplace.template.index') }}" 
               class="px-4 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                Batal
            </a>
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                {{ isset($template) ? '💾 Update' : '💾 Simpan' }}
            </button>
        </div>
    </form>
</div>

<script>
function validateMetaJson() {
    const textarea = document.getElementById('meta');
    try {
        JSON.parse(textarea.value);
        return true;
    } catch (e) {
        alert('❌ Format Meta JSON tidak valid. Periksa kembali penulisannya.');
        textarea.focus();
        return false;
    }
}
</script>
@endsection
