@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white shadow rounded">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <h2 class="text-2xl font-bold">📈 Daftar Progress Produksi</h2>
        <a href="{{ route('production.index') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
            ➕ Tambah Progress Baru
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="text-xs text-gray-600">Project</label>
            <input type="text" name="project" value="{{ request('project') }}"
                   class="w-full border rounded px-2 py-1 text-sm"
                   placeholder="Cari nama project...">
        </div>
        <div>
            <label class="text-xs text-gray-600">Tanggal Dari</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="w-full border rounded px-2 py-1 text-sm">
        </div>
        <div>
            <label class="text-xs text-gray-600">Tanggal Sampai</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                   class="w-full border rounded px-2 py-1 text-sm">
        </div>
        <div class="md:col-span-3 flex gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                🔍 Filter
            </button>
            @if(request()->has('project') || request()->has('start_date') || request()->has('end_date'))
                <a href="{{ route('progress.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white text-sm rounded hover:bg-gray-600">
                    ❌ Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Progress --}}
    @if($progress->count())
        <table class="w-full border border-collapse text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">Tanggal</th>
                    <th class="border px-3 py-2">Project</th>
                    <th class="border px-3 py-2">Judul Progress</th>
                    <th class="border px-3 py-2 text-center">Qty Selesai</th>
                    <th class="border px-3 py-2">Status Produksi</th>
                    <th class="border px-3 py-2">Progress %</th>
                    <th class="border px-3 py-2">User</th>
                    <th class="border px-3 py-2 text-center">Foto</th>
                    <th class="border px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($progress as $item)
                    @php
                        $doneQty   = $item->production->progressUpdates->sum('ready_qty');
                        $targetQty = $item->production->project?->projectProducts->sum('quantity') ?? 0;
                        
                        // ✅ Tambahkan perlindungan aman
                        if ($targetQty > 0) {
                            $progressPercent = min(100, round(($doneQty / $targetQty) * 100));
                        } else {
                            $progressPercent = 0;
                        }

                        $prodStatus = $item->production->status;

                        // Warna progress bar
                        if ($progressPercent < 40) {
                            $barColor = 'bg-red-500';
                        } elseif ($progressPercent < 80) {
                            $barColor = 'bg-yellow-500';
                        } else {
                            $barColor = 'bg-green-500';
                        }
                    @endphp
                    <tr>
                        <td class="border px-3 py-2">
                            {{ optional($item->created_at)->format('d/m/Y H:i') }}
                        </td>
                        <td class="border px-3 py-2">
                            {{ $item->production->project->name ?? '-' }}
                        </td>
                        <td class="border px-3 py-2">{{ $item->title }}</td>
                        <td class="border px-3 py-2 text-center">{{ $item->ready_qty }}</td>

                        {{-- Status produksi (global) --}}
                        <td class="border px-3 py-2">
                            @if($prodStatus === 'pending')
                                <span class="px-2 py-1 bg-gray-200 text-gray-800 rounded text-xs">Pending</span>
                            @elseif($prodStatus === 'progress')
                                <span class="px-2 py-1 bg-blue-200 text-blue-800 rounded text-xs">Progress</span>
                            @elseif($prodStatus === 'done')
                                <span class="px-2 py-1 bg-green-200 text-green-800 rounded text-xs">Done</span>
                            @endif
                        </td>

                        {{-- Progress Bar --}}
                        <td class="border px-3 py-2">
                            <div class="w-full bg-gray-200 rounded h-3">
                                <div class="{{ $barColor }} h-3" style="width: {{ $progressPercent }}%"></div>
                            </div>
                            <small class="text-xs text-gray-500">
                                {{ $progressPercent }}% ({{ $doneQty }}/{{ $targetQty }})
                            </small>
                        </td>

                        <td class="border px-3 py-2">{{ $item->user->name ?? '-' }}</td>

                        {{-- Foto --}}
                        <td class="border px-3 py-2 text-center">
                            @if($item->photo)
                                <a href="{{ asset('storage/'.$item->photo) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$item->photo) }}" 
                                         class="h-12 w-12 object-cover rounded border mx-auto">
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="border px-3 py-2 text-center">
                            <a href="{{ route('production.progress.edit', [$item->production_id, $item->id]) }}" 
                               class="text-blue-600 hover:underline">Edit</a>
                            |
                            <form action="{{ route('production.progress.destroy', [$item->production_id, $item->id]) }}" 
                                  method="POST" class="inline-block"
                                  onsubmit="return confirm('Yakin hapus progress ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $progress->withQueryString()->links() }}
        </div>
    @else
        <p class="text-gray-500 italic">Belum ada progress produksi.</p>
    @endif
</div>
@endsection
