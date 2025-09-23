@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">
        ✏️ Edit Progress Produksi: {{ $production->project->name }}
    </h2>

    <form action="{{ route('production.progress.update', [$production->id, $progress->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Jumlah selesai --}}
        <div class="mb-4">
            <label class="block font-medium">Jumlah Selesai</label>
            <input type="number" name="ready_qty" 
                   value="{{ old('ready_qty', $progress->ready_qty) }}"
                   class="w-full border rounded p-2" min="0" required>
        </div>

        {{-- Catatan --}}
        <div class="mb-4">
            <label class="block font-medium">Catatan</label>
            <textarea name="note" class="w-full border rounded p-2" rows="3">{{ old('note', $progress->note) }}</textarea>
        </div>

        {{-- Foto --}}
        <div class="mb-4">
            <label class="block font-medium">Foto (opsional)</label>
            @if($progress->photo)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $progress->photo) }}" alt="Progress Photo" class="w-32 rounded shadow">
                </div>
            @endif
            <input type="file" name="photo" class="w-full border rounded p-2">
            <p class="text-xs text-gray-500 mt-1">Upload foto baru jika ingin mengganti.</p>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('production.show', $production->id) }}" 
               class="text-gray-600 hover:underline">⬅️ Kembali</a>

            <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
