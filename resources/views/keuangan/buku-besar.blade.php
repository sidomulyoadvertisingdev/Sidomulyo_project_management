@extends('layouts.app')

@section('title', '📘 Buku Besar')

@section('content')
<div class="p-6 space-y-6">

    <h2 class="text-xl font-bold text-gray-700 dark:text-gray-200">📘 Laporan Buku Besar</h2>

    <!-- Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <p class="text-sm text-gray-500">Total Pemasukan (Invoice Paid)</p>
            <p class="text-lg font-bold text-green-600">
                Rp {{ number_format($invoices->sum('amount'), 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <p class="text-sm text-gray-500">Total Pengeluaran (Approved)</p>
            <p class="text-lg font-bold text-red-600">
                Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
            <p class="text-sm text-gray-500">Total Marketing Share</p>
            <p class="text-lg font-bold text-purple-600">
                Rp {{ number_format($marketingShares->sum('amount'), 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- Tabel Invoice -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <h3 class="text-md font-semibold mb-3">📄 Invoice (Paid)</h3>
        <table class="w-full text-sm border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="border p-2 text-left">Tanggal</th>
                    <th class="border p-2 text-left">Project</th>
                    <th class="border p-2 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="border p-2">{{ $inv->updated_at?->format('d-m-Y') }}</td>
                        <td class="border p-2">{{ $inv->project->name ?? '-' }}</td>
                        <td class="border p-2 text-right">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-2 text-center text-gray-500">Tidak ada invoice</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tabel Expense -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <h3 class="text-md font-semibold mb-3">💸 Pengeluaran (Approved)</h3>
        <table class="w-full text-sm border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="border p-2 text-left">Tanggal</th>
                    <th class="border p-2 text-left">Kategori</th>
                    <th class="border p-2 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="border p-2">{{ $exp->approved_at?->format('d-m-Y') }}</td>
                        <td class="border p-2">{{ $exp->category }}</td>
                        <td class="border p-2 text-right">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="p-2 text-center text-gray-500">Tidak ada pengeluaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Tabel Marketing Share -->
    <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <h3 class="text-md font-semibold mb-3">📊 Marketing Share</h3>
        <table class="w-full text-sm border-collapse">
            <thead class="bg-gray-100 dark:bg-gray-700">
                <tr>
                    <th class="border p-2 text-left">Tanggal</th>
                    <th class="border p-2 text-left">Marketing</th>
                    <th class="border p-2 text-left">Project</th>
                    <th class="border p-2 text-right">Jumlah</th>
                    <th class="border p-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($marketingShares as $share)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="border p-2">{{ $share->updated_at?->format('d-m-Y') }}</td>
                        <td class="border p-2">{{ $share->user->name ?? '-' }}</td>
                        <td class="border p-2">{{ $share->project->name ?? '-' }}</td>
                        <td class="border p-2 text-right">Rp {{ number_format($share->amount, 0, ',', '.') }}</td>
                        <td class="border p-2 text-center">
                            <span class="px-2 py-1 rounded text-xs 
                                {{ $share->status === 'paid' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                {{ ucfirst($share->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-2 text-center text-gray-500">Tidak ada marketing share</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
