@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100">👤 Tambah Client</h1>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('clients.store') }}" class="space-y-5">
        @csrf

        {{-- Nama --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Nama <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full mt-1 border rounded px-3 py-2 focus:ring focus:ring-blue-200"
                   placeholder="Nama client" required>
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full mt-1 border rounded px-3 py-2 focus:ring focus:ring-blue-200"
                   placeholder="contoh@email.com">
        </div>

        {{-- Phone --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">No. Telepon</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                   class="w-full mt-1 border rounded px-3 py-2 focus:ring focus:ring-blue-200"
                   placeholder="08xxxxxxxxxx">
        </div>

        {{-- NPWP --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                NPWP <span class="text-red-500">*</span>
            </label>
            <input type="text" name="npwp" value="{{ old('npwp') }}"
                   class="w-full mt-1 border rounded px-3 py-2 focus:ring focus:ring-blue-200"
                   placeholder="Nomor NPWP perusahaan" required>
        </div>

        {{-- Nomor Kontak Finance --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Nomor Kontak Finance <span class="text-red-500">*</span>
            </label>
            <input type="text" name="finance_contact" value="{{ old('finance_contact') }}"
                   class="w-full mt-1 border rounded px-3 py-2 focus:ring focus:ring-blue-200"
                   placeholder="Nomor telepon/HP penanggung jawab finance" required>
        </div>

        {{-- Alamat --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Alamat</label>
            <textarea name="address" rows="3"
                      class="w-full mt-1 border rounded px-3 py-2 focus:ring focus:ring-blue-200"
                      placeholder="Alamat lengkap">{{ old('address') }}</textarea>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
