@extends('layouts.app')

@section('title', 'Produksi')

@section('content')
<div x-data="{ 
        openModal: false, 
        actionUrl: '', 
        statusValue: '', 
        openDetail: false, 
        detailId: null,
        openExpense: false,
        projectId: null
    }"
    class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4 sticky top-0 bg-white dark:bg-gray-800 z-10 py-2 border-b dark:border-gray-600">
        <h1 class="text-xl font-bold text-gray-800 dark:text-gray-200">📦 Daftar Produksi</h1>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('production.index') }}"
               class="px-3 py-1 rounded text-sm font-semibold {{ request('status') ? 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200' : 'bg-blue-600 text-white' }}">
                🔄 Semua
            </a>
            <a href="{{ route('production.index', ['status' => 'pending']) }}"
               class="px-3 py-1 rounded text-sm font-semibold {{ request('status') === 'pending' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200' }}">
                📌 Pending
            </a>
            <a href="{{ route('production.index', ['status' => 'progress']) }}"
               class="px-3 py-1 rounded text-sm font-semibold {{ request('status') === 'progress' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200' }}">
                ⚙️ Progress
            </a>
            <a href="{{ route('production.index', ['status' => 'done']) }}"
               class="px-3 py-1 rounded text-sm font-semibold {{ request('status') === 'done' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200' }}">
                ✅ Done
            </a>
        </div>
    </div>

    {{-- Filter Project --}}
    <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <div>
            <label class="text-xs text-gray-600 dark:text-gray-300">Project</label>
            <input type="text" name="project" value="{{ request('project') }}"
                   class="w-full border rounded px-2 py-1 text-sm dark:bg-gray-700 dark:text-gray-200"
                   placeholder="Cari nama project...">
        </div>
        <div class="flex items-end">
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                🔍 Cari
            </button>
            @if(request()->has('status') || request()->has('project'))
                <a href="{{ route('production.index') }}" 
                   class="ml-2 px-4 py-2 bg-gray-500 text-white text-sm rounded hover:bg-gray-600">
                    ❌ Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- List Produksi --}}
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
                        <button type="button"
                                @click="openDetail = true; detailId = {{ $production->id }}"
                                class="flex-1 px-3 py-2 bg-blue-500 text-white text-xs rounded hover:bg-blue-600 text-center">
                            🔍 Detail
                        </button>

                        <button type="button"
                                @click="openModal = true; actionUrl = '{{ route('production.updateStatus', $production->id) }}'; statusValue = 'progress'"
                                class="flex-1 px-3 py-2 bg-green-500 text-white text-xs rounded hover:bg-green-600 text-center">
                            📈 Progress
                        </button>

                        <button type="button"
                                @click="openModal = true; actionUrl = '{{ route('production.updateStatus', $production->id) }}'; statusValue = 'done'"
                                class="flex-1 px-3 py-2 bg-teal-500 text-white text-xs rounded hover:bg-teal-600 text-center">
                            ✅ Done
                        </button>

                        @if($production->project?->id)
                            <button type="button"
                                    @click="openExpense = true; projectId = {{ $production->project->id }}"
                                    class="flex-1 px-3 py-2 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 text-center">
                                💸 Expense
                            </button>
                        @endif
                    </div>
                </div>

                {{-- Modal Detail --}}
                <div x-show="openDetail && detailId === {{ $production->id }}"
                     style="display:none;"
                     class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-3xl w-full overflow-y-auto max-h-[90vh]">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                            🔍 Detail Produksi
                        </h2>

                        <p><strong>Nama Project:</strong> {{ $production->project->name ?? '-' }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($production->status) }}</p>
                        <p><strong>Dibuat:</strong> {{ optional($production->created_at)->format('d/m/Y') }}</p>

                        {{-- Pesanan Produk --}}
                        @if($production->project && $production->project->projectProducts->count())
                            <div class="mt-4">
                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">🛒 Pesanan Produk</h3>
                                <table class="w-full text-xs border border-gray-200 dark:border-gray-600 rounded">
                                    <thead class="bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-200">
                                        <tr>
                                            <th class="px-2 py-1 text-left">Produk</th>
                                            <th class="px-2 py-1 text-center">Jumlah (pcs)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                        @foreach($production->project->projectProducts as $order)
                                            <tr>
                                                <td class="px-2 py-1">{{ $order->product->name ?? '-' }}</td>
                                                <td class="px-2 py-1 text-center">{{ $order->quantity }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        {{-- Histori Expense --}}
                        <div class="mt-6">
                            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">💸 Histori Pengeluaran</h3>

                            {{-- Pending --}}
                            <details class="mb-2">
                                <summary class="cursor-pointer font-semibold text-yellow-600">
                                    ⏳ Pending ({{ $production->project->expenses->where('status','pending')->count() }})
                                </summary>
                                <ul class="mt-2 space-y-1 text-sm">
                                    @forelse($production->project->expenses->where('status','pending') as $expense)
                                        <li class="p-2 border rounded bg-yellow-50 dark:bg-yellow-900/30">
                                            Rp {{ number_format($expense->amount, 0, ',', '.') }} - {{ $expense->description }}
                                        </li>
                                    @empty
                                        <li class="text-gray-500">Tidak ada expense pending.</li>
                                    @endforelse
                                </ul>
                            </details>

                            {{-- Approved --}}
                            <details class="mb-2" open>
                                <summary class="cursor-pointer font-semibold text-green-600">
                                    ✅ Approved ({{ $production->project->expenses->where('status','approved')->count() }})
                                    — Total: Rp {{ number_format($production->project->expenses->where('status','approved')->sum('amount'), 0, ',', '.') }}
                                </summary>
                                <ul class="mt-2 space-y-1 text-sm">
                                    @forelse($production->project->expenses->where('status','approved') as $expense)
                                        <li class="p-2 border rounded bg-green-50 dark:bg-green-900/30">
                                            Rp {{ number_format($expense->amount, 0, ',', '.') }} - {{ $expense->description }}
                                        </li>
                                    @empty
                                        <li class="text-gray-500">Tidak ada expense approved.</li>
                                    @endforelse
                                </ul>
                            </details>

                            {{-- Rejected --}}
                            <details>
                                <summary class="cursor-pointer font-semibold text-red-600">
                                    ❌ Rejected ({{ $production->project->expenses->where('status','rejected')->count() }})
                                </summary>
                                <ul class="mt-2 space-y-1 text-sm">
                                    @forelse($production->project->expenses->where('status','rejected') as $expense)
                                        <li class="p-2 border rounded bg-red-50 dark:bg-red-900/30">
                                            Rp {{ number_format($expense->amount, 0, ',', '.') }} - {{ $expense->description }}
                                        </li>
                                    @empty
                                        <li class="text-gray-500">Tidak ada expense rejected.</li>
                                    @endforelse
                                </ul>
                            </details>
                        </div>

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

    {{-- Modal Tambah Expense --}}
    <div x-show="openExpense && projectId"
         style="display:none;"
         class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-2xl w-full overflow-y-auto max-h-[90vh]">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-600">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                    💸 Tambah Pengeluaran
                </h2>
                <button @click="openExpense = false; projectId = null"
                        class="text-gray-600 dark:text-gray-300 hover:text-red-500">
                    ❌
                </button>
            </div>

            <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="project_id" :value="projectId">

                {{-- Kategori --}}
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori Pengeluaran</label>
                    <select name="category" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                        <option value="">- Pilih Kategori -</option>
                        <option value="Mobilitas">Mobilitas</option>
                        <option value="Produksi">Produksi</option>
                    </select>
                </div>

                {{-- Sumber Dana --}}
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Sumber Dana</label>
                    <select name="fund_source" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                        <option value="">- Pilih Sumber Dana -</option>
                        <option value="Talangan Pribadi">Talangan Pribadi</option>
                        <option value="Pinjam SM">Pinjam SM</option>
                        <option value="Pinjam Bos">Pinjam Bos</option>
                    </select>
                </div>

                {{-- Keterangan --}}
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                    <input type="text" name="description" required
                           class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                </div>

                {{-- Jumlah --}}
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah</label>
                    <input type="number" name="amount" required
                           class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                </div>

                {{-- Bukti (opsional) --}}
                <div>
                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Bukti Pembelanjaan</label>
                    <input type="file" name="receipt" accept="image/*,application/pdf"
                           class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-2 pt-4 border-t dark:border-gray-600">
                    <button type="button"
                            @click="openExpense = false; projectId = null"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 text-sm">
                        ❌ Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                        ✅ Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
