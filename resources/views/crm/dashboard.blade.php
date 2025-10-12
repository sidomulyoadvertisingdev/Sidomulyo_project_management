@extends('layouts.crm')

@section('title', 'CRM Dashboard')
@section('header', 'CRM Dashboard')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">📊 CRM Dashboard</h2>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 border border-green-300 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- ✅ Ringkasan Data --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="p-6 bg-white dark:bg-gray-800 shadow rounded-lg flex items-center justify-between">
            <div>
                <h4 class="text-sm text-gray-500 dark:text-gray-400 uppercase">Total Customers</h4>
                <p class="text-2xl font-bold text-gray-700 dark:text-gray-100">
                    {{ \App\Models\Customer::count() }}
                </p>
            </div>
            <span class="material-icons text-4xl text-blue-500">people</span>
        </div>

        <div class="p-6 bg-white dark:bg-gray-800 shadow rounded-lg flex items-center justify-between">
            <div>
                <h4 class="text-sm text-gray-500 dark:text-gray-400 uppercase">Total Chat</h4>
                <p class="text-2xl font-bold text-gray-700 dark:text-gray-100">
                    {{ \App\Models\Message::count() }}
                </p>
            </div>
            <span class="material-icons text-4xl text-green-500">chat</span>
        </div>

        <div class="p-6 bg-white dark:bg-gray-800 shadow rounded-lg flex items-center justify-between">
            <div>
                <h4 class="text-sm text-gray-500 dark:text-gray-400 uppercase">Total Produk</h4>
                <p class="text-2xl font-bold text-gray-700 dark:text-gray-100">
                    {{ \App\Models\Product::count() }}
                </p>
            </div>
            <span class="material-icons text-4xl text-yellow-500">inventory_2</span>
        </div>
    </div>

    {{-- ✅ Menu Navigasi --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Customers --}}
        <a href="{{ route('crm.customers.index') }}"
           class="group block p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition duration-300 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center mb-3">
                <span class="material-icons text-blue-500 text-3xl mr-3">people</span>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Daftar Customers</h3>
            </div>
            <p class="text-gray-600 dark:text-gray-400 text-sm group-hover:text-gray-800 dark:group-hover:text-gray-200">
                Lihat dan kelola data pelanggan Anda dengan mudah.
            </p>
        </a>

        {{-- Chat --}}
        <a href="{{ route('crm.chat.index') }}"
           class="group block p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition duration-300 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center mb-3">
                <span class="material-icons text-green-500 text-3xl mr-3">chat</span>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Chat</h3>
            </div>
            <p class="text-gray-600 dark:text-gray-400 text-sm group-hover:text-gray-800 dark:group-hover:text-gray-200">
                Pantau percakapan WhatsApp dengan pelanggan secara langsung.
            </p>
        </a>

        {{-- Kirim Produk --}}
        <a href="{{ route('crm.whatsapp.index') }}"
           class="group block p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition duration-300 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center mb-3">
                <span class="material-icons text-yellow-500 text-3xl mr-3">send</span>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Kirim Produk</h3>
            </div>
            <p class="text-gray-600 dark:text-gray-400 text-sm group-hover:text-gray-800 dark:group-hover:text-gray-200">
                Bagikan detail produk langsung ke pelanggan melalui WhatsApp.
            </p>
        </a>
    </div>

    {{-- Footer --}}
    <div class="mt-10 text-center text-gray-500 dark:text-gray-400 text-sm">
        <p>CRM System © {{ date('Y') }} - Dikelola dengan ❤️ oleh Tim Anda</p>
    </div>
</div>
@endsection
