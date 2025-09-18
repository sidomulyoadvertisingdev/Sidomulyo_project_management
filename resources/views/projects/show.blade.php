@extends('layouts.app')

@section('title', 'Detail Project')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-4 text-gray-800 dark:text-gray-100">{{ $project->name }}</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Client</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ $project->client->name ?? '-' }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Owner / Marketing</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ $project->owner->name ?? '-' }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Status</h3>
            <p class="text-gray-800 dark:text-gray-100">{{ ucfirst($project->status) }}</p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Harga Diajukan</h3>
            <p class="text-green-600 dark:text-green-400 font-semibold">
                @if($project->offer)
                    Rp {{ number_format($project->offer, 0, ',', '.') }}
                @else
                    -
                @endif
            </p>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Harga Diterima</h3>
            <p class="text-blue-600 dark:text-blue-400 font-semibold">
                @if($project->status === 'deal' && $project->offer)
                    Rp {{ number_format($project->offer, 0, ',', '.') }}
                @else
                    -
                @endif
            </p>
        </div>
    </div>

    {{-- Deskripsi --}}
    <div class="mt-6">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Deskripsi</h3>
        <p class="text-gray-700 dark:text-gray-200 whitespace-pre-line">{{ $project->description ?? '-' }}</p>
    </div>

    {{-- Produk terkait --}}
    <div class="mt-6">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Produk</h3>
        @if($project->products->count())
            <table class="w-full border mt-2 text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="border px-3 py-2 text-left">Nama Produk</th>
                        <th class="border px-3 py-2 text-center">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($project->products as $product)
                        <tr>
                            <td class="border px-3 py-2">{{ $product->name }}</td>
                            <td class="border px-3 py-2 text-center">{{ $product->pivot->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-700 dark:text-gray-200">Belum ada produk terkait.</p>
        @endif
    </div>

    {{-- Detail Negosiasi --}}
    @if($project->notes || $project->terms)
        <div class="mt-6">
            <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">Detail Negosiasi / Terms</h3>

            @if($project->notes)
                <p class="text-gray-700 dark:text-gray-200">{{ $project->notes }}</p>
            @endif

            @if($project->terms)
                @php $terms = is_string($project->terms) ? json_decode($project->terms, true) : $project->terms; @endphp
                @if(is_array($terms))
                    <ul class="list-disc list-inside text-sm text-gray-700 dark:text-gray-200">
                        @foreach($terms as $t)
                            <li>
                                {{ $t['type'] ?? '-' }} — {{ $t['percent'] ?? '-' }}% 
                                @if(isset($t['due_days'])) ({{ $t['due_days'] }} hari) @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-700 dark:text-gray-200">{{ $project->terms }}</p>
                @endif
            @endif
        </div>
    @endif

    {{-- Histori Negosiasi --}}
    <div class="mt-6">
        <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-300">📜 Histori Negosiasi</h3>
        @if($project->negotiations && $project->negotiations->count())
            <ul class="list-disc list-inside text-sm text-gray-700 dark:text-gray-200">
                @foreach($project->negotiations as $nego)
                    <li>
                        <span class="font-semibold">Rp {{ number_format($nego->amount, 0, ',', '.') }}</span> 
                        — {{ $nego->notes ?? 'Tanpa catatan' }}
                        <span class="text-xs text-gray-500">({{ $nego->created_at->format('d M Y H:i') }})</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-700 dark:text-gray-200">Belum ada histori negosiasi.</p>
        @endif
    </div>

    <div class="mt-6 flex gap-2">
        @can('edit_project')
            <a href="{{ route('projects.edit', $project->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">✏️ Edit</a>
        @endcan

        @can('delete_project')
            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Hapus project?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 bg-red-600 text-white rounded">🗑️ Hapus</button>
            </form>
        @endcan

        <a href="{{ route('projects.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded">🔙 Kembali</a>
    </div>
</div>
@endsection
