@extends('layouts.app')

@section('content')
<div class="container max-w-2xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">Tambah Project</h1>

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

    <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Client -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Client:</label>
            <div class="flex items-center space-x-2">
                <select name="client_id" class="w-full border rounded px-3 py-2" required>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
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
            <div class="grid grid-cols-12 gap-2 items-center product-row">
                <div class="col-span-6">
                    <select name="products[0][id]" class="w-full border rounded px-3 py-2" required>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-4">
                    <input type="number" name="products[0][quantity]" value="1"
                           class="w-full border rounded px-3 py-2" min="1">
                </div>
                <div class="col-span-2 flex justify-end">
                    <a href="{{ route('products.create') }}" class="bg-blue-500 text-white px-2 py-1 rounded">
                        + Produk Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Nama Project -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Nama Project:</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ old('name') }}" required>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Deskripsi:</label>
            <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
        </div>

        <!-- Penawaran -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Penawaran (Rp):</label>
            <input type="number" name="offer" class="w-full border rounded px-3 py-2" value="{{ old('offer') }}">
        </div>

        <!-- Tanggal -->
        <div>
            <label class="block text-sm font-semibold text-gray-600">Tanggal Mulai:</label>
            <input type="date" name="start_date" class="w-full border rounded px-3 py-2" value="{{ old('start_date') }}">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-600">Tanggal Selesai:</label>
            <input type="date" name="end_date" class="w-full border rounded px-3 py-2" value="{{ old('end_date') }}">
        </div>

        <input type="hidden" name="user_id" value="{{ Auth::id() }}">

        <!-- Submit -->
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Kirim</button>
        </div>
    </form>
</div>
@endsection
