@extends('layouts.absensi')

@section('title', 'Data Absensi')

@section('content')

<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            📊 Data Absensi Karyawan
        </h1>
    </div>

    <!-- Filter Section -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="text-sm text-gray-600 dark:text-gray-300">Cari Nama</label>
                <input type="text" id="searchName"
                    class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    placeholder="Ketik nama karyawan...">
            </div>

            <div>
                <label class="text-sm text-gray-600 dark:text-gray-300">Filter Tanggal</label>
                <input type="date" id="filterDate"
                    class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-5">

        <table id="absensiTable" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead>
                <tr class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    <th class="px-4 py-3 text-left text-sm font-semibold">Nama</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Tipe</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Waktu</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold">Tanggal</th>
                    <th class="px-4 py-3 text-center text-sm font-semibold">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-gray-800 dark:text-gray-100"></tbody>
        </table>

    </div>

</div>

@endsection

@section('scripts')
<script>
$(document).ready(function () {

    let table = $('#absensiTable').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        pagingType: "simple_numbers",
        ajax: {
            url: "{{ route('admin.absensi.data') }}",
            data: function (d) {
                d.search = $('#searchName').val();
                d.date   = $('#filterDate').val();
            }
        },
        columns: [
            { data: 'name', name: 'name',
                render: function(data){
                    return `<span class="font-semibold">${data}</span>`;
                }
            },
            { data: 'type', name: 'type',
                render: function(data){
                    return `<span class="px-2 py-1 rounded-md text-xs bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300">${data}</span>`;
                }
            },
            { data: 'status', name: 'status',
                render: function(status){
                    let color = status === 'On Time'
                        ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300'
                        : 'bg-red-100 text-red-600 dark:bg-red-900 dark:text-red-300';

                    return `<span class="px-2 py-1 rounded-md text-xs ${color}">${status}</span>`;
                }
            },
            { data: 'time', name: 'time' },
            { data: 'date', name: 'date' },
            { data: 'action', name: 'action', orderable: false, searchable: false,
                render: function(data){
                    return `<div class="text-center">${data}</div>`;
                }
            },
        ]
    });

    // Live search
    $('#searchName').keyup(function () {
        table.draw();
    });

    // Date filter
    $('#filterDate').change(function () {
        table.draw();
    });

});
</script>
@endsection
