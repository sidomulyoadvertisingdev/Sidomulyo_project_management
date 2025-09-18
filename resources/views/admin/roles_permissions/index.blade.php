@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">
        ⚙️ Atur Permission untuk Role: <span class="text-indigo-600">{{ $role->name }}</span>
    </h1>

    <form action="{{ route('roles-permissions.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <table class="w-full border text-sm">
            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-2 text-left">Modul</th>
                    <th class="p-2 text-center">View</th>
                    <th class="p-2 text-center">Create</th>
                    <th class="p-2 text-center">Edit</th>
                    <th class="p-2 text-center">Delete</th>
                    <th class="p-2 text-center">Export</th>
                    <th class="p-2 text-center">Approve</th>
                </tr>
            </thead>
            <tbody>
                @foreach($modules as $module => $actions)
                    <tr class="border-b dark:border-gray-600">
                        <td class="p-2 font-semibold">{{ ucfirst($module) }}</td>
                        @foreach($actions as $action)
                            <td class="p-2 text-center">
                                <input type="checkbox" 
                                       name="permissions[]" 
                                       value="{{ $action['name'] }}"
                                       {{ $role->hasPermissionTo($action['name']) ? 'checked' : '' }}
                                       class="rounded text-indigo-600 focus:ring-indigo-500">
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('roles-permissions.index') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 mr-2">
                ⬅️ Kembali
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 shadow">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection
