@extends('layouts.absensi')

@section('title', 'Pelanggaran Karyawan')
@section('header', '⚠️ Pelanggaran Karyawan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Data Pelanggaran</h1>

        <a href="{{ route('admin.violations.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow text-center">
            ➕ Tambah Pelanggaran
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-100 p-3 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABEL RESPONSIVE --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">

        {{-- DESKTOP VIEW --}}
        <div class="hidden md:block">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Karyawan</th>
                        <th class="px-4 py-2 text-left">Jenis Pelanggaran</th>
                        <th class="px-4 py-2 text-left">Level</th>
                        <th class="px-4 py-2 text-left">Bukti</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($violations as $v)
                        <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2">
                                {{ $v->occurred_at ? $v->occurred_at->format('d M Y') : '-' }}
                            </td>

                            <td class="px-4 py-2">
                                <strong>{{ $v->employee->name }}</strong><br>
                                <span class="text-gray-500 text-xs">{{ $v->employee->email }}</span>
                            </td>

                            <td class="px-4 py-2">{{ $v->type }}</td>

                            <td class="px-4 py-2">
                                @if ($v->level == 'ringan')
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Ringan</span>
                                @elseif ($v->level == 'sedang')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">Sedang</span>
                                @else
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">Berat</span>
                                @endif
                            </td>

                            <td class="px-4 py-2">
                                @if ($v->evidence_url)
                                    <a href="{{ asset('storage/'.$v->evidence_url) }}"
                                       class="text-blue-600 hover:underline"
                                       target="_blank">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-2 text-center flex items-center justify-center gap-2">

                                {{-- Lihat --}}
                                <a href="{{ route('admin.violations.show', $v->id) }}"
                                   class="px-3 py-1 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded hover:bg-gray-300">
                                    👁️
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('admin.violations.edit', $v->id) }}"
                                   class="px-3 py-1 bg-yellow-200 text-yellow-900 rounded hover:bg-yellow-300">
                                    ✏️
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.violations.destroy', $v->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus pelanggaran ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 bg-red-200 text-red-800 rounded hover:bg-red-300">
                                        🗑️
                                    </button>
                                </form>

                                {{-- Buat SP --}}
                                <a href="{{ route('admin.sp.create', $v->employee_id) }}"
                                   class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    ⚠️ SP
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">
                                Belum ada data pelanggaran
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- MOBILE VIEW --}}
        <div class="block md:hidden divide-y divide-gray-200 dark:divide-gray-700">

            @foreach ($violations as $v)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 space-y-2">

                    <div class="flex justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-800 dark:text-gray-100">
                                {{ $v->employee->name }}
                            </h3>
                            <p class="text-xs text-gray-500">{{ $v->occurred_at?->format('d M Y') }}</p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        <strong>Pelanggaran:</strong> {{ $v->type }}
                    </p>

                    <p class="text-sm">
                        <strong>Level:</strong>
                        @if ($v->level == 'ringan')
                            <span class="text-green-600">Ringan</span>
                        @elseif ($v->level == 'sedang')
                            <span class="text-yellow-600">Sedang</span>
                        @else
                            <span class="text-red-600">Berat</span>
                        @endif
                    </p>

                    @if ($v->evidence_url)
                        <a href="{{ asset('storage/'.$v->evidence_url) }}"
                           target="_blank"
                           class="text-blue-600 hover:underline text-sm">
                           📎 Lihat Bukti
                        </a>
                    @endif

                    <div class="flex gap-2 pt-2">

                        <a href="{{ route('admin.violations.show', $v->id) }}"
                           class="px-3 py-1 bg-gray-200 rounded text-sm">👁️</a>

                        <a href="{{ route('admin.violations.edit', $v->id) }}"
                           class="px-3 py-1 bg-yellow-200 rounded text-sm">✏️</a>

                        <form action="{{ route('admin.violations.destroy', $v->id) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 bg-red-200 rounded text-sm">🗑️</button>
                        </form>

                        <a href="{{ route('admin.sp.create', $v->employee_id) }}"
                           class="px-3 py-1 bg-blue-600 text-white rounded text-sm">⚠️ SP</a>
                    </div>

                </div>
            @endforeach

        </div>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-4">
        {{ $violations->links() }}
    </div>

</div>
@endsection
