@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded">
    <h2 class="text-xl font-bold mb-4">
        ➕ Tambah Progress untuk Produksi: {{ $production->project->name }}
    </h2>

    <form action="{{ route('production.progress.store', $production->id) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block font-medium">Judul Progress</label>
            <input type="text" name="steps[0][step]" class="w-full border rounded p-2" placeholder="Contoh: Pemotongan Besi" required>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Status</label>
            <select name="steps[0][status]" class="w-full border rounded p-2">
                <option value="pending">Pending</option>
                <option value="in_progress">Sedang Dikerjakan</option>
                <option value="done">Selesai</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-medium">Progress (%)</label>
            <input type="number" name="steps[0][progress]" class="w-full border rounded p-2" min="0" max="100" placeholder="0 - 100">
        </div>

        <div class="mb-4">
            <label class="block font-medium">Catatan</label>
            <textarea name="steps[0][notes]" class="w-full border rounded p-2" rows="3" placeholder="Keterangan tambahan..."></textarea>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan Progress
        </button>
    </form>
</div>
@endsection
