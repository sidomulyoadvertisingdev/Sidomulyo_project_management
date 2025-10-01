@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-8 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        📦 Buat Surat Jalan Baru
    </h1>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg border border-green-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg border border-red-300">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('delivery_notes.store') }}" class="space-y-6" id="suratJalanForm">
        @csrf

        {{-- Project --}}
        <div>
            <label for="projectSelect" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Project <span class="text-red-500">*</span>
            </label>
            <select id="projectSelect" name="project_id"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 transition"
                    required>
                <option value="">-- Pilih Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                            {{ old('project_id') == $project->id ? 'selected' : '' }}>
                        {{ $project->name }} ({{ $project->client->name ?? 'N/A' }})
                    </option>
                @endforeach
            </select>
            @error('project_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Alamat Client --}}
        <div>
            <label for="client_address" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Alamat Client <span class="text-red-500">*</span>
            </label>
            <textarea id="client_address" name="client_address" rows="3"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 transition"
                      placeholder="Masukkan alamat lengkap client (termasuk kota dan kode pos)"
                      required>{{ old('client_address') }}</textarea>
            @error('client_address')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal --}}
        <div>
            <label for="date" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Tanggal Pengiriman <span class="text-red-500">*</span>
            </label>
            <input type="date" id="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 transition"
                   min="{{ now()->toDateString() }}" required>
            @error('date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Items --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3 flex items-center gap-2">
                📝 Daftar Item / Produk
            </h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                Produk akan otomatis muncul sesuai project yang dipilih.
            </p>
            <div class="relative">
                <table class="w-full border-collapse border border-gray-300 dark:border-gray-600 text-sm" id="itemsTable">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="border px-4 py-2 text-left">Produk</th>
                            <th class="border px-4 py-2 text-center">Jumlah</th>
                            <th class="border px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemsTbody">
                        <tr>
                            <td colspan="3" class="border px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="material-icons text-4xl text-gray-300">inventory</span>
                                    <span>Produk akan muncul setelah pilih project</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @error('items.*.qty')
                <p class="mt-1 text-sm text-red-600">Jumlah dikirim tidak valid untuk salah satu item.</p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="flex justify-end gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('delivery_notes.index') }}" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 transition">
                ❌ Batal
            </a>
            <button type="submit" id="submitBtn"
                    class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white px-8 py-2 rounded-lg shadow transition flex items-center gap-2"
                    disabled>
                <span class="material-icons">send</span>
                Simpan & Generate Surat Jalan
            </button>
        </div>
    </form>
</div>

{{-- Script langsung --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbody = document.getElementById('itemsTbody');
    const projectSelect = document.getElementById('projectSelect');
    const submitBtn = document.getElementById('submitBtn');

    function renderProducts(items) {
        tbody.innerHTML = '';
        if (items.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="border px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                        <span>Tidak ada produk di project ini</span>
                    </td>
                </tr>
            `;
            submitBtn.disabled = true;
            return;
        }

        items.forEach((item, index) => {
            const row = document.createElement('tr');
            row.classList.add('hover:bg-gray-50', 'dark:hover:bg-gray-700');
            row.innerHTML = `
                <td class="border px-4 py-2">
                    <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                    <input type="text" name="items[${index}][name]" value="${item.name}" 
                           class="w-full border rounded px-2 py-1 bg-gray-100" readonly>
                </td>
                <td class="border px-4 py-2 text-center">
                    <input type="number" name="items[${index}][qty]" min="1" value="${item.qty}" 
                           class="w-24 border rounded px-2 py-1 text-center focus:ring-2 focus:ring-blue-500" required>
                </td>
                <td class="border px-4 py-2 text-center">
                    <button type="button" class="removeBtn bg-red-600 text-white px-2 py-1 rounded">Hapus</button>
                </td>
            `;
            tbody.appendChild(row);
        });

        submitBtn.disabled = false;
    }

    projectSelect.addEventListener('change', function() {
        const projectId = this.value;
        if (!projectId) {
            tbody.innerHTML = `<tr>
                <td colspan="3" class="border px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                    <span>Pilih project untuk melihat produk</span>
                </td>
            </tr>`;
            submitBtn.disabled = true;
            return;
        }

        fetch(`/projects/${projectId}/products`)
            .then(res => res.json())
            .then(data => renderProducts(data))
            .catch(err => {
                console.error(err);
                alert('Gagal memuat produk');
            });
    });

    tbody.addEventListener('click', function(e) {
        if (e.target.classList.contains('removeBtn')) {
            e.target.closest('tr').remove();
            if (tbody.children.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3" class="border px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                            <span>Tidak ada produk di project ini</span>
                        </td>
                    </tr>
                `;
                submitBtn.disabled = true;
            }
        }
    });
});
</script>
@endsection
