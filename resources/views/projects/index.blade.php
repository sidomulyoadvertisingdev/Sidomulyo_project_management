@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow relative">
    {{-- Header atas dengan filter & search (sticky) --}}
    <div class="sticky top-0 bg-white dark:bg-gray-800 pb-3 mb-4 z-10 border-b dark:border-gray-700">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-200">📁 Daftar Project</h2>

            <div class="flex items-center gap-2">
                {{-- Search --}}
                <form action="{{ route('projects.index') }}" method="GET" class="flex items-center gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="🔍 Cari project..."
                           class="px-3 py-2 border rounded text-sm dark:bg-gray-700 dark:text-gray-200">
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        Cari
                    </button>
                </form>

                @can('create_project')
                    <a href="{{ route('projects.create') }}"
                       class="px-4 py-2 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700 transition flex items-center gap-2">
                        ➕ Tambah Project
                    </a>
                @endcan
            </div>
        </div>

        {{-- Filter status --}}
        <div class="flex flex-wrap gap-2 mt-3">
            @php
                $statuses = [
                    '' => 'Semua',
                    'pengajuan' => 'Pengajuan',
                    'negosiasi' => 'Negosiasi',
                    'deal' => 'Deal',
                    'cancelled' => 'Cancel',
                ];
            @endphp

            @foreach($statuses as $value => $label)
                <a href="{{ route('projects.index', array_merge(request()->except('page'), ['status' => $value ?: null])) }}"
                   class="px-4 py-2 rounded text-sm font-medium
                          {{ request('status') === $value || (empty(request('status')) && $value === '') 
                            ? 'bg-blue-600 text-white' 
                            : 'bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse text-sm md:text-base">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-3 text-left">Nama Project</th>
                    <th class="p-3 text-left">Client</th>
                    <th class="p-3 text-left">Marketing</th>
                    <th class="p-3 text-left">Ditujukan</th> {{-- ✅ kolom baru --}}
                    <th class="p-3 text-left">Total Harga</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    <tr class="border-b dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <!-- Nama -->
                        <td class="p-3 whitespace-nowrap font-medium">{{ $project->name }}</td>

                        <!-- Client -->
                        <td class="p-3 whitespace-nowrap">{{ $project->client->name ?? '-' }}</td>

                        <!-- Marketing / User -->
                        <td class="p-3 whitespace-nowrap">{{ $project->owner->name ?? '-' }}</td>

                        <!-- Ditujukan -->
                        <td class="p-3 whitespace-nowrap">{{ $project->targetUser->name ?? '-' }}</td>

                        <!-- Total Harga -->
                        <td class="p-3 whitespace-nowrap font-semibold text-green-600 dark:text-green-400">
                            Rp {{ number_format($project->offer ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- Status -->
                        <td class="p-3 whitespace-nowrap">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($project->status === 'pengajuan') bg-yellow-100 text-yellow-700 dark:bg-yellow-700 dark:text-yellow-100
                                @elseif($project->status === 'negosiasi') bg-blue-100 text-blue-700 dark:bg-blue-700 dark:text-blue-100
                                @elseif($project->status === 'deal') bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100
                                @elseif($project->status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100
                                @else bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200
                                @endif">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>

                        <!-- Aksi -->
                        <td class="p-3">
                            <div class="flex flex-wrap gap-2 justify-center">
                                <a href="{{ route('projects.show', $project->id) }}"
                                   class="px-3 py-1 rounded bg-indigo-600 text-white text-xs md:text-sm hover:bg-indigo-700 transition">
                                    📋 Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-3 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada project.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $projects->withQueryString()->links() }}
    </div>
</div>
@endsection
