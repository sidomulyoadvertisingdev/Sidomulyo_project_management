@extends('layouts.app')

@section('title', 'Daftar Surat Jalan')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">📦 Daftar Surat Jalan</h1>
        <a href="{{ route('delivery_notes.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Buat Surat Jalan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($deliveryNotes->count())
        <table class="w-full border-collapse text-sm">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="border p-2">No. Surat Jalan</th>
                    <th class="border p-2">Project</th>
                    <th class="border p-2">Client</th>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2 w-40">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveryNotes as $note)
                <tr class="border-t dark:border-gray-600">
                    <td class="p-2 text-center">{{ $note->number }}</td>
                    <td class="p-2">{{ $note->project->name ?? '-' }}</td>
                    <td class="p-2">{{ $note->project->client->name ?? '-' }}</td>
                    <td class="p-2 text-center">{{ \Carbon\Carbon::parse($note->date)->format('d M Y') }}</td>
                    <td class="p-2 text-center">
                        <a href="{{ route('delivery_notes.show', $note->id) }}"
                           class="text-blue-600 hover:underline">Detail</a> |
                        <a href="{{ route('delivery_notes.pdf', $note->id) }}"
                           class="text-red-600 hover:underline" target="_blank">Cetak PDF</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $deliveryNotes->links() }}
        </div>
    @else
        <p class="text-gray-600 dark:text-gray-300">Belum ada surat jalan.</p>
    @endif
</div>
@endsection
