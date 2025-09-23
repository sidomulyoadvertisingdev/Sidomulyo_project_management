@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">
        📈 Daftar Progress Produksi - {{ $production->project->name }}
    </h2>

    <div class="mb-4">
        <a href="{{ route('production.progress.create', $production->id) }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            ➕ Tambah Progress
        </a>
        <a href="{{ route('production.show', $production->id) }}" 
           class="ml-2 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            ⬅️ Kembali ke Detail Produksi
        </a>
    </div>

    @if($progresses->count())
        <table class="w-full border-collapse border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border p-2">#</th>
                    <th class="border p-2">Judul Progress</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Progress (%)</th>
                    <th class="border p-2">Catatan</th>
                    <th class="border p-2">Dibuat</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($progresses as $index => $progress)
                    <tr class="hover:bg-gray-50">
                        <td class="border p-2">{{ $index + 1 }}</td>
                        <td class="border p-2">{{ $progress->step }}</td>
                        <td class="border p-2">
                            @if($progress->status === 'pending')
                                <span class="text-yellow-600 font-semibold">⏳ Pending</span>
                            @elseif($progress->status === 'in_progress')
                                <span class="text-blue-600 font-semibold">🔨 Sedang Dikerjakan</span>
                            @else
                                <span class="text-green-600 font-semibold">✅ Selesai</span>
                            @endif
                        </td>
                        <td class="border p-2">{{ $progress->progress }}%</td>
                        <td class="border p-2">{{ $progress->notes ?? '-' }}</td>
                        <td class="border p-2">{{ $progress->created_at->format('d/m/Y H:i') }}</td>
                        <td class="border p-2">
                            <a href="{{ route('production.progress.edit', [$production->id, $progress->id]) }}"
                               class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('production.progress.destroy', [$production->id, $progress->id]) }}" 
                                  method="POST" 
                                  class="inline-block"
                                  onsubmit="return confirm('Yakin hapus progress ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500 mt-4">Belum ada progress untuk produksi ini.</p>
    @endif
</div>
@endsection
