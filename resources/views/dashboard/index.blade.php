@extends('layouts.app')

@section('title', '📊 Dasbor')

@section('content')
<div class="p-4 lg:p-6 space-y-6">

    <!-- Ringkasan Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Total Pemasukan</p>
            <p class="text-xl font-bold text-green-600">
                Rp {{ number_format($income ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Pengeluaran Operasional</p>
            <p class="text-xl font-bold text-red-600">
                Rp {{ number_format($operationalExpenses ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Pengeluaran Marketing</p>
            <p class="text-xl font-bold text-purple-600">
                Rp {{ number_format($marketingExpenses ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Total Pengeluaran</p>
            <p class="text-xl font-bold text-red-800">
                Rp {{ number_format($expensesTotal ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Laba Kotor</p>
            <p class="text-xl font-bold text-blue-600">
                Rp {{ number_format($grossProfit ?? 0, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Laba Bersih</p>
            <p class="text-xl font-bold text-indigo-600">
                Rp {{ number_format($netProfit ?? 0, 0, ',', '.') }}
            </p>
        </div>

        {{-- Tambahan: hanya admin/super admin --}}
        @if($produksiCount !== null)
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Total Produksi</p>
            <p class="text-xl font-bold text-purple-600">
                {{ $produksiCount }}
            </p>
        </div>
        @endif

        @if($marketingCount !== null)
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">Jumlah Marketing</p>
            <p class="text-xl font-bold text-orange-600">
                {{ $marketingCount }}
            </p>
        </div>
        @endif
    </div>

    <!-- Detail Status Proyek -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">📌 Proyek Pengajuan</p>
            <p class="text-xl font-bold text-yellow-500">{{ $projectPengajuan ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">🤝 Proyek Negosiasi</p>
            <p class="text-xl font-bold text-blue-500">{{ $projectNegosiasi ?? 0 }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">✅ Proyek Deal</p>
            <p class="text-xl font-bold text-green-600">{{ $projectDeal ?? 0 }}</p>
        </div>
    </div>

    <!-- Ringkasan Komisi Marketing -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">💰 Total Komisi</p>
            <p class="text-xl font-bold text-indigo-500">
                Rp {{ number_format($komisiTotal ?? 0, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">✅ Komisi Dibayar</p>
            <p class="text-xl font-bold text-green-600">
                Rp {{ number_format($komisiPaid ?? 0, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <p class="text-sm text-gray-500">⏳ Komisi Belum Dibayar</p>
            <p class="text-xl font-bold text-red-500">
                Rp {{ number_format($komisiUnpaid ?? 0, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- Grafik Utama -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-sm">📊 Pemasukan vs Pengeluaran</h3>
            <canvas id="barChart"></canvas>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-sm">📈 Modal Kerja Bersih</h3>
            <canvas id="lineChart"></canvas>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-sm">💹 Ringkasan Laba Rugi</h3>
            <canvas id="profitLossChart"></canvas>
        </div>
    </div>

    <!-- Status Proyek Donut & Top Marketing -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-sm">📌 Status Proyek (Keseluruhan)</h3>
            <canvas id="projectStatusChart"></canvas>
        </div>

        <!-- Top Marketing -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80 overflow-y-auto">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-sm">🏆 Top Marketing Berdasarkan Omset</h3>
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($topMarketing ?? [] as $m)
                    <li class="py-2 flex justify-between items-center">
                        <span>{{ $m->name }}</span>
                        <span class="font-semibold text-green-600">Rp {{ number_format($m->omset, 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Belum ada data marketing</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Donat Pemasukan & Pengeluaran per Proyek -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pemasukan -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80 flex">
            <div class="w-1/2 pr-4 overflow-y-auto">
                <h3 class="text-gray-700 dark:text-gray-200 mb-3 font-semibold text-sm">💰 Pemasukan per Proyek</h3>
                <ul class="space-y-2 text-sm">
                    @php
                        $incomeColors = ['#16a34a','#22c55e','#4ade80','#86efac','#bbf7d0','#15803d','#65a30d','#84cc16'];
                    @endphp
                    @foreach(($projects ?? collect()) as $i => $project)
                        <li class="flex items-center justify-between">
                            <span class="flex items-center">
                                <span class="inline-block w-3 h-3 rounded-full mr-2"
                                      style="background-color: {{ $incomeColors[$i % count($incomeColors)] }}"></span>
                                {{ $project->name ?? '-' }}
                            </span>
                            <span class="font-semibold text-gray-700 dark:text-gray-300">
                                Rp {{ number_format($project->invoices_sum_amount ?? 0, 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="w-1/2 flex items-center justify-center">
                <canvas id="incomePie"></canvas>
            </div>
        </div>

        <!-- Pengeluaran -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow h-80 flex">
            <div class="w-1/2 pr-4 overflow-y-auto">
                <h3 class="text-gray-700 dark:text-gray-200 mb-3 font-semibold text-sm">📉 Pengeluaran per Proyek</h3>
                <ul class="space-y-2 text-sm">
                    @php
                        $expenseColors = ['#dc2626','#ef4444','#f87171','#fca5a5','#fecaca','#991b1b','#b91c1c','#fb7185'];
                    @endphp
                    @foreach(($projects ?? collect()) as $i => $project)
                        <li class="flex items-center justify-between">
                            <span class="flex items-center">
                                <span class="inline-block w-3 h-3 rounded-full mr-2"
                                      style="background-color: {{ $expenseColors[$i % count($expenseColors)] }}"></span>
                                {{ $project->name ?? '-' }}
                            </span>
                            <span class="font-semibold text-gray-700 dark:text-gray-300">
                                Rp {{ number_format($project->expenses_sum_amount ?? 0, 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="w-1/2 flex items-center justify-center">
                <canvas id="expensePie"></canvas>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <h3 class="text-gray-700 dark:text-gray-200 mb-3 font-semibold text-sm">🔔 Aktivitas Terbaru</h3>
        <ul class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse (($activities ?? collect()) as $act)
                <li class="py-2 flex justify-between items-center">
                    <a href="{{ $act->url ?? '#' }}" class="text-blue-600 hover:underline">
                        {{ $act->title ?? '-' }}
                    </a>
                    <span class="text-xs text-gray-400">
                        {{ $act->created_at?->diffForHumans() ?? '-' }}
                    </span>
                </li>
            @empty
                <li class="py-2 text-gray-500">Belum ada aktivitas</li>
            @endforelse
        </ul>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const bulan = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];

    const incomeChart = @json(($incomeChart ?? collect())->values());
    const expenseChart = @json(($expenseChart ?? collect())->values());

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: bulan,
            datasets: [
                { label: 'Pemasukan', data: incomeChart, backgroundColor: '#16a34a' },
                { label: 'Pengeluaran', data: expenseChart, backgroundColor: '#dc2626' }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels: bulan,
            datasets: [
                { label: 'Modal Kerja Bersih', data: incomeChart.map((v,i)=>v-(expenseChart[i]??0)), borderColor: '#2563eb', fill: false },
                { label: 'Total Pemasukan', data: incomeChart, borderColor: '#16a34a', fill: false }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('profitLossChart'), {
        type: 'bar',
        data: {
            labels: bulan,
            datasets: [
                { label: 'Pemasukan', data: incomeChart, backgroundColor: '#16a34a' },
                { label: 'Pengeluaran', data: expenseChart, backgroundColor: '#dc2626' },
                { label: 'Laba', data: incomeChart.map((v,i)=>v-(expenseChart[i]??0)), backgroundColor: '#2563eb' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { x: { stacked: true }, y: { stacked: true } }
        }
    });

    // Status Proyek
    const projectStatusLabels = @json(($projectStatus ?? collect())->keys());
    const projectStatusData = @json(($projectStatus ?? collect())->values());
    new Chart(document.getElementById('projectStatusChart'), {
        type: 'doughnut',
        data: {
            labels: projectStatusLabels,
            datasets: [{
                data: projectStatusData,
                backgroundColor: ['#3b82f6','#22c55e','#ef4444','#f59e0b','#8b5cf6']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Income Pie
    const incomeColors = ['#16a34a','#22c55e','#4ade80','#86efac','#bbf7d0','#15803d','#65a30d','#84cc16'];
    new Chart(document.getElementById('incomePie'), {
        type: 'doughnut',
        data: {
            labels: @json(($projects ?? collect())->pluck('name')),
            datasets: [{
                data: @json(($projects ?? collect())->pluck('invoices_sum_amount')),
                backgroundColor: incomeColors
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Expense Pie
    const expenseColors = ['#dc2626','#ef4444','#f87171','#fca5a5','#fecaca','#991b1b','#b91c1c','#fb7185'];
    new Chart(document.getElementById('expensePie'), {
        type: 'doughnut',
        data: {
            labels: @json(($projects ?? collect())->pluck('name')),
            datasets: [{
                data: @json(($projects ?? collect())->pluck('expenses_sum_amount')),
                backgroundColor: expenseColors
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endsection
