@extends('layouts.absensi')

@section('title', 'Generate Slip Gaji')

@section('content')

<h2 class="text-xl font-bold mb-4">Generate Slip Gaji</h2>

<div class="bg-white dark:bg-gray-800 p-6 shadow rounded-lg">

    <form action="{{ route('admin.payroll.slip.pdf', $user->id) }}" method="GET">
        <div class="mb-4">
            <label class="block font-semibold mb-1">Karyawan</label>
            <input type="text" value="{{ $user->name }}" class="w-full p-2 bg-gray-100 dark:bg-gray-700 rounded" readonly>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Bulan</label>
            <input type="month" name="month" value="{{ date('Y-m') }}"
                   class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded shadow">
            Generate Slip PDF
        </button>
    </form>

</div>

@endsection
