@extends('layouts.absensi')

@section('title', 'Dashboard Absensi')

@section('content')

<div class="space-y-6">

    {{-- Judul --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Dashboard Absensi
        </h1>
        <p class="text-gray-600">
            Ringkasan aktivitas absensi & pelanggaran terbaru.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Absensi Hari Ini --}}
        <div class="bg-blue-50 border border-blue-200 rounded-xl shadow p-6 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-700">Absensi Hari Ini</p>
                <h2 class="text-3xl font-bold text-gray-900 mt-1">
                    {{ $stats['attendance']['today'] ?? 0 }}
                </h2>
            </div>
            <span class="material-icons text-5xl text-blue-500">
                how_to_reg
            </span>
        </div>

        {{-- Pelanggaran Bulan Ini --}}
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl shadow p-6 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-700">Pelanggaran Bulan Ini</p>
                <h2 class="text-3xl font-bold text-gray-900 mt-1">
                    {{ $stats['violations']['month'] ?? 0 }}
                </h2>
            </div>
            <span class="material-icons text-5xl text-yellow-600">
                warning
            </span>
        </div>

        {{-- Total SP --}}
        <div class="bg-red-50 border border-red-200 rounded-xl shadow p-6 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-700">Total Surat Peringatan</p>
                <h2 class="text-3xl font-bold text-gray-900 mt-1">
                    {{
                        ($stats['sp_summary']['SP1'] ?? 0) +
                        ($stats['sp_summary']['SP2'] ?? 0) +
                        ($stats['sp_summary']['SP3'] ?? 0)
                    }}
                </h2>
            </div>
            <span class="material-icons text-5xl text-red-600">
                report
            </span>
        </div>

    </div>

    {{-- Tabel Data --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Absensi Terbaru --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-900">
                    Absensi Terbaru
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-sm">
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Tipe</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($recentAttendances as $a)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2 text-gray-900">
                                    {{ $a->user->name ?? '-' }}
                                </td>
                                <td class="px-4 py-2 text-gray-800">
                                    {{ ucfirst($a->type) }}
                                </td>
                                <td class="px-4 py-2">
                                    <span class="px-2 py-1 text-xs rounded-full
                                        {{ $a->status == 'ontime'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700' }}">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-gray-800">
                                    {{ $a->created_at->format('H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pelanggaran Terbaru --}}
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-900">
                    Pelanggaran Terbaru
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-sm">
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">Level</th>
                            <th class="px-4 py-2">Tipe</th>
                            <th class="px-4 py-2">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($recentViolations as $v)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-2 text-gray-900">
                                    {{ $v->user->name ?? '-' }}
                                </td>
                                <td class="px-4 py-2 text-gray-800">
                                    {{ $v->level }}
                                </td>
                                <td class="px-4 py-2 text-gray-800">
                                    {{ $v->type }}
                                </td>
                                <td class="px-4 py-2 text-gray-800">
                                    {{ $v->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>

@endsection
