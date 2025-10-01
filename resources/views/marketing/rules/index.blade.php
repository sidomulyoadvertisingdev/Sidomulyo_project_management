@extends('layouts.app')

@section('title', 'Aturan Marketing')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">⚙️ Aturan Marketing</h1>
        <a href="{{ route('marketing_rules.create') }}" 
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            ➕ Tambah Rule
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border rounded-lg text-sm">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700 text-left">
                    <th class="px-3 py-2">Marketing</th>
                    <th class="px-3 py-2">Persentase</th>
                    <th class="px-3 py-2">Dibuat</th>
                    <th class="px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($rules as $rule)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-3 py-2">{{ $rule->user->name ?? '-' }}</td>
                        <td class="px-3 py-2 font-semibold">{{ $rule->percentage }}%</td>
                        <td class="px-3 py-2 text-xs">{{ $rule->created_at->format('d/m/Y') }}</td>
                        <td class="px-3 py-2 flex gap-2">
                            <a href="{{ route('marketing_rules.edit', $rule->id) }}" 
                               class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600">
                                ✏️ Edit
                            </a>
                            <form method="POST" action="{{ route('marketing_rules.destroy', $rule->id) }}">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus rule ini?')"
                                        class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-3 py-4 text-center text-gray-500">
                            📭 Belum ada aturan marketing
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $rules->links() }}</div>
</div>
@endsection
