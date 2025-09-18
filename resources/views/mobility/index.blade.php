@extends('layouts.app')

@section('title', 'Daftar Mobilitas')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold text-gray-700 dark:text-gray-200">🚚 Daftar Biaya Mobilitas</h1>

        <a href="{{ route('mobility.create') }}"
           class="px-4 py-2 rounded bg-blue-600 text-white text-sm hover:bg-blue-700 transition">
            ➕ Tambah Mobilitas
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(($mobilities ?? collect())->count() > 0)
        <table class="w-full border-collapse text-sm">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-2 text-left">#</th>
                    <th class="p-2 text-left">Project</th>
                    <th class="p-2 text-left">Deskripsi</th>
                    <th class="p-2 text-right">Biaya</th>
                    <th class="p-2 text-left">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mobilities as $mobility)
                    <tr class="border-t dark:border-gray-600">
                        <td class="p-2">{{ $mobility->id }}</td>
                        <td class="p-2">{{ $mobility->project->name ?? '-' }}</td>
                        <td class="p-2">{{ $mobility->description ?? '-' }}</td>
                        <td class="p-2 text-right">Rp {{ number_format($mobility->amount, 0, ',', '.') }}</td>
                        <td class="p-2">{{ $mobility->created_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-gray-500 dark:text-gray-400">Belum ada data mobilitas.</p>
    @endif
</div>
@endsection