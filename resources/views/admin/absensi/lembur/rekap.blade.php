@extends('layouts.absensi')

@section('title', 'Rekap Lembur Bulanan')
@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">Rekap Lembur — Pilih Bulan</h2>
        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('admin.absensi.lembur.rekap') }}" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ request('month') ?? date('Y-m') }}" class="border rounded px-2 py-1">
                <button class="px-3 py-1 bg-blue-600 text-white rounded">Tampilkan</button>
            </form>

            <a href="{{ route('admin.absensi.lembur.rekap.pdf', ['month' => request('month') ?? date('Y-m')]) }}" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200">Download PDF</a>
        </div>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">Nama Karyawan</th>
                    <th class="px-4 py-3 text-left">Total Menit Lembur</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $user->name }}</td>
                        <td class="px-4 py-3">
                            @php
                                $month = request('month') ?? date('Y-m');
                                $total = \App\Models\OvertimeRequest::where('user_id', $user->id)
                                            ->whereRaw("DATE_FORMAT(date, '%Y-%m') = ?", [$month])
                                            ->sum('total_minutes');
                            @endphp
                            {{ $total }} menit
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.absensi.lembur.user.rekap.pdf', ['userId' => $user->id, 'month' => $month]) }}" class="px-3 py-1 bg-gray-100 rounded hover:bg-gray-200">
                                Cetak Rekap
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Tidak ada karyawan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
