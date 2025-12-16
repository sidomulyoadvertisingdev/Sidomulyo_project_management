@extends('layouts.absensi')

@section('title', 'Data Karyawan')
@section('header', '👥 Data Karyawan')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            👥 Data Karyawan
        </h2>

        <a href="{{ route('admin.employees.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
           ➕ Tambah
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                <tr>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">NIK</th>
                    <th class="p-3 text-left">Jabatan</th>
                    <th class="p-3 text-left">Departemen</th>
                    <th class="p-3 text-center">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($employees as $e)
                <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">

                    <td class="p-3">{{ $e->name }}</td>
                    <td class="p-3">{{ $e->nik }}</td>
                    <td class="p-3">{{ $e->position ?? '-' }}</td>
                    <td class="p-3">{{ $e->department ?? '-' }}</td>

                    <td class="p-3 text-center">
                        <span class="px-2 py-1 rounded text-white 
                              {{ $e->status == 'active' ? 'bg-green-600' : 'bg-gray-500' }}">
                            {{ $e->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>

                    <td class="p-3 text-center space-x-2">

                        {{-- EDIT --}}
                        <a href="{{ route('admin.employees.edit', $e->id) }}"
                           class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs">
                            ✏️ Edit
                        </a>

                        {{-- UBAH STATUS --}}
                        <form action="{{ route('admin.employees.toggleStatus', $e->id) }}"
                              method="POST" class="inline-block">
                            @csrf
                            @method('PUT')

                            <button
                                class="px-3 py-1 
                                       {{ $e->status == 'active' ? 'bg-gray-600 hover:bg-gray-700' : 'bg-green-600 hover:bg-green-700' }}
                                       text-white rounded text-xs">
                                {{ $e->status == 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        {{-- HAPUS --}}
                        <form action="{{ route('admin.employees.destroy', $e->id) }}"
                              method="POST" class="inline-block"
                              onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs">
                                🗑 Hapus
                            </button>
                        </form>

                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-3 text-center text-gray-500 dark:text-gray-300">
                        Tidak ada data karyawan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $employees->links() }}</div>

</div>
@endsection
