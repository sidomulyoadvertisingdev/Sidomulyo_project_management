@extends('layouts.app')

@section('title', 'Produksi')

@section('content')
<div x-data="{ 
        openModal: false, 
        actionUrl: '', 
        statusValue: '', 
        openDetail: false, 
        detailId: null 
    }"
    class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

    <h1 class="text-xl font-bold mb-4"> Daftar Produksi</h1>

    {{-- Filter --}}
    <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="text-xs text-gray-600 dark:text-gray-300">Status</label>
            <select name="status" class="w-full border rounded px-2 py-1 text-sm dark:bg-gray-700 dark:text-gray-200">
                <option value="">-- Semua --</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="progress" {{ request('status') == 'progress' ? 'selected' : '' }}>Progress</option>
                <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>
        <div>
            <label class="text-xs text-gray-600 dark:text-gray-300">Project</label>
            <input type="text" name="project" value="{{ request('project') }}"
                   class="w-full border rounded px-2 py-1 text-sm dark:bg-gray-700 dark:text-gray-200"
                   placeholder="Cari nama project...">
        </div>
        <div class="flex items-end">
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                🔍 Terapkan Filter
            </button>
            @if(request()->has('status') || request()->has('project'))
                <a href="{{ route('production.index') }}" 
                   class="ml-2 px-4 py-2 bg-gray-500 text-white text-sm rounded hover:bg-gray-600">
                    ❌ Reset
                </a>
            @endif
        </div>
    </form>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(($productions ?? collect())->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($productions as $production)
                <div class="bg-white dark:bg-gray-700 rounded-lg shadow p-4 flex flex-col justify-between">
                    {{-- Header --}}
                    <div class="mb-3">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">
                            {{ $production->project->name ?? '-' }}
                        </h2>
                        <p class="text-sm text-gray-500 dark:text-gray-300">
                            Production ID: {{ $production->id }}
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-400">
                            Dibuat: {{ optional($production->created_at)->format('d/m/Y') }}
                        </p>
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <span class="px-3 py-1 rounded text-xs font-semibold
                            @if($production->status === 'pending') bg-gray-200 text-gray-700
                            @elseif($production->status === 'progress') bg-blue-200 text-blue-800
                            @elseif($production->status === 'done') bg-green-200 text-green-800
                            @endif">
                            {{ ucfirst($production->status) }}
                        </span>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap gap-2">
                        {{-- Tombol Detail pakai popup --}}
                        <button type="button"
                                @click="openDetail = true; detailId = {{ $production->id }}"
                                class="flex-1 px-3 py-2 bg-blue-500 text-white text-xs rounded hover:bg-blue-600 text-center">
                            🔍 Detail
                        </button>

                        {{-- Progress pakai popup --}}
                        <button type="button"
                                @click="openModal = true; actionUrl = '{{ route('production.updateStatus', $production->id) }}'; statusValue = 'progress'"
                                class="flex-1 px-3 py-2 bg-green-500 text-white text-xs rounded hover:bg-green-600 text-center">
                            📈 Progress
                        </button>

                        {{-- Done pakai popup --}}
                        <button type="button"
                                @click="openModal = true; actionUrl = '{{ route('production.updateStatus', $production->id) }}'; statusValue = 'done'"
                                class="flex-1 px-3 py-2 bg-teal-500 text-white text-xs rounded hover:bg-teal-600 text-center">
                            ✅ Done
                        </button>

                        {{-- Cegah error project null --}}
                        @if($production->project?->id)
                            <a href="{{ route('expenses.index', ['project_id' => $production->project?->id]) }}"
                               class="flex-1 px-3 py-2 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 text-center">
                                💸 Expense
                            </a>
                            <a href="{{ route('mobility.index', ['project_id' => $production->project?->id]) }}"
                               class="flex-1 px-3 py-2 bg-purple-500 text-white text-xs rounded hover:bg-purple-600 text-center">
                                🚚 Mobilitas
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Modal Detail --}}
                <div x-show="openDetail && detailId === {{ $production->id }}"
                     style="display:none;"
                     class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-2xl w-full">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                            🔍 Detail Produksi
                        </h2>

                        <p><strong>Nama Project:</strong> {{ $production->project->name ?? '-' }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($production->status) }}</p>
                        <p><strong>Dibuat:</strong> {{ optional($production->created_at)->format('d/m/Y') }}</p>

                        {{-- Histori Expense di modal detail --}}
                        @if($production->expenses->count() > 0)
                            <div class="mt-4">
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">💸 Histori Expense</h3>
                                <table class="w-full text-xs border border-gray-200 dark:border-gray-600 rounded">
                                    <thead class="bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-200">
                                        <tr>
                                            <th class="px-2 py-1 text-left">Tanggal</th>
                                            <th class="px-2 py-1 text-left">Deskripsi</th>
                                            <th class="px-2 py-1 text-right">Jumlah</th>
                                            <th class="px-2 py-1 text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                        @foreach($production->expenses as $expense)
                                            <tr>
                                                <td class="px-2 py-1">{{ optional($expense->created_at)->format('d/m/Y') }}</td>
                                                <td class="px-2 py-1">{{ $expense->description ?? '-' }}</td>
                                                <td class="px-2 py-1 text-right">Rp {{ number_format($expense->amount ?? 0, 0, ',', '.') }}</td>
                                                <td class="px-2 py-1 text-center">
                                                    <span class="px-2 py-1 rounded text-xs font-medium
                                                        @if($expense->status === 'approved') bg-green-200 text-green-800
                                                        @elseif($expense->status === 'rejected') bg-red-200 text-red-800
                                                        @else bg-gray-200 text-gray-700
                                                        @endif">
                                                        {{ ucfirst($expense->status ?? 'pending') }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <div class="mt-6 flex justify-end">
                            <button @click="openDetail = false; detailId = null"
                                    class="px-3 py-2 bg-gray-300 text-gray-800 text-xs rounded hover:bg-gray-400">
                                ❌ Tutup
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $productions->withQueryString()->links() }}
        </div>
    @else
        <div class="text-center py-10 text-gray-500 dark:text-gray-400">
            📭 Belum ada project yang masuk ke produksi.
        </div>
    @endif

    {{-- Modal Konfirmasi Progress/Done --}}
    <div x-show="openModal"
         style="display:none;"
         class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-md w-full">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Konfirmasi</h2>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">
                Apakah Anda yakin ingin mengubah status produksi ini?
            </p>
            <div class="flex justify-end gap-2">
                <button type="button"
                        @click="openModal = false"
                        class="px-3 py-2 bg-gray-300 text-gray-800 text-xs rounded hover:bg-gray-400">
                    ❌ Batal
                </button>
                <form :action="actionUrl" method="POST">
                    @csrf
                    <input type="hidden" name="status" :value="statusValue">
                    <button type="submit"
                            class="px-3 py-2 bg-green-500 text-white text-xs rounded hover:bg-green-600">
                        ✅ Ya, Lanjutkan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
