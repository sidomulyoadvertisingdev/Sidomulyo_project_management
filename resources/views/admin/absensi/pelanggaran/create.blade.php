@extends('layouts.absensi')

@section('title', 'Tambah Pelanggaran')
@section('header', 'Tambah Pelanggaran Karyawan')

@section('content')
<div class="max-w-3xl mx-auto">

    <a href="{{ route('admin.absensi.pelanggaran') }}" 
       class="text-sm text-gray-600 mb-4 inline-block">&larr; Kembali</a>

    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow">
        <form action="{{ route('admin.absensi.pelanggaran.store') }}" method="POST">
            @csrf

            {{-- Karyawan --}}
            <div class="mb-4">
                <label class="font-medium text-gray-700 dark:text-gray-200">Karyawan</label>
                <select name="user_id" required 
                        class="w-full p-2 mt-1 bg-gray-50 dark:bg-gray-900 border rounded">
                    <option value="">-- Pilih Karyawan --</option>

                    @foreach($employees as $e)
                        <option value="{{ $e->id }}">{{ $e->name }} ({{ $e->email }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Tipe Pelanggaran --}}
            <div class="mb-4">
                <label class="font-medium text-gray-700 dark:text-gray-200">Tipe Pelanggaran</label>
                <input type="text" name="type" class="w-full p-2 bg-gray-50 dark:bg-gray-900 border rounded">
            </div>

            {{-- Level --}}
            <div class="mb-4">
                <label class="font-medium text-gray-700 dark:text-gray-200">Level</label>
                <select name="level" class="w-full p-2 mt-1 bg-gray-50 dark:bg-gray-900 border rounded">
                    <option value="SP1">SP1</option>
                    <option value="SP2">SP2</option>
                    <option value="SP3">SP3</option>
                </select>
            </div>

            {{-- Tanggal --}}
            <div class="mb-4">
                <label class="font-medium text-gray-700 dark:text-gray-200">Tanggal</label>
                <input type="date" name="date" 
                       value="{{ date('Y-m-d') }}"
                       class="w-full p-2 bg-gray-50 dark:bg-gray-900 border rounded">
            </div>

            {{-- Catatan --}}
            <div class="mb-4">
                <label class="font-medium text-gray-700 dark:text-gray-200">Catatan</label>
                <textarea name="notes" rows="3" 
                          class="w-full p-2 bg-gray-50 dark:bg-gray-900 border rounded"></textarea>
            </div>

            <button class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Simpan
            </button>
        </form>
    </div>
</div>
@endsection
