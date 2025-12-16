@extends('layouts.absensi')

@section('title', 'Daftar Lembur')
@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">Daftar Pengajuan Lembur</h2>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.absensi.lembur.rekap') }}" class="inline-flex items-center px-3 py-2 bg-gray-100 rounded hover:bg-gray-200">
                <span class="material-icons mr-2">summarize</span> Rekap Lembur
            </a>

            <form method="GET" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ request('month') ?? date('Y-m') }}" class="border rounded px-2 py-1">
                <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">Filter</button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full table-auto">
            <thead class="bg-gray-50">
                <tr class="text-left">
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Karyawan</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Jam Mulai</th>
                    <th class="px-4 py-3">Jam Selesai</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($overtimes as $ot)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $loop->iteration + ($overtimes->currentPage()-1) * $overtimes->perPage() }}</td>
                        <td class="px-4 py-3">{{ $ot->user->name ?? '—' }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($ot->date)->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">{{ $ot->start_time }}</td>
                        <td class="px-4 py-3">{{ $ot->end_time }}</td>
                        <td class="px-4 py-3">{{ gmdate('H:i', $ot->total_minutes*60) ?? ($ot->total_minutes . ' menit') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded text-sm
                                {{ $ot->status === 'approved' ? 'bg-green-100 text-green-700' : ($ot->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst($ot->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.absensi.lembur.pdf', $ot->id) }}" class="inline-flex items-center px-3 py-1 rounded border hover:bg-gray-50">
                                <span class="material-icons text-base mr-1">picture_as_pdf</span> PDF
                            </a>

                            @if($ot->status === 'pending')
                                <form action="{{ route('admin.absensi.lembur.approve', $ot->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded bg-green-600 text-white hover:bg-green-700">Approve</button>
                                </form>

                                <form action="{{ route('admin.absensi.lembur.reject', $ot->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700">Reject</button>
                                </form>
                            @else
                                <a class="px-3 py-1 rounded bg-gray-100 text-gray-700">—</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada pengajuan lembur.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $overtimes->withQueryString()->links() }}
    </div>
</div>
@endsection
