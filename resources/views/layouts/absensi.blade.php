<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Absensi')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">

<div class="flex min-h-screen">

    <!-- ======================= SIDEBAR DESKTOP (PALING ATAS) ======================= -->
    <div class="hidden md:flex fixed top-0 left-0 h-screen z-50
                bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700
                transition-all duration-300 flex-col group shadow-lg"
         @mouseenter="sidebarOpen = true"
         @mouseleave="sidebarOpen = false"
         :class="sidebarOpen ? 'w-64' : 'w-16'">

        <!-- LOGO (SELALU KELIHATAN) -->
        <div class="flex items-center justify-center p-4 shrink-0">
            <a href="{{ route('admin.absensi.dashboard') }}">
                <img src="{{ asset('images/logo.svg') }}"
                     class="h-10 transition-all duration-200 group-hover:scale-105"
                     alt="Logo">
            </a>
        </div>

        <!-- NAVIGATION -->
        <nav class="flex-1 space-y-1 px-2 overflow-y-auto">

            <x-nav.item route="admin.absensi.dashboard" icon="home" label="Dashboard" />

            @hasanyrole('Super Admin|Manager|Admin')
            <x-nav.item route="admin.absensi.data" icon="fact_check" label="Data Absensi" />
            <x-nav.item route="admin.absensi.jadwal" icon="schedule" label="Jadwal Kerja" />
            <x-nav.item route="admin.absensi.pelanggaran" icon="warning" label="Pelanggaran" />
            <x-nav.item route="admin.absensi.sp" icon="report" label="Surat Peringatan" />
            <x-nav.item route="admin.employees.index" icon="group" label="Data Karyawan" />

            <x-nav.item route="admin.absensi.lembur.index" icon="timer" label="Lembur" />
            <x-nav.item route="admin.absensi.lembur.rekap" icon="summarize" label="Rekap Lembur" />

            <x-nav.item route="admin.payroll.slip.index" icon="receipt_long" label="Slip Gaji" />
            <x-nav.item route="admin.payroll.slip.rekap" icon="table_view" label="Rekap Slip Gaji" />
            <x-nav.item route="admin.payroll.salary.index" icon="payments" label="Gaji Karyawan" />
            @endhasanyrole

            <div class="border-t border-gray-200 dark:border-gray-700 my-3"></div>

            <x-nav.item route="dashboard" icon="arrow_back" label="Kembali ke App" />

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center p-2 rounded
                               text-gray-700 dark:text-gray-200
                               hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">logout</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- ======================= MAIN CONTENT ======================= -->
    <div class="flex-1 flex flex-col md:ml-16 relative z-0">

        <!-- HEADER (DI BAWAH SIDEBAR) -->
        <header class="bg-white dark:bg-gray-800 shadow p-4 sticky top-0 z-40">
            <div class="flex items-center justify-between">

                <button class="md:hidden material-icons text-3xl dark:text-white"
                        @click="sidebarOpen = !sidebarOpen">
                    menu
                </button>

                <h1 class="text-lg font-bold text-gray-800 dark:text-gray-100">
                    {{ $header ?? 'Sistem Absensi' }}
                </h1>

                <x-nav.profile />
            </div>
        </header>

        <main class="p-6">
            @yield('content')
        </main>
    </div>

</div>

<x-nav.bottom />

</body>
</html>
