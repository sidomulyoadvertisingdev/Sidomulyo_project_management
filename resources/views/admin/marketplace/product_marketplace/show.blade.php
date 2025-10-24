@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            🛍️ Detail Produk: {{ $product->name }}
        </h1>
        <a href="{{ route('admin.marketplace.product-marketplace.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded transition">
            ← Kembali
        </a>
    </div>

    {{-- Konten --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Gambar --}}
        <div>
            {{-- Gambar Utama --}}
            <img
                src="{{ $product->image_url ?? asset('no-image.png') }}"
                alt="{{ $product->name }}"
                class="w-full rounded-lg border border-gray-200 dark:border-gray-700 mb-4"
            />

            {{-- Galeri Tambahan --}}
            @if($product->images && $product->images->count() > 0)
                <div class="flex flex-wrap gap-2">
                    @foreach($product->images as $img)
                        <img
                            src="{{ asset($img->image) }}"
                            alt="Gallery"
                            class="w-16 h-16 object-cover rounded border border-gray-200 dark:border-gray-700"
                            onerror="this.src='{{ asset('no-image.png') }}';"
                        />
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">
                    Tidak ada foto tambahan.
                </p>
            @endif
        </div>

        {{-- Kolom Tengah: Informasi Utama --}}
        <div class="space-y-4">
            <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                {{ $product->name }}
            </h2>

            <p class="text-3xl font-bold text-green-600 dark:text-green-400">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                <strong>Kategori:</strong> {{ $product->category->name ?? '-' }}
            </p>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                <strong>Stok:</strong>
                <span class="{{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $product->stock > 0 ? $product->stock . ' tersedia' : 'Stok habis' }}
                </span>
            </p>

            <p class="text-sm text-gray-600 dark:text-gray-400">
                <strong>Status:</strong>
                @if($product->active)
                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-semibold">
                        Aktif
                    </span>
                @else
                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs font-semibold">
                        Nonaktif
                    </span>
                @endif
            </p>

            {{-- VARIAN PRODUK --}}
            @if($product->variants && $product->variants->count() > 0)
                <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">
                        🧩 Varian Produk
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border border-gray-200 dark:border-gray-700 rounded">
                            <thead class="bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-300">
                                <tr>
                                    <th class="px-3 py-2 text-left">Nama Varian</th>
                                    <th class="px-3 py-2 text-left">Harga</th>
                                    <th class="px-3 py-2 text-left">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->variants as $variant)
                                    <tr class="border-t border-gray-200 dark:border-gray-700">
                                        <td class="px-3 py-2 text-gray-800 dark:text-gray-200">
                                            {{ $variant->name }}
                                        </td>
                                        <td class="px-3 py-2 text-gray-800 dark:text-gray-200">
                                            Rp {{ number_format($variant->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-3 py-2 text-gray-800 dark:text-gray-200">
                                            {{ $variant->stock }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="border-t border-gray-200 dark:border-gray-700 my-3"></div>

            {{-- Deskripsi --}}
            <div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">
                    📄 Deskripsi
                </h3>
                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">
                    {{ $product->description ?? 'Tidak ada deskripsi produk.' }}
                </p>
            </div>
        </div>

        {{-- Kolom Kanan: Spesifikasi --}}
        <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">
                ⚙️ Spesifikasi Produk
            </h3>

            @if(is_array($product->specifications) && count($product->specifications) > 0)
                <ul class="space-y-2 text-gray-700 dark:text-gray-300">
                    @foreach($product->specifications as $key => $value)
                        <li>
                            <strong class="capitalize">{{ $key }}:</strong>
                            <span>{{ $value }}</span>
                        </li>
                    @endforeach
                </ul>
            @elseif(is_string($product->specifications))
                <p class="text-gray-700 dark:text-gray-300">
                    {!! nl2br(e($product->specifications)) !!}
                </p>
            @else
                <p class="text-gray-500 dark:text-gray-400">
                    Tidak ada spesifikasi yang ditambahkan.
                </p>
            @endif
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="mt-8 flex gap-4">
        <a href="{{ route('admin.marketplace.product-marketplace.edit', $product->id) }}"
           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded transition">
            ✏️ Edit Produk
        </a>

        <form action="{{ route('admin.marketplace.product-marketplace.destroy', $product->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus produk ini beserta semua fotonya?')">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition">
                🗑️ Hapus Produk
            </button>
        </form>
    </div>
</div>
@endsection
