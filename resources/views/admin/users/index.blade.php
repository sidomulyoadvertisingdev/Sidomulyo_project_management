@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
<style>
    .user-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 0 25px rgba(0,0,0,0.1);
        padding: 2rem;
        max-width: 1200px;
        margin: 2rem auto;
        font-family: 'Poppins', sans-serif;
    }

    h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #000;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    th {
        background: #e0f7fa;
        color: #333;
        font-weight: 600;
    }

    tr:hover {
        background: #f9fcff;
    }

    .btn {
        border-radius: 9999px;
        padding: 8px 14px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .btn-green { background: #4fc3f7; color: #fff; }
    .btn-green:hover { background: #03a9f4; transform: scale(1.05); }

    .btn-blue { background: #4fc3f7; color: #fff; }
    .btn-blue:hover { background: #03a9f4; transform: scale(1.05); }

    .btn-indigo { background: #3f51b5; color: #fff; }
    .btn-indigo:hover { background: #303f9f; transform: scale(1.05); }

    .btn-red { background: #f44336; color: #fff; }
    .btn-red:hover { background: #d32f2f; transform: scale(1.05); }

    .alert-success {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 10px 15px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-weight: 500;
    }

    .alert-error {
        background: #ffebee;
        color: #c62828;
        padding: 10px 15px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-weight: 500;
    }
</style>

<div class="user-card">
    <div class="flex justify-between items-center mb-6">
        <h1>👥 Daftar User</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-green">
            ➕ Tambah User
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Tabel User --}}
    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Permission</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roles->pluck('name')->implode(', ') ?: '-' }}</td>
                        <td>{{ $user->permissions->pluck('name')->implode(', ') ?: '-' }}</td>
                        <td class="text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-indigo">✏️ Edit</a>

                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
@endsection
