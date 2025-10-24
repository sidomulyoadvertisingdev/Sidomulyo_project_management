@extends('admin.marketplace.layout')

@section('content')
<div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 flex items-center gap-2">
        🪙 Pengaturan Affiliate
    </h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg dark:bg-green-700 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.marketplace.affiliate.update', $affiliate->id ?? 1) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Komisi Default --}}
        <div>
            <label for="commission_percent" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                Komisi Default (%)
            </label>
            <div class="flex items-center gap-2">
                <input type="number" 
                       id="commission_percent" 
                       name="commission_percent" 
                       value="{{ old('commission_percent', $affiliate->commission_percent ?? 0) }}" 
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 rounded-lg 
                              bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 
                              focus:outline-none focus:ring-2 focus:ring-blue-500" 
                       required>
                <span class="text-gray-700 dark:text-gray-300 font-medium">%</span>
            </div>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Komisi ini akan digunakan sebagai komisi default affiliate untuk semua transaksi.
            </p>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-3 pt-4">
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
