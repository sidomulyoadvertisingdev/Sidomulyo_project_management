<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CRM') }} - @yield('title', 'CRM')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <audio id="notifSound" src="{{ asset('sounds/notification.mp3') }}" preload="auto"></audio>
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
<div class="flex min-h-screen">

    <!-- 🔹 Sidebar -->
    <div 
        class="fixed top-0 left-0 h-screen z-50
               bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 
               transition-all duration-300 flex flex-col group"
        @mouseenter="sidebarOpen = true" 
        @mouseleave="sidebarOpen = false"
        :class="sidebarOpen ? 'w-64' : 'w-16'">

        <!-- Logo -->
        <div class="flex items-center justify-center p-4">
            <a href="{{ route('crm.dashboard') }}" class="block">
                <img src="{{ asset('images/logo.svg') }}" 
                     alt="CRM Logo"
                     class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>

        <!-- 🔸 CRM Navigation -->
        <nav class="flex-1 space-y-1 px-2 overflow-y-auto">

            {{-- Dashboard --}}
            <a href="{{ route('crm.dashboard') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('crm.dashboard') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                <span class="material-icons">dashboard</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Dashboard</span>
            </a>

            {{-- Customers --}}
            <a href="{{ route('crm.customers.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('crm.customers.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                <span class="material-icons">people</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Customers</span>
            </a>

            {{-- Chat --}}
            <a href="{{ route('crm.chat.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('crm.chat.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                <span class="material-icons">chat</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Customer Chat</span>
            </a>

            {{-- Kirim Produk --}}
            <a href="{{ route('crm.whatsapp.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('crm.whatsapp.*') || request()->routeIs('crm.kirim-produk.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200">
                <span class="material-icons">send</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Kirim Produk</span>
            </a>

            {{-- Back to Main Dashboard --}}
            <a href="{{ route('dashboard') }}" 
               class="flex items-center p-2 rounded mt-4 
                      text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">arrow_back</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Kembali ke App</span>
            </a>

            <!-- Logout -->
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

    <!-- 🔹 Main Content -->
    <div class="flex-1 flex flex-col ml-16">
        <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-40">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                <h1 class="text-lg font-bold text-gray-700 dark:text-gray-200">
                    {{ $header ?? 'CRM Dashboard' }}
                </h1>
                <div class="flex items-center gap-4">
                    <!-- Dark Mode Toggle -->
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
                               class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <main class="flex-1 p-6">@yield('content')</main>
    </div>
</div>
</body>
</html>
