@extends('layouts.absensi')

@section('title', 'Surat Peringatan (SP)')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Daftar Surat Peringatan</h2>
</div>

<div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">

    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.absensi.sp.create', ['employee' => 0]) }}"
            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded shadow">
            + Buat SP Baru
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse table-auto">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Karyawan</th>
                    <th class="px-4 py-2 text-left">Level SP</th>
                    <th class="px-4 py-2 text-left">Alasan</th>
                    <th class="px-4 py-2 text-left">Tanggal</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($sp as $item)
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-4 py-2">{{ $item->user->name }}</td>
                        <td class="px-4 py-2 font-semibold">
                            <span class="px-2 py-1 rounded text-white 
                                {{ $item->level === 'SP1' ? 'bg-yellow-500' : '' }}
                                {{ $item->level === 'SP2' ? 'bg-orange-600' : '' }}
                                {{ $item->level === 'SP3' ? 'bg-red-700' : '' }}">
                                {{ $item->level }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ Str::limit($item->reason, 40) }}</td>
                        <td class="px-4 py-2">{{ $item->date }}</td>
                        <td class="px-4 py-2">

                            <a href="{{ route('admin.absensi.sp.download', $item->id) }}"
                               class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm">
                                Download PDF
                            </a>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">
                            Belum ada surat peringatan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $sp->links() }}
    </div>

</div>

@endsection
