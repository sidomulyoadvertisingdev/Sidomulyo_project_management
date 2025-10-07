@extends('layouts.app')

@section('content')
<style>
  body {
      background: linear-gradient(180deg, #4fc3f7, #81d4fa);
      font-family: 'Poppins', sans-serif;
  }

  .user-container {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
      padding: 2rem;
      max-width: 1100px;
      margin: 2rem auto;
  }

  .user-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
  }

  .user-header h1 {
      color: #000;
      font-size: 1.8rem;
      font-weight: 600;
  }

  .btn-add {
      background: #4fc3f7;
      color: #fff;
      padding: 10px 20px;
      border-radius: 9999px;
      border: none;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
  }

  .btn-add:hover {
      background: #03a9f4;
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(3, 169, 244, 0.5);
  }

  table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.95rem;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
  }

  thead {
      background: #e1f5fe;
      color: #000;
  }

  th, td {
      padding: 12px 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
  }

  tr:hover {
      background: #f5fbff;
      transition: 0.3s;
  }

  .btn-edit {
      background: #4fc3f7;
      color: #fff;
      padding: 6px 14px;
      border-radius: 9999px;
      font-size: 0.85rem;
      text-decoration: none;
      transition: all 0.3s ease;
  }

  .btn-edit:hover {
      background: #03a9f4;
      transform: scale(1.05);
  }

  .btn-delete {
      background: #ef5350;
      color: #fff;
      padding: 6px 14px;
      border-radius: 9999px;
      font-size: 0.85rem;
      border: none;
      transition: all 0.3s ease;
  }

  .btn-delete:hover {
      background: #e53935;
      transform: scale(1.05);
  }

  .alert-success {
      background: #d0f0c0;
      color: #2e7d32;
      border-radius: 8px;
      padding: 10px;
      margin-bottom: 1rem;
  }

  .alert-error {
      background: #ffebee;
      color: #c62828;
      border-radius: 8px;
      padding: 10px;
      margin-bottom: 1rem;
  }

  .pagination {
      margin-top: 1.5rem;
      display: flex;
      justify-content: center;
  }
</style>

<div class="user-container">
    <div class="user-header">
        <h1>👥 Daftar User</h1>
        <a href="{{ route('admin.users.create') }}" class="btn-add">➕ Tambah User</a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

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
                    <td class="text-center flex justify-center gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">✏️ Edit</a>

                        {{-- Tombol Hapus --}}
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                              onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>
@endsection
