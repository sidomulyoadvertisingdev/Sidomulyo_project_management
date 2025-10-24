@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            🪄 Kategori Produk
        </h1>
        <a href="{{ route('admin.marketplace.category.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
           ➕ Tambah Kategori
        </a>
    </div>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg dark:bg-green-800 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    {{-- ✅ Tabel kategori --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-2 w-10">#</th>
                    <th class="px-4 py-2 w-20 text-center">Ikon</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Slug</th>
                    <th class="px-4 py-2 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($categories as $c)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-200">{{ $loop->iteration }}</td>

                        {{-- 🖼️ Kolom Ikon --}}
                        <td class="px-4 py-2 text-center">
                            <div class="w-10 h-10 mx-auto bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded flex items-center justify-center overflow-hidden">
                                <img
                                    src="{{ $c->icon_url }}"
                                    alt="ikon"
                                    class="w-8 h-8 object-contain"
                                    onerror="this.onerror=null;this.src='{{ asset('images/default-category.png') }}';"
                                >
                            </div>
                        </td>

                        {{-- 🏷️ Nama & Slug --}}
                        <td class="px-4 py-2 font-medium text-gray-800 dark:text-gray-200">{{ $c->name }}</td>
                        <td class="px-4 py-2 text-gray-600 dark:text-gray-300">{{ $c->slug }}</td>

                        {{-- ⚙️ Aksi --}}
                        <td class="px-4 py-2 text-center space-x-2">
                            <a href="{{ route('admin.marketplace.category.edit', $c->id) }}" 
                               class="inline-flex items-center px-2 py-1 text-xs font-medium text-white bg-yellow-500 hover:bg-yellow-600 rounded transition">
                               ✏️ Edit
                            </a>
                            <form action="{{ route('admin.marketplace.category.destroy', $c->id) }}" 
                                  method="POST" 
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded transition">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 🔄 Pagination --}}
    @if($categories instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
