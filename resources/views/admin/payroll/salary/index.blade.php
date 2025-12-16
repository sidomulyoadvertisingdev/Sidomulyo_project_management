@extends('layouts.absensi')

@section('title', 'Pengaturan Gaji Karyawan')

@section('content')

<h1 class="text-xl font-bold mb-4">Pengaturan Gaji Karyawan</h1>

@if (session('success'))
    <div class="p-3 bg-green-100 text-green-700 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
    <table class="w-full table-auto">
        <thead>
            <tr class="border-b dark:border-gray-700">
                <th class="p-2 text-left">Nama</th>
                <th class="p-2 text-left">Email</th>
                <th class="p-2 text-left">Gaji (Rp)</th>
                <th class="p-2 text-left">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($employees as $user)
                <tr class="border-b dark:border-gray-700">
                    <td class="p-2">{{ $user->name }}</td>
                    <td class="p-2">{{ $user->email }}</td>

                    <td class="p-2">
                        <form method="POST" action="{{ route('admin.payroll.salary.update', $user->id) }}">
                            @csrf
                            @method('PUT')

                            <input type="number" 
                                   name="salary"
                                   value="{{ $user->salary ?? 0 }}"
                                   class="border rounded p-1 w-32 dark:bg-gray-700 dark:text-white">

                            <button 
                                class="bg-blue-600 text-white px-3 py-1 rounded ml-2 hover:bg-blue-700">
                                Simpan
                            </button>
                        </form>
                    </td>

                    <td class="p-2 text-sm text-gray-600 dark:text-gray-300">
                        <span class="material-icons">edit</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $employees->links() }} {{-- PAGINATION FIXED --}}
    </div>
</div>

@endsection
