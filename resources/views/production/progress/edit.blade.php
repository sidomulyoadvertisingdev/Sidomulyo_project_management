@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">
        ✏️ Edit Progress Produksi
    </h2>

    {{-- Info Project --}}
    <div class="mb-6 border rounded p-4 bg-gray-50">
        <h3 class="text-lg font-semibold mb-2">📌 Informasi Project</h3>
        <p><strong>Project:</strong> {{ $production->project->name }}</p>
        <p><strong>Client:</strong> {{ $production->project->client->name ?? '-' }}</p>
    </div>

    {{-- Form Edit --}}
    <form action="{{ route('production.progress.update', [$production->id, $progress->id]) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Judul Progress --}}
        <div class="mb-4">
            <label class="block font-medium">Judul Progress</label>
            <input type="text" name="title" 
                class="w-full border rounded p-2"
                value="{{ old('title', $progress->title) }}"
                required>
            @error('title') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        {{-- Status --}}
        <div class="mb-4">
            <label class="block font-medium">Status</label>
            <select name="status" class="w-full border rounded p-2" required>
                <option value="pending" {{ old('status', $progress->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ old('status', $progress->status) == 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                <option value="done" {{ old('status', $progress->status) == 'done' ? 'selected' : '' }}>Selesai</option>
            </select>
            @error('status') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        {{-- Jumlah selesai --}}
        <div class="mb-4">
            <label class="block font-medium">Jumlah Selesai</label>
            <input type="number" name="ready_qty" 
                class="w-full border rounded p-2"
                value="{{ old('ready_qty', $progress->ready_qty) }}"
                min="0" required>
            @error('ready_qty') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        {{-- Progress (%) --}}
        <div class="mb-4">
            <label class="block font-medium">Progress (%)</label>
            <input type="number" name="progress" 
                class="w-full border rounded p-2"
                min="0" max="100"
                value="{{ old('progress', $progress->progress ?? 0) }}">
            @error('progress') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        {{-- Catatan --}}
        <div class="mb-4">
            <label class="block font-medium">Catatan</label>
            <textarea name="note" rows="3"
                      class="w-full border rounded p-2">{{ old('note', $progress->note) }}</textarea>
            @error('note') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        {{-- Foto --}}
        <div class="mb-4">
            <label class="block font-medium">Foto (opsional)</label>
            <input type="file" name="photo" class="w-full border rounded p-2">
            @if($progress->photo)
                <p class="mt-2 text-sm text-gray-600">
                    Foto saat ini: 
                    <a href="{{ asset('storage/'.$progress->photo) }}" target="_blank" class="underline text-blue-600">Lihat</a>
                </p>
            @endif
            @error('photo') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex gap-3">
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                ✅ Update
            </button>
            <a href="{{ route('progress.index') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                ❌ Batal
            </a>
        </div>
    </form>
</div>
@endsection
