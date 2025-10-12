@extends('layouts.crm')

@section('content')
<div class="container mx-auto p-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                ➕ Tambah Customer Baru
            </h3>
            <a href="{{ route('crm.customers.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition">
               <span class="material-icons text-sm mr-1">arrow_back</span>
               Kembali
            </a>
        </div>

        {{-- ✅ Pesan sukses --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 border border-green-300 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- ⚠️ Error validasi --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 border border-red-300 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('crm.customers.store') }}" class="space-y-5">
            @csrf

            {{-- Nama --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Nama Customer <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name"
                       value="{{ old('name') }}"
                       class="w-full border border-gray-300 dark:border-gray-700 rounded-md p-2 bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200 dark:focus:ring-blue-500"
                       placeholder="Masukkan nama lengkap customer" required>
                @error('name')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Nomor WhatsApp --}}
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Nomor WhatsApp <span class="text-red-500">*</span>
                </label>
                <input type="text" name="phone" id="phone"
                       value="{{ old('phone') }}"
                       class="w-full border border-gray-300 dark:border-gray-700 rounded-md p-2 bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200 dark:focus:ring-blue-500"
                       placeholder="contoh: 6281234567890" required>
                @error('phone')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Email
                </label>
                <input type="email" name="email" id="email"
                       value="{{ old('email') }}"
                       class="w-full border border-gray-300 dark:border-gray-700 rounded-md p-2 bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200 dark:focus:ring-blue-500"
                       placeholder="Alamat email (opsional)">
                @error('email')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Catatan --}}
            <div>
                <label for="note" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                    Catatan
                </label>
                <textarea name="note" id="note" rows="3"
                          class="w-full border border-gray-300 dark:border-gray-700 rounded-md p-2 bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 focus:ring focus:ring-blue-200 dark:focus:ring-blue-500"
                          placeholder="Tulis catatan tambahan...">{{ old('note') }}</textarea>
                @error('note')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ route('crm.customers.index') }}"
                   class="px-4 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded shadow transition">
                    💾 Simpan Customer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
