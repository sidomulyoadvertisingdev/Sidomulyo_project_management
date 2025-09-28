<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- 🔔 Suara Notifikasi -->
    <audio id="notifSound" src="{{ asset('sounds/notification.mp3') }}" preload="auto"></audio>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div 
        class="fixed top-0 left-0 h-screen z-50
               bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 
               transition-all duration-300 flex flex-col group"
        @mouseenter="sidebarOpen = true" 
        @mouseleave="sidebarOpen = false"
        :class="sidebarOpen ? 'w-64' : 'w-16'">

        <!-- Logo -->
        <div class="flex items-center justify-center p-4">
            <a href="{{ route('dashboard') }}" class="block">
                <img src="{{ asset('images/logo.svg') }}" 
                     alt="Logo"
                     class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-1 px-2 overflow-y-auto">
            {{-- Dashboard --}}
            @can('view_dashboard')
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons 
                                 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                        dashboard
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Dashboard</span>
                </a>
            @endcan

            {{-- Project --}}
            @can('view_project')
                <a href="{{ route('projects.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('projects.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons 
                                 {{ request()->routeIs('projects.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                        folder
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Daftar Project</span>
                </a>
            @endcan

            {{-- Invoice --}}
            @can('view_invoice')
                <a href="{{ route('invoices.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('invoices.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons 
                                 {{ request()->routeIs('invoices.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                        receipt
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Invoice</span>
                </a>
            @endcan

            {{-- Produksi + Progress (Dropdown) --}}
            @can('view_produksi')
                <div x-data="{ open: {{ request()->routeIs('production.*') || request()->routeIs('progress.*') ? 'true' : 'false' }} }" class="space-y-1">
                    <!-- Tombol Produksi -->
                    <button @click="open = !open"
                            class="w-full flex items-center p-2 rounded 
                                   {{ request()->routeIs('production.*') || request()->routeIs('progress.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                                   hover:bg-gray-100 dark:hover:bg-gray-700
                                   transition-colors duration-200 group/item">
                        <span class="material-icons 
                                     {{ request()->routeIs('production.*') || request()->routeIs('progress.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                            build
                        </span>
                        <span class="ml-3 flex-1 text-left" x-show="sidebarOpen" x-cloak>Produksi</span>
                        <span class="material-icons ml-auto transition-transform"
                              x-show="sidebarOpen"
                              :class="open ? 'rotate-180' : ''">expand_more</span>
                    </button>

                    <!-- Submenu -->
                    <div x-show="open" x-cloak class="ml-10 space-y-1">
                        <a href="{{ route('production.index') }}" 
                           class="block p-2 rounded 
                                  {{ request()->routeIs('production.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 dark:text-gray-300' }}
                                  hover:bg-gray-200 dark:hover:bg-gray-600 text-sm">
                            Daftar Produksi
                        </a>

                        <a href="{{ route('progress.index') }}" 
                           class="block p-2 rounded 
                                  {{ request()->routeIs('progress.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 dark:text-gray-300' }}
                                  hover:bg-gray-200 dark:hover:bg-gray-600 text-sm">
                            Progress Produksi
                        </a>
                    </div>
                </div>
            @endcan

            {{-- Surat Jalan (📌 Semua user bisa melihat) --}}
            <a href="{{ route('delivery_notes.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('delivery_notes.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700
                      transition-colors duration-200 group/item">
                <span class="material-icons 
                             {{ request()->routeIs('delivery_notes.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                    local_shipping
                </span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Surat Jalan</span>
            </a>

            {{-- Keuangan --}}
            @canany(['view_buku_besar','view_neraca_saldo','view_laba_rugi','view_neraca','view_arus_kas'])
                <a href="{{ route('keuangan.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('keuangan.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons 
                                 {{ request()->routeIs('keuangan.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                        account_balance
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Keuangan</span>
                </a>
            @endcanany

            {{-- Client --}}
            @can('view_client')
                <a href="{{ route('clients.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('clients.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons 
                                 {{ request()->routeIs('clients.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                        people
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>List Client</span>
                </a>
            @endcan

            {{-- Produk --}}
            @can('view_product')
                <a href="{{ route('products.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('products.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons 
                                 {{ request()->routeIs('products.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                        inventory_2
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Produk</span>
                </a>
            @endcan

            {{-- User Management --}}
            @can('view_users')
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center p-2 rounded 
                          {{ request()->routeIs('admin.users.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                          hover:bg-gray-100 dark:hover:bg-gray-700
                          transition-colors duration-200 group/item">
                    <span class="material-icons 
                                 {{ request()->routeIs('admin.users.*') ? 'text-blue-600' : 'text-gray-500 group-hover/item:text-blue-500' }}">
                        group
                    </span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>User Management</span>
                </a>
            @endcan

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center p-2 rounded 
                               text-left text-gray-700 dark:text-gray-200
                               hover:bg-gray-100 dark:hover:bg-gray-700
                               transition-colors duration-200 group/item">
                    <span class="material-icons text-gray-500 group-hover/item:text-blue-500">logout</span>
                    <span class="ml-3" x-show="sidebarOpen" x-cloak>Logout</span>
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-16"> <!-- ✅ FIXED: konten tidak ikut geser -->

        <!-- 🔝 Global Header -->
        <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-40">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">

                <!-- Judul -->
                <h1 class="text-lg font-bold text-gray-700 dark:text-gray-200">
                    {{ $header ?? 'Dashboard' }}
                </h1>

                <!-- Right Menu -->
                <div class="flex items-center gap-4">
                    <!-- Toggle Mode -->
                    <button 
                        @click="document.documentElement.classList.toggle('dark')" 
                        class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 
                               text-gray-800 dark:text-yellow-400 
                               hover:bg-gray-300 dark:hover:bg-gray-600 transition"
                        title="Toggle Light/Dark Mode">
                        <span class="material-icons dark:hidden">light_mode</span>
                        <span class="material-icons hidden dark:block">dark_mode</span>
                    </button>

                    <!-- 🔔 Notifikasi -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="relative focus:outline-none">
                            <span class="material-icons text-2xl text-gray-600 dark:text-gray-300">notifications</span>
                            @if(isset($activities) && $activities->count() > 0)
                                <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs px-1 rounded-full">
                                    {{ $activities->where('is_read', false)->count() }}
                                </span>
                            @endif
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg z-50"
                             x-cloak>
                            <div class="p-3 border-b dark:border-gray-700 font-semibold">Aktivitas</div>
                            <ul class="max-h-64 overflow-y-auto divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                                @forelse($activities ?? [] as $activity)
                                    <li>
                                        <a href="{{ $activity->url }}" 
                                           class="block p-3 hover:bg-gray-50 dark:hover:bg-gray-700">
                                            <span class="block text-xs text-gray-500">
                                                {{ $activity->created_at->diffForHumans() }}
                                            </span>
                                            <span>{{ $activity->title }}</span>
                                        </a>
                                    </li>
                                @empty
                                    <li class="p-3 text-center text-gray-500">📭 Tidak ada aktivitas</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <!-- 👤 Profil -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 focus:outline-none">
                            <span class="material-icons text-2xl text-gray-600 dark:text-gray-300">account_circle</span>
                            <span class="hidden sm:inline text-gray-700 dark:text-gray-200">{{ Auth::user()->name ?? 'User' }}</span>
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-lg z-50"
                             x-cloak>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</div>

<!-- 🔊 Script untuk mainkan suara saat ada notifikasi -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const notifCount = {{ isset($activities) ? $activities->where('is_read', false)->count() : 0 }};
        if (notifCount > 0) {
            const audio = document.getElementById("notifSound");
            if (audio) {
                audio.play().catch(() => {
                    // fallback kalau autoplay diblokir
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = ctx.createOscillator();
                    oscillator.type = "sine";
                    oscillator.frequency.value = 880;
                    oscillator.connect(ctx.destination);
                    oscillator.start();
                    oscillator.stop(ctx.currentTime + 0.3);
                });
            }
        }
    });
</script>
</body>
</html>
