@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">📦 Produk Marketplace</h1>

        <div class="flex flex-wrap items-center gap-3">
            {{-- 🆕 Tombol Upload CSV --}}
            <form action="{{ route('admin.marketplace.product-marketplace.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                @csrf
                <input type="file" name="file" accept=".csv" required
                       class="text-sm border border-gray-300 rounded px-2 py-1 bg-white dark:bg-gray-700 dark:text-gray-100 focus:ring focus:ring-green-200">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition text-sm">
                    📥 Import CSV
                </button>
            </form>

            {{-- Tombol Tambah Produk --}}
            <a href="{{ route('admin.marketplace.product-marketplace.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition">
                + Tambah Produk
            </a>
        </div>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-500 text-white rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if($errors->any())
        <div class="mb-4 p-3 bg-red-500 text-white rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($products->count())
        {{-- Table --}}
        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">#</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Gambar</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Produk</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Kategori</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Harga</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Stok</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Status</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Spesifikasi</th>
                        <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($products as $p)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            {{-- Nomor urut --}}
                            <td class="px-4 py-2 text-gray-700 dark:text-gray-300">
                                {{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                            </td>

                            {{-- Gambar --}}
                            <td class="px-4 py-2">
                                @php
                                    $imagePath = $p->image && file_exists(public_path($p->image))
                                        ? asset($p->image)
                                        : asset('no-image.png');
                                @endphp
                                <img src="{{ $imagePath }}"
                                     alt="{{ $p->name }}"
                                     class="w-16 h-16 object-cover rounded border border-gray-200 dark:border-gray-600">
                            </td>

                            {{-- Nama --}}
                            <td class="px-4 py-2 text-gray-800 dark:text-gray-200 font-medium">
                                {{ $p->name }}
                            </td>

                            {{-- Kategori --}}
                            <td class="px-4 py-2 text-gray-700 dark:text-gray-300">
                                {{ $p->category->name ?? '-' }}
                            </td>

                            {{-- Harga --}}
                            <td class="px-4 py-2 text-gray-800 dark:text-gray-200">
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </td>

                            {{-- Stok --}}
                            <td class="px-4 py-2 text-gray-800 dark:text-gray-200">
                                {{ $p->stock }}
                            </td>

                            {{-- Aktif --}}
                            <td class="px-4 py-2">
                                @if($p->active)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-semibold">Aktif</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs font-semibold">Nonaktif</span>
                                @endif
                            </td>

                            {{-- Spesifikasi --}}
                            <td class="px-4 py-2 text-gray-600 dark:text-gray-300 text-sm max-w-[200px] truncate">
                                {{ $p->specifications ? Str::limit($p->specifications, 50) : '-' }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-4 py-2 flex gap-2">
                                <a href="{{ route('admin.marketplace.product-marketplace.show', $p->id) }}"
                                   class="text-blue-600 hover:underline">Detail</a>

                                <a href="{{ route('admin.marketplace.product-marketplace.edit', $p->id) }}"
                                   class="text-yellow-600 hover:underline">Edit</a>

                                <form action="{{ route('admin.marketplace.product-marketplace.destroy', $p->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @else
        {{-- Jika kosong --}}
        <div class="text-gray-500 text-center py-6 dark:text-gray-400">
            Belum ada produk marketplace.
        </div>
    @endif
</div>
@endsection
