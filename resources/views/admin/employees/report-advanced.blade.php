@extends('layouts.absensi')

@section('title', 'Laporan Evaluasi Karyawan')
@section('header', '📊 Laporan Evaluasi Karyawan')

@section('content')
<div class="max-w-full mx-auto px-6 py-6">

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-auto p-4">

        <table class="w-full text-sm border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                <tr>
                    <th class="p-3 border">Nama Karyawan</th>
                    <th class="p-3 border">Jabatan / Posisi</th>
                    <th class="p-3 border">Total Pelanggaran Ringan</th>
                    <th class="p-3 border">Total Pelanggaran Sedang</th>
                    <th class="p-3 border">Total Pelanggaran Berat</th>
                    <th class="p-3 border">Total SP1</th>
                    <th class="p-3 border">Total SP2</th>
                    <th class="p-3 border">Total SP3</th>
                    <th class="p-3 border">Status Akhir</th>
                    <th class="p-3 border">Rekomendasi Tindakan</th>
                    <th class="p-3 border">Catatan Evaluasi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($report as $r)
                <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">

                    <td class="p-3 border">{{ $r['name'] }}</td>
                    <td class="p-3 border">{{ $r['position'] ?? '-' }}</td>

                    <td class="p-3 border text-center">{{ $r['ringan'] }}</td>
                    <td class="p-3 border text-center">{{ $r['sedang'] }}</td>
                    <td class="p-3 border text-center">{{ $r['berat'] }}</td>

                    <td class="p-3 border text-center">{{ $r['sp1'] }}</td>
                    <td class="p-3 border text-center">{{ $r['sp2'] }}</td>
                    <td class="p-3 border text-center">{{ $r['sp3'] }}</td>

                    <td class="p-3 border text-center">
                        <span class="px-2 py-1 rounded text-white
                            {{ $r['statusAkhir'] == 'Aktif' ? 'bg-green-600' : 'bg-red-600' }}">
                            {{ $r['statusAkhir'] }}
                        </span>
                    </td>

                    <td class="p-3 border">{{ $r['rekomendasi'] }}</td>
                    <td class="p-3 border text-gray-500">{{ $r['catatan'] }}</td>

                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
