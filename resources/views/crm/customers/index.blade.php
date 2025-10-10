@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100">👥 Daftar Customers</h2>

        <a href="{{ route('crm.customers.create') }}"
           class="mt-3 md:mt-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded transition-all">
            <span class="material-icons text-sm">add</span> Tambah Customer
        </a>
    </div>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="p-3 mb-4 bg-green-100 border border-green-300 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel data --}}
    <div class="overflow-x-auto bg-white dark:bg-gray-800 shadow-md rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Nomor WA</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Dibuat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($customers as $c)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-6 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3 text-sm font-medium text-gray-800 dark:text-gray-100">{{ $c->name }}</td>
                        <td class="px-6 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $c->phone }}</td>
                        <td class="px-6 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $c->email ?? '-' }}</td>
                        <td class="px-6 py-3 text-sm text-gray-500 dark:text-gray-400">
                            {{ $c->created_at->format('d M Y, H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            📭 Belum ada data customer
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $customers->links('pagination::tailwind') }}
    </div>
</div>
@endsection
