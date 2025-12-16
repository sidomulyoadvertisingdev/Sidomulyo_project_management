@extends('layouts.absensi')

@section('title', 'Rekap Slip Gaji')

@section('content')

<h2 class="text-xl font-bold mb-4">Rekap Slip Gaji</h2>

<div class="bg-white dark:bg-gray-800 p-6 shadow rounded-lg">

    <form method="GET" action="{{ route('admin.payroll.slip.rekap.pdf') }}" class="mb-4">
        <label class="font-semibold">Pilih Bulan</label>
        <div class="flex gap-3 mt-2">
            <input type="month" name="month" value="{{ date('Y-m') }}" class="p-2 border rounded dark:bg-gray-700 dark:border-gray-600">
            <button class="px-4 py-2 bg-blue-600 text-white rounded shadow">Download PDF</button>
        </div>
    </form>

    <table class="table-auto w-full mt-3 text-left">
        <thead>
            <tr class="border-b">
                <th class="py-2">Nama</th>
                <th class="py-2">Jabatan</th>
                <th class="py-2">Gaji Pokok</th>
                <th class="py-2">Lembur</th>
                <th class="py-2">Total</th>
            </tr>
        </thead>

        <tbody>
            @foreach($employees as $emp)
            <tr class="border-b">
                <td class="py-2">{{ $emp->name }}</td>
                <td>{{ $emp->position ?? '-' }}</td>
                <td>Rp{{ number_format($emp->salary ?? 0) }}</td>
                <td>{{ $emp->overtime_total ?? 0 }} Jam</td>
                <td><strong>Rp{{ number_format(($emp->salary ?? 0) + (($emp->overtime_total ?? 0) * 15000 )) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
