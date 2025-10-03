@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">+ Tambah Pengeluaran</h1>

    <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        {{-- Project --}}
        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Project</label>
            <select name="project_id" required
                class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:bg-gray-700 dark:text-white">
                <option value="">- Pilih Project -</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Kategori Pengeluaran --}}
        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori Pengeluaran</label>
            <select name="category" id="category" required
                class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:bg-gray-700 dark:text-white"
                onchange="toggleBukti()">
                <option value="">- Pilih Kategori -</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>

        {{-- Sumber Dana --}}
        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Sumber Dana</label>
            <select name="fund_source" required
                class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:bg-gray-700 dark:text-white">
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
                class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:bg-gray-700 dark:text-white">
        </div>

        {{-- Jumlah --}}
        <div>
            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Jumlah</label>
            <input type="number" name="amount" required min="0"
                class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none dark:bg-gray-700 dark:text-white">
        </div>

        {{-- Bukti Pembelanjaan (muncul jika kategori Produksi atau Mobilitas) --}}
        <div id="bukti-container" class="hidden">
            <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Bukti Pembelanjaan</label>
            <input type="file" name="receipt" accept="image/*,application/pdf"
                class="w-full border rounded px-3 py-2 dark:bg-gray-700 dark:text-white" onchange="previewFile(event)">
            
            {{-- Preview image --}}
            <div id="preview" class="mt-3 hidden">
                <p class="text-sm text-gray-500 mb-1">Preview:</p>
                <img id="preview-img" class="h-40 rounded border shadow">
            </div>
        </div>

        {{-- Submit Button --}}
        <div>
            <button type="submit" 
                class="px-5 py-2 bg-green-600 text-white font-semibold rounded hover:bg-green-700 transition">
                🚀 Ajukan
            </button>
        </div>
    </form>
</div>

{{-- Script untuk preview bukti & toggle --}}
<script>
    function toggleBukti() {
        const category = document.getElementById('category').value;
        const buktiContainer = document.getElementById('bukti-container');
        if (category === 'Produksi' || category === 'Mobilitas') {
            buktiContainer.classList.remove('hidden');
        } else {
            buktiContainer.classList.add('hidden');
        }
    }

    function previewFile(event) {
        const file = event.target.files[0];
        const previewContainer = document.getElementById('preview');
        const previewImg = document.getElementById('preview-img');

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('hidden');
        }
    }
</script>
@endsection
