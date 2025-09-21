@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-8 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        📦 Buat Surat Jalan
    </h1>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg border border-red-300">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('delivery_notes.store') }}" class="space-y-6">
        @csrf

        {{-- Project --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Project</label>
            <select id="projectSelect" name="project_id"
                    class="w-full mt-2 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                    required>
                <option value="">-- Pilih Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ old('project_id') == $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Alamat Client --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Alamat Client</label>
            <textarea name="client_address" rows="3"
                      class="w-full mt-2 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                      placeholder="Masukkan alamat client" required>{{ old('client_address') }}</textarea>
        </div>

        {{-- Tanggal --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tanggal</label>
            <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                   class="w-full mt-2 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                   required>
        </div>

        {{-- Items --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">📝 Daftar Item</h3>
            <table class="w-full border text-sm" id="itemsTable">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="border px-2 py-1">Produk</th>
                        <th class="border px-2 py-1 text-center">Dipesan</th>
                        <th class="border px-2 py-1 text-center">Sudah Dikirim</th>
                        <th class="border px-2 py-1 text-center">Dikirim Sekarang</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Akan diisi otomatis via JS --}}
                </tbody>
            </table>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-2 rounded-lg shadow">
                💾 Simpan & Generate Surat Jalan
            </button>
        </div>
    </form>
</div>

{{-- Script --}}
@push('scripts')
<script>
document.getElementById('projectSelect').addEventListener('change', function() {
    let projectId = this.value;
    let tbody = document.querySelector("#itemsTable tbody");
    tbody.innerHTML = "";

    if (!projectId) return;

    fetch(`/api/projects/${projectId}/items`)
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center py-3 text-gray-500">
                            Tidak ada item untuk project ini
                        </td>
                    </tr>
                `;
                return;
            }

            data.forEach((item, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td class="border px-2 py-1">
                            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                            ${item.product_name}
                        </td>
                        <td class="border px-2 py-1 text-center">${item.ordered_qty}</td>
                        <td class="border px-2 py-1 text-center">${item.delivered_qty}</td>
                        <td class="border px-2 py-1 text-center">
                            <input type="number" name="items[${index}][qty]" 
                                   min="0" max="${item.remaining_qty}" value="0"
                                   class="w-20 border rounded px-2 py-1 text-center">
                        </td>
                    </tr>
                `;
            });
        })
        .catch(err => {
            console.error(err);
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center py-3 text-red-500">
                        Gagal memuat data item
                    </td>
                </tr>
            `;
        });
});
</script>
@endpush
@endsection
