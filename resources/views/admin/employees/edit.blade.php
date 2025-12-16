@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-6">

    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
        ✏️ Edit Karyawan
    </h2>

    <form action="{{ route('admin.employees.update', $employee->id) }}"
          method="POST" enctype="multipart/form-data"
          class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">
        
        @csrf
        @method('PUT')

        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Nama</label>
            <input name="name" value="{{ $employee->name }}" required
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
        </div>

        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">NIK</label>
            <input name="nik" value="{{ $employee->nik }}" required
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
        </div>

        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Jabatan</label>
            <input name="position" value="{{ $employee->position }}"
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
        </div>

        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Departemen</label>
            <input name="department" value="{{ $employee->department }}"
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
        </div>

        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">No HP</label>
            <input name="phone" value="{{ $employee->phone }}"
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
        </div>

        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Foto</label>

            <input type="file" name="photo"
                   class="w-full mt-1 text-gray-700 dark:text-gray-200">

            @if($employee->photo)
                <img src="{{ asset('storage/'.$employee->photo) }}" 
                     class="h-20 mt-2 rounded shadow">
            @endif
        </div>

        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Status</label>
            <select name="status"
                    class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                <option value="aktif" {{ $employee->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $employee->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold">
            Update
        </button>

    </form>

</div>
@endsection
