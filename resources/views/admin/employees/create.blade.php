@extends('layouts.absensi')

@section('title', 'Tambah Karyawan')
@section('header', '➕ Tambah Karyawan')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-6">

    <form action="{{ route('admin.employees.store') }}"
          method="POST" enctype="multipart/form-data"
          class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-4">

        @csrf

        {{-- NAMA --}}
        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Nama</label>
            <input name="name" required
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 
                          dark:bg-gray-900 dark:text-white" />
        </div>

        {{-- NIK --}}
        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">NIK</label>
            <input name="nik" required
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 
                          dark:bg-gray-900 dark:text-white" />
        </div>

        {{-- JABATAN / POSITION --}}
        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Jabatan / Position</label>
            <select name="position"
                    class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 
                           dark:bg-gray-900 dark:text-white">

                <option value="">-- Pilih Jabatan --</option>
                <option value="Owner">Owner</option>
                <option value="Asisten Owner">Asisten Owner</option>
                <option value="Kepala Produksi">Kepala Produksi</option>
                <option value="Tukang">Tukang</option>
                <option value="Helper">Helper</option>
                <option value="Driver">Driver</option>
                <option value="Admin">Admin</option>
                <option value="Magang">Magang</option>
            </select>
        </div>

        {{-- DEPARTEMEN --}}
        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Departemen</label>
            <input name="department"
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 
                          dark:bg-gray-900 dark:text-white" />
        </div>

        {{-- PHONE --}}
        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">No. HP</label>
            <input name="phone"
                   class="w-full mt-1 rounded border-gray-300 dark:border-gray-700 
                          dark:bg-gray-900 dark:text-white" />
        </div>

        {{-- PHOTO --}}
        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Foto</label>
            <input type="file" name="photo"
                   class="w-full mt-1 block text-gray-700 dark:text-gray-200" />
        </div>

        {{-- STATUS --}}
        <div>
            <label class="font-semibold text-gray-700 dark:text-gray-200">Status</label>
            <select name="status"
                    class="w-full mt-1 rounded border-gray-300 dark:border-gray-700
                           dark:bg-gray-900 dark:text-white">
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>
        </div>

        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-semibold">
            Simpan
        </button>

    </form>

</div>
@endsection
