@extends('layouts.app')

@section('content')
<div class="container max-w-2xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">Edit Project</h1>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Client -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Client:</label>
            <div class="flex items-center space-x-2">
                <select name="client_id" class="w-full border rounded px-3 py-2" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" 
                            {{ $project->client_id == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
                <a href="{{ route('clients.create') }}" class="bg-blue-500 text-white px-3 py-2 rounded">
                    + Tambah Client
                </a>
            </div>
        </div>

        <!-- Produk -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Produk:</label>
            <div id="product-wrapper" class="space-y-2">
                @forelse($project->products as $index => $product)
                    <div class="grid grid-cols-12 gap-2 items-center product-row">
                        <div class="col-span-6">
                            <select name="products[{{ $index }}][id]" class="w-full border rounded px-3 py-2" required>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" 
                                        {{ $product->id == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-4">
                            <input type="number" name="products[{{ $index }}][quantity]" 
                                   value="{{ $product->pivot->quantity }}" 
                                   class="w-full border rounded px-3 py-2" min="1">
                        </div>
                        <div class="col-span-2 flex justify-end">
                            <button type="button" class="remove-product bg-red-500 text-white px-2 py-1 rounded">-</button>
                        </div>
                    </div>
                @empty
                    {{-- jika project belum punya produk --}}
                    <div class="grid grid-cols-12 gap-2 items-center product-row">
                        <div class="col-span-6">
                            <select name="products[0][id]" class="w-full border rounded px-3 py-2" required>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-4">
                            <input type="number" name="products[0][quantity]" value="1"
                                   class="w-full border rounded px-3 py-2" min="1">
                        </div>
                        <div class="col-span-2 flex justify-end">
                            <button type="button" class="remove-product bg-red-500 text-white px-2 py-1 rounded">-</button>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="mt-2 flex space-x-2">
                <button type="button" id="add-product" class="bg-green-500 text-white px-3 py-2 rounded">
                    + Tambah Produk
                </button>
                <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-3 py-2 rounded">
                    + Produk Baru
                </a>
            </div>
        </div>

        <!-- Nama Project -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Nama Project:</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" 
                   value="{{ old('name', $project->name) }}" required>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Deskripsi:</label>
            <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $project->description) }}</textarea>
        </div>

        <!-- Penawaran -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Penawaran (Rp):</label>
            <input type="number" name="offer" class="w-full border rounded px-3 py-2" 
                   value="{{ old('offer', $project->offer) }}">
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Status:</label>
            <select name="status" class="w-full border rounded px-3 py-2" required>
                @foreach(['pengajuan','negosiasi','deal','progress','completed','on_hold','cancelled'] as $status)
                    <option value="{{ $status }}" {{ $project->status === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tanggal -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Tanggal Mulai:</label>
            <input type="date" name="start_date" class="w-full border rounded px-3 py-2" 
                   value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-600">Tanggal Selesai:</label>
            <input type="date" name="end_date" class="w-full border rounded px-3 py-2" 
                   value="{{ old('end_date', $project->end_date?->format('Y-m-d')) }}">
        </div>

        <input type="hidden" name="user_id" value="{{ Auth::id() }}">

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let productIndex = {{ $project->products->count() ?: 1 }};

        // tambah produk baru
        document.getElementById('add-product').addEventListener('click', function () {
            const wrapper = document.getElementById('product-wrapper');
            const div = document.createElement('div');
            div.classList.add('grid', 'grid-cols-12', 'gap-2', 'items-center', 'product-row');
            div.innerHTML = `
                <div class="col-span-6">
                    <select name="products[${productIndex}][id]" class="w-full border rounded px-3 py-2" required>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-4">
                    <input type="number" name="products[${productIndex}][quantity]" value="1"
                           class="w-full border rounded px-3 py-2" min="1">
                </div>
                <div class="col-span-2 flex justify-end">
                    <button type="button" class="remove-product bg-red-500 text-white px-2 py-1 rounded">-</button>
                </div>
            `;
            wrapper.appendChild(div);
            productIndex++;
        });

        // hapus produk
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-product')) {
                e.target.closest('.product-row').remove();
            }
        });
    });
</script>
@endpush
