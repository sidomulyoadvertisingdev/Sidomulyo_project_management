@extends('layouts.app')

@section('title', '📊 Dashboard')

@section('content')
<div class="p-6 space-y-6">

    <!-- Ringkasan Bisnis -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <p class="text-gray-500 text-sm">Pendapatan</p>
            <p class="text-2xl font-bold text-green-600">
                Rp {{ number_format($income, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <p class="text-gray-500 text-sm">Pengeluaran</p>
            <p class="text-2xl font-bold text-red-600">
                Rp {{ number_format($expenses, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <p class="text-gray-500 text-sm">Laba Kotor</p>
            <p class="text-2xl font-bold text-blue-600">
                Rp {{ number_format($grossProfit, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <p class="text-gray-500 text-sm">Laba Bersih</p>
            <p class="text-2xl font-bold text-indigo-600">
                Rp {{ number_format($netProfit, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- Grafik -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow h-80 relative">
            <div class="flex justify-between items-center mb-2">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200">
                    📈 Pendapatan per Bulan
                </h3>

                <!-- Dropdown Filter -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                        🔍 Filter
                    </button>
                    <div x-show="open" @click.away="open = false"
                         class="absolute right-0 mt-2 w-64 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded shadow-lg p-4 z-10"
                         x-cloak>
                        <form method="GET">
                            <div class="mb-2">
                                <label for="from" class="text-xs text-gray-600 dark:text-gray-300">Dari</label>
                                <input type="date" id="from" name="from" value="{{ $from }}"
                                       class="w-full border rounded px-2 py-1 text-sm">
                            </div>
                            <div class="mb-2">
                                <label for="to" class="text-xs text-gray-600 dark:text-gray-300">Sampai</label>
                                <input type="date" id="to" name="to" value="{{ $to }}"
                                       class="w-full border rounded px-2 py-1 text-sm">
                            </div>
                            <button type="submit" class="w-full px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                Terapkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <canvas id="incomeChart"></canvas>
        </div>

        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow h-80">
            <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-2">
                📉 Pengeluaran per Bulan
            </h3>
            <canvas id="expenseChart"></canvas>
        </div>
    </div>

    <!-- Notifikasi aktivitas terbaru -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow mt-6">
        <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">
            🔔 Aktivitas Terbaru
        </h3>
        <ul class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
            @forelse($activities as $activity)
                <li class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">
                        {{ $activity->created_at->diffForHumans() }}
                    </span>
                    <span>
                        @if($activity->type === 'project_created')
                            🆕 Project baru: 
                            <a href="{{ route('projects.show', $activity->id) }}" class="text-blue-600 hover:underline">
                                <strong>{{ $activity->title }}</strong>
                            </a>
                        @elseif($activity->type === 'project_deal')
                            ✅ Project deal: 
                            <a href="{{ route('projects.show', $activity->id) }}" class="text-blue-600 hover:underline">
                                <strong>{{ $activity->title }}</strong>
                            </a>
                        @elseif($activity->type === 'project_cancel')
                            ❌ Project dibatalkan: 
                            <strong>{{ $activity->title }}</strong>
                        @elseif($activity->type === 'invoice_created')
                            💰 Invoice dibuat: 
                            <a href="{{ route('invoices.detail', $activity->id) }}" class="text-green-600 hover:underline">
                                <strong>{{ $activity->title }}</strong>
                            </a>
                        @elseif($activity->type === 'invoice_paid')
                            ✔ Invoice dibayar: 
                            <a href="{{ route('invoices.detail', $activity->id) }}" class="text-green-600 hover:underline">
                                <strong>{{ $activity->title }}</strong>
                            </a>
                        @elseif($activity->type === 'invoice_partial')
                            📄 Invoice terbayar sebagian: 
                            <a href="{{ route('invoices.detail', $activity->id) }}" class="text-green-600 hover:underline">
                                <strong>{{ $activity->title }}</strong>
                            </a>
                        @elseif($activity->type === 'invoice_cancel')
                            🚫 Invoice dibatalkan: 
                            <strong>{{ $activity->title }}</strong>
                        @endif
                    </span>
                </li>
            @empty
                <li class="text-gray-500 italic flex items-center gap-2">
                    📭 <span>Belum ada aktivitas terbaru.</span>
                </li>
            @endforelse
        </ul>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function formatMonth(dateStr) {
        const months = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
        const [year, month] = dateStr.split("-");
        return months[parseInt(month) - 1] + " " + year;
    }

    const incomeLabels = @json($incomeChart->keys()).map(formatMonth);
    const expenseLabels = @json($expenseChart->keys()).map(formatMonth);

    new Chart(document.getElementById('incomeChart'), {
        type: 'line',
        data: {
            labels: incomeLabels,
            datasets: [{
                label: 'Pendapatan',
                data: @json($incomeChart->values()),
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22,163,74,0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    new Chart(document.getElementById('expenseChart'), {
        type: 'line',
        data: {
            labels: expenseLabels,
            datasets: [{
                label: 'Pengeluaran',
                data: @json($expenseChart->values()),
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220,38,38,0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>
@endsection
