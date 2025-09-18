@extends('layouts.app')

@section('title', 'Daftar Pengeluaran')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">📉 Daftar Pengeluaran</h1>

    <a href="{{ route('expenses.create') }}" 
       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
        + Tambah Pengeluaran
    </a>

    @if(session('success'))
        <p class="mt-3 text-green-600">{{ session('success') }}</p>
    @endif

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100 dark:bg-gray-700">
                <th class="px-3 py-2">Project</th>
                <th class="px-3 py-2">Deskripsi</th>
                <th class="px-3 py-2">Jumlah</th>
                <th class="px-3 py-2">Status</th>
                <th class="px-3 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
                <tr class="border-b">
                    <td class="px-3 py-2">{{ $expense->project->name ?? '-' }}</td>
                    <td class="px-3 py-2">{{ $expense->description }}</td>
                    <td class="px-3 py-2">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">{{ ucfirst($expense->status) }}</td>
                    <td class="px-3 py-2">
                        <a href="{{ route('expenses.edit', $expense->id) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus pengeluaran ini?')" class="text-red-600">Hapus</button>
                        </form>
                        @if($expense->status === 'pending')
                            <form action="{{ route('expenses.approve', $expense->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-green-600">Setujui</button>
                            </form>
                            <form action="{{ route('expenses.reject', $expense->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="text-yellow-600">Tolak</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $expenses->links() }}
    </div>
</div>
@endsection
