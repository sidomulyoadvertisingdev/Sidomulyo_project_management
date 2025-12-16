@extends('layouts.absensi')

@section('title', 'Slip Gaji')

@section('content')

<div class="mb-6">
    <h2 class="text-xl font-bold">Daftar Slip Gaji</h2>
    <p class="text-gray-600 dark:text-gray-300">Generate slip gaji setiap karyawan</p>
</div>

<div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

    <table class="table-auto w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="py-2">Nama</th>
                <th class="py-2">Jabatan</th>
                <th class="py-2">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($employees as $emp)
                <tr class="border-b">
                    <td class="py-2">{{ $emp->name }}</td>
                    <td>{{ $emp->position ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.payroll.slip.generate', $emp->id) }}" 
                           class="px-3 py-1 bg-blue-600 text-white rounded shadow">
                            Buat Slip
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
