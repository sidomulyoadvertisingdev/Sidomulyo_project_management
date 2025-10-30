@extends('layouts.app')

@section('title', 'Produksi')

@section('content')
{{-- ✅ SweetAlert2 & Alpine --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div 
    x-data="{ 
        openDetail: false, 
        detailId: null,
        openExpense: false,
        projectId: null,
        openProgress: false,
        productionId: null
    }"
    @close-expense.window="openExpense = false"
    @close-progress.window="openProgress = false"
    class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow"
>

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

    {{-- Daftar Produksi --}}
    @if(($productions ?? collect())->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($productions as $production)
                @php
                    $doneQty = $production->progressUpdates->sum('ready_qty');
                    $targetQty = $production->project?->projectProducts->sum('quantity') ?? 0;
                    $progressPercent = $targetQty > 0 ? min(100, round(($doneQty / $targetQty) * 100)) : 0;
                @endphp

                <div class="bg-white dark:bg-gray-700 rounded-lg shadow p-4 flex flex-col justify-between">
                    <div class="mb-3">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200">{{ $production->project->name ?? '-' }}</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-300">Production ID: {{ $production->id }}</p>
                    </div>

                    <div class="mb-2">
                        <span class="px-3 py-1 rounded text-xs font-semibold
                            @if($production->status === 'pending') bg-gray-200 text-gray-700
                            @elseif($production->status === 'progress') bg-blue-200 text-blue-800
                            @elseif($production->status === 'done') bg-green-200 text-green-800
                            @endif">
                            {{ ucfirst($production->status) }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded h-3 overflow-hidden">
                            <div class="bg-green-500 h-3" style="width: {{ $progressPercent }}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-300 mt-1">{{ $progressPercent }}% ({{ $doneQty }}/{{ $targetQty }} pcs)</p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button 
                            @click="openDetail = true; detailId = {{ $production->id }}"
                            class="flex-1 px-3 py-2 bg-blue-500 text-white text-xs rounded hover:bg-blue-600">
                            🔍 Detail
                        </button>

                        <button 
                            @click="openProgress = true; productionId = {{ $production->id }}"
                            class="flex-1 px-3 py-2 bg-green-500 text-white text-xs rounded hover:bg-green-600">
                            📈 Progress
                        </button>

                        @if($production->project?->id)
                            <button 
                                @click="openExpense = true; projectId = {{ $production->project->id }}"
                                class="flex-1 px-3 py-2 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600">
                                💸 Expense
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $productions->withQueryString()->links() }}</div>
    @else
        <div class="text-center py-10 text-gray-500 dark:text-gray-400">
            📭 Belum ada project yang masuk ke produksi.
        </div>
    @endif

    {{-- 🔍 Modal Detail (tetap seperti sebelumnya) --}}
    <div 
        x-cloak 
        x-show="openDetail" 
        x-transition 
        class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-600">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">🔍 Detail Produksi</h2>
                <button @click="openDetail = false" class="text-gray-600 dark:text-gray-300 hover:text-red-500">❌</button>
            </div>
            {{-- tetap pakai iframe --}}
            <iframe :src="'{{ url('produksi') }}/' + detailId" class="w-full h-[80vh] border-0"></iframe>
        </div>
    </div>

    {{-- 📈 Modal Progress (pakai AJAX + SweetAlert2) --}}
    <div 
        x-cloak 
        x-show="openProgress" 
        x-transition 
        class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-lg w-full overflow-y-auto max-h-[90vh]">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-600">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">📈 Update Progress Produksi</h2>
                <button @click="openProgress = false" class="text-gray-600 dark:text-gray-300 hover:text-red-500">❌</button>
            </div>

            <form id="formAddProgress" method="POST" :action="'{{ url('produksi') }}/' + productionId + '/progress'" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <input type="text" name="title" required placeholder="Judul Progress" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                <select name="status" required class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                    <option value="pending">⏳ Pending</option>
                    <option value="in_progress">⚙️ Sedang Dikerjakan</option>
                    <option value="done">✅ Selesai</option>
                </select>
                <input type="number" name="ready_qty" required min="0" placeholder="Jumlah Selesai (pcs)" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                <textarea name="note" rows="3" placeholder="Catatan" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white"></textarea>
                <input type="file" name="photo" accept="image/*" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">

                <div class="flex justify-end gap-2 pt-4 border-t dark:border-gray-600">
                    <button type="button" @click="openProgress = false" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 text-sm">❌ Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">✅ Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 💸 Modal Expense (pakai AJAX juga) --}}
    <div 
        x-cloak 
        x-show="openExpense" 
        x-transition 
        class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg max-w-2xl w-full overflow-y-auto max-h-[90vh]">
            <div class="flex justify-between items-center p-4 border-b dark:border-gray-600">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">💸 Tambah Pengeluaran</h2>
                <button @click="openExpense = false" class="text-gray-600 dark:text-gray-300 hover:text-red-500">❌</button>
            </div>

            <form id="formAddExpense" method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="project_id" :value="projectId">

                <select name="category" required class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                    <option value="">- Pilih Kategori -</option>
                    @foreach($categories ?? ['Produksi','Marketing Share','Operasional','Lainnya'] as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="fund_source" required class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                    <option value="">- Pilih Sumber Dana -</option>
                    <option value="Talangan Pribadi">Talangan Pribadi</option>
                    <option value="Pinjam SM">Pinjam SM</option>
                    <option value="Pinjam Bos">Pinjam Bos</option>
                </select>
                <input type="text" name="description" required placeholder="Keterangan" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                <input type="number" name="amount" required min="0" placeholder="Jumlah" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">
                <input type="file" name="receipt" accept="image/*,application/pdf" class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white">

                <div class="flex justify-end gap-2 pt-4 border-t dark:border-gray-600">
                    <button type="button" @click="openExpense = false" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 text-sm">❌ Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">✅ Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ✅ Script AJAX untuk Expense & Progress --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const handleAjax = (formId, closeEvent, successMsg) => {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', async e => {
            e.preventDefault();
            const formData = new FormData(form);

            Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();
                Swal.close();

                if (!res.ok) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Terjadi kesalahan.' });
                    return;
                }

                Swal.fire({ icon: 'success', title: 'Berhasil!', text: successMsg, timer: 2500, showConfirmButton: false });
                form.reset();
                window.dispatchEvent(new CustomEvent(closeEvent));
            } catch (err) {
                Swal.close();
                Swal.fire({ icon: 'error', title: 'Koneksi Gagal', text: 'Tidak dapat terhubung ke server.' });
            }
        });
    };

    handleAjax('formAddExpense', 'close-expense', 'Expense berhasil ditambahkan. Menunggu konfirmasi admin keuangan.');
    handleAjax('formAddProgress', 'close-progress', 'Progress berhasil disimpan!');
});
</script>
@endsection
