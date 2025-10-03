@extends('layouts.app')

@section('title', 'Pembagian Hasil Marketing')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

    <h1 class="text-2xl font-bold mb-6">💰 Pembagian Hasil Project Marketing</h1>

    <div class="overflow-x-auto">
        <table class="w-full border rounded-lg overflow-hidden text-sm">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700 text-left">
                    <th class="px-3 py-2">Project</th>
                    <th class="px-3 py-2">Client</th>
                    <th class="px-3 py-2">Marketing</th>
                    <th class="px-3 py-2 text-center">Profit Share (%)</th>
                    <th class="px-3 py-2">Nominal</th>
                    <th class="px-3 py-2">Status</th>
                    <th class="px-3 py-2">Tanggal</th>
                    <th class="px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($shares as $share)
                    @php
                        // ✅ Ambil aturan terbaru dari tabel marketing_rules
                        $rulePercentage = optional($share->user->marketingRule)->percentage ?? 10;

                        // ✅ Kalau sudah disimpan, pakai amount
                        // kalau belum, hitung ulang pakai persentase terbaru
                        $nominal = $share->status === 'paid'
                            ? $share->amount
                            : ($share->calculated_amount ?? 0);
                    @endphp

                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        {{-- Project --}}
                        <td class="px-3 py-2">{{ $share->project->name ?? '-' }}</td>

                        {{-- Client --}}
                        <td class="px-3 py-2">{{ $share->project->client->name ?? '-' }}</td>

                        {{-- Marketing --}}
                        <td class="px-3 py-2">{{ $share->user->name ?? '-' }}</td>

                        {{-- Persentase --}}
                        <td class="px-3 py-2 text-center font-semibold">
                            {{ $rulePercentage }}%
                        </td>

                        {{-- Nominal --}}
                        <td class="px-3 py-2 font-semibold text-blue-700 dark:text-blue-300">
                            Rp {{ number_format($nominal, 0, ',', '.') }}
                        </td>

                        {{-- Status --}}
                        <td class="px-3 py-2">
                            @if($share->status === 'paid')
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">
                                    ✅ Sudah Dibayar
                                </span>
                            @else
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">
                                    ⏳ Pending
                                </span>
                            @endif
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-3 py-2 text-xs">
                            {{ $share->created_at->format('d/m/Y') }}
                        </td>

                        {{-- Aksi --}}
                        <td class="px-3 py-2 text-center">
                            @if($share->status !== 'paid')
                                <form method="POST" action="{{ route('marketing_shares.markAsPaid', $share->id) }}">
                                    @csrf
                                    <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">
                                        Tandai Dibayar
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">✔</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-3 py-4 text-center text-gray-500">
                            📭 Belum ada data bagi hasil marketing
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $shares->links() }}
    </div>
</div>
@endsection
