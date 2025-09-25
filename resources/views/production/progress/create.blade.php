@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">
        {{ isset($progress) ? '✏️ Edit Progress' : '➕ Tambah Progress' }} 
        untuk Produksi: {{ $production->project->name }}
    </h2>

    <form 
        action="{{ isset($progress) 
            ? route('production.progress.update', [$production->id, $progress->id]) 
            : route('production.progress.store', $production->id) }}" 
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @if(isset($progress))
            @method('PUT')
        @endif

        {{-- Judul Progress --}}
        <div class="mb-4">
            <label class="block font-medium">Judul Progress</label>
            <input type="text" name="title" 
                class="w-full border rounded p-2"
                value="{{ old('title', $progress->title ?? '') }}"
                placeholder="Contoh: Perakitan, Finishing, Quality Check"
                required>
        </div>

        {{-- Kategori pekerjaan dari produk --}}
        <div class="mb-4">
            <label class="block font-medium">Kategori Pekerjaan (Produk)</label>
            <select name="product_id" class="w-full border rounded p-2" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ (old('product_id') == $product->id || (isset($progress) && $progress->product_id == $product->id)) ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status progress --}}
        <div class="mb-4">
            <label class="block font-medium">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="pending" {{ (old('status') == 'pending' || (isset($progress) && $progress->status == 'pending')) ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ (old('status') == 'in_progress' || (isset($progress) && $progress->status == 'in_progress')) ? 'selected' : '' }}>Sedang Dikerjakan</option>
                <option value="done" {{ (old('status') == 'done' || (isset($progress) && $progress->status == 'done')) ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        {{-- Progress (%) --}}
        <div class="mb-4">
            <label class="block font-medium">Progress (%)</label>
            <input type="number" name="progress" 
                class="w-full border rounded p-2" 
                min="0" max="100" placeholder="0 - 100"
                value="{{ old('progress', $progress->progress ?? '') }}">
        </div>

        {{-- Catatan --}}
        <div class="mb-4">
            <label class="block font-medium">Catatan</label>
            <textarea name="notes" class="w-full border rounded p-2" rows="3" placeholder="Keterangan tambahan...">{{ old('notes', $progress->notes ?? '') }}</textarea>
        </div>

        {{-- Foto --}}
        <div class="mb-4">
            <label class="block font-medium">Foto (opsional)</label>
            <input type="file" name="photo" class="w-full border rounded p-2">
            @if(isset($progress) && $progress->photo)
                <p class="mt-2 text-sm text-gray-600">
                    Foto saat ini: 
                    <a href="{{ asset('storage/'.$progress->photo) }}" target="_blank" class="underline text-blue-600">Lihat</a>
                </p>
            @endif
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            {{ isset($progress) ? 'Update Progress' : 'Simpan Progress' }}
        </button>
    </form>
</div>
@endsection
