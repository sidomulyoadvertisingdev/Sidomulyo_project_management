@extends('layouts.app')

@section('title', 'Tambah Rule Marketing')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    
    <h1 class="text-2xl font-bold mb-6">➕ Tambah Rule Marketing</h1>

    <!-- Notifikasi Error -->
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Create -->
    <form action="{{ route('marketing_rules.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Pilih User Marketing -->
        <div>
            <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Pilih User Marketing
            </label>
            <select name="user_id" id="user_id" required
                    class="mt-1 block w-full rounded border-gray-300 dark:border-gray-600 
                           dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-blue-300">
                <option value="">-- Pilih Marketing --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Input Persentase -->
        <div>
            <label for="percentage" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Persentase Bagi Hasil (%)
            </label>
            <input type="number" name="percentage" id="percentage" min="0" max="100" step="0.1" required
                   value="{{ old('percentage') }}"
                   class="mt-1 block w-full rounded border-gray-300 dark:border-gray-600 
                          dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-blue-300">
        </div>

        <!-- Tombol -->
        <div class="flex justify-between">
            <a href="{{ route('marketing_rules.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                ⬅ Kembali
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
