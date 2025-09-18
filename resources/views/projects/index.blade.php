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
                    <th class="p-3 text-left">Harga Diajukan</th>
                    <th class="p-3 text-left">Total Harga Produk</th>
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

                        <!-- Harga Diajukan -->
                        <td class="p-3 whitespace-nowrap font-semibold text-green-600 dark:text-green-400">
                            @if($project->offer)
                                Rp {{ number_format($project->offer, 0, ',', '.') }}
                            @else
                                -
                            @endif

                            {{-- rincian negosiasi --}}
                            @if($project->status === 'negosiasi' && $project->terms)
                                <div class="mt-1 text-xs text-gray-600 dark:text-gray-300">
                                    <strong>Rincian:</strong>
                                    @php
                                        $terms = json_decode($project->terms, true);
                                    @endphp
                                    @if(is_array($terms))
                                        <ul class="list-disc list-inside">
                                            @foreach($terms as $term)
                                                <li>
                                                    {{ ucfirst($term['type'] ?? '-') }}:
                                                    {{ $term['percent'] ?? 0 }}%
                                                    ({{ $term['due_days'] ?? '-' }} hari)
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endif
                        </td>

                        <!-- Total Harga Produk -->
                        <td class="p-3 whitespace-nowrap text-blue-600 dark:text-blue-400 font-semibold">
                            @php
                                $totalProduk = $project->products->sum('pivot.total_price') ?? 0;
                            @endphp
                            @if($totalProduk > 0)
                                Rp {{ number_format($totalProduk, 0, ',', '.') }}
                            @else
                                -
                            @endif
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
                                @if($project->status === 'cancelled')
                                    {{-- Cancelled → hanya hapus & detail --}}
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

                                    <a href="{{ route('projects.show', $project->id) }}"
                                       class="px-3 py-1 rounded bg-indigo-600 text-white text-xs md:text-sm hover:bg-indigo-700 transition">
                                        📋 Detail
                                    </a>

                                @elseif($project->status === 'deal')
                                    {{-- Deal → hanya tampil tombol Detail --}}
                                    <a href="{{ route('projects.show', $project->id) }}"
                                       class="px-3 py-1 rounded bg-indigo-600 text-white text-xs md:text-sm hover:bg-indigo-700 transition">
                                        📋 Detail
                                    </a>

                                @else
                                    {{-- Status normal --}}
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

                                    <a href="{{ route('projects.show', $project->id) }}"
                                       class="px-3 py-1 rounded bg-indigo-600 text-white text-xs md:text-sm hover:bg-indigo-700 transition">
                                        📋 Detail
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-3 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada project.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
