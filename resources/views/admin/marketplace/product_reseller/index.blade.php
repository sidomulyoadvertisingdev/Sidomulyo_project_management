@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            🏷️ Produk Reseller
        </h1>
        <a href="{{ route('admin.marketplace.product-reseller.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
           ➕ Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg dark:bg-green-800 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Kategori</th>
                    <th class="px-4 py-2">Harga Reseller</th>
                    <th class="px-4 py-2">Stock</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($products as $p)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <td class="px-4 py-2 text-gray-800 dark:text-gray-200">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2 text-gray-800 dark:text-gray-200 font-medium">{{ $p->name }}</td>
                    <td class="px-4 py-2 text-gray-600 dark:text-gray-300">{{ $p->category->name ?? '-' }}</td>
                    <td class="px-4 py-2 text-gray-800 dark:text-gray-200">
                        Rp {{ number_format($p->price_reseller,0,',','.') }}
                    </td>
                    <td class="px-4 py-2 text-gray-800 dark:text-gray-200">{{ $p->stock }}</td>
                    <td class="px-4 py-2">
                        @if($p->active)
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100">Aktif</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-center space-x-2">
                        <a href="{{ route('admin.marketplace.product-reseller.edit',$p->id) }}" 
                           class="inline-flex items-center px-2 py-1 text-xs font-medium text-white bg-yellow-500 hover:bg-yellow-600 rounded transition">
                           ✏️ Edit
                        </a>
                        <form action="{{ route('admin.marketplace.product-reseller.destroy',$p->id) }}" 
                              method="POST" 
                              class="inline-block"
                              onsubmit="return confirm('Yakin hapus produk ini?')">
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
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                        Belum ada produk reseller.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
