@extends('layouts.absensi')

@section('title', 'Verifikasi Dokumen Absensi')

@section('content')
<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
            Verifikasi Dokumen Absensi
        </h1>
        <p class="text-gray-600 dark:text-gray-300">
            Halaman ini digunakan untuk memverifikasi keaslian dokumen absensi berdasarkan QR & tanda tangan digital.
        </p>
    </div>

    <!-- Card -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700">

        <!-- Status Section -->
        <div class="mb-6">
            @if ($isValid && !$isExpired)
                <div class="p-4 rounded-lg bg-green-50 border border-green-300 text-green-800 flex items-center gap-3">
                    <span class="material-icons text-green-600">verified</span>
                    <div>
                        <strong>DOKUMEN VALID</strong><br>
                        Tanda tangan digital cocok & dokumen masih berlaku.
                    </div>
                </div>
            @elseif ($isValid && $isExpired)
                <div class="p-4 rounded-lg bg-yellow-50 border border-yellow-300 text-yellow-800 flex items-center gap-3">
                    <span class="material-icons text-yellow-600">warning</span>
                    <div>
                        <strong>DOKUMEN KEDALUWARSA</strong><br>
                        Signature cocok, namun dokumen sudah melewati masa berlaku.
                    </div>
                </div>
            @else
                <div class="p-4 rounded-lg bg-red-50 border border-red-300 text-red-800 flex items-center gap-3">
                    <span class="material-icons text-red-600">dangerous</span>
                    <div>
                        <strong>DOKUMEN TIDAK VALID</strong><br>
                        Signature tidak cocok. Dokumen kemungkinan telah dimanipulasi.
                    </div>
                </div>
            @endif
        </div>

        <!-- Info User & Dokumen -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg border border-gray-300 dark:border-gray-700">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    Informasi Dokumen
                </h3>

                <p><strong>Nama Karyawan:</strong> {{ $user->name ?? '-' }}</p>
                <p><strong>Bulan:</strong> {{ $month }}</p>
                <p><strong>Dibuat:</strong> {{ \Carbon\Carbon::createFromTimestamp($issued)->format('d M Y H:i') }}</p>
                <p><strong>Diverifikasi:</strong> {{ $verifiedAt }}</p>
                <p class="break-all">
                    <strong>Signature:</strong><br>
                    <code class="text-xs text-gray-700 dark:text-gray-300">{{ $hash }}</code>
                </p>
            </div>

            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg border border-gray-300 dark:border-gray-700">
                <h3 class="font-semibold text-gray-800 dark:text-gray-100 mb-2">
                    Validasi Sistem
                </h3>

                <p><strong>Valid Signature:</strong>
                    {!! $isValid ? '<span class="text-green-600 font-bold">Ya</span>' : '<span class="text-red-600 font-bold">Tidak</span>' !!}
                </p>

                <p><strong>Kedaluwarsa:</strong>
                    {!! $isExpired ? '<span class="text-yellow-600 font-bold">Ya</span>' : '<span class="text-green-600 font-bold">Tidak</span>' !!}
                </p>

                <p><strong>Masa Berlaku:</strong> {{ $ttl / 86400 }} hari</p>

                <p class="text-xs text-gray-500 mt-4">
                    Signature diverifikasi menggunakan HMAC-SHA256 dan APP_KEY aplikasi.
                </p>
            </div>

        </div>

        <!-- Riwayat Absensi -->
        <div class="mt-8">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">
                Riwayat Absensi ({{ $month }})
            </h2>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm border border-gray-300 dark:border-gray-700">
                    <thead class="bg-gray-200 dark:bg-gray-700 dark:text-gray-100">
                        <tr>
                            <th class="px-3 py-2 border">Tanggal</th>
                            <th class="px-3 py-2 border">Tipe</th>
                            <th class="px-3 py-2 border">Status</th>
                            <th class="px-3 py-2 border">Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $a)
                            <tr class="bg-white dark:bg-gray-900 border-b dark:border-gray-700">
                                <td class="px-3 py-2 border">{{ $a->created_at->format('Y-m-d') }}</td>
                                <td class="px-3 py-2 border">{{ ucfirst($a->type) }}</td>
                                <td class="px-3 py-2 border">{{ $a->status }}</td>
                                <td class="px-3 py-2 border">{{ $a->created_at->format('H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-gray-500 dark:text-gray-300">
                                    Tidak ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>
@endsection
