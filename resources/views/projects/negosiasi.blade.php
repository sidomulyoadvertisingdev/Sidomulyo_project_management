@extends('layouts.app')

@section('title', 'Negosiasi Project')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h2 class="text-lg font-bold text-gray-700 dark:text-gray-200 mb-4">
        🗨️ Negosiasi Project - {{ $project->name }}
    </h2>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.negosiasi.store', $project->id) }}" method="POST" class="space-y-4">
        @csrf

        <!-- Harga Negosiasi -->
        <div>
            <label class="block text-sm font-semibold">Harga Negosiasi (Rp)</label>
            <input type="number" name="offer" 
                   value="{{ old('offer', $project->offer) }}"
                   class="w-full border rounded px-3 py-2 focus:ring focus:ring-yellow-200" required>
        </div>

        <!-- Catatan Negosiasi -->
        <div>
            <label class="block text-sm font-semibold">Catatan Negosiasi</label>
            <textarea name="notes" class="w-full border rounded px-3 py-2 focus:ring focus:ring-yellow-200">{{ old('notes', $project->notes ?? '') }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" 
                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded shadow">
                💾 Simpan & Set Negosiasi
            </button>
        </div>
    </form>
</div>
@endsection
