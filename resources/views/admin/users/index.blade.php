@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold text-gray-700 dark:text-gray-200">👥 Daftar User</h1>
        <a href="{{ route('admin.users.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            ➕ Tambah User
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <table class="w-full border text-sm">
        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
            <tr>
                <th class="p-2 text-left">Nama</th>
                <th class="p-2 text-left">Email</th>
                <th class="p-2 text-left">Role</th>
                <th class="p-2 text-left">Permission</th>
                <th class="p-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-b dark:border-gray-600">
                    <td class="p-2">{{ $user->name }}</td>
                    <td class="p-2">{{ $user->email }}</td>
                    <td class="p-2">
                        {{ $user->roles->pluck('name')->implode(', ') ?: '-' }}
                    </td>
                    <td class="p-2">
                        {{ $user->permissions->pluck('name')->implode(', ') ?: '-' }}
                    </td>
                    <td class="p-2 text-center flex justify-center gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" 
                           class="px-2 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">✏️ Edit</a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
