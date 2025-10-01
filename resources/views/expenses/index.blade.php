@extends('layouts.app')

@section('title', 'Daftar Pengeluaran')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📉 Daftar Pengeluaran</h1>

    <a href="{{ route('expenses.create') }}" 
       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
        + Tambah Pengeluaran
    </a>

    @if(session('success'))
        <p class="mt-3 text-green-600">{{ session('success') }}</p>
    @endif

    <div class="overflow-x-auto mt-4">
        <table class="w-full border rounded-lg overflow-hidden text-sm">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700 text-left">
                    <th class="px-3 py-2">Project</th>
                    <th class="px-3 py-2">Kategori</th>
                    <th class="px-3 py-2">Sumber Dana</th>
                    <th class="px-3 py-2">Keterangan</th>
                    <th class="px-3 py-2">Jumlah</th>
                    <th class="px-3 py-2">Status</th>
                    <th class="px-3 py-2">Bukti</th>
                    <th class="px-3 py-2">Dibuat Oleh</th>
                    <th class="px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($expenses as $expense)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        {{-- Project --}}
                        <td class="px-3 py-2">{{ $expense->project->name ?? '-' }}</td>

                        {{-- Kategori --}}
                        <td class="px-3 py-2">{{ $expense->category ?? '-' }}</td>

                        {{-- Sumber Dana --}}
                        <td class="px-3 py-2">{{ $expense->fund_source ?? '-' }}</td>

                        {{-- Keterangan --}}
                        <td class="px-3 py-2">{{ $expense->description }}</td>

                        {{-- Jumlah --}}
                        <td class="px-3 py-2 font-semibold">
                            Rp {{ number_format($expense->amount, 0, ',', '.') }}
                        </td>

                        {{-- Status --}}
                        <td class="px-3 py-2">
                            @if($expense->status === 'approved')
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Disetujui</span>
                            @elseif($expense->status === 'rejected')
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">Ditolak</span>
                            @else
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">Pending</span>
                            @endif
                        </td>

                        {{-- Bukti --}}
                        <td class="px-3 py-2">
                            @if($expense->receipt)
                                @if(\Illuminate\Support\Str::endsWith($expense->receipt, ['.jpg', '.jpeg', '.png']))
                                    <a href="{{ asset('storage/' . $expense->receipt) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $expense->receipt) }}" 
                                             alt="Bukti" class="h-12 rounded shadow">
                                    </a>
                                @else
                                    <a href="{{ asset('storage/' . $expense->receipt) }}" target="_blank"
                                       class="text-blue-600 underline">Lihat File</a>
                                @endif
                            @else
                                <span class="text-gray-500 text-sm">-</span>
                            @endif
                        </td>

                        {{-- Dibuat Oleh --}}
                        <td class="px-3 py-2">
                            @if($expense->user)
                                <div class="flex items-center gap-2">
                                    <div class="h-8 w-8 rounded-full bg-blue-500 text-white flex items-center justify-center text-xs font-bold">
                                        {{ strtoupper(substr($expense->user->name, 0, 1)) }}
                                    </div>
                                    <span>{{ $expense->user->name }}</span>
                                </div>
                            @else
                                <span class="text-gray-500 text-sm">Tidak diketahui</span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="px-3 py-2 space-x-2 flex items-center">
                            @if($expense->status === 'pending')
                                <form action="{{ route('expenses.approve', $expense->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">
                                        ✅ Setujui
                                    </button>
                                </form>
                                <form action="{{ route('expenses.reject', $expense->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                        ❌ Tolak
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-500 text-xs">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $expenses->links() }}
    </div>
</div>
@endsection
