@extends('layouts.absensi')

@section('title', 'Pengaturan Jam Kerja')
@section('header', '⚙️ Pengaturan Jam Kerja')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    {{-- ✅ Notifikasi sukses --}}
    @if (session('success'))
        <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-100 border border-green-300 dark:border-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- 🕒 Form Tambah Shift --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Tambah Shift Baru</h2>

        <form method="POST" action="{{ route('jam-kerja.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            <input name="name" type="text" required placeholder="Nama Shift" class="p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
            <input name="start_time" type="time" required class="p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
            <input name="end_time" type="time" required class="p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
            <button class="bg-green-600 hover:bg-green-700 text-white font-semibold rounded px-4">💾 Simpan</button>
        </form>
    </div>

    {{-- 📋 Daftar Shift --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Daftar Shift</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="p-2 text-left">Nama</th>
                        <th class="p-2 text-left">Masuk</th>
                        <th class="p-2 text-left">Pulang</th>
                        <th class="p-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($schedules as $s)
                    <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="p-2">{{ $s->name }}</td>
                        <td class="p-2">{{ $s->start_time }}</td>
                        <td class="p-2">{{ $s->end_time }}</td>
                        <td class="p-2 text-right space-x-2">
                            {{-- Edit form --}}
                            <form method="POST" action="{{ route('jam-kerja.update', $s) }}" class="inline-flex flex-wrap gap-2">
                                @csrf @method('PUT')
                                <input name="name" type="text" value="{{ $s->name }}" class="p-1 border rounded dark:bg-gray-700 dark:text-gray-100 w-28">
                                <input name="start_time" type="time" value="{{ $s->start_time }}" class="p-1 border rounded dark:bg-gray-700 dark:text-gray-100">
                                <input name="end_time" type="time" value="{{ $s->end_time }}" class="p-1 border rounded dark:bg-gray-700 dark:text-gray-100">
                                <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 rounded">Update</button>
                            </form>

                            {{-- Hapus --}}
                            <form method="POST" action="{{ route('jam-kerja.destroy', $s) }}" class="inline">
                                @csrf @method('DELETE')
                                <button class="bg-red-600 hover:bg-red-700 text-white px-3 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="p-3 text-center text-gray-500 dark:text-gray-400" colspan="4">📭 Belum ada shift</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 👷 Penugasan Shift & Gaji --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Penugasan Shift & Gaji per Karyawan</h2>

        <form method="POST" action="{{ route('jam-kerja.assign') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            <select name="user_id" required class="p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                <option value="">-- Pilih Karyawan --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </select>

            <select name="work_schedule_id" class="p-2 border rounded dark:bg-gray-700 dark:text-gray-100">
                <option value="">(Tanpa Shift)</option>
                @foreach($schedules as $s)
                    <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->start_time }} - {{ $s->end_time }})</option>
                @endforeach
            </select>

            <input type="number" step="0.01" name="hourly_rate" placeholder="Gaji per jam (Rp)" class="p-2 border rounded dark:bg-gray-700 dark:text-gray-100">

            <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded px-4">💾 Simpan</button>
        </form>

        {{-- Tabel Penugasan --}}
        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="p-2 text-left">Nama</th>
                        <th class="p-2 text-left">Shift</th>
                        <th class="p-2 text-left">Rate / Jam</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="p-2">{{ $u->name }}</td>
                            <td class="p-2">{{ $u->workSchedule?->name ?? '-' }}</td>
                            <td class="p-2">Rp {{ number_format($u->hourly_rate ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="p-3 text-center text-gray-500 dark:text-gray-400" colspan="3">Tidak ada data karyawan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
