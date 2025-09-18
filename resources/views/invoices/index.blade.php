@extends('layouts.app')

@section('title', 'Daftar Invoice')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold text-gray-700 dark:text-gray-200">💰 Daftar Invoice</h1>

        <a href="{{ route('invoices.create') }}"
           class="px-4 py-2 rounded bg-blue-600 text-white text-sm hover:bg-blue-700 transition">
            ➕ Tambah Invoice
        </a>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filter project --}}
    @if(request('project_id'))
        <div class="mb-3 text-sm text-gray-600 dark:text-gray-300">
            Menampilkan invoice untuk project:
            <strong>{{ \App\Models\Project::find(request('project_id'))->name ?? '-' }}</strong>
            <a href="{{ route('projects.index') }}"
               class="ml-2 text-blue-600 dark:text-blue-400 underline">🔙 Kembali ke Project</a>
        </div>
    @endif

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="min-w-full border-collapse text-sm md:text-base">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Project</th>
                    <th class="p-3 text-left">Client</th>
                    <th class="p-3 text-left">Marketing</th>
                    <th class="p-3 text-right">Total Setelah Pajak</th>
                    <th class="p-3 text-right">Dibayar</th>
                    <th class="p-3 text-right">Sisa</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    @php
                        $pph = $invoice->amount * 0.02;
                        $ppn = $invoice->amount * 0.11;
                        $total_setelah_pajak = $invoice->amount - $pph + $ppn;
                        $sisa = $total_setelah_pajak - $invoice->amount_paid;
                    @endphp
                    <tr class="border-b dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="p-3">{{ $invoice->id }}</td>
                        <td class="p-3">{{ $invoice->project->name ?? '-' }}</td>
                        <td class="p-3">{{ $invoice->project->client->name ?? '-' }}</td>
                        <td class="p-3">{{ $invoice->project->owner->name ?? ($invoice->project->user->name ?? '-') }}</td>

                        {{-- Total Setelah Pajak --}}
                        <td class="p-3 font-semibold text-gray-800 dark:text-gray-200 text-right">
                            Rp {{ number_format($total_setelah_pajak, 0, ',', '.') }}
                        </td>

                        {{-- Dibayar --}}
                        <td class="p-3 font-semibold text-green-600 dark:text-green-400 text-right">
                            Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}
                        </td>

                        {{-- Sisa --}}
                        <td class="p-3 font-semibold text-red-600 dark:text-red-400 text-right">
                            Rp {{ number_format($sisa, 0, ',', '.') }}
                        </td>

                        {{-- Status --}}
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($invoice->status === 'unpaid') bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100
                                @elseif($invoice->status === 'partial') bg-yellow-100 text-yellow-700 dark:bg-yellow-700 dark:text-yellow-100
                                @elseif($invoice->status === 'paid') bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100
                                @else bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200
                                @endif">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>

                        <td class="p-3">{{ $invoice->created_at->format('d/m/Y') }}</td>

                        {{-- Aksi --}}
                        <td class="p-3 text-center space-x-1">
                            @if($invoice->status !== 'paid')
                                <a href="{{ route('invoices.process', $invoice->id) }}"
                                   class="px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600">
                                    Process
                                </a>
                            @endif
                            <a href="{{ route('invoices.detail', $invoice->id) }}"
                               class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="p-3 text-center text-gray-500 dark:text-gray-400">
                            Belum ada invoice.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
