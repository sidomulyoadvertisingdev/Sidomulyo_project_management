@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">
        ✏️ Edit User: <span class="text-indigo-600">{{ $user->name }}</span>
    </h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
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

        <!-- Permissions per Modul -->
        <div>
            <label class="block text-sm font-semibold mb-2">Hak Akses (Permissions)</label>

            <div class="space-y-6">
                @foreach($modules as $module => $perms)
                    <div class="border rounded-lg p-4 bg-gray-50 dark:bg-gray-700">
                        <!-- Parent Checkbox -->
                        <label class="flex items-center space-x-2 mb-3">
                            <input type="checkbox"
                                   class="parent-checkbox rounded border-gray-300 focus:ring-indigo-500"
                                   data-module="{{ Str::slug($module) }}">
                            <span class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                                {{ $module }}
                            </span>
                        </label>

                        <!-- Child Permissions -->
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                            @foreach($perms as $perm)
                                <label class="flex items-center space-x-2">
                                    <input type="checkbox" 
                                           name="permissions[]" 
                                           value="{{ $perm }}"
                                           class="child-checkbox rounded border-gray-300 focus:ring-indigo-500 child-{{ Str::slug($module) }}"
                                           {{ $user->hasPermissionTo($perm) ? 'checked' : '' }}>
                                    <span class="text-gray-700 dark:text-gray-300">
                                        {{ ucwords(str_replace('_', ' ', $perm)) }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-2 mt-6">
            <a href="{{ route('admin.users.index') }}" 
               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">⬅️ Batal</a>
            <button type="submit" 
                    class="px-6 py-2 bg-indigo-600 text-white rounded shadow hover:bg-indigo-700">💾 Simpan</button>
        </div>
    </form>
</div>

<!-- Script Auto-check -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".parent-checkbox").forEach(function (parent) {
            parent.addEventListener("change", function () {
                const module = parent.getAttribute("data-module");
                const children = document.querySelectorAll(".child-" + module);
                children.forEach(child => {
                    child.checked = parent.checked;
                });
            });
        });
    });
</script>
@endsection
