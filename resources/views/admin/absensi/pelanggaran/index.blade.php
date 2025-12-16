@extends('layouts.absensi')

@section('title', 'Daftar Pelanggaran')
@section('header', 'Pelanggaran Karyawan')

@section('content')
<div class="max-w-7xl mx-auto">
    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Daftar Pelanggaran</h2>
        <a href="{{ route('admin.absensi.pelanggaran.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">
            <span class="material-icons mr-2">add</span> Tambah Pelanggaran
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">#</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Karyawan</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Tipe</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Level</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Tanggal</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-600">Catatan</th>
                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-gray-800">
                @forelse($violations as $v)
                    <tr>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $violations->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $v->user->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $v->type }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $v->level }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ optional($v->date)->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ Str::limit($v->notes ?? '-', 80) }}</td>
                        <td class="px-4 py-3 text-sm text-right">
                            <a href="#" class="inline-block px-3 py-1 text-sm bg-gray-200 dark:bg-gray-700 rounded">Edit</a>
                            <form action="{{ route('admin.absensi.pelanggaran.store') }}" method="POST" class="inline-block hidden">
                                @csrf
                                {{-- contoh tombol hapus nanti --}}
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data pelanggaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{-- pagination (controller harus mengirimkan paginator) --}}
            {{ $violations->links() }}
        </div>
    </div>
</div>
@endsection
