<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Absensi')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
<div class="flex min-h-screen">

    <!-- 🟢 SIDEBAR (Desktop) -->
    <div 
        class="hidden md:flex fixed top-0 left-0 h-screen z-40
               bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 
               transition-all duration-300 flex-col group"
        @mouseenter="sidebarOpen = true" 
        @mouseleave="sidebarOpen = false"
        :class="sidebarOpen ? 'w-64' : 'w-16'">

        <!-- Logo -->
        <div class="flex items-center justify-center p-4">
            <a href="{{ route('absensi.index') }}" class="block">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>

        <!-- Navigasi -->
        <nav class="flex-1 space-y-1 px-2 overflow-y-auto">

            {{-- Home --}}
            <a href="{{ route('absensi.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('absensi.index') ? 'bg-green-100 text-green-700 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                <span class="material-icons">home</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Home</span>
            </a>

            {{-- Laporan --}}
            @hasanyrole('Super Admin|Manager')
            <a href="{{ route('absensi.report') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('absensi.report') ? 'bg-green-100 text-green-700 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                <span class="material-icons">bar_chart</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Laporan</span>
            </a>

            <a href="{{ route('jam-kerja.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('jam-kerja.*') ? 'bg-green-100 text-green-700 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                <span class="material-icons">schedule</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Jam Kerja</span>
            </a>
            @endhasanyrole

            {{-- Kembali ke Dashboard --}}
            <a href="{{ route('dashboard') }}" 
               class="flex items-center p-2 rounded mt-4 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">arrow_back</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Kembali ke App</span>
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center p-2 rounded 
                               text-left text-gray-700 dark:text-gray-200
                               hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons">logout</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- 🟢 SIDEBAR (Mobile Overlay) -->
    <div 
        x-show="sidebarOpen"
        x-transition
        class="fixed inset-0 z-50 flex md:hidden"
        @click.self="sidebarOpen = false"
    >
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-40" @click="sidebarOpen = false"></div>

        <!-- Drawer -->
        <div class="relative w-64 bg-white dark:bg-gray-800 shadow-lg h-full p-4 overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Menu</h2>
                <button @click="sidebarOpen = false" class="material-icons text-gray-600 dark:text-gray-300">close</button>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('absensi.index') }}" class="flex items-center p-2 rounded {{ request()->routeIs('absensi.index') ? 'bg-green-100 text-green-700 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}">
                    <span class="material-icons mr-2">home</span> Home
                </a>

                @hasanyrole('Super Admin|Manager')
                <a href="{{ route('absensi.report') }}" class="flex items-center p-2 rounded {{ request()->routeIs('absensi.report') ? 'bg-green-100 text-green-700 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}">
                    <span class="material-icons mr-2">bar_chart</span> Laporan
                </a>

                <a href="{{ route('jam-kerja.index') }}" class="flex items-center p-2 rounded {{ request()->routeIs('jam-kerja.*') ? 'bg-green-100 text-green-700 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}">
                    <span class="material-icons mr-2">schedule</span> Jam Kerja
                </a>
                @endhasanyrole

                <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span class="material-icons mr-2">arrow_back</span> Kembali ke App
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex items-center p-2 rounded text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 w-full text-left">
                        <span class="material-icons mr-2">logout</span> Logout
                    </button>
                </form>
            </nav>
        </div>
    </div>

    <!-- 🟢 MAIN CONTENT -->
    <div class="flex-1 flex flex-col md:ml-16">
        <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-40">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">

                <!-- 🍔 Hamburger (Mobile Only) -->
                <div class="flex items-center md:hidden">
                    <button @click="sidebarOpen = !sidebarOpen" class="material-icons text-gray-700 dark:text-gray-200 text-3xl">
                        menu
                    </button>
                </div>

                <h1 class="text-lg font-bold text-gray-700 dark:text-gray-200 truncate">
                    {{ $header ?? 'Sistem Absensi' }}
                </h1>

                <div class="flex items-center gap-4">
                    <!-- Dark Mode -->
                    <button @click="document.documentElement.classList.toggle('dark')" 
                            class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600">
                        <span class="material-icons dark:hidden">light_mode</span>
                        <span class="material-icons hidden dark:block">dark_mode</span>
                    </button>

                    <!-- Profil -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2">
                            <span class="material-icons text-2xl">account_circle</span>
                            <span class="hidden sm:inline">{{ Auth::user()->name ?? 'User' }}</span>
                        </button>
                        <div x-show="open" @click.away="open = false" 
                             class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border rounded-lg shadow-lg z-50">
                            <a href="{{ route('profile.edit') }}" 
                               class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-6 pb-24 md:pb-6">
            @yield('content')
        </main>
    </div>
</div>

<!-- 🔹 BOTTOM NAVBAR (Mobile Only) -->
<nav class="fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 shadow-inner flex justify-around items-center py-2 md:hidden z-50">
    <a href="{{ route('absensi.index') }}" class="flex flex-col items-center text-sm {{ request()->routeIs('absensi.index') ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
        <span class="material-icons">home</span>
        <span>Home</span>
    </a>

    @hasanyrole('Super Admin|Manager')
    <a href="{{ route('absensi.report') }}" class="flex flex-col items-center text-sm {{ request()->routeIs('absensi.report') ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
        <span class="material-icons">bar_chart</span>
        <span>Laporan</span>
    </a>

    <a href="{{ route('jam-kerja.index') }}" class="flex flex-col items-center text-sm {{ request()->routeIs('jam-kerja.*') ? 'text-green-600' : 'text-gray-500 dark:text-gray-300' }}">
        <span class="material-icons">schedule</span>
        <span>Shift</span>
    </a>
    @endhasanyrole

    <a href="{{ route('profile.edit') }}" class="flex flex-col items-center text-sm text-gray-500 dark:text-gray-300">
        <span class="material-icons">account_circle</span>
        <span>Profil</span>
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="flex flex-col items-center text-sm text-gray-500 dark:text-gray-300">
            <span class="material-icons">logout</span>
            <span>Logout</span>
        </button>
    </form>
</nav>

</body>
</html>
