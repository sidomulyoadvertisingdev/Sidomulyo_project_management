@extends('layouts.admin')

@section('title', 'Edit Gaji')

@section('content')
<div class="bg-white dark:bg-gray-800 p-6 rounded shadow max-w-xl mx-auto">

    <h2 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">
        Edit Gaji: {{ $employee->name }}
    </h2>

    <form method="POST" action="{{ route('admin.payroll.salary.update', $employee->id) }}">
        @csrf

        <label class="block mb-2 text-gray-700 dark:text-gray-300">Gaji Pokok</label>
        <input type="number" name="salary" value="{{ old('salary', $employee->salary) }}"
               class="w-full p-2 border rounded dark:bg-gray-700 dark:text-white"
               required>

        <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.payroll.salary.index') }}"
           class="ml-2 text-gray-600 dark:text-gray-300">Batal</a>
    </form>

</div>
@endsection
