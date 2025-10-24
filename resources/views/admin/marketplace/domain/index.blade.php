@extends('admin.marketplace.layout')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4">🌐 Kelola Domain User</h1>

    @if(session('success'))
        <div class="mb-4 p-2 bg-green-500 text-white rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300">#</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300">User</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300">Subdomain</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300">Custom Domain</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500 dark:text-gray-300">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($domains as $domain)
                <tr>
                    <td class="px-4 py-2">{{ $loop->iteration + ($domains->currentPage() - 1) * $domains->perPage() }}</td>
                    <td class="px-4 py-2">{{ $domain->user->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $domain->subdomain ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $domain->custom_domain ?? '-' }}</td>
                    <td class="px-4 py-2">
                        <form action="{{ route('admin.marketplace.domain.update', $domain->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status" onchange="this.form.submit()" 
                                class="border rounded px-2 py-1 text-sm">
                                <option value="pending"  @selected($domain->status == 'pending')>Pending</option>
                                <option value="approved" @selected($domain->status == 'approved')>Approved</option>
                                <option value="rejected" @selected($domain->status == 'rejected')>Rejected</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-2 text-right text-sm">
                        {{-- Aksi tambahan jika perlu --}}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">
                        Belum ada data domain.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ✅ Pagination --}}
    <div class="mt-4">
        {{ $domains->links() }}
    </div>
</div>
@endsection
