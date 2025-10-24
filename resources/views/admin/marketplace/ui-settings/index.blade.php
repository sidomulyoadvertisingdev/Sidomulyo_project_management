@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow max-w-5xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6 flex items-center gap-2">
        ⚙️ Pengaturan Footer Marketplace
    </h1>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg dark:bg-green-800 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    {{-- ✅ Form Update UI Settings --}}
    <form action="{{ route('admin.marketplace.ui-settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- 🔹 Logo Footer --}}
        <div>
            <h2 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Logo Footer</h2>
            <input type="file" name="footer_logo" class="block w-full border border-gray-300 rounded p-2 dark:bg-gray-900 dark:border-gray-700">
            @if(!empty($settings['footer_logo']))
                <img src="{{ asset($settings['footer_logo']) }}" alt="Logo Footer" class="mt-3 w-32 rounded shadow">
            @endif
        </div>

        {{-- 🔹 QR Playstore --}}
        <div>
            <h2 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">QR Code Aplikasi</h2>
            <input type="file" name="footer_qr" class="block w-full border border-gray-300 rounded p-2 dark:bg-gray-900 dark:border-gray-700">
            @if(!empty($settings['footer_qr']))
                <img src="{{ asset($settings['footer_qr']) }}" alt="QR Code" class="mt-3 w-32 rounded shadow">
            @endif
        </div>

        {{-- 🔹 Kolom Footer --}}
        @foreach (['footer_column_1', 'footer_column_2', 'footer_column_3'] as $col)
        <div>
            <h2 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">
                Kolom {{ ucfirst(str_replace('_', ' ', str_replace('footer_', '', $col))) }}
            </h2>
            <textarea name="{{ $col }}" rows="5"
                class="w-full border border-gray-300 rounded-lg p-3 dark:bg-gray-900 dark:border-gray-700 text-sm"
                placeholder='Masukkan JSON data, contoh: {"title": "Bantuan", "items": [{"title": "Tentang", "link": "/tentang"}]}'>{{ json_encode($settings[$col] ?? [], JSON_PRETTY_PRINT) }}</textarea>
            <p class="text-xs text-gray-500 mt-1">Gunakan format JSON seperti contoh di atas.</p>
        </div>
        @endforeach

        {{-- 🔹 Sosial Media --}}
        <div>
            <h2 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Sosial Media</h2>
            @php $socials = $settings['footer_socials'] ?? [] @endphp
            @foreach (['facebook', 'instagram', 'tiktok', 'linkedin'] as $platform)
                <div class="mb-2">
                    <label class="block text-sm mb-1 capitalize text-gray-700 dark:text-gray-300">
                        {{ ucfirst($platform) }}
                    </label>
                    <input type="text" name="footer_socials[{{ $platform }}]" value="{{ $socials[$platform] ?? '' }}"
                        placeholder="https://{{ $platform }}.com/..."
                        class="w-full border border-gray-300 rounded p-2 dark:bg-gray-900 dark:border-gray-700 text-sm">
                </div>
            @endforeach
        </div>

        {{-- 🔹 Partner Logo --}}
        <div>
            <h2 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Partner / Client</h2>
            <input type="file" name="footer_partners[]" multiple
                class="block w-full border border-gray-300 rounded p-2 dark:bg-gray-900 dark:border-gray-700">
            
            <div class="flex flex-wrap gap-3 mt-3">
                @if(!empty($settings['footer_partners']))
                    @foreach($settings['footer_partners'] as $partner)
                        <img src="{{ asset($partner['image']) }}" alt="Partner" class="w-20 h-20 object-contain border rounded shadow">
                    @endforeach
                @endif
            </div>
        </div>

        {{-- 🔘 Tombol Submit --}}
        <div class="flex justify-end pt-4">
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
