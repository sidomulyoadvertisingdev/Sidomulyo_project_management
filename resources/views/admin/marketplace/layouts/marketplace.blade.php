<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      x-data="{ sidebarOpen: false }" x-cloak>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Marketplace</title>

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
            <a href="{{ route('admin.marketplace.index') }}" class="block">
                <img src="{{ asset('images/logo.svg') }}" 
                     alt="Logo"
                     class="h-10 w-auto transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-1 px-2 overflow-y-auto">
            {{-- Dashboard Marketplace --}}
            <a href="{{ route('admin.marketplace.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.index') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700
                      transition-colors duration-200 group/item">
                <span class="material-icons">dashboard</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Dashboard</span>
            </a>

            {{-- Produk Marketplace --}}
            <a href="{{ route('admin.marketplace.product-marketplace.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.product-marketplace.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">inventory_2</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Produk Marketplace</span>
            </a>

            {{-- Produk Reseller --}}
            <a href="{{ route('admin.marketplace.product-reseller.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.product-reseller.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">storefront</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Produk Reseller</span>
            </a>

            {{-- Kategori --}}
            <a href="{{ route('admin.marketplace.category.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.category.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">category</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Kategori</span>
            </a>

            {{-- Slider --}}
            <a href="{{ route('admin.marketplace.slider.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.slider.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">slideshow</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Slider</span>
            </a>

            {{-- Template --}}
            <a href="{{ route('admin.marketplace.template.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.template.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">brush</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Template</span>
            </a>

            {{-- Reseller --}}
            <a href="{{ route('admin.marketplace.reseller.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.reseller.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">group</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Reseller</span>
            </a>

            {{-- 🧾 Order (Pesanan) --}}
            @php
                $pendingCount = \App\Models\Order::where('status', 'pending')->count();
            @endphp
            <a href="{{ route('admin.marketplace.order.index') }}" 
               class="flex items-center p-2 rounded relative
                      {{ request()->routeIs('admin.marketplace.order.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">shopping_cart</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Pesanan</span>
                @if($pendingCount > 0)
                    <span class="absolute right-2 bg-red-600 text-white text-xs rounded-full px-2 py-0.5">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            {{-- Affiliate --}}
            <a href="{{ route('admin.marketplace.affiliate.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.affiliate.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">monetization_on</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Affiliate</span>
            </a>

            {{-- UI Setting --}}
            <a href="{{ route('admin.marketplace.ui.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.ui.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">settings</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>UI Setting</span>
            </a>

            {{-- Domain --}}
            <a href="{{ route('admin.marketplace.domain.index') }}" 
               class="flex items-center p-2 rounded 
                      {{ request()->routeIs('admin.marketplace.domain.*') ? 'bg-blue-100 text-blue-600 dark:bg-gray-700' : 'text-gray-700 dark:text-gray-200' }}
                      hover:bg-gray-100 dark:hover:bg-gray-700">
                <span class="material-icons">public</span>
                <span class="ml-3" x-show="sidebarOpen" x-cloak>Domain</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-16">
        <header class="bg-white dark:bg-gray-800 shadow sticky top-0 z-40">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                <h1 class="text-lg font-bold text-gray-700 dark:text-gray-200">
                    {{ $header ?? 'Marketplace' }}
                </h1>
                <div class="flex items-center gap-4">
                    <!-- Dark Mode -->
                    <button @click="document.documentElement.classList.toggle('dark')" class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600">
                        <span class="material-icons dark:hidden">light_mode</span>
                        <span class="material-icons hidden dark:block">dark_mode</span>
                    </button>
                    <!-- Profil -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2">
                            <span class="material-icons text-2xl">account_circle</span>
                            <span class="hidden sm:inline">{{ Auth::user()->name ?? 'User' }}</span>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border rounded-lg shadow-lg z-50">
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
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const notifCount = {{ isset($activities) ? $activities->where('is_read', false)->count() : 0 }};
        if (notifCount > 0) {
            const audio = document.getElementById("notifSound");
            if (audio) audio.play().catch(()=>{});
        }
    });
</script>
</body>
</html>
