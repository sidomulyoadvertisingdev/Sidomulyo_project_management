@extends('layouts.absensi')

@section('title', 'Laporan Absensi')
@section('header', '📊 Laporan Absensi & Gaji')

@section('content')
<div class="max-w-7xl mx-auto p-6 space-y-6">

    {{-- 🔍 Filter --}}
    <form method="GET" class="bg-white dark:bg-gray-800 rounded shadow p-4 grid grid-cols-1 md:grid-cols-5 gap-3">
        <div>
            <label class="text-sm font-medium">Dari</label>
            <input type="date" name="from" value="{{ $from }}" class="p-2 mt-1 border rounded w-full dark:bg-gray-700 dark:text-gray-100">
        </div>
        <div>
            <label class="text-sm font-medium">Sampai</label>
            <input type="date" name="to" value="{{ $to }}" class="p-2 mt-1 border rounded w-full dark:bg-gray-700 dark:text-gray-100">
        </div>
        <div class="md:col-span-2">
            <label class="text-sm font-medium">Karyawan</label>
            <select name="user_id" class="p-2 mt-1 border rounded w-full dark:bg-gray-700 dark:text-gray-100">
                <option value="">(Semua)</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ $userId == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">Terapkan</button>
        </div>
    </form>

    {{-- 📤 Tombol Export --}}
    <div class="flex justify-end">
        <a href="{{ route('absensi.laporan.export-pdf', request()->all()) }}"
           target="_blank"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            🧾 Export ke PDF
        </a>
    </div>

    {{-- 📋 Ringkasan --}}
    <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
        <h2 class="font-semibold mb-3 text-lg text-gray-800 dark:text-gray-100">📅 Ringkasan Gaji Per Karyawan</h2>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                    <tr>
                        <th class="px-3 py-2 text-left">Karyawan</th>
                        <th class="px-3 py-2 text-left">Hari Kerja</th>
                        <th class="px-3 py-2 text-left">Terlambat (mnt)</th>
                        <th class="px-3 py-2 text-left">Lembur (jam)</th>
                        <th class="px-3 py-2 text-left">Potongan (Rp)</th>
                        <th class="px-3 py-2 text-left">Gaji Lembur (Rp)</th>
                        <th class="px-3 py-2 text-left">Total Gaji Bersih (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalGajiSemua = 0; @endphp
                    @forelse($summary as $uid => $s)
                        @php 
                            $user = $users->firstWhere('id', $uid);
                            $dailyRate = $user->hourly_rate ? $user->hourly_rate * 8 : 0;
                            $gajiPokok = $s['days'] * $dailyRate;
                            $totalGaji = $s['salary_total'] ?? ($gajiPokok + ($s['overtime_pay'] ?? 0) - ($s['deduction_total'] ?? 0));
                            $totalGajiSemua += $totalGaji;
                        @endphp
                        <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-3 py-2 font-medium">{{ $user?->name ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $s['days'] ?? 0 }}</td>
                            <td class="px-3 py-2 {{ ($s['late_minutes'] ?? 0) > 0 ? 'text-red-500 font-semibold' : '' }}">
                                {{ $s['late_minutes'] ?? 0 }}
                            </td>
                            <td class="px-3 py-2 text-blue-500">{{ number_format($s['overtime_hours'] ?? 0, 2) }}</td>
                            <td class="px-3 py-2 text-red-500">Rp {{ number_format($s['deduction_total'] ?? 0, 0, ',', '.') }}</td>
                            <td class="px-3 py-2">Rp {{ number_format($s['overtime_pay'] ?? 0, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 font-bold text-green-600">Rp {{ number_format($totalGaji, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-3 text-center text-gray-500 dark:text-gray-400" colspan="7">📭 Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 dark:bg-gray-700 font-semibold">
                        <td colspan="6" class="px-3 py-2 text-right">💰 Total Gaji Semua Karyawan:</td>
                        <td class="px-3 py-2 text-green-600 font-bold">Rp {{ number_format($totalGajiSemua, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- 🕒 Detail Kehadiran --}}
    <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
        <h2 class="font-semibold mb-3 text-lg text-gray-800 dark:text-gray-100">🕒 Detail Kehadiran & Gaji Harian</h2>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100">
                    <tr>
                        <th class="px-3 py-2 text-left">Tanggal</th>
                        <th class="px-3 py-2 text-left">Karyawan</th>
                        <th class="px-3 py-2 text-left">Jam Masuk</th>
                        <th class="px-3 py-2 text-left">Jam Pulang</th>
                        <th class="px-3 py-2 text-left">Telat?</th>
                        <th class="px-3 py-2 text-left">Menit Telat</th>
                        <th class="px-3 py-2 text-left">Jam Kerja</th>
                        <th class="px-3 py-2 text-left">Lembur (jam)</th>
                        <th class="px-3 py-2 text-left">Potongan (Rp)</th>
                        <th class="px-3 py-2 text-left">Gaji Pokok (Rp)</th>
                        <th class="px-3 py-2 text-left">Gaji Lembur (Rp)</th>
                        <th class="px-3 py-2 text-left">Total Bersih (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $a)
                        @php
                            $date = \Carbon\Carbon::parse($a->date)->format('Y-m-d');
                            $dailySalary = $a->daily_salary ?? 0;
                            $overtimeSalary = $a->overtime_salary ?? 0;
                            $deduction = $a->deduction_salary ?? 0;
                            $total = $a->total_salary ?? (($dailySalary + $overtimeSalary) - $deduction);
                            $isLate = ($a->late_minutes ?? 0) > 0;
                        @endphp
                        <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-3 py-2">{{ $date }}</td>
                            <td class="px-3 py-2 font-medium">{{ $a->user?->name ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $a->check_in ? \Carbon\Carbon::parse($a->check_in)->format('H:i') : '-' }}</td>
                            <td class="px-3 py-2">{{ $a->check_out ? \Carbon\Carbon::parse($a->check_out)->format('H:i') : '-' }}</td>
                            <td class="px-3 py-2 {{ $isLate ? 'text-red-500 font-semibold' : 'text-green-600' }}">
                                {{ $isLate ? 'Ya' : 'Tepat' }}
                            </td>
                            <td class="px-3 py-2">{{ $a->late_minutes ?? 0 }}</td>
                            <td class="px-3 py-2">{{ number_format($a->work_hours ?? 0, 2) }}</td>
                            <td class="px-3 py-2 text-blue-500">{{ number_format($a->overtime_hours ?? 0, 2) }}</td>
                            <td class="px-3 py-2 text-red-500">Rp {{ number_format($deduction, 0, ',', '.') }}</td>
                            <td class="px-3 py-2">Rp {{ number_format($dailySalary, 0, ',', '.') }}</td>
                            <td class="px-3 py-2">Rp {{ number_format($overtimeSalary, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 font-bold text-green-600">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-2 text-center" colspan="12">📭 Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
