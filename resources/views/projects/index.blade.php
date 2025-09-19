@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-200">📁 Daftar Project</h2>

        @can('create_project')
            <a href="{{ route('projects.create') }}"
               class="px-4 py-2 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-700 transition flex items-center gap-2">
                ➕ Tambah Project
            </a>
        @endcan
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse text-sm md:text-base">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-3 text-left">Nama Project</th>
                    <th class="p-3 text-left">Client</th>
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

                        <!-- Total Harga (sama dengan harga diajukan/offer) -->
                        <td class="p-3 whitespace-nowrap font-semibold text-green-600 dark:text-green-400">
                            Rp {{ number_format($project->offer ?? 0, 0, ',', '.') }}
                        </td>

                        <!-- Status -->
                        <td class="p-3 whitespace-nowrap">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($project->status === 'pending') bg-yellow-100 text-yellow-700 dark:bg-yellow-700 dark:text-yellow-100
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

                                @if($project->status !== 'deal' && $project->status !== 'cancelled')
                                    @can('negosiasi_project')
                                        <a href="{{ route('projects.negosiasi', $project->id) }}"
                                           class="px-3 py-1 rounded bg-yellow-500 text-white text-xs md:text-sm hover:bg-yellow-600 transition">
                                            🗨️ Negosiasi
                                        </a>
                                    @endcan

                                    @can('deal_project')
                                        <form action="{{ route('projects.deal', $project->id) }}" method="POST"
                                              onsubmit="return confirm('Terima project ini dan buat invoice?')">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1 rounded bg-green-600 text-white text-xs md:text-sm hover:bg-green-700 transition">
                                                ✅ Terima
                                            </button>
                                        </form>
                                    @endcan

                                    @can('cancel_project')
                                        <form action="{{ route('projects.cancel', $project->id) }}" method="POST"
                                              onsubmit="return confirm('Batalkan project ini?')">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1 rounded bg-red-500 text-white text-xs md:text-sm hover:bg-red-600 transition">
                                                ❌ Cancel
                                            </button>
                                        </form>
                                    @endcan
                                @endif

                                @can('delete_project')
                                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus project ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1 rounded bg-red-600 text-white text-xs md:text-sm hover:bg-red-700 transition">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-3 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada project.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
