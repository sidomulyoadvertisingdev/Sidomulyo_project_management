@extends('layouts.app')

@section('title', 'Tambah Mobilitas')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-200">➕ Tambah Biaya Mobilitas</h1>

    <form action="{{ route('mobility.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Project</label>
            <select name="project_id" class="w-full border rounded px-3 py-2">
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
            <input type="text" name="description" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Biaya</label>
            <input type="number" name="amount" step="0.01" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
