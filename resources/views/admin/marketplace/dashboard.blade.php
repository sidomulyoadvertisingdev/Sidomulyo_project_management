@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
        🛍️ Dashboard Marketplace
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Produk Marketplace -->
        <div class="bg-blue-600 text-white rounded-lg p-4 shadow">
            <h2 class="text-lg font-semibold">Produk Marketplace</h2>
            <p class="text-3xl font-bold mt-2">{{ $marketplaceCount ?? 0 }}</p>
        </div>

        <!-- Produk Reseller -->
        <div class="bg-green-600 text-white rounded-lg p-4 shadow">
            <h2 class="text-lg font-semibold">Produk Reseller</h2>
            <p class="text-3xl font-bold mt-2">{{ $resellerCount ?? 0 }}</p>
        </div>

        <!-- Jumlah Reseller -->
        <div class="bg-yellow-500 text-white rounded-lg p-4 shadow">
            <h2 class="text-lg font-semibold">Reseller</h2>
            <p class="text-3xl font-bold mt-2">{{ $resellerUserCount ?? 0 }}</p>
        </div>

        <!-- Jumlah Order -->
        <div class="bg-indigo-600 text-white rounded-lg p-4 shadow">
            <h2 class="text-lg font-semibold">Total Order</h2>
            <p class="text-3xl font-bold mt-2">{{ $orderCount ?? 0 }}</p>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">📊 Statistik Singkat</h2>
        <p class="text-gray-600 dark:text-gray-300">
            Gunakan menu di sidebar untuk mengelola produk marketplace, reseller, domain, dan pengaturan lainnya.
        </p>
    </div>
</div>
@endsection
