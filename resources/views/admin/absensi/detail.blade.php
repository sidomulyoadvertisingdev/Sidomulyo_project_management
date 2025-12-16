@extends('layouts.absensi')

@section('title', 'Detail Absensi')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- MAIN DETAIL -->
    <div class="md:col-span-2 space-y-6">

        <!-- Card Informasi Karyawan -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">
                🧑‍💼 Informasi Karyawan
            </h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nama:</p>
                    <p class="font-semibold">{{ $attendance->user->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal:</p>
                    <p class="font-semibold">{{ $attendance->date }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tipe Absensi:</p>
                    <span class="px-2 py-1 rounded bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 text-sm font-semibold">
                        {{ $attendance->type }}
                    </span>
                </div>

                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status:</p>
                    @php
                        $color = $attendance->status === 'On Time'
                            ? 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300'
                            : 'bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300';
                    @endphp

                    <span class="px-2 py-1 rounded text-sm font-semibold {{ $color }}">
                        {{ $attendance->status }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Foto Check-In & Check-Out -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">📸 Foto Absensi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="font-semibold mb-2">Check-in</p>
                    @if ($attendance->photo_in)
                        <img src="{{ asset('storage/'.$attendance->photo_in) }}"
                             class="rounded-lg shadow w-full object-cover max-h-64">
                    @else
                        <p class="text-gray-500">Tidak ada foto</p>
                    @endif
                </div>

                <div>
                    <p class="font-semibold mb-2">Check-out</p>
                    @if ($attendance->photo_out)
                        <img src="{{ asset('storage/'.$attendance->photo_out) }}"
                             class="rounded-lg shadow w-full object-cover max-h-64">
                    @else
                        <p class="text-gray-500">Tidak ada foto</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Lokasi Maps -->
        @if ($attendance->latitude && $attendance->longitude)
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-100">📍 Lokasi Absensi</h2>

            <iframe
                width="100%"
                height="300"
                class="rounded-lg"
                src="https://maps.google.com/maps?q={{ $attendance->latitude }},{{ $attendance->longitude }}&z=16&output=embed">
            </iframe>
        </div>
        @endif

    </div>

    <!-- SIDEBAR RIWAYAT ABSENSI -->
    <div class="space-y-6">

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h2 class="text-lg font-bold mb-4 text-gray-800 dark:text-gray-200">
                🗂 Riwayat Absensi Karyawan
            </h2>

            <ul class="space-y-3">
                @foreach ($history as $h)
                <li class="border-b dark:border-gray-700 pb-3">
                    <p class="font-semibold">{{ $h->date }}</p>
                    <p class="text-sm text-gray-500">
                        {{ ucfirst($h->type) }} — 
                        <span class="font-semibold text-green-600 dark:text-green-300">{{ $h->status }}</span>
                    </p>

                    <a href="{{ route('admin.absensi.data.show', $h->id) }}"
                       class="text-blue-500 hover:underline text-sm">
                       Detail →
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

    </div>

</div>

@endsection
