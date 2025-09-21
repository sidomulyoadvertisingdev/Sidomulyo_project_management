@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-6 text-gray-700 dark:text-gray-200">
        👥 Manajemen Role & Permission
    </h1>

    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 rounded bg-red-100 text-red-700 dark:bg-red-800 dark:text-red-200">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border text-sm">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-2 text-left">#</th>
                    <th class="p-2 text-left">Role</th>
                    <th class="p-2 text-left">Jumlah Permission</th>
                    <th class="p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $index => $role)
                    <tr class="border-b dark:border-gray-600">
                        <td class="p-2">{{ $index + 1 }}</td>
                        <td class="p-2 font-semibold text-gray-800 dark:text-gray-200">
                            {{ $role->name }}
                        </td>
                        <td class="p-2 text-gray-600 dark:text-gray-300">
                            {{ $role->permissions->count() }} permission
                        </td>
                        <td class="p-2 text-center">
                            <a href="{{ route('roles-permissions.edit', $role->id) }}"
                               class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-xs">
                                ✏️ Atur Permission
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
