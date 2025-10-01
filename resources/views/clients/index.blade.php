@extends('layouts.app')

@section('content')
<div class="container max-w-6xl mx-auto bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Daftar Client</h1>
        <a href="{{ route('clients.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Client
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-gray-100 text-gray-700 text-center">
                <th class="border px-4 py-2">Nama</th>
                <th class="border px-4 py-2">Email</th>
                <th class="border px-4 py-2">Telepon</th>
                <th class="border px-4 py-2">NPWP</th>
                <th class="border px-4 py-2">Kontak Finance</th>
                <th class="border px-4 py-2">Alamat</th>
                <th class="border px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
                <tr class="text-center">
                    <td class="border px-4 py-2">{{ $client->name }}</td>
                    <td class="border px-4 py-2">{{ $client->email }}</td>
                    <td class="border px-4 py-2">{{ $client->phone }}</td>
                    <td class="border px-4 py-2">{{ $client->npwp }}</td>
                    <td class="border px-4 py-2">{{ $client->finance_contact }}</td>
                    <td class="border px-4 py-2">{{ $client->address }}</td>
                    <td class="border px-4 py-2 space-x-2">
                        <a href="{{ route('clients.edit', $client->id) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('clients.destroy', $client->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus client ini?')" class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="border px-4 py-2 text-center text-gray-500">Belum ada data client</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
