@extends('layouts.absensi')

@section('title', 'Jadwal Kerja')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Pengaturan Jadwal Kerja</h1>
    <p class="text-gray-600 dark:text-gray-300">Atur shift, jam masuk, jam pulang, dan jam istirahat karyawan.</p>
</div>

{{-- ALERT MESSAGE --}}
@if (session('success'))
    <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- FORM TAMBAH JADWAL --}}
    <div class="col-span-1">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">

            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Tambah Jadwal</h3>

            <form action="{{ route('admin.absensi.jadwal.store') }}" method="POST">
                @csrf

                {{-- Karyawan --}}
                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Karyawan</label>
                <select name="user_id" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white mb-4" required>
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                    @endforeach
                </select>

                {{-- Nama Shift --}}
                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Shift</label>
                <input type="text" name="shift_name" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white mb-4" required>

                {{-- Jam Masuk --}}
                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jam Masuk</label>
                <input type="time" name="time_in" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white mb-4" required>

                {{-- Jam Pulang --}}
                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Jam Pulang</label>
                <input type="time" name="time_out" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white mb-4" required>

                {{-- Jam Istirahat --}}
                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Istirahat Mulai</label>
                <input type="time" name="break_start" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white mb-4">

                <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Istirahat Selesai</label>
                <input type="time" name="break_end" class="w-full rounded border-gray-300 dark:bg-gray-700 dark:text-white mb-4">

                <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg">
                    Tambah Jadwal
                </button>

            </form>

        </div>
    </div>

    {{-- TABLE DATA JADWAL --}}
    <div class="col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5">

            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Daftar Jadwal Kerja</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <th class="p-3 border">Karyawan</th>
                            <th class="p-3 border">Shift</th>
                            <th class="p-3 border">Jam Masuk</th>
                            <th class="p-3 border">Jam Pulang</th>
                            <th class="p-3 border">Istirahat</th>
                            <th class="p-3 border w-32">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($schedules as $s)
                        <tr class="border hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="p-3">{{ $s->user->name }}</td>
                            <td class="p-3">{{ $s->shift_name }}</td>
                            <td class="p-3">{{ $s->time_in }}</td>
                            <td class="p-3">{{ $s->time_out }}</td>
                            <td class="p-3">
                                {{ $s->break_start ?? '-' }} - {{ $s->break_end ?? '-' }}
                            </td>
                            <td class="p-3">

                                {{-- EDIT BUTTON --}}
                                <button 
                                    onclick="openEditModal({{ $s->id }}, '{{ $s->shift_name }}', '{{ $s->time_in }}', '{{ $s->time_out }}', '{{ $s->break_start }}', '{{ $s->break_end }}')"
                                    class="text-blue-600 hover:underline">
                                    Edit
                                </button>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-gray-500 dark:text-gray-300">
                                Tidak ada jadwal kerja.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $schedules->links() }}
            </div>

        </div>
    </div>

</div>

{{-- ========================= EDIT MODAL ========================= --}}
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg w-full max-w-md">

        <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">Edit Jadwal</h2>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <label class="block mb-2">Nama Shift</label>
            <input type="text" id="edit_shift_name" name="shift_name" class="w-full mb-3">

            <label class="block mb-2">Jam Masuk</label>
            <input type="time" id="edit_time_in" name="time_in" class="w-full mb-3">

            <label class="block mb-2">Jam Pulang</label>
            <input type="time" id="edit_time_out" name="time_out" class="w-full mb-3">

            <label class="block mb-2">Istirahat Mulai</label>
            <input type="time" id="edit_break_start" name="break_start" class="w-full mb-3">

            <label class="block mb-2">Istirahat Selesai</label>
            <input type="time" id="edit_break_end" name="break_end" class="w-full mb-3">

            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                <button class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
            </div>

        </form>
    </div>
</div>

<script>
function openEditModal(id, shift, timeIn, timeOut, breakStart, breakEnd) {
    document.getElementById("edit_shift_name").value = shift;
    document.getElementById("edit_time_in").value = timeIn;
    document.getElementById("edit_time_out").value = timeOut;
    document.getElementById("edit_break_start").value = breakStart;
    document.getElementById("edit_break_end").value = breakEnd;

    document.getElementById("editForm").action = "/admin/absensi/jadwal/" + id;
    document.getElementById("editModal").classList.remove("hidden");
}

function closeEditModal() {
    document.getElementById("editModal").classList.add("hidden");
}
</script>

@endsection
