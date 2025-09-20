@extends('layouts.app')

@section('title', '📊 Dasbor')

@section('content')
<div class="p-4 lg:p-6 space-y-6">


    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-full shadow text-center">
            <p class="text-xs sm:text-sm text-gray-500">Total Pemasukan</p>
            <p class="text-base sm:text-lg lg:text-xl font-bold text-green-600">
                Rp {{ number_format($income, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-full shadow text-center">
            <p class="text-xs sm:text-sm text-gray-500">Total Pengeluaran</p>
            <p class="text-base sm:text-lg lg:text-xl font-bold text-red-600">
                Rp {{ number_format($expenses, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-full shadow text-center">
            <p class="text-xs sm:text-sm text-gray-500">Laba Kotor</p>
            <p class="text-base sm:text-lg lg:text-xl font-bold text-blue-600">
                Rp {{ number_format($grossProfit, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-full shadow text-center">
            <p class="text-xs sm:text-sm text-gray-500">Laba Bersih</p>
            <p class="text-base sm:text-lg lg:text-xl font-bold text-indigo-600">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- Area Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Bar: Pemasukan vs Pengeluaran -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow h-64 sm:h-72 lg:h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-xs sm:text-sm">📊 Pemasukan vs Pengeluaran</h3>
            <canvas id="barChart"></canvas>
        </div>
        <!-- Line: Modal Kerja Bersih -->
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow h-64 sm:h-72 lg:h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-xs sm:text-sm">📈 Modal Kerja Bersih</h3>
            <canvas id="lineChart"></canvas>
        </div>
    </div>

    <!-- Ringkasan Laba Rugi -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow h-72 sm:h-80 lg:h-96">
        <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-xs sm:text-sm">💹 Ringkasan Laba Rugi</h3>
        <canvas id="profitLossChart"></canvas>
    </div>

    <!-- Donat Pemasukan & Pengeluaran per Proyek -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow h-72 sm:h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-xs sm:text-sm">💰 Pemasukan per Proyek</h3>
            <canvas id="incomePie"></canvas>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow h-72 sm:h-80">
            <h3 class="text-gray-700 dark:text-gray-200 mb-2 font-semibold text-xs sm:text-sm">📉 Pengeluaran per Proyek</h3>
            <canvas id="expensePie"></canvas>
        </div>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const bulan = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];

    // Bar Chart
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: bulan,
            datasets: [
                { label: 'Pemasukan', data: @json($incomeChart->values()), backgroundColor: '#16a34a' },
                { label: 'Pengeluaran', data: @json($expenseChart->values()), backgroundColor: '#dc2626' }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Line Chart
    new Chart(document.getElementById('lineChart'), {
        type: 'line',
        data: {
            labels: bulan,
            datasets: [
                { label: 'Modal Kerja Bersih', data: @json($incomeChart->values()->map(fn($v,$i)=>$v-($expenseChart[$i]??0))), borderColor: '#2563eb', fill: false },
                { label: 'Total Pemasukan', data: @json($incomeChart->values()), borderColor: '#16a34a', fill: false }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Profit & Loss
    new Chart(document.getElementById('profitLossChart'), {
        type: 'bar',
        data: {
            labels: bulan,
            datasets: [
                { label: 'Pemasukan', data: @json($incomeChart->values()), backgroundColor: '#16a34a' },
                { label: 'Pengeluaran', data: @json($expenseChart->values()), backgroundColor: '#dc2626' },
                { label: 'Laba', data: @json($incomeChart->values()->map(fn($v,$i)=>$v-($expenseChart[$i]??0))), backgroundColor: '#2563eb' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { x: { stacked: true }, y: { stacked: true } }
        }
    });

    // Donat Pemasukan per Proyek
    new Chart(document.getElementById('incomePie'), {
        type: 'doughnut',
        data: {
            labels: @json($projects->pluck('name')),
            datasets: [{
                data: @json($projects->pluck('invoices_sum_amount')),
                backgroundColor: ['#16a34a','#22c55e','#4ade80','#86efac','#bbf7d0']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Donat Pengeluaran per Proyek
    new Chart(document.getElementById('expensePie'), {
        type: 'doughnut',
        data: {
            labels: @json($projects->pluck('name')),
            datasets: [{
                data: @json($projects->pluck('expenses_sum_amount')),
                backgroundColor: ['#dc2626','#ef4444','#f87171','#fca5a5','#fecaca']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endsection
