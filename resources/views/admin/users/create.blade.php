@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-4">➕ Tambah User</h1>

    {{-- Error Handling --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Password</label>
            <input type="password" name="password" required
                   class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Role</label>
            <select name="role" required
                    class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-gray-700 dark:text-white">
                <option value="">-- Pilih Role --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
