@extends('layouts.app')

@section('title', ' Laporan Keuangan')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">
         Dashboard Keuangan
    </h1>

    {{-- Dashboard Ringkas --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="p-4 bg-green-100 dark:bg-green-800 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Pemasukan</h3>
            <p class="text-xl font-bold text-green-700 dark:text-green-300">
                Rp {{ number_format($income, 0, ',', '.') }}
            </p>
        </div>
        <div class="p-4 bg-red-100 dark:bg-red-800 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Pengeluaran</h3>
            <p class="text-xl font-bold text-red-700 dark:text-red-300">
                Rp {{ number_format($expenses, 0, ',', '.') }}
            </p>
        </div>
        <div class="p-4 bg-blue-100 dark:bg-blue-800 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Laba Bersih</h3>
            <p class="text-xl font-bold text-blue-700 dark:text-blue-300">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </p>
        </div>
        <div class="p-4 bg-yellow-100 dark:bg-yellow-700 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Saldo Pajak</h3>
            <p class="text-xl font-bold text-yellow-700 dark:text-yellow-200">
                Rp {{ number_format($saldoPajak ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Menu Laporan Keuangan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Buku Besar --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-indigo-500 mr-2">book</span> Buku Besar
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Detail semua transaksi per akun.</p>
            <a href="{{ route('laporan.buku-besar') }}" 
               class="mt-3 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Lihat Laporan
            </a>
        </div>

        {{-- Neraca Saldo --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-indigo-500 mr-2">balance</span> Neraca Saldo
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Ringkasan saldo semua akun.</p>
            <a href="{{ route('laporan.neraca-saldo') }}" 
               class="mt-3 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Lihat Laporan
            </a>
        </div>

        {{-- Laba Rugi --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-green-500 mr-2">trending_up</span> Laba Rugi
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Ringkasan pendapatan dan biaya.</p>
            <a href="{{ route('laporan.laba-rugi') }}" 
               class="mt-3 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Lihat Laporan
            </a>
        </div>

        {{-- Neraca --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-blue-500 mr-2">account_balance</span> Neraca
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Posisi keuangan (Asset, Liabilitas, Ekuitas).</p>
            <a href="{{ route('laporan.neraca') }}" 
               class="mt-3 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Lihat Laporan
            </a>
        </div>

        {{-- Arus Kas --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-yellow-500 mr-2">swap_vert</span> Arus Kas
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Aliran masuk & keluar kas.</p>
            <a href="{{ route('laporan.arus-kas') }}" 
               class="mt-3 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Lihat Laporan
            </a>
        </div>

        {{-- Piutang --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-orange-500 mr-2">request_quote</span> Piutang
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Daftar invoice customer & status pembayaran.</p>
            <a href="{{ route('laporan.piutang') }}" 
               class="mt-3 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Lihat Laporan
            </a>
        </div>

        {{-- Hutang --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-red-500 mr-2">money_off</span> Hutang
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Daftar invoice supplier & jatuh tempo.</p>
            <a href="{{ route('laporan.hutang') }}" 
               class="mt-3 inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                Lihat Laporan
            </a>
        </div>

        {{-- Saldo Pajak --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow border-l-4 border-green-500 hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-green-600 mr-2">calculate</span> Saldo Pajak
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Laporan saldo pajak dipisahkan dari pembayaran project.</p>
            <a href="{{ route('laporan.saldo-pajak') }}" 
               class="mt-3 inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Lihat Laporan
            </a>
        </div>

        {{-- ✅ Tambahan: Expenses --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow border-l-4 border-red-500 hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-red-600 mr-2">request_quote</span> Expenses
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola & approval semua pengeluaran proyek.</p>
            <a href="{{ route('expenses.index') }}" 
               class="mt-3 inline-block px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Kelola Expenses
            </a>
        </div>
    </div>
</div>
@endsection
