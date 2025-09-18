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
            <select name="project_id"
                    class="w-full mt-2 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                    required>
                <option value="">-- Pilih Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Alamat Client --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Alamat Client</label>
            <textarea name="client_address" rows="3"
                      class="w-full mt-2 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                      placeholder="Masukkan alamat client" required></textarea>
        </div>

        {{-- Tanggal --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tanggal</label>
            <input type="date" name="date" value="{{ now()->toDateString() }}"
                   class="w-full mt-2 border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                   required>
        </div>

        {{-- Items --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">📝 Daftar Item</h3>
            <div id="items" class="space-y-3">
                <div class="grid grid-cols-12 gap-3 item-row">
                    <div class="col-span-7">
                        <input type="text" name="items[0][name]" placeholder="Nama Item"
                               class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                               required>
                    </div>
                    <div class="col-span-3">
                        <input type="number" name="items[0][qty]" placeholder="Qty" min="1"
                               class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                               required>
                    </div>
                    <div class="col-span-2 flex items-center justify-center">
                        <button type="button"
                                class="remove-item bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                            ✕
                        </button>
                    </div>
                </div>
            </div>
            <button type="button" id="add-item"
                    class="mt-4 bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-lg shadow">
                + Tambah Item
            </button>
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
    let index = 1;

    document.getElementById('add-item').addEventListener('click', function () {
        const wrapper = document.getElementById('items');
        const div = document.createElement('div');
        div.classList.add('grid', 'grid-cols-12', 'gap-3', 'item-row');
        div.innerHTML = `
            <div class="col-span-7">
                <input type="text" name="items[${index}][name]" placeholder="Nama Item"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                       required>
            </div>
            <div class="col-span-3">
                <input type="number" name="items[${index}][qty]" placeholder="Qty" min="1"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-gray-200"
                       required>
            </div>
            <div class="col-span-2 flex items-center justify-center">
                <button type="button"
                        class="remove-item bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                    ✕
                </button>
            </div>
        `;
        wrapper.appendChild(div);
        index++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-row').remove();
        }
    });
</script>
@endpush
@endsection
