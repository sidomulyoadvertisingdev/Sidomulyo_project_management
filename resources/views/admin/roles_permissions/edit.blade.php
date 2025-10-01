@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">
        👤 Atur Hak Akses untuk User: 
        <span class="text-indigo-600">{{ $user->name }}</span>
    </h1>

    <form method="POST" action="{{ route('admin.users.permissions.update', $user->id) }}">
        @csrf
        @method('PUT')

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

        <div class="flex justify-end mt-6">
            <a href="{{ route('admin.users.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded shadow mr-2">
                ⬅️ Kembali
            </a>
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded shadow">
                💾 Simpan
            </button>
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
