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
                    <th class="px-3 py-2">Amount</th>
                    <th class="px-3 py-2">Status</th>
                    <th class="px-3 py-2">Tanggal</th>
                    <th class="px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($shares as $share)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-3 py-2">{{ $share->project->name ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $share->project->client->name ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $share->user->name ?? '-' }}</td>
                        <td class="px-3 py-2 text-center font-semibold">{{ $share->percentage }}%</td>
                        <td class="px-3 py-2 font-semibold">
                            Rp {{ number_format($share->amount, 0, ',', '.') }}
                        </td>
                        <td class="px-3 py-2">
                            @if($share->status === 'paid')
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">
                                    ✅ Sudah Dibayar
                                </span>
                            @else
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">
                                    ⏳ Belum Dibayar
                                </span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-xs">
                            {{ $share->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-3 py-2">
                            @if($share->status !== 'paid')
                                <form method="POST" action="{{ route('marketing_shares.markAsPaid', $share->id) }}">
                                    @csrf
                                    <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">
                                        Tandai Sudah Dibayar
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
