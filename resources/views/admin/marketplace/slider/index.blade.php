@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
            🖼️ Slider Banner
        </h1>
        <a href="{{ route('admin.marketplace.slider.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
           ➕ Tambah Slider
        </a>
    </div>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg dark:bg-green-800 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    {{-- ✅ Tabel data slider --}}
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="px-4 py-2 w-10">#</th>
                    <th class="px-4 py-2 w-36 text-center">Gambar</th>
                    <th class="px-4 py-2">Judul</th>
                    <th class="px-4 py-2">Link</th>
                    <th class="px-4 py-2 text-center">Status</th>
                    <th class="px-4 py-2 text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($sliders as $s)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        {{-- Nomor urut --}}
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-200">{{ $loop->iteration }}</td>

                        {{-- 🖼️ Gambar Slider --}}
                        <td class="px-4 py-2 text-center">
                            <div class="w-32 h-16 bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded overflow-hidden mx-auto">
                                <img 
                                    src="{{ $s->image ? asset('storage/sliders/' . $s->image) : asset('images/default-slider.jpg') }}"
                                    alt="Slider Image"
                                    class="w-full h-full object-cover"
                                    onerror="this.onerror=null;this.src='{{ asset('images/default-slider.jpg') }}';"
                                >
                            </div>
                        </td>

                        {{-- 🏷️ Judul --}}
                        <td class="px-4 py-2 font-medium text-gray-800 dark:text-gray-200">
                            {{ $s->title ?? '—' }}
                        </td>

                        {{-- 🔗 Link --}}
                        <td class="px-4 py-2 text-blue-600 dark:text-blue-400 break-all">
                            @if($s->link)
                                <a href="{{ $s->link }}" target="_blank" class="hover:underline">{{ $s->link }}</a>
                            @else
                                <span class="text-gray-400 dark:text-gray-500">—</span>
                            @endif
                        </td>

                        {{-- 🟢 Status --}}
                        <td class="px-4 py-2 text-center">
                            @if($s->active)
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-gray-200 text-gray-600 rounded-full">Nonaktif</span>
                            @endif
                        </td>

                        {{-- ⚙️ Aksi --}}
                        <td class="px-4 py-2 text-center space-x-2">
                            <a href="{{ route('admin.marketplace.slider.edit', $s->id) }}" 
                               class="inline-flex items-center px-2 py-1 text-xs font-medium text-white bg-yellow-500 hover:bg-yellow-600 rounded transition">
                               ✏️ Edit
                            </a>
                            <form action="{{ route('admin.marketplace.slider.destroy', $s->id) }}" 
                                  method="POST" 
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus slider ini?')">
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
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                            Belum ada slider banner.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 🔄 Pagination --}}
    @if($sliders instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="mt-4">
            {{ $sliders->links() }}
        </div>
    @endif
</div>
@endsection
