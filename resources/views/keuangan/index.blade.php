@extends('layouts.app')

@section('title', ' Laporan Keuangan')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">
         Dashboard Keuangan
    </h1>

    {{-- Dashboard Ringkas --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-10">
        {{-- Pemasukan --}}
        <div class="p-4 bg-green-100 dark:bg-green-800 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Pemasukan</h3>
            <p class="text-xl font-bold text-green-700 dark:text-green-300">
                Rp {{ number_format($income, 0, ',', '.') }}
            </p>
        </div>

        {{-- Pengeluaran Operasional --}}
        <div class="p-4 bg-red-100 dark:bg-red-800 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Pengeluaran (Operasional)</h3>
            <p class="text-xl font-bold text-red-700 dark:text-red-300">
                Rp {{ number_format($operationalExpenses ?? 0, 0, ',', '.') }}
            </p>
        </div>

        {{-- Pengeluaran Marketing --}}
        <div class="p-4 bg-purple-100 dark:bg-purple-800 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Pengeluaran Marketing</h3>
            <p class="text-xl font-bold text-purple-700 dark:text-purple-300">
                Rp {{ number_format($marketingExpenses ?? 0, 0, ',', '.') }}
            </p>
        </div>

        {{-- Total Pengeluaran --}}
        <div class="p-4 bg-red-200 dark:bg-red-700 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Total Pengeluaran</h3>
            <p class="text-xl font-bold text-red-800 dark:text-red-200">
                Rp {{ number_format($expensesTotal ?? 0, 0, ',', '.') }}
            </p>
        </div>

        {{-- Laba Bersih --}}
        <div class="p-4 bg-blue-100 dark:bg-blue-800 rounded-lg shadow hover:scale-105 transition">
            <h3 class="text-sm text-gray-600 dark:text-gray-300">Laba Bersih</h3>
            <p class="text-xl font-bold text-blue-700 dark:text-blue-300">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Grafik Donut Breakdown Pengeluaran --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-4 font-semibold text-sm">📊 Breakdown Pengeluaran</h3>
            <canvas id="expenseBreakdown"></canvas>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow h-80 overflow-y-auto">
            <h3 class="text-gray-700 dark:text-gray-200 mb-4 font-semibold text-sm">📑 Detail Pengeluaran</h3>
            <ul class="space-y-2 text-sm">
                <li class="flex justify-between items-center">
                    <span class="flex items-center">
                        <span class="inline-block w-3 h-3 rounded-full mr-2 bg-red-500"></span>
                        Operasional
                    </span>
                    <span class="font-semibold text-gray-700 dark:text-gray-300">
                        Rp {{ number_format($operationalExpenses ?? 0, 0, ',', '.') }}
                    </span>
                </li>
                <li class="flex justify-between items-center">
                    <span class="flex items-center">
                        <span class="inline-block w-3 h-3 rounded-full mr-2 bg-purple-500"></span>
                        Marketing
                    </span>
                    <span class="font-semibold text-gray-700 dark:text-gray-300">
                        Rp {{ number_format($marketingExpenses ?? 0, 0, ',', '.') }}
                    </span>
                </li>
                <li class="flex justify-between items-center border-t pt-2 mt-2">
                    <span class="font-semibold">Total</span>
                    <span class="font-bold text-red-600">
                        Rp {{ number_format($expensesTotal ?? 0, 0, ',', '.') }}
                    </span>
                </li>
            </ul>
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

        {{-- ✅ Expenses --}}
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

        {{-- ✅ Marketing Shares --}}
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow border-l-4 border-purple-500 hover:shadow-lg transition">
            <h5 class="text-lg font-semibold flex items-center">
                <span class="material-icons text-purple-600 mr-2">payments</span> Marketing Shares
            </h5>
            <p class="text-sm text-gray-500 dark:text-gray-400">Kelola pembayaran hasil bagi marketing.</p>
            <a href="{{ route('marketing_shares.index') }}" 
               class="mt-3 inline-block px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                Kelola Marketing Shares
            </a>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('expenseBreakdown').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Operasional', 'Marketing'],
            datasets: [{
                data: [
                    {{ $operationalExpenses ?? 0 }},
                    {{ $marketingExpenses ?? 0 }}
                ],
                backgroundColor: ['#ef4444','#8b5cf6']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endsection
