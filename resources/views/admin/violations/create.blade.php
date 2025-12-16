@extends('layouts.absensi')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-6">

    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
        ⚠️ Tambah Pelanggaran Karyawan
    </h1>

    {{-- Alert --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.violations.store') }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow space-y-5">

        @csrf

        {{-- Employee --}}
        <div>
            <label class="text-gray-700 dark:text-gray-200 font-semibold">Karyawan</label>
            <select name="employee_id"
                    class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 
                           dark:bg-gray-900 dark:text-gray-200 focus:ring-green-500">
                @foreach($employees as $e)
                    <option value="{{ $e->id }}">{{ $e->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Jenis pelanggaran --}}
        <div>
            <label class="text-gray-700 dark:text-gray-200 font-semibold">Jenis Pelanggaran</label>
            <input type="text"
                   name="type"
                   class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 
                          dark:bg-gray-900 dark:text-gray-200 focus:ring-green-500"
                   placeholder="Contoh: Main HP saat bekerja">
        </div>

        {{-- Level --}}
        <div>
            <label class="text-gray-700 dark:text-gray-200 font-semibold">Level Pelanggaran</label>
            <select name="level"
                    class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 
                           dark:bg-gray-900 dark:text-gray-200 focus:ring-green-500">
                <option value="ringan">Ringan</option>
                <option value="sedang">Sedang</option>
                <option value="berat">Berat</option>
            </select>
        </div>

        {{-- Kronologi --}}
        <div>
            <label class="text-gray-700 dark:text-gray-200 font-semibold">Kronologi</label>
            <textarea name="summary"
                      rows="4"
                      class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 
                             dark:bg-gray-900 dark:text-gray-200 focus:ring-green-500"
                      placeholder="Tuliskan kronologi singkat kejadian..."></textarea>
        </div>

        {{-- Bukti --}}
        <div>
            <label class="text-gray-700 dark:text-gray-200 font-semibold">Upload Bukti</label>
            <input type="file" 
                   name="evidence"
                   class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 
                          dark:bg-gray-900 dark:text-gray-200 focus:ring-green-500">
        </div>

        {{-- Submit --}}
        <div class="pt-4">
            <button
                class="w-full sm:w-auto bg-green-600 hover:bg-green-700 
                       text-white font-semibold px-5 py-2.5 rounded-lg shadow">
                💾 Simpan Pelanggaran
            </button>
        </div>

    </form>
</div>
@endsection
