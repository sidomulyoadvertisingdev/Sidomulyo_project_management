@extends('layouts.absensi')

@section('title', 'Buat Surat Peringatan')
@section('content')

<div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 shadow rounded p-6">

    <h2 class="text-xl font-bold mb-4 text-gray-700 dark:text-gray-200">Buat Surat Peringatan</h2>

    <form action="{{ route('admin.absensi.sp.store') }}" method="POST">
        @csrf

        <!-- Karyawan -->
        <div class="mb-4">
            <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-300">Pilih Karyawan</label>
            <select name="user_id" class="w-full border rounded p-2">
                <option value="">-- Pilih Karyawan --</option>

                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Level SP -->
        <div class="mb-4">
            <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-300">Level SP</label>
            <select name="level" class="w-full border rounded p-2">
                <option value="SP1">SP1</option>
                <option value="SP2">SP2</option>
                <option value="SP3">SP3</option>
            </select>
        </div>

        <!-- Alasan -->
        <div class="mb-4">
            <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-300">Alasan</label>
            <textarea name="reason" rows="4" class="w-full border rounded p-2"></textarea>
        </div>

        <!-- Tanggal -->
        <div class="mb-4">
            <label class="block font-semibold mb-1 text-gray-700 dark:text-gray-300">Tanggal</label>
            <input type="date" name="date" class="w-full border rounded p-2">
        </div>

        <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Buat SP
        </button>
    </form>

</div>

@endsection
