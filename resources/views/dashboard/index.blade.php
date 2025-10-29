@extends('layouts.app')

@section('title', '📊 Dasbor')

@section('content')
<div class="p-4 lg:p-6 space-y-6">

    {{-- FILTER RANGE TANGGAL --}}
    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-4 bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <div>
            <label class="block text-xs text-gray-500">Dari</label>
            <input type="date" name="from" value="{{ $from?->toDateString() ?? request('from', now()->startOfMonth()->toDateString()) }}"
                   class="border rounded px-2 py-1 text-sm dark:bg-gray-700 dark:text-gray-100">
        </div>
        <div>
            <label class="block text-xs text-gray-500">Sampai</label>
            <input type="date" name="to" value="{{ $to?->toDateString() ?? request('to', now()->endOfMonth()->toDateString()) }}"
                   class="border rounded px-2 py-1 text-sm dark:bg-gray-700 dark:text-gray-100">
        </div>
        <div>
            <label class="block text-xs">&nbsp;</label>
            <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded text-sm">Terapkan</button>
        </div>

        <div class="ml-auto text-xs text-gray-500">
            Periode:
            <strong>{{ \Carbon\Carbon::parse($from ?? request('from'))->format('d M Y') }}</strong>
            —
            <strong>{{ \Carbon\Carbon::parse($to ?? request('to'))->format('d M Y') }}</strong>
        </div>
    </form>

    {{-- GRUP WIDGET UTAMA --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">

        {{-- PENJUALAN --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h3 class="font-semibold text-sm text-gray-700 dark:text-gray-200 mb-3">Penjualan</h3>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Total Pemasukan</span>
                    <span class="font-semibold text-green-600">
                        Rp {{ number_format($totalPemasukan ?? $income ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Total Pengeluaran</span>
                    <span class="font-semibold text-red-600">
                        Rp {{ number_format($expensesTotal ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Laba Kotor</span>
                    <span class="font-semibold text-blue-600">
                        Rp {{ number_format($grossProfit ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Laba Bersih</span>
                    <span class="font-semibold text-indigo-600">
                        Rp {{ number_format($netProfit ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="border-t pt-3 mt-2 flex justify-between font-bold">
                    <span>Total Keuntungan</span>
                    <span>Rp {{ number_format($netProfit ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- PENGELUARAN --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h3 class="font-semibold text-sm text-gray-700 dark:text-gray-200 mb-3">Pengeluaran</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Produksi</span>
                    <span class="font-semibold text-gray-700">
                        Rp {{ number_format($operationalExpenses ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Gaji Karyawan</span>
                    <span class="font-semibold text-gray-700">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Marketing</span>
                    <span class="font-semibold text-purple-600">
                        Rp {{ number_format($marketingExpenses ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- LAPORAN PROYEK --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h3 class="font-semibold text-sm text-gray-700 dark:text-gray-200 mb-3">Laporan Proyek</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Proyek Pengajuan</span>
                    <span class="font-semibold text-yellow-500">{{ $projectPengajuan ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Proyek Negosiasi</span>
                    <span class="font-semibold text-blue-500">{{ $projectNegosiasi ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Proyek Deal</span>
                    <span class="font-semibold text-green-600">{{ $projectDeal ?? 0 }}</span>
                </div>
            </div>
        </div>

        {{-- KOMISI MARKETING --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h3 class="font-semibold text-sm text-gray-700 dark:text-gray-200 mb-3">Komisi Marketing</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Komisi</span>
                    <span class="font-semibold text-indigo-500">
                        Rp {{ number_format($komisiTotal ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Komisi Dibayar</span>
                    <span class="font-semibold text-green-600">
                        Rp {{ number_format($komisiPaid ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Komisi Belum Dibayar</span>
                    <span class="font-semibold text-red-500">
                        Rp {{ number_format($komisiUnpaid ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- STATUS PENAGIHAN --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 lg:col-span-2">
            <h3 class="font-semibold text-sm text-gray-700 dark:text-gray-200 mb-3">Status Penagihan</h3>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="flex flex-col border-r pr-3">
                    <span class="text-gray-500 mb-1">Total Tagihan</span>
                    <span class="font-semibold text-blue-600">
                        Rp {{ number_format($totalTagihan ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex flex-col">
                    <span class="text-gray-500 mb-1">Total Dibayar</span>
                    <span class="font-semibold text-green-600">
                        Rp {{ number_format($totalDibayar ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex flex-col border-r pr-3">
                    <span class="text-gray-500 mb-1">Sisa Tagihan</span>
                    <span class="font-semibold text-red-500">
                        Rp {{ number_format($totalSisaTagihan ?? 0, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex flex-col">
                    <span class="text-gray-500 mb-1">Invoice Belum Selesai</span>
                    <span class="font-semibold text-orange-500">{{ $invoiceBelumSelesai ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Pemasukan vs Pengeluaran</h4>
            <canvas id="barChart"></canvas>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Modal Kerja Bersih</h4>
            <canvas id="lineChart"></canvas>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Ringkasan Laba Rugi</h4>
            <canvas id="profitLossChart"></canvas>
        </div>
    </div>

    {{-- STATUS PROYEK + TOP MARKETING --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Status Proyek (Keseluruhan)</h4>
            <canvas id="projectStatusChart"></canvas>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80 overflow-y-auto">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">🏆 Top Marketing Berdasarkan Omset</h4>
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($topMarketing ?? [] as $m)
                    <li class="py-2 flex justify-between">
                        <span>{{ $m->name }}</span>
                        <span class="font-semibold text-green-600">
                            Rp {{ number_format($m->omset ?? 0, 0, ',', '.') }}
                        </span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Belum ada data marketing</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- 📦 PRODUKSI BERDASARKAN STATUS --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        {{-- Pending --}}
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">🔴 Produksi Pending</h4>
            <ul class="divide-y divide-gray-200 dark:divide-gray-700 text-sm max-h-64 overflow-y-auto">
                @forelse($produksiPending ?? [] as $item)
                    <li class="py-2 flex justify-between items-center">
                        <span>{{ $item->project->name ?? 'Tanpa Nama Proyek' }}</span>
                        <span class="text-red-500 font-semibold">{{ ucfirst($item->status) }}</span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Tidak ada produksi pending</li>
                @endforelse
            </ul>
        </div>

        {{-- Progres --}}
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">🟡 Produksi Progres</h4>
            <ul class="divide-y divide-gray-200 dark:divide-gray-700 text-sm max-h-64 overflow-y-auto">
                @forelse($produksiProgres ?? [] as $item)
                    <li class="py-2 flex justify-between items-center">
                        <span>{{ $item->project->name ?? 'Tanpa Nama Proyek' }}</span>
                        <span class="text-yellow-500 font-semibold">{{ ucfirst($item->status) }}</span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Tidak ada produksi progres</li>
                @endforelse
            </ul>
        </div>

        {{-- Selesai --}}
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">🟢 Produksi Selesai</h4>
            <ul class="divide-y divide-gray-200 dark:divide-gray-700 text-sm max-h-64 overflow-y-auto">
                @forelse($produksiSelesai ?? [] as $item)
                    <li class="py-2 flex justify-between items-center">
                        <span>{{ $item->project->name ?? 'Tanpa Nama Proyek' }}</span>
                        <span class="text-green-600 font-semibold">{{ ucfirst($item->status) }}</span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Tidak ada produksi selesai</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($labels ?? []);
    const incomeData = @json($chartIncome ?? []);
    const expenseData = @json($chartExpense ?? []);
    const profitData = incomeData.map((v, i) => (v || 0) - (expenseData[i] || 0));

    const projectStatusLabels = @json(($projectStatus ?? collect())->keys());
    const projectStatusData = @json(($projectStatus ?? collect())->values());
    const projectNames = @json(($projects ?? collect())->pluck('name'));
    const projectIncome = @json(($projects ?? collect())->pluck('invoices_sum_amount'));
    const projectExpense = @json(($projects ?? collect())->pluck('expenses_sum_amount'));

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: { labels, datasets: [
            { label: 'Pemasukan', data: incomeData, backgroundColor: '#16a34a' },
            { label: 'Pengeluaran', data: expenseData, backgroundColor: '#dc2626' }
        ]},
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: { labels, datasets: [
            { label: 'Modal Kerja Bersih', data: profitData, borderColor: '#2563eb', fill: false },
            { label: 'Pemasukan', data: incomeData, borderColor: '#16a34a', fill: false }
        ]},
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('profitLossChart'), {
        type: 'bar',
        data: { labels, datasets: [
            { label: 'Pemasukan', data: incomeData, backgroundColor: '#16a34a' },
            { label: 'Pengeluaran', data: expenseData, backgroundColor: '#dc2626' },
            { label: 'Laba', data: profitData, backgroundColor: '#2563eb' }
        ]},
        options: { responsive: true, maintainAspectRatio: false, scales: { x: { stacked: true }, y: { stacked: true } } }
    });

    new Chart(document.getElementById('projectStatusChart'), {
        type: 'doughnut',
        data: { labels: projectStatusLabels, datasets: [{
            data: projectStatusData, backgroundColor: ['#3b82f6','#22c55e','#ef4444','#f59e0b','#8b5cf6']
        }]},
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endsection
