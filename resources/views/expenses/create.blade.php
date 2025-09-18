@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-6">+ Tambah Pengeluaran</h1>

    <form method="POST" action="{{ route('expenses.store') }}">
        @csrf
        <div class="mb-3">
            <label>Project</label>
            <select name="project_id" class="w-full border rounded px-2 py-1">
                <option value="">- Pilih Project -</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <input type="text" name="description" class="w-full border rounded px-2 py-1" required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="amount" class="w-full border rounded px-2 py-1" required>
        </div>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
    </form>
</div>
@endsection
