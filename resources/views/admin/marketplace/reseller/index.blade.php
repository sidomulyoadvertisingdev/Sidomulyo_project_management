@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    {{-- Header --}}
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">🤝 Daftar Reseller</h1>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-500 text-white rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($resellers->count())
    {{-- Tabel --}}
    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">#</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Nama</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Email</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Status</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Komisi</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($resellers as $r)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <td class="px-4 py-2 text-gray-700 dark:text-gray-300">
                        {{ $loop->iteration + ($resellers->currentPage() - 1) * $resellers->perPage() }}
                    </td>
                    <td class="px-4 py-2 text-gray-800 dark:text-gray-200">
                        {{ $r->user->name }}
                    </td>
                    <td class="px-4 py-2 text-gray-700 dark:text-gray-300">
                        {{ $r->user->email }}
                    </td>
                    <td class="px-4 py-2 text-gray-700 dark:text-gray-300 capitalize">
                        <form action="{{ route('admin.marketplace.reseller.update', $r->id) }}" method="POST">
                            @csrf @method('PUT')
                            <select name="status"
                                    onchange="this.form.submit()"
                                    class="px-2 py-1 border rounded bg-gray-50 dark:bg-gray-900 dark:border-gray-700 text-sm text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="pending" @selected($r->status=='pending')>Pending</option>
                                <option value="active" @selected($r->status=='active')>Active</option>
                                <option value="suspended" @selected($r->status=='suspended')>Suspended</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-2 text-gray-800 dark:text-gray-200">
                        Rp {{ number_format($r->commission_balance, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                        <form action="{{ route('admin.marketplace.reseller.destroy', $r->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus reseller ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1 text-sm bg-red-600 hover:bg-red-700 text-white rounded transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $resellers->links() }}
    </div>
    @else
    {{-- Jika kosong --}}
    <div class="text-gray-500 text-center py-6 dark:text-gray-400">
        Belum ada reseller terdaftar
    </div>
    @endif
</div>
@endsection
