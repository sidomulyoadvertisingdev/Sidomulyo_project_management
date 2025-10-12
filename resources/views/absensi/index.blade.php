@extends('layouts.absensi')

@section('title', 'Absensi')
@section('header', '📅 Absensi Karyawan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- 🔘 Tombol Absen --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Absensi Karyawan</h1>

        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
            {{-- Absen Masuk --}}
            <form id="checkInForm" method="POST" action="{{ route('absensi.checkin') }}" class="w-full sm:w-auto">
                @csrf
                <input type="hidden" name="location" id="checkInLocation">
                <input type="hidden" name="address" id="checkInAddress">
                <button type="submit" id="checkInBtn"
                        class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow text-center">
                    ✅ Absen Masuk
                </button>
            </form>

            {{-- Absen Pulang --}}
            <form id="checkOutForm" method="POST" action="{{ route('absensi.checkout') }}" class="w-full sm:w-auto">
                @csrf
                <input type="hidden" name="location" id="checkOutLocation">
                <input type="hidden" name="address" id="checkOutAddress">
                <button type="submit" id="checkOutBtn"
                        class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow text-center">
                    🏁 Absen Pulang
                </button>
            </form>
        </div>
    </div>

    {{-- 🔔 Notifikasi --}}
    @if (session('success'))
        <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-100 p-3 rounded shadow">
            {{ session('success') }}
        </div>
    @elseif (session('error'))
        <div class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-100 p-3 rounded shadow">
            {{ session('error') }}
        </div>
    @endif

    {{-- 🧾 Daftar Absensi --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">

        {{-- 💻 Desktop --}}
        <div class="hidden md:block">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">Tanggal</th>
                        <th class="px-4 py-2 text-left">Masuk</th>
                        <th class="px-4 py-2 text-left">Alamat Masuk</th>
                        <th class="px-4 py-2 text-left">Pulang</th>
                        <th class="px-4 py-2 text-left">Alamat Pulang</th>
                        <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendances as $a)
                    <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-2">{{ $a->user->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $a->date }}</td>
                        <td class="px-4 py-2">{{ $a->check_in ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @if($a->address_in)
                                <a href="https://www.google.com/maps?q={{ urlencode($a->location_in) }}"
                                   target="_blank" class="text-blue-600 hover:underline">
                                   {{ $a->address_in }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $a->check_out ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @if($a->address_out)
                                <a href="https://www.google.com/maps?q={{ urlencode($a->location_out) }}"
                                   target="_blank" class="text-blue-600 hover:underline">
                                   {{ $a->address_out }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-2 capitalize">{{ $a->status }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- 📱 Mobile --}}
        <div class="block md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            @foreach ($attendances as $a)
                <div class="p-4 flex flex-col gap-2 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="flex justify-between">
                        <h3 class="font-semibold text-gray-800 dark:text-gray-100">{{ $a->user->name ?? '-' }}</h3>
                        <span class="text-sm text-gray-500">{{ $a->date }}</span>
                    </div>

                    <div class="text-sm text-gray-600 dark:text-gray-300">
                        <p><strong>Masuk:</strong> {{ $a->check_in ?? '-' }}</p>
                        <p><strong>Pulang:</strong> {{ $a->check_out ?? '-' }}</p>

                        @if($a->address_in)
                            <p><strong>Lokasi Masuk:</strong> 
                                <a href="https://www.google.com/maps?q={{ urlencode($a->location_in) }}"
                                   target="_blank" class="text-blue-600 hover:underline">
                                   {{ Str::limit($a->address_in, 40) }}
                                </a>
                            </p>
                        @endif

                        @if($a->address_out)
                            <p><strong>Lokasi Pulang:</strong> 
                                <a href="https://www.google.com/maps?q={{ urlencode($a->location_out) }}"
                                   target="_blank" class="text-blue-600 hover:underline">
                                   {{ Str::limit($a->address_out, 40) }}
                                </a>
                            </p>
                        @endif

                        <p class="mt-1"><strong>Status:</strong> 
                            <span class="capitalize font-medium {{ $a->status == 'hadir' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $a->status }}
                            </span>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 📄 Pagination --}}
    <div class="mt-4">
        {{ $attendances->links() }}
    </div>
</div>

{{-- 📍 Geolocation --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    async function ambilLokasi(formId, locInput, addrInput) {
        if (!navigator.geolocation) {
            alert('Browser tidak mendukung fitur lokasi.');
            return;
        }

        navigator.geolocation.getCurrentPosition(async function(pos) {
            const lat = pos.coords.latitude;
            const lon = pos.coords.longitude;
            const coords = `${lat},${lon}`;
            const mapsUrl = `https://www.google.com/maps?q=${coords}`;

            document.getElementById(locInput).value = coords;

            try {
                const res = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`,
                    { headers: { 'User-Agent': 'AbsensiApp/1.0' } }
                );
                const data = await res.json();
                document.getElementById(addrInput).value = data.display_name || mapsUrl;
            } catch {
                document.getElementById(addrInput).value = mapsUrl;
            }

            // Setelah lokasi dan alamat terisi, baru submit form
            document.getElementById(formId).submit();

        }, function(err) {
            alert('❌ Gagal mengambil lokasi: ' + err.message);
        }, { enableHighAccuracy: true, timeout: 10000 });
    }

    // Intercept form submit agar tunggu lokasi dulu
    document.getElementById('checkInForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        ambilLokasi('checkInForm', 'checkInLocation', 'checkInAddress');
    });

    document.getElementById('checkOutForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        ambilLokasi('checkOutForm', 'checkOutLocation', 'checkOutAddress');
    });
});
</script>
@endsection
