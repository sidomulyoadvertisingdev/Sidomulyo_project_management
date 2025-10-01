@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6 bg-white shadow rounded">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">🚚 Daftar Surat Jalan</h2>

        {{-- Tombol tambah surat jalan --}}
        <a href="{{ route('delivery_notes.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
            ➕ Buat Surat Jalan Baru
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Surat Jalan --}}
    @if($deliveryNotes->count())
        <table class="w-full border border-collapse text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">Tanggal</th>
                    <th class="border px-3 py-2">Project</th>
                    <th class="border px-3 py-2">Client</th>
                    <th class="border px-3 py-2">Alamat Tujuan</th>
                    <th class="border px-3 py-2 text-center">Jumlah Item</th>
                    <th class="border px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveryNotes as $note)
                    <tr>
                        <td class="border px-3 py-2">{{ $note->date->format('d/m/Y') }}</td>
                        <td class="border px-3 py-2">{{ $note->project->name ?? '-' }}</td>
                        <td class="border px-3 py-2">{{ $note->project->client->name ?? '-' }}</td>
                        <td class="border px-3 py-2">{{ $note->client_address }}</td>
                        <td class="border px-3 py-2 text-center">
                            {{ $note->items->sum('qty') }}
                        </td>
                        <td class="border px-3 py-2 text-center space-x-2">
                            <a href="{{ route('delivery_notes.show', $note->id) }}" 
                               class="text-blue-600 hover:underline">Detail</a>
                            |
                            <a href="{{ route('delivery_notes.pdf', $note->id) }}" 
                               target="_blank"
                               class="text-green-600 hover:underline">PDF</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $deliveryNotes->links() }}
        </div>
    @else
        <p class="text-gray-500 italic">Belum ada surat jalan.</p>
    @endif
</div>
@endsection
