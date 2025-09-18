@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">✏️ Edit User</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Nama -->
        <div>
            <label class="block text-sm font-semibold">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                   class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                   class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
        </div>

        <!-- Role -->
        <div>
            <label class="block text-sm font-semibold">Role</label>
            <select name="role" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Permissions -->
        <div>
            <label class="block text-sm font-semibold mb-2">Hak Akses (Permissions)</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                @foreach($permissions as $permission)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                               {{ $user->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                        <span>{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.users.index') }}" 
               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Batal</a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">💾 Simpan</button>
        </div>
    </form>
</div>
@endsection
